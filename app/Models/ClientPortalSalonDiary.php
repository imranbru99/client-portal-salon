<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalSalonDiary extends Model
{
    protected $table = 'b0699_diary';

    protected $fillable = ['location_name', 'witness_name', 'attachment_ref', 'cost_impact', 'next_step', 'happened_on'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date'];
}
