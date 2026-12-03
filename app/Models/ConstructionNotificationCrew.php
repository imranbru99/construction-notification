<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConstructionNotificationCrew extends Model
{
    protected $table = 'b0256_crew';

    protected $fillable = ['role_title', 'hired_on', 'skill_name', 'overtime_ok', 'badge_code', 'crew_note'];

    protected $casts = ['hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
