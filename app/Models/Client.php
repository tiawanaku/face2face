<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'nombre',
        'apellidos',
        'ci',
        'celular',
        'direccion_negocio',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
