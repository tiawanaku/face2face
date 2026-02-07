<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapitalMovement extends Model
{
    protected $fillable = [
        'tipo', // ingreso | egreso
        'monto',
        'descripcion',
    ];
}
