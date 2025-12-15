<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vivienda extends Model
{
    protected $table = 'viviendas';
    
    protected $primaryKey = 'id_vivienda';

    protected $fillable = [
        'calle',
        'numero_casa',
        'id_contribuyente',
        'barrio',
        'codigo_postal',
        'lote',
        'manzana',
        'descripcion',
    ];

    public function contribuyente()
    {
        return $this->belongsTo(Contribuyente::class, 'id_contribuyente', 'id_contribuyente');
    }

    public function contratos()
    {
        return $this->hasMany(Contrato::class, 'id_vivienda', 'id_vivienda');
    }
}
