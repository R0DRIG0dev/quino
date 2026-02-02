<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = [
        'identity_id',
        'document_number',
        'names',
        'surnames',
        'birthdate',
        'phone',
        'address',
        'disctrict_id'
    ];

    // relacion con identidad
    public function identity() {
        return $this->belongTo(Identity::class);
    }
}
