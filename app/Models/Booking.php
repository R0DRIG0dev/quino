<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'person_id',
        'zone_id',
        'film_id',
        'seat_id',
    ];
}
