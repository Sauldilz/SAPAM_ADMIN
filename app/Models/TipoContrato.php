<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoContrato extends Model
{
    protected $table = 'tipo_contratos';
    protected $fillable = [
        'nombre',
        'sigla',  
        'descripcion',
        'costo_fijo',
        'tarifa_mensual',
        'fecha_programada',
        'fecha_atencion',
        'estado',
    ];
    protected $primaryKey = 'id_tipocon';

    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'id_tipocon', 'id_tipocon');
    }
}
