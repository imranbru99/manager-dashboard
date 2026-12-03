<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ManagerDashboardCash extends Model
{
    protected $table = 'b0969_cash';

    protected $fillable = ['money_title', 'payer_name', 'tax_amount', 'paid_amount', 'currency_code', 'approved_flag'];

    protected $casts = ['tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2', 'approved_flag' => 'boolean'];
}
