<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Caja extends Model
{
    protected $primaryKey = 'id_caja';

    public function usuarios()
    {
        return $this->hasMany(User::class, 'id_caja', 'id_caja');
    }
    public function pagos()
    {
        return $this->hasMany(Pago::class, 'id_caja', 'id_caja');
    }
}
