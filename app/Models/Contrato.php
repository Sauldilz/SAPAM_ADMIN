<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    protected $table = 'contratos';
    protected $primaryKey = 'id_contrato';
    //


    protected $fillable = [
        'id_vivienda',
        'id_tipocon',
        'numero',
        'contrato',
        'fecha_inicio',
        'ultimo_pago',
        'comentarios',
        'estado_contrato',
    ];


    public function vivienda()
    {
        return $this->belongsTo(Vivienda::class, 'id_vivienda', 'id_vivienda');
    }

    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class, 'id_tipocon', 'id_tipocon');
    }
    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'id_contrato', 'id_contrato');
    }
}
