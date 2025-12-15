<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorteCaja extends Model
{
    protected $table = 'corte_cajas';
    protected $primaryKey = 'id_corte';

    protected $fillable = [
        'estado',
        'fecha_apertura',
        'fecha_cierre',
        'saldo_inicial',
        'ingreso_total',
        'egresos_total',
        'esperado_total',
        'contado_total',
        'diferencia',
        'observaciones',
        'id_caja',
        'user_id'
    ];
    public function cajas()
    {
        return $this->belongsTo(Caja::class, 'id_caja', 'id_caja');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
