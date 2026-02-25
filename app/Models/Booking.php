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

    // la relacion muchos a muchos de reservas y ventas se rompe con:
    public function sales(){
        return $this->morphToMany(Sale::class,'salable')
                    ->withPivot('quantity','paid','subtotal')
                    ->withTimestamp();
    }
}
