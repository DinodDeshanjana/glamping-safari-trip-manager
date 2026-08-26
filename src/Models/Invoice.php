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
        $db = static::db();
        $ownsTransaction = !$db->pdo()->inTransaction();
        if ($ownsTransaction) {
            $db->beginTransaction();
        }

        try {
            $row = $db->fetch(
                'SELECT last_number FROM invoice_sequences WHERE sequence_date = ? FOR UPDATE',
                [$date]
            );

            if ($row) {
                $seq = (int) $row['last_number'] + 1;
                $db->execute(
                    'UPDATE invoice_sequences SET last_number = ? WHERE sequence_date = ?',
                    [$seq, $date]
                );
            } else {
                $existingMax = $db->fetch(
                    "SELECT MAX(CAST(SUBSTRING_INDEX(invoice_number, '-', -1) AS UNSIGNED)) AS max_seq 
                     FROM invoices 
                     WHERE invoice_date = ?",
                    [$date]
                );
                $maxNum = (int) ($existingMax['max_seq'] ?? 0);
                $seq = $maxNum + 1;
                $db->execute(
                    'INSERT INTO invoice_sequences (sequence_date, last_number) VALUES (?, ?)',
                    [$date, $seq]
                );
            }

            if ($ownsTransaction) {
                $db->commit();
            }

            return 'INV-' . str_replace('-', '', $date) . '-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
        } catch (\Throwable $e) {
            if ($ownsTransaction && $db->pdo()->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}