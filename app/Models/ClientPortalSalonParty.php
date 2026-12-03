<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientPortalSalonParty extends Model
{
    protected $table = 'b0699_party';

    protected $fillable = ['account_name', 'contact_name', 'opened_on', 'due_on', 'approved_flag', 'renewal_on'];

    protected $casts = ['opened_on' => 'date', 'due_on' => 'date', 'approved_flag' => 'boolean', 'renewal_on' => 'date'];
}
