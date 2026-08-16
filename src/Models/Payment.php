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

    public static function pendingWithEvidence(): array
    {
        return static::db()->fetchAll(
            'SELECT p.*, b.booking_reference, b.status AS booking_status, b.deposit_amount,
                    u.full_name, u.email,
                    pe.id AS evidence_id, pe.file_path AS evidence_path, pe.notes AS evidence_notes,
                    pe.uploaded_at AS evidence_uploaded_at
             FROM payments p
             JOIN bookings b ON b.id = p.booking_id
             JOIN users u ON u.id = b.user_id
             LEFT JOIN payment_evidence pe ON pe.payment_id = p.id
             WHERE p.status = \'pending\'
             ORDER BY p.id ASC'
        );
    }

    public static function verifiedRevenue(?string $from = null, ?string $to = null): float
    {
        $sql = 'SELECT COALESCE(SUM(p.amount), 0) AS total FROM payments p
                WHERE p.status = \'verified\'';
        $params = [];

        if ($from !== null) {
            $sql .= ' AND p.payment_date >= ?';
            $params[] = $from;
        }
        if ($to !== null) {
            $sql .= ' AND p.payment_date <= ?';
            $params[] = $to;
        }

        $row = static::db()->fetch($sql, $params);

        return (float) ($row['total'] ?? 0);
    }

    public static function monthlyVerifiedRevenue(): array
    {
        return static::db()->fetchAll(
            'SELECT DATE_FORMAT(p.payment_date, \'%Y-%m\') AS month,
                    COUNT(*) AS payment_count,
                    COALESCE(SUM(p.amount), 0) AS total
             FROM payments p
             WHERE p.status = \'verified\'
             GROUP BY DATE_FORMAT(p.payment_date, \'%Y-%m\')
             ORDER BY month DESC'
        );
    }
}