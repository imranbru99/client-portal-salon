<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalSalonSupply extends Model
{
    protected $table = 'b0699_supply';

    protected $fillable = ['item_name', 'last_cost', 'next_delivery', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
