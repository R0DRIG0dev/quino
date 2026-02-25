<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Production extends Model
{
    protected $fillable = [
        'name',
        'capacity',
        'reserved',
        'audit'
    ];

    //relacion con las zonas
    public function zones(){
        return $this->hasMany(Zone::class);
    }

    //relacion con las funciones
    public function showtime(){
        return $this->hasMany(Showtime::class);
    }
}
