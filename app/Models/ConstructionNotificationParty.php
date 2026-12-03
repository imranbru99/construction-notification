<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionNotificationParty extends Model
{
    protected $table = 'b0256_party';

    protected $fillable = ['account_name', 'contact_name', 'open_balance', 'since_on', 'location_name', 'handler_name'];

    protected $casts = ['open_balance' => 'decimal:2', 'since_on' => 'date'];
}
