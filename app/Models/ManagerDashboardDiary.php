<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerDashboardDiary extends Model
{
    protected $table = 'b0969_diary';

    protected $fillable = ['entry_title', 'happened_at', 'owner_name', 'follow_up_on', 'cost_impact', 'public_flag'];

    protected $casts = ['happened_at' => 'datetime', 'follow_up_on' => 'date', 'cost_impact' => 'decimal:2', 'public_flag' => 'boolean'];
}
