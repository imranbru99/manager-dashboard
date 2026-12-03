<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerDashboardCrew extends Model
{
    protected $table = 'b0969_crew';

    protected $fillable = ['crew_name', 'role_title', 'hours_week', 'station_name', 'overtime_ok', 'language_name'];

    protected $casts = ['overtime_ok' => 'boolean'];
}
