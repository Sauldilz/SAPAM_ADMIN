<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Egreso extends Model
{
    protected $table = 'egresos';
    protected $primaryKey = 'id_egreso';

    protected $fillable = [
        'motivo',
        'monto',
        'estado',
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
