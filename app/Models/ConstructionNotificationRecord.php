<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionNotificationRecord extends Model
{
    protected $table = 'b0256_record';

    protected $fillable = ['job_code', 'site_name', 'cost_to_date', 'report_on', 'safe_to_work', 'window_start'];

    protected $casts = ['cost_to_date' => 'decimal:2', 'report_on' => 'date', 'safe_to_work' => 'boolean', 'window_start' => 'datetime'];
}
