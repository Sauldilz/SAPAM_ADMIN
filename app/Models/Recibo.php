<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recibo extends Model
{
    protected $table = 'recibos';
    protected $primaryKey = 'id_recibo';

    protected $fillable = [
        'id_pago',
        'folio',
        'fecha_emision',
        'detalle',
    ];

    protected $casts = [
        'fecha_emision' => 'date',
    ];

    public function pago()
    {
        return $this->belongsTo(Pago::class, 'id_pago', 'id_pago');
    }
    // Pago.php
public function pagosDeuda()
{
    return $this->hasMany(PagoDeuda::class, 'id_pago', 'id_pago');
}
}
