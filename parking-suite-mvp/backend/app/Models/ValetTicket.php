<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ValetTicket extends Model
{
    protected $fillable = [
        'company_id','branch_id','ticket_code','plate','received_by','received_at',
        'delivered_by','delivered_at','status'
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];
}
