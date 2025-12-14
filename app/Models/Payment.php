<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';

    protected $fillable = [
        'reference',
        'amount',
        'currency',
        'status',
        'tx_id',
        'response_raw',
        'user_id',
        'meta'
    ];

    protected $casts = [
        'meta' => 'array',
    ];
}
