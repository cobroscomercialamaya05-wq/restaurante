<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'producto',
        'precio',
        'nombre',
        'dui',
        'telefono',
        'total',
        'status',
    ];
}