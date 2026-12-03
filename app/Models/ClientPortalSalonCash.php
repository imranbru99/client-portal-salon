<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalSalonCash extends Model
{
    protected $table = 'b0699_cash';

    protected $fillable = ['payer_name', 'due_on', 'method_name', 'reference_code', 'late_fee', 'approved_flag'];

    protected $casts = ['due_on' => 'date', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
