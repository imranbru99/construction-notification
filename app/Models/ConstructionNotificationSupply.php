<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionNotificationSupply extends Model
{
    protected $table = 'b0256_supply';

    protected $fillable = ['item_name', 'next_delivery', 'min_order', 'quality_ok', 'tax_number', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
