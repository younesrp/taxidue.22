<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxiUnoReservation extends Model
{
    protected $table = 'taxi_uno_reservations';
    
    protected $fillable = [
        'name',
        'phone',
        'pickup',
        'destination',
        'datetime',
        'message',
        'status',
        'started_at',
        'picked_up_at',
        'completed_at'
    ];

    protected $casts = [
        'datetime' => 'datetime',
        'started_at' => 'datetime',
        'picked_up_at' => 'datetime',
        'completed_at' => 'datetime',
    ];
}
