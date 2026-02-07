<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'loan_id',
        'monto',
        'fecha_pago',
        'estado',
        'recibo_pdf', // 🔥 OBLIGATORIO
    ];

    /* =====================
     * RELACIONES
     * ===================== */
    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
