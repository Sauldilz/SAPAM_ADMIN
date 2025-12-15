<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\CorteCaja;
use Symfony\Component\HttpFoundation\Response;

class VerificarCorteAbierto
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // ✅ 1) Si es ADMIN, NO le notificas nada y lo dejas pasar
        if ($user->hasRole('ADMINISTRADOR')) {   // o 'admin' según lo tengas guardado
            return $next($request);
        }


        // ✅ 2) Validar que tenga caja asignada (solo no-admin)
        if (!$user->id_caja) {
            return redirect()->route('admin.index')
                ->with('mensaje', 'No tienes caja asignada.')
                ->with('icono', 'warning');
        }

        // ✅ 3) Exigir corte abierto SOLO a no-admin
        $corteAbierto = CorteCaja::where('id_caja', $user->id_caja)
            ->where('user_id', $user->id)   // users.id
            ->whereNull('fecha_cierre')
            ->exists();

        if (!$corteAbierto) {
            return redirect()->route('admin.cortecaja.create')
                ->with('mensaje', 'Debes aperturar caja para continuar.')
                ->with('icono', 'warning');
        }

        return $next($request);
    }
}
