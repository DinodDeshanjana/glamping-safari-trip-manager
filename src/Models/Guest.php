<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Guest extends Model
{
    protected static string $table = 'guests';
    protected static array $fillable = [
        'full_name', 'document_type', 'document_number', 'nationality', 'date_of_birth', 'dietary_notes',
    ];
}