<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoServicio extends Model
{
     protected $primaryKey = 'id_tiposervicio';
     protected $table = 'tipo_servicios';

    protected $fillable = [
        'nombre',
        'descripcion',
        'id_tipocon',
        'costo_fijo',
    ];

    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class, 'id_tipocon');
    }
    public function servicios()
    {
        return $this->hasMany(Servicio::class, 'id_tiposervicio', 'id_tiposervicio');
    }
   
}
