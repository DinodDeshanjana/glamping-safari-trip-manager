<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class EmailLog extends Model
{
    protected static string $table = 'email_logs';
    protected static array $fillable = [
        'booking_id',
        'recipient_email',
        'email_type',
        'subject',
        'status',
        'error_message',
        'sent_at',
    ];

    /**
     * Check whether an email of given type has already been successfully sent for this booking.
     * The log row must not predate the booking itself - this guards against
     * recycled booking IDs after demo-data resets truncating the bookings table.
     */
    public static function hasSent(int $bookingId, string $emailType): bool
    {
        $row = static::db()->fetch(
            'SELECT COUNT(*) AS c
             FROM email_logs el
             JOIN bookings b ON b.id = el.booking_id
             WHERE el.booking_id = ?
               AND el.email_type = ?
               AND el.status = "sent"
               AND el.created_at >= b.created_at',
            [$bookingId, $emailType]
        );

        return ((int) ($row['c'] ?? 0)) > 0;
    }

    /**
     * Record an email delivery attempt (sent or failed).
     */
    public static function record(
        ?int $bookingId,
        string $recipientEmail,
        string $emailType,
        string $subject,
        string $status = 'sent',
        ?string $errorMessage = null
    ): int {
        return static::create([
            'booking_id' => $bookingId,
            'recipient_email' => $recipientEmail,
            'email_type' => $emailType,
            'subject' => $subject,
            'status' => $status === 'sent' ? 'sent' : 'failed',
            'error_message' => $errorMessage,
            'sent_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Get all email logs for a booking.
     */
    public static function allForBooking(int $bookingId): array
    {
        return static::db()->fetchAll(
            'SELECT * FROM email_logs WHERE booking_id = ? ORDER BY id DESC',
            [$bookingId]
        );
    }
}
