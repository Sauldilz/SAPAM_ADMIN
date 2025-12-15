<?php

/* namespace App\Listeners;

use Illuminate\Auth\Events\Logout;
use App\Models\HistorialCajaUsuario;

class RegistrarSalidaCaja
{
    public function handle(Logout $event)
    {
        $user = $event->user;

        // Forma segura de obtener el ID del usuario
        $userId = $user->getAuthIdentifier(); // o $user->getKey()

        $historial = HistorialCajaUsuario::where('user_id', $userId)
            ->whereNull('fecha_salida')
            ->latest()
            ->first();

        if ($historial) {
            $historial->update([
                'fecha_salida' => now()
            ]);
        }
    }
}
 */