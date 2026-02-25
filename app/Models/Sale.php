<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'person_id',
        'zone_id',
        'film_id',
        'seat_id',
    ];

    //relacion
    public function person(){
        return $this->belongTo(Person::class);
    }
}
