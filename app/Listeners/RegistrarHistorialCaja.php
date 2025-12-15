<?php

/* namespace App\Listeners;

use App\Models\Caja;
use Illuminate\Auth\Events\Login;
use App\Models\HistorialCajaUsuario;
use Illuminate\Support\Facades\Request;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class RegistrarHistorialCaja
{
    /**
     * Create the event listener.
     
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     
    public function handle(Login $event)
    {
        $user = $event->user;
        if (!$user)
            return;

        $nombreCaja = optional($user->caja)->nombre_caja  // ✅ usa tu columna real
            ?? 'Sin caja asignada';

        HistorialCajaUsuario::create([
            'user_id' => $user->getAuthIdentifier(),
            'nombre_caja' => $nombreCaja,
            'fecha_entrada' => now(),
        ]);
    }
} */
