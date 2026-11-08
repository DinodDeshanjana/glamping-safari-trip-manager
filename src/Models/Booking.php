<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use App\Services\EmailService;
use App\Services\NotificationService;

class Booking extends Model
{
    protected static string $table = 'bookings';
    protected static array $fillable = [
        'booking_reference', 'user_id', 'tent_id', 'check_in', 'check_out', 'number_of_guests',
        'total_amount', 'deposit_amount', 'balance_amount', 'promo_code', 'discount_amount', 'status',
        'expires_at', 'cancellation_reason',
    ];

    public static function cleanupExpiredPreBookings(): int
    {
        $db = static::db();
        $pdo = $db->pdo();
        $ownsTransaction = !$pdo->inTransaction();

        if ($ownsTransaction) {
            $pdo->beginTransaction();
        }

        try {
            $expiredPaymentBookings = $db->fetchAll(
                "SELECT id, user_id, booking_reference
                 FROM bookings
                 WHERE status = 'payment_pending'
                   AND (expires_at IS NULL OR expires_at < NOW())
                 FOR UPDATE"
            );

            $stmt = $pdo->prepare(
                "UPDATE bookings
                 SET status = 'cancelled',
                     cancellation_reason = 'Reservation hold expired — deposit slip was not uploaded before the deadline',
                     expires_at = NULL
                 WHERE status IN ('pre_booking', 'payment_pending')
                   AND (expires_at IS NULL OR expires_at < NOW())"
            );
            $stmt->execute();
            $cancelledCount = $stmt->rowCount();

            if ($ownsTransaction) {
                $pdo->commit();
            }
        } catch (\Throwable $e) {
            if ($ownsTransaction && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        foreach ($expiredPaymentBookings as $booking) {
            $bookingId = (int) $booking['id'];
            $reason = 'The deposit payment slip was not uploaded within the 20-minute deadline.';

            try {
                NotificationService::notifyUser(
                    (int) $booking['user_id'],
                    'booking_cancelled',
                    'Your booking ' . $booking['booking_reference'] . ' was cancelled because the payment slip deadline expired.',
                    $bookingId
                );
            } catch (\Throwable $e) {
                error_log('Could not create expiry notification for booking ' . $bookingId . ': ' . $e->getMessage());
            }

            EmailService::sendBookingCancelled($bookingId, $reason);
        }

        return $cancelledCount;
    }

    /**
     * Opportunistic housekeeping for setups without a scheduler: releases
     * expired holds at most once per interval, on the next web request.
     */
    public static function cleanupExpiredHoldsThrottled(int $intervalSeconds = 60): int
    {
        $marker = dirname(__DIR__, 2) . '/storage/cache/holds_cleanup.marker';
        $dir = dirname($marker);

        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $lastRun = is_file($marker) ? (int) @filemtime($marker) : 0;

        if ($lastRun > 0 && (time() - $lastRun) < $intervalSeconds) {
            return 0;
        }

        // Touch first so a failing cleanup cannot retry on every request.
        @touch($marker);

        try {
            return self::cleanupExpiredPreBookings();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    public static function withDetails($id): ?array
    {
        return static::db()->fetch(
            'SELECT b.*, u.full_name, u.email, u.phone,
                    t.tent_number, tt.name AS tent_type_name, tt.capacity, tt.base_price_per_night
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.id = ? LIMIT 1',
            [$id]
        );
    }

    /**
     * Bookings for a user, newest first.
     * $filter is one of: all, upcoming, past, cancelled. $limit of 0 means no limit.
     */
    public static function forUser(int $userId, int $limit = 0, int $offset = 0, string $filter = 'all'): array
    {
        $sql = 'SELECT b.*, t.tent_number, tt.name AS tent_type_name
                FROM bookings b
                JOIN tents t ON t.id = b.tent_id
                JOIN tent_types tt ON tt.id = t.tent_type_id
                WHERE b.user_id = ?';
        $params = [$userId];

        self::applyUserFilter($sql, $params, $filter);

        $sql .= ' ORDER BY b.created_at DESC';

        if ($limit > 0) {
            $sql .= ' LIMIT ? OFFSET ?';
            $params[] = $limit;
            $params[] = $offset;
        }

        return static::db()->fetchAll($sql, $params);
    }

    /**
     * Total number of a user's bookings matching the given filter.
     */
    public static function countForUser(int $userId, string $filter = 'all'): int
    {
        $sql = 'SELECT COUNT(*) AS c FROM bookings b WHERE b.user_id = ?';
        $params = [$userId];

        self::applyUserFilter($sql, $params, $filter);

        $row = static::db()->fetch($sql, $params);

        return (int) ($row['c'] ?? 0);
    }

    private static function applyUserFilter(string &$sql, array &$params, string $filter): void
    {
        switch ($filter) {
            case 'upcoming':
                $sql .= " AND b.status IN ('confirmed', 'checked_in', 'payment_verified', 'payment_slip_uploaded', 'payment_pending')
                          AND b.check_in >= CURDATE()";
                break;

            case 'past':
                $sql .= " AND ((b.status IN ('checked_out', 'completed')) OR (b.status NOT IN ('cancelled', 'pre_booking') AND b.check_out < CURDATE()))";
                break;

            case 'cancelled':
                $sql .= " AND b.status = 'cancelled'";
                break;
        }
    }

    public static function allWithDetails($statusFilter = null, ?string $safariFilter = null, ?string $search = null): array
    {
        $sql = 'SELECT b.*, u.full_name, u.email,
                       t.tent_number, tt.name AS tent_type_name,
                       COALESCE(safari_agg.total_safaris, 0) AS total_safaris,
                       COALESCE(safari_agg.assigned_safaris, 0) AS assigned_safaris,
                       COALESCE(safari_agg.unassigned_safaris, 0) AS unassigned_safaris,
                       COALESCE(safari_agg.completed_safaris, 0) AS completed_safaris,
                       safari_agg.safari_summary
                FROM bookings b
                JOIN users u ON u.id = b.user_id
                JOIN tents t ON t.id = b.tent_id
                JOIN tent_types tt ON tt.id = t.tent_type_id
                LEFT JOIN (
                    SELECT 
                        s.booking_id,
                        COUNT(s.id) AS total_safaris,
                        SUM(CASE WHEN (sa.vehicle_id IS NOT NULL AND sa.status = \'assigned\') 
                                      OR s.status IN (\'assigned\', \'ready\', \'in_progress\', \'completed\') THEN 1 
                                 ELSE 0 END) AS assigned_safaris,
                        SUM(CASE WHEN (sa.vehicle_id IS NULL OR sa.status != \'assigned\') 
                                      AND s.status NOT IN (\'assigned\', \'ready\', \'in_progress\', \'completed\', \'cancelled\') THEN 1 
                                 ELSE 0 END) AS unassigned_safaris,
                        SUM(CASE WHEN s.status = \'completed\' THEN 1 ELSE 0 END) AS completed_safaris,
                        GROUP_CONCAT(DISTINCT sp.name ORDER BY s.safari_date SEPARATOR \', \') AS safari_summary
                    FROM safaris s
                    JOIN safari_packages sp ON sp.id = s.safari_package_id
                    LEFT JOIN safari_assignments sa ON sa.safari_id = s.id
                    WHERE s.status != \'cancelled\'
                    GROUP BY s.booking_id
                ) safari_agg ON safari_agg.booking_id = b.id';

        $conditions = [];
        $params = [];

        if (is_array($statusFilter) && $statusFilter !== []) {
            $placeholders = implode(', ', array_fill(0, count($statusFilter), '?'));
            $conditions[] = 'b.status IN (' . $placeholders . ')';
            $params = array_merge($params, array_values($statusFilter));
        } elseif (is_string($statusFilter) && $statusFilter !== '') {
            $conditions[] = 'b.status = ?';
            $params[] = $statusFilter;
        }

        if ($safariFilter === 'pending_assignment') {
            $conditions[] = 'COALESCE(safari_agg.unassigned_safaris, 0) > 0';
        } elseif ($safariFilter === 'assigned') {
            $conditions[] = 'COALESCE(safari_agg.total_safaris, 0) > 0 AND COALESCE(safari_agg.unassigned_safaris, 0) = 0';
        } elseif ($safariFilter === 'none') {
            $conditions[] = 'COALESCE(safari_agg.total_safaris, 0) = 0';
        } elseif ($safariFilter === 'has_safari') {
            $conditions[] = 'COALESCE(safari_agg.total_safaris, 0) > 0';
        }

        if ($search !== null && trim($search) !== '') {
            $searchVal = '%' . trim($search) . '%';
            $conditions[] = '(b.booking_reference LIKE ? OR u.full_name LIKE ? OR u.email LIKE ? OR t.tent_number LIKE ?)';
            $params[] = $searchVal;
            $params[] = $searchVal;
            $params[] = $searchVal;
            $params[] = $searchVal;
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY b.created_at DESC';

        return static::db()->fetchAll($sql, $params);
    }

    public static function recent(int $limit = 5): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email,
                    t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             ORDER BY b.created_at DESC
             LIMIT ' . (int) $limit
        );
    }

    public static function arrivalsToday(): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.check_in = CURDATE()
               AND b.status NOT IN (\'cancelled\', \'completed\', \'checked_out\')
             ORDER BY b.id ASC'
        );
    }

    public static function departuresToday(): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.check_out = CURDATE()
               AND b.status NOT IN (\'cancelled\', \'completed\')
             ORDER BY b.id ASC'
        );
    }

    public static function byDateRange(string $checkIn, string $checkOut, array $statuses = []): array
    {
        $sql = 'SELECT b.*, t.tent_number, tt.name AS tent_type_name, u.full_name
                FROM bookings b
                JOIN tents t ON t.id = b.tent_id
                JOIN tent_types tt ON tt.id = t.tent_type_id
                JOIN users u ON u.id = b.user_id
                WHERE b.check_in = ? AND b.check_out = ?';
        $params = [$checkIn, $checkOut];

        if ($statuses !== []) {
            $placeholders = implode(',', array_fill(0, count($statuses), '?'));
            $sql .= ' AND b.status IN (' . $placeholders . ')';
            $params = array_merge($params, $statuses);
        }

        $sql .= ' ORDER BY b.id ASC';

        return static::db()->fetchAll($sql, $params);
    }

    public static function checkedInToday(): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, t.tent_number, tt.name AS tent_type_name, u.full_name, u.email, u.phone
             FROM bookings b
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             JOIN users u ON u.id = b.user_id
             WHERE b.check_in = CURDATE()
               AND b.status IN (\'confirmed\', \'payment_verified\', \'checked_in\')
             ORDER BY b.id ASC'
        );
    }

    public static function withOutstandingBalance(): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.balance_amount > 0
               AND b.status IN (\'confirmed\', \'payment_verified\', \'checked_in\', \'checked_out\')
             ORDER BY b.balance_amount DESC'
        );
    }

    public static function outstandingBalanceTotal(): float
    {
        $row = static::db()->fetch(
            'SELECT COALESCE(SUM(balance_amount), 0) AS total
             FROM bookings
             WHERE balance_amount > 0
               AND status IN (\'confirmed\', \'payment_verified\', \'checked_in\', \'checked_out\')'
        );

        return (float) ($row['total'] ?? 0);
    }

    public static function checkedOutToday(): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, t.tent_number, tt.name AS tent_type_name, u.full_name, u.email, u.phone
             FROM bookings b
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             JOIN users u ON u.id = b.user_id
             WHERE b.check_out = CURDATE()
               AND b.status IN (\'checked_in\', \'checked_out\')
             ORDER BY b.id ASC'
        );
    }

    public static function upcomingArrivals(int $days = 14): array
    {
        $end = date('Y-m-d', strtotime('+' . $days . ' days'));

        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, u.phone,
                    t.tent_number, tt.name AS tent_type_name,
                    (SELECT GROUP_CONCAT(DISTINCT g.dietary_notes SEPARATOR \'; \')
                     FROM booking_guests bg
                     JOIN guests g ON g.id = bg.guest_id
                     WHERE bg.booking_id = b.id
                       AND g.dietary_notes IS NOT NULL
                       AND g.dietary_notes <> \'\') AS special_requests
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.check_in BETWEEN CURDATE() AND ?
               AND b.status IN (\'payment_verified\', \'confirmed\')
             ORDER BY b.check_in ASC, t.tent_number ASC',
            [$end]
        );
    }

    public static function upcomingDepartures(int $days = 14): array
    {
        $end = date('Y-m-d', strtotime('+' . $days . ' days'));

        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, u.phone,
                    t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.check_out BETWEEN CURDATE() AND ?
               AND b.status IN (\'checked_in\', \'confirmed\')
             ORDER BY b.check_out ASC, t.tent_number ASC',
            [$end]
        );
    }

    public static function inHouse(): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, u.phone,
                    t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.status = \'checked_in\'
             ORDER BY b.check_out ASC, t.tent_number ASC'
        );
    }

    public static function search(string $query, int $limit = 50): array
    {
        $trimmed = trim($query);

        if ($trimmed === '') {
            return static::db()->fetchAll(
                'SELECT b.*, u.full_name, u.email, u.phone,
                        t.tent_number, tt.name AS tent_type_name
                 FROM bookings b
                 JOIN users u ON u.id = b.user_id
                 JOIN tents t ON t.id = b.tent_id
                 JOIN tent_types tt ON tt.id = t.tent_type_id
                 ORDER BY b.id DESC
                 LIMIT ' . (int) $limit
            );
        }

        $like = '%' . $trimmed . '%';

        return static::db()->fetchAll(
            'SELECT b.*, u.full_name, u.email, u.phone,
                    t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN users u ON u.id = b.user_id
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.booking_reference LIKE ?
                OR u.full_name LIKE ?
                OR u.email LIKE ?
                OR u.phone LIKE ?
                OR t.tent_number LIKE ?
             ORDER BY b.id DESC
             LIMIT ' . (int) $limit,
            [$like, $like, $like, $like, $like]
        );
    }

    public static function countArrivalsToday(): int
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c
             FROM bookings
             WHERE check_in = CURDATE()
               AND status NOT IN (\'cancelled\', \'completed\', \'checked_out\')'
        );

        return (int) ($row['c'] ?? 0);
    }

    public static function countDeparturesToday(): int
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c
             FROM bookings
             WHERE check_out = CURDATE()
               AND status NOT IN (\'cancelled\', \'completed\')'
        );

        return (int) ($row['c'] ?? 0);
    }

    /**
     * Get monthly booking counts and stats for the last N months formatted chronologically.
     *
     * @return array<int, array{month: string, label: string, full_label: string, total_bookings: int, confirmed_bookings: int, total_guests: int}>
     */
    public static function monthlyBookingSeries(int $months = 6): array
    {
        $from = date('Y-m-01', strtotime('-' . ($months - 1) . ' months', strtotime(date('Y-m-01'))));
        $to = date('Y-m-d 23:59:59');

        $rows = static::db()->fetchAll(
            "SELECT DATE_FORMAT(b.created_at, '%Y-%m') AS month,
                    COUNT(*) AS total_bookings,
                    COALESCE(SUM(CASE WHEN b.status IN ('confirmed','checked_in','checked_out','completed','payment_verified') THEN 1 ELSE 0 END), 0) AS confirmed_bookings,
                    COALESCE(SUM(b.number_of_guests), 0) AS total_guests
             FROM bookings b
             WHERE b.created_at >= ? AND b.created_at <= ?
             GROUP BY DATE_FORMAT(b.created_at, '%Y-%m')
             ORDER BY month ASC",
            [$from, $to]
        );

        $map = [];
        foreach ($rows as $r) {
            $map[$r['month']] = $r;
        }

        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $mTime = strtotime('-' . $i . ' months', strtotime(date('Y-m-01')));
            $mKey = date('Y-m', $mTime);
            $series[] = [
                'month' => $mKey,
                'label' => date('M', $mTime),
                'full_label' => date('M Y', $mTime),
                'total_bookings' => (int) ($map[$mKey]['total_bookings'] ?? 0),
                'confirmed_bookings' => (int) ($map[$mKey]['confirmed_bookings'] ?? 0),
                'total_guests' => (int) ($map[$mKey]['total_guests'] ?? 0),
            ];
        }

        return $series;
    }

    /**
     * Get aggregate statistics for a specific customer user.
     *
     * @return array{allCount: int, upcomingCount: int, pastCount: int, cancelledCount: int, totalSafaris: int, totalSpent: float, totalNights: int, nextBooking: ?array}
     */
    public static function userSummaryStats(int $userId): array
    {
        $allCount = static::countForUser($userId, 'all');
        $upcomingCount = static::countForUser($userId, 'upcoming');
        $pastCount = static::countForUser($userId, 'past');
        $cancelledCount = static::countForUser($userId, 'cancelled');

        // Total safaris booked by this user across non-cancelled bookings
        $safariRow = static::db()->fetch(
            "SELECT COUNT(s.id) AS total_safaris
             FROM safaris s
             JOIN bookings b ON b.id = s.booking_id
             WHERE b.user_id = ? AND b.status NOT IN ('cancelled')",
            [$userId]
        );
        $totalSafaris = (int) ($safariRow['total_safaris'] ?? 0);

        // Total spending and nights for confirmed / completed stays
        $spendRow = static::db()->fetch(
            "SELECT COALESCE(SUM(b.total_amount), 0) AS total_spent,
                    COALESCE(SUM(DATEDIFF(b.check_out, b.check_in)), 0) AS total_nights
             FROM bookings b
             WHERE b.user_id = ? AND b.status NOT IN ('cancelled', 'pre_booking')",
            [$userId]
        );
        $totalSpent = (float) ($spendRow['total_spent'] ?? 0.0);
        $totalNights = (int) ($spendRow['total_nights'] ?? 0);

        // Next upcoming booking if any
        $nextBooking = static::db()->fetch(
            "SELECT b.*, t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.user_id = ?
               AND b.status IN ('confirmed', 'checked_in', 'payment_verified', 'payment_slip_uploaded', 'payment_pending')
               AND b.check_in >= CURDATE()
             ORDER BY b.check_in ASC
             LIMIT 1",
            [$userId]
        );

        return [
            'allCount' => $allCount,
            'upcomingCount' => $upcomingCount,
            'pastCount' => $pastCount,
            'cancelledCount' => $cancelledCount,
            'totalSafaris' => $totalSafaris,
            'totalSpent' => $totalSpent,
            'totalNights' => $totalNights,
            'nextBooking' => $nextBooking ?: null,
        ];
    }

    /**
     * Get monthly stay nights and safari activities for a specific customer.
     *
     * @return array<int, array{month: string, label: string, full_label: string, stays: int, safaris: int, nights: int, spend: float}>
     */
    public static function userMonthlyActivity(int $userId, int $months = 6): array
    {
        $from = date('Y-m-01', strtotime('-' . ($months - 1) . ' months', strtotime(date('Y-m-01'))));
        $to = date('Y-m-d 23:59:59');

        $rows = static::db()->fetchAll(
            "SELECT DATE_FORMAT(b.created_at, '%Y-%m') AS month,
                    COUNT(b.id) AS stays,
                    COALESCE(SUM(DATEDIFF(b.check_out, b.check_in)), 0) AS nights,
                    COALESCE(SUM(CASE WHEN b.status NOT IN ('cancelled', 'pre_booking') THEN b.total_amount ELSE 0 END), 0) AS spend,
                    (SELECT COUNT(s.id) FROM safaris s JOIN bookings b2 ON b2.id = s.booking_id WHERE b2.user_id = ? AND DATE_FORMAT(b2.created_at, '%Y-%m') = DATE_FORMAT(b.created_at, '%Y-%m')) AS safaris
             FROM bookings b
             WHERE b.user_id = ? AND b.created_at >= ? AND b.created_at <= ?
             GROUP BY DATE_FORMAT(b.created_at, '%Y-%m')
             ORDER BY month ASC",
            [$userId, $userId, $from, $to]
        );

        $map = [];
        foreach ($rows as $r) {
            $map[$r['month']] = $r;
        }

        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $mTime = strtotime('-' . $i . ' months', strtotime(date('Y-m-01')));
            $mKey = date('Y-m', $mTime);
            $series[] = [
                'month' => $mKey,
                'label' => date('M', $mTime),
                'full_label' => date('M Y', $mTime),
                'stays' => (int) ($map[$mKey]['stays'] ?? 0),
                'safaris' => (int) ($map[$mKey]['safaris'] ?? 0),
                'nights' => (int) ($map[$mKey]['nights'] ?? 0),
                'spend' => (float) ($map[$mKey]['spend'] ?? 0.0),
            ];
        }

        return $series;
    }
}