<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalSalonRecord extends Model
{
    protected $table = 'b0699_record';

    protected $fillable = ['service_name', 'stylist_name', 'retail_added', 'owner_name', 'tax_amount', 'source_name'];

    protected $casts = ['retail_added' => 'boolean', 'tax_amount' => 'decimal:2'];
}
