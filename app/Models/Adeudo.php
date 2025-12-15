<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adeudo extends Model
{
    protected $primaryKey = 'id_adeudo';

    protected $fillable = [
        'id_contrato','mes_anio','monto','saldo','estado'
    ];

    protected $casts = [
        'mes_anio' => 'date',
        'monto' => 'decimal:2',
        'saldo' => 'decimal:2',
    ];

    public function contrato() {
        return $this->belongsTo(Contrato::class, 'id_contrato');
    }

    public function pagosDeuda() {
        return $this->hasMany(PagoDeuda::class, 'id_adeudo');
    }
}
