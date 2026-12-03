<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionNotificationDiary extends Model
{
    protected $table = 'b0256_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'cost_impact', 'public_flag', 'next_step', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'public_flag' => 'boolean', 'happened_on' => 'date'];
}
