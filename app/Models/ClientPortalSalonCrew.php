<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalSalonCrew extends Model
{
    protected $table = 'b0699_crew';

    protected $fillable = ['role_title', 'phone_no', 'hired_on', 'active_crew', 'station_name', 'overtime_ok'];

    protected $casts = ['hired_on' => 'date', 'active_crew' => 'boolean', 'overtime_ok' => 'boolean'];
}
