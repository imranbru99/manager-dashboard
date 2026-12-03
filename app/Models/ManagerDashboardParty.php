<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerDashboardParty extends Model
{
    protected $table = 'b0969_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'channel_name', 'tax_amount', 'source_name'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
