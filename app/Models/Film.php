<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    protected $fillable = [
        'name',
        'duration',
        'capacity',
        'regular_price',
        'is_free',
        'audit'
    ];
}
