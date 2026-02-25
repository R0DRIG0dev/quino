<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Charge extends Model
{
    protected $fillable = [
        'enrollment_id',
        'type',
        'installment_number',
        'amount',
        'expiration_date',
        'state'
    ];

    // la relacion muchos a muchos de cargos y ventas se rompe con:
    public function sales(){
        return $this->morphToMany(Sale::class,'salable')
                    ->withPivot('quantity','paid','subtotal')
                    ->withTimestamp();
    }
}
