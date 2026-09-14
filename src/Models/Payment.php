<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Payment extends Model
{
    protected static string $table = 'payments';
    protected static array $fillable = [
        'booking_id', 'payment_type', 'amount', 'payment_method', 'payment_date', 'status',
    ];

    public static function allForBooking(int $bookingId): array
    {
        return static::db()->fetchAll(
            'SELECT p.*, pe.id AS evidence_id, pe.file_path AS evidence_path, pe.notes AS evidence_notes,
                    pe.uploaded_at AS evidence_uploaded_at
             FROM payments p
             LEFT JOIN payment_evidence pe ON pe.payment_id = p.id
             WHERE p.booking_id = ?
             ORDER BY p.id DESC',
            [$bookingId]
        );
    }

    /**
     * Pending payments joined with booking, user and evidence.
     * $limit of 0 means no limit.
     */
    public static function pendingWithEvidence(int $limit = 0): array
    {
        $sql = 'SELECT p.*, b.booking_reference, b.status AS booking_status, b.check_in, b.check_out,
                    b.number_of_guests, b.total_amount AS booking_total, b.deposit_amount, b.balance_amount,
                    u.full_name, u.email, u.phone,
                    t.tent_number, tt.name AS tent_type_name,
                    pe.id AS evidence_id, pe.file_path AS evidence_path, pe.notes AS evidence_notes,
                    pe.uploaded_at AS evidence_uploaded_at
             FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN users u ON u.id = b.user_id
             LEFT JOIN tents t ON t.id = b.tent_id
             LEFT JOIN tent_types tt ON tt.id = t.tent_type_id
             LEFT JOIN payment_evidence pe ON pe.payment_id = p.id
             WHERE p.status = \'pending\'
             ORDER BY p.id ASC';

        if ($limit > 0) {
            $sql .= ' LIMIT ' . $limit;
        }

        return static::db()->fetchAll($sql);
    }

    public static function pendingCount(): int
    {
        return (int) (static::db()->fetch(
            'SELECT COUNT(*) AS c FROM payments WHERE status = \'pending\''
        )['c'] ?? 0);
    }

    /**
     * Pending payments that have been waiting longer than the given number of
     * hours (measured from evidence upload, falling back to payment date).
     */
    public static function stalePending(int $hours = 24, int $limit = 0): array
    {
        $sql = 'SELECT p.*, b.booking_reference, b.status AS booking_status, b.deposit_amount,
                    u.full_name, u.email,
                    pe.id AS evidence_id, pe.file_path AS evidence_path, pe.notes AS evidence_notes,
                    pe.uploaded_at AS evidence_uploaded_at
             FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN users u ON u.id = b.user_id
             LEFT JOIN payment_evidence pe ON pe.payment_id = p.id
             WHERE p.status = \'pending\'
               AND COALESCE(pe.uploaded_at, p.payment_date) < (NOW() - INTERVAL ? HOUR)
             ORDER BY p.id ASC';

        if ($limit > 0) {
            $sql .= ' LIMIT ' . (int) $limit;
        }

        return static::db()->fetchAll($sql, [$hours]);
    }

    /**
     * Verified revenue split by payment type, optionally between two dates.
     * Refunds are reported separately and excluded from the net total.
     */
    public static function revenueByType(?string $from = null, ?string $to = null): array
    {
        $sql = "SELECT
                    COALESCE(SUM(CASE WHEN payment_type = 'deposit' THEN amount ELSE 0 END), 0) AS deposits,
                    COALESCE(SUM(CASE WHEN payment_type = 'balance' THEN amount ELSE 0 END), 0) AS balances,
                    COALESCE(SUM(CASE WHEN payment_type = 'refund' THEN amount ELSE 0 END), 0) AS refunds,
                    COALESCE(SUM(
                        CASE 
                            WHEN payment_type IN ('deposit', 'balance') THEN amount 
                            WHEN payment_type = 'refund' THEN -amount 
                            ELSE 0 
                        END
                    ), 0) AS total,
                    COUNT(CASE WHEN payment_type <> 'refund' THEN 1 END) AS payment_count
                 FROM payments
                 WHERE status = 'verified'";

        $params = [];
        if ($from !== null && $from !== '') {
            $sql .= ' AND payment_date >= ?';
            $params[] = $from;
        }
        if ($to !== null && $to !== '') {
            $sql .= ' AND payment_date <= ?';
            $params[] = $to;
        }

        $row = static::db()->fetch($sql, $params) ?? [];

        return [
            'deposits' => (float) ($row['deposits'] ?? 0),
            'balances' => (float) ($row['balances'] ?? 0),
            'refunds' => (float) ($row['refunds'] ?? 0),
            'total' => (float) ($row['total'] ?? 0),
            'payment_count' => (int) ($row['payment_count'] ?? 0),
        ];
    }

    public static function revenueThisMonth(): float
    {
        return static::revenueByType(date('Y-m-01'), date('Y-m-d'))['total'];
    }

    public static function verifiedTodayTotal(): float
    {
        return static::revenueByType(date('Y-m-d'), date('Y-m-d'))['total'];
    }

    public static function verifiedRevenue(?string $from = null, ?string $to = null): float
    {
        $sql = "SELECT COALESCE(SUM(
                    CASE 
                        WHEN p.payment_type IN ('deposit', 'balance') THEN p.amount 
                        WHEN p.payment_type = 'refund' THEN -p.amount 
                        ELSE 0 
                    END
                ), 0) AS total FROM payments p
                WHERE p.status = 'verified'";
        $params = [];

        if ($from !== null && $from !== '') {
            $sql .= ' AND p.payment_date >= ?';
            $params[] = $from;
        }
        if ($to !== null && $to !== '') {
            $sql .= ' AND p.payment_date <= ?';
            $params[] = $to;
        }

        $row = static::db()->fetch($sql, $params);

        return (float) ($row['total'] ?? 0);
    }

    public static function monthlyRevenue(?string $from = null, ?string $to = null): array
    {
        $sql = "SELECT DATE_FORMAT(p.payment_date, '%Y-%m') AS month,
                        COUNT(CASE WHEN p.payment_type <> 'refund' THEN 1 END) AS payment_count,
                        COALESCE(SUM(
                            CASE 
                                WHEN p.payment_type IN ('deposit', 'balance') THEN p.amount 
                                WHEN p.payment_type = 'refund' THEN -p.amount 
                                ELSE 0 
                            END
                        ), 0) AS total
                 FROM payments p
                 WHERE p.status = 'verified'";
        $params = [];

        if ($from !== null && $from !== '') {
            $sql .= ' AND p.payment_date >= ?';
            $params[] = $from;
        }
        if ($to !== null && $to !== '') {
            $sql .= ' AND p.payment_date <= ?';
            $params[] = $to;
        }

        $sql .= ' GROUP BY DATE_FORMAT(p.payment_date, \'%Y-%m\') ORDER BY month DESC';

        return static::db()->fetchAll($sql, $params);
    }

    /**
     * All payments joined with booking / user / evidence, with optional filters.
     * Allowed filter keys: status, type, method, from, to, q (booking ref / guest name).
     */
    public static function allWithFilters(array $filters = []): array
    {
        $sql = 'SELECT p.*, b.booking_reference, u.full_name, u.email,
                       pe.id AS evidence_id, pe.file_path AS evidence_path, pe.notes AS evidence_notes,
                       pe.uploaded_at AS evidence_uploaded_at
                FROM payments p
                JOIN bookings b ON b.id = p.booking_id
                JOIN users u ON u.id = b.user_id
                LEFT JOIN payment_evidence pe ON pe.payment_id = p.id
                WHERE 1=1';

        $params = [];

        foreach (['status' => 'p.status', 'type' => 'p.payment_type', 'method' => 'p.payment_method'] as $key => $column) {
            $value = trim((string) ($filters[$key] ?? ''));
            if ($value !== '') {
                $sql .= ' AND ' . $column . ' = ?';
                $params[] = $value;
            }
        }

        $from = trim((string) ($filters['from'] ?? ''));
        if ($from !== '') {
            $sql .= ' AND p.payment_date >= ?';
            $params[] = $from;
        }

        $to = trim((string) ($filters['to'] ?? ''));
        if ($to !== '') {
            $sql .= ' AND p.payment_date <= ?';
            $params[] = $to;
        }

        $query = trim((string) ($filters['q'] ?? ''));
        if ($query !== '') {
            $sql .= ' AND (b.booking_reference LIKE ? OR u.full_name LIKE ? OR u.email LIKE ?)';
            $like = '%' . $query . '%';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $sql .= ' ORDER BY p.id DESC LIMIT 200';

        return static::db()->fetchAll($sql, $params);
    }

    /**
     * Sum of verified deposit + balance payments for a booking MINUS verified refunds.
     * Used to compute remaining refundable amounts safely.
     */
    public static function verifiedPaidForBooking(int $bookingId): float
    {
        $row = static::db()->fetch(
            "SELECT COALESCE(SUM(
                CASE 
                    WHEN payment_type IN ('deposit', 'balance') THEN amount 
                    WHEN payment_type = 'refund' THEN -amount 
                    ELSE 0 
                END
            ), 0) AS total
             FROM payments
             WHERE booking_id = ? AND status = 'verified'",
            [$bookingId]
        );

        return max(0.0, (float) ($row['total'] ?? 0));
    }

    /**
     * Get verified revenue for the last N months formatted chronologically.
     *
     * @return array<int, array{month: string, label: string, full_label: string, total: float, payment_count: int}>
     */
    public static function monthlyVerifiedRevenue(int $months = 6): array
    {
        $from = date('Y-m-01', strtotime('-' . ($months - 1) . ' months', strtotime(date('Y-m-01'))));
        $to = date('Y-m-d');

        $rows = static::db()->fetchAll(
            "SELECT DATE_FORMAT(p.payment_date, '%Y-%m') AS month,
                    COUNT(CASE WHEN p.payment_type <> 'refund' THEN 1 END) AS payment_count,
                    COALESCE(SUM(
                        CASE 
                            WHEN p.payment_type IN ('deposit', 'balance') THEN p.amount 
                            WHEN p.payment_type = 'refund' THEN -p.amount 
                            ELSE 0 
                        END
                    ), 0) AS total
             FROM payments p
             WHERE p.status = 'verified'
               AND p.payment_date >= ?
               AND p.payment_date <= ?
             GROUP BY DATE_FORMAT(p.payment_date, '%Y-%m')
             ORDER BY month ASC",
            [$from, $to]
        );

        $revenueMap = [];
        foreach ($rows as $row) {
            $revenueMap[$row['month']] = [
                'total' => (float) $row['total'],
                'payment_count' => (int) $row['payment_count'],
            ];
        }

        $series = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $monthTime = strtotime('-' . $i . ' months', strtotime(date('Y-m-01')));
            $monthKey = date('Y-m', $monthTime);
            $series[] = [
                'month' => $monthKey,
                'label' => date('M', $monthTime),
                'full_label' => date('M Y', $monthTime),
                'total' => $revenueMap[$monthKey]['total'] ?? 0.0,
                'payment_count' => $revenueMap[$monthKey]['payment_count'] ?? 0,
            ];
        }

        return $series;
    }

    /**
     * Get verified revenue for the last N days formatted chronologically.
     *
     * @return array<int, array{date: string, label: string, short_date: string, total: float, payment_count: int}>
     */
    public static function dailyVerifiedRevenue(int $days = 30): array
    {
        $from = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));
        $to = date('Y-m-d');

        $rows = static::db()->fetchAll(
            "SELECT DATE(p.payment_date) AS pay_date,
                    COUNT(CASE WHEN p.payment_type <> 'refund' THEN 1 END) AS payment_count,
                    COALESCE(SUM(
                        CASE 
                            WHEN p.payment_type IN ('deposit', 'balance') THEN p.amount 
                            WHEN p.payment_type = 'refund' THEN -p.amount 
                            ELSE 0 
                        END
                    ), 0) AS total
             FROM payments p
             WHERE p.status = 'verified'
               AND p.payment_date >= ?
               AND p.payment_date <= ?
             GROUP BY DATE(p.payment_date)
             ORDER BY pay_date ASC",
            [$from . ' 00:00:00', $to . ' 23:59:59']
        );

        $map = [];
        foreach ($rows as $r) {
            $map[$r['pay_date']] = [
                'total' => (float) $r['total'],
                'count' => (int) $r['payment_count'],
            ];
        }

        $series = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $time = strtotime('-' . $i . ' days');
            $dateKey = date('Y-m-d', $time);
            $series[] = [
                'date' => $dateKey,
                'label' => date('M j', $time),
                'short_date' => date('d/m', $time),
                'total' => $map[$dateKey]['total'] ?? 0.0,
                'payment_count' => $map[$dateKey]['count'] ?? 0,
            ];
        }

        return $series;
    }

    /**
     * Count of pending payments older than the specified hours threshold.
     */
    public static function stalePendingCount(int $hours = 24): int
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c
             FROM payments p
             LEFT JOIN payment_evidence pe ON pe.payment_id = p.id
             WHERE p.status = \'pending\'
               AND COALESCE(pe.uploaded_at, p.payment_date) < (NOW() - INTERVAL ? HOUR)',
            [$hours]
        );

        return (int) ($row['c'] ?? 0);
    }
}