<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionNotificationCash extends Model
{
    protected $table = 'b0256_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'paid_amount', 'reference_code', 'receipt_sent', 'currency_code'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'receipt_sent' => 'boolean'];
}
