<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Invoice extends Model
{
    protected static string $table = 'invoices';
    protected static array $fillable = [
        'booking_id', 'invoice_number', 'invoice_date', 'total_amount', 'tax_amount', 'status',
    ];

    public static function forBooking(int $bookingId): ?array
    {
        return static::firstWhere('booking_id', $bookingId);
    }

    public static function nextNumberForDate(string $date): string
    {
        $count = static::count('*', null);
        $seq = $count + 1;

        return 'INV-' . str_replace('-', '', $date) . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }
}