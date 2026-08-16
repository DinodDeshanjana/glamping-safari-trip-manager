<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class PaymentEvidence extends Model
{
    protected static string $table = 'payment_evidence';
    protected static array $fillable = ['payment_id', 'file_path', 'notes'];
}