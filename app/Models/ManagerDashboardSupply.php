<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerDashboardSupply extends Model
{
    protected $table = 'b0969_supply';

    protected $fillable = ['supplier_name', 'item_name', 'contact_name', 'warehouse_name', 'tax_number', 'currency_code'];

    protected $casts = [];
}
