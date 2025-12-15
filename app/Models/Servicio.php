<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    protected $table = 'servicios';
    protected $primaryKey = 'id_servicio';
    //


    protected $fillable = [
        'id_contrato',
        'id_tiposervicio',  
        'descripcion',
        'costo',
        'fecha_solicitud',
        'fecha_programada',
        'fecha_atencion',
        'estado',
    ];

    public function contrato()
    {
        return $this->belongsTo(Contrato::class, 'id_contrato', 'id_contrato');
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'id_tiposervicio', 'id_tiposervicio');
    }

    public function pago()
    {
        return $this->hasOne(Pago::class, 'id_servicio', 'id_servicio');
    }



}
