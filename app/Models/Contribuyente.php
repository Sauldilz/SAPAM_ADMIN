<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contribuyente extends Model
{
    protected $primaryKey = 'id_contribuyente';
    protected $fillable = [
        'tipo',
        'nombre',
        'rfc',
        'curp',
        'direccion',
        'correo',
        'telefono',
        'observacion',
    ];
    public function viviendas()
    {
        return $this->hasMany(Vivienda::class, 'id_contribuyente', 'id_contribuyente');
    }

}
