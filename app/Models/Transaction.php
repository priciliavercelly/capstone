<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $table = 'transactions';

    protected $fillable = [
        'original_amount',
        'transaction_date',
        'transaction_time',
        'payer_name',
        'payment_type',
        'makanan',
        'minuman',
        'delivery',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'original_amount' => 'decimal:2',
        'makanan' => 'string',
        'minuman' => 'string',
        'delivery' => 'string',
    ];
}
