<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyWholesaleReviewSupply extends Model
{
    protected $table = 'b0799_supply';

    protected $fillable = ['sku_code', 'next_delivery', 'preferred', 'contract_until', 'warehouse_name', 'currency_code'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date'];
}
