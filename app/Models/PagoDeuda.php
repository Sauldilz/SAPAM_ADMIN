<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoDeuda extends Model
{
    protected $table = 'pago_deudas';
    protected $primaryKey = 'id_pagodeuda';

    protected $fillable = [
        'id_pago','id_adeudo','monto_aplicado','fecha'
    ];

    protected $casts = [
        'fecha' => 'datetime',
    ];

    public function pago() {
        return $this->belongsTo(Pago::class, 'id_pago');
    }

    public function adeudo() {
        return $this->belongsTo(Adeudo::class, 'id_adeudo');
    }
    public function recibo()
{
    return $this->hasOne(Recibo::class, 'id_pago', 'id_pago');
}
}
