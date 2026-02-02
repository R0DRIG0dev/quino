<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = [
        'code',
        'row',
        'column',
        'is_available',
    ];

    // un asiento es reservado muchas veces para diferentes funciones
    public function booking(){
        return $this->hasMany(Booking::class);
    }
}