<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    protected $table = 'pagos';
    protected $primaryKey = 'id_pago';

    protected $fillable = [
        'id_servicio',
        'id_caja',
        'user_id',
        'metodo_pago',
        'concepto_pago',
        'fecha_pago',
        'monto_cobrado',
        'monto_recibido',
        'cambio',         
        'observaciones',
    ];


    public function cajas()
    {
        return $this->belongsTo(Caja::class, 'id_caja', 'id_caja');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tipoServicio()
    {
        return $this->belongsTo(TipoServicio::class, 'id_tiposervicio', 'id_tiposervicio');
    }
    public function servicios()
    {
        return $this->belongsTo(Servicio::class, 'id_servicio', 'id_servicio');
    }
    public function recibo()
    {
        return $this->hasOne(Recibo::class, 'id_pago', 'id_pago');
        // ajusta llaves si tu BD usa otros nombres
    }
    public function pagosDeuda()
    {
        return $this->hasMany(PagoDeuda::class, 'id_pago');
    }
}
