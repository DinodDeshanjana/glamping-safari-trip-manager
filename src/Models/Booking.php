<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Booking extends Model
{
    protected static string $table = 'bookings';
    protected static array $fillable = [
        'booking_reference', 'user_id', 'tent_id', 'check_in', 'check_out', 'number_of_guests',
        'total_amount', 'deposit_amount', 'balance_amount', 'promo_code', 'discount_amount', 'status',
    ];

    public static function withDetails(int|string $id): ?array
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

    public static function forUser(int $userId): array
    {
        return static::db()->fetchAll(
            'SELECT b.*, t.tent_number, tt.name AS tent_type_name
             FROM bookings b
             JOIN tents t ON t.id = b.tent_id
             JOIN tent_types tt ON tt.id = t.tent_type_id
             WHERE b.user_id = ?
             ORDER BY b.created_at DESC',
            [$userId]
        );
    }

    public static function allWithDetails(string $statusFilter = null): array
    {
        $sql = 'SELECT b.*, u.full_name, u.email,
                       t.tent_number, tt.name AS tent_type_name
                FROM bookings b
                JOIN users u ON u.id = b.user_id
                JOIN tents t ON t.id = b.tent_id
                JOIN tent_types tt ON tt.id = t.tent_type_id';

        $params = [];
        if ($statusFilter !== null && $statusFilter !== '') {
            $sql .= ' WHERE b.status = ?';
            $params[] = $statusFilter;
        }

        $sql .= ' ORDER BY b.created_at DESC';

        return static::db()->fetchAll($sql, $params);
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
               AND b.status IN (\'confirmed\', \'payment_verified\', \'checked_in\')
             ORDER BY b.balance_amount DESC'
        );
    }

    public static function outstandingBalanceTotal(): float
    {
        $row = static::db()->fetch(
            'SELECT COALESCE(SUM(balance_amount), 0) AS total
             FROM bookings
             WHERE balance_amount > 0
               AND status IN (\'confirmed\', \'payment_verified\', \'checked_in\')'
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
}