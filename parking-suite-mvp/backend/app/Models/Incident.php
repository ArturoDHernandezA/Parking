<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    protected $fillable = [
        'company_id','branch_id','parking_session_id','type','description','status'
    ];
}
