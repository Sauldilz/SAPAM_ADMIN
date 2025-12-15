<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Contrato;
use App\Models\Pago;
use App\Models\Recibo;
use App\Models\Servicio;
use App\Models\TipoServicio;
use App\Services\PagoDeudaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PagoController extends Controller
{
    public function contrato($id_contrato)
    {

        $cajas = Caja::all();
        $contratos = Contrato::with(['vivienda'])->findOrFail($id_contrato);
        $tiposervicios = TipoServicio::where('id_tipocon', $contratos->id_tipocon)->get();
        return view('admin.contratos.pagar', compact('contratos', 'tiposervicios', 'cajas'));
    }
    public function pagarcontrato(Request $request)
    {
        $idContrato = $request->id_contrato;
        DB::transaction(function () use ($request, &$pago) {
            // 1️⃣ Buscar o crear contribuyente
            $upper = fn($v) => $v ? mb_strtoupper($v) : null;
            $user = Auth::user();
            $idCajaUsuario = $user->id_caja;   // 👈 caja del usuario logueado
            $id_usuario = $user->id;

            if (!$idCajaUsuario) {
                abort(403, 'Este usuario no tiene caja asignada.');
            }
            $servicio = Servicio::create([
                'id_contrato' => $request->id_contrato,
                'descripcion' => $upper($request->descripcion),
                'costo' => $request->costo,
                'fecha_solicitud' => now(),
                'fecha_programada' => now(),
                'fecha_atencion' => now(),
                'estado' => 'realizado',

            ]);

            // 3️⃣ Crear pago y guardarlo en la variable externa
            $pago = Pago::create([
                'id_servicio' => $servicio->id_servicio,
                'id_caja' => $idCajaUsuario,
                'user_id' => $id_usuario,
                'metodo_pago' => $upper($request->metodo_pago),
                'concepto_pago' => $request->concepto_pago,
                'fecha_pago' => now(),
                'monto_cobrado' => $request->monto_cobrado,
                'monto_recibido' => $request->monto_recibido,
                'cambio' => $request->cambio,
                'observaciones' => $upper($request->observaciones),
            ]);
            // si vas a usar $servicio->contrato, carga la relación
            $servicio->load('contrato');

            $recibo = Recibo::create([
                'folio' => $this->generarFolio(),
                'fecha_emision' => now()->toDateString(),
                'detalle' => "PAGO DEL CONTRATO REALIZADO: {$servicio->contrato->contrato} ({$pago->metodo_pago})",
                'id_pago' => $pago->id_pago,
            ]);

            // 👇 devolvemos recibo por si lo quieres usar fuera
            return $recibo;
        });

        // ✅ Redirigir al formulario de pago con el ID del contrato
        return redirect()->route('admin.contratos.index')
            ->with('pdf_recibo_contrato', $idContrato)  // ✅ aquí va el id directo
            ->with('mensaje', 'Contrato Pagado.')
            ->with('icono', 'success');
    }

    public function pagarservicio(Request $request)
    {
        $servicio = null;   // 👈 existe fuera
        $pago = null;

        DB::transaction(function () use ($request, &$pago, &$servicio) {
            $upper = fn($v) => $v ? mb_strtoupper($v) : null;

            $user = Auth::user();
            $idCajaUsuario = $user->id_caja;
            $id_usuario = $user->id;

            if (!$idCajaUsuario) {
                abort(403, 'Este usuario no tiene caja asignada.');
            }

            $servicio = Servicio::create([
                'id_contrato' => $request->id_contrato,
                'id_tiposervicio' => $request->id_tiposervicio,
                'costo' => $request->costo,
                'fecha_solicitud' => now(),
                'fecha_programada' => $request->fecha_programada,
                'estado' => 'pendiente',
            ]);

            $pago = Pago::create([
                'id_servicio' => $servicio->id_servicio,
                'id_caja' => $idCajaUsuario,
                'user_id' => $id_usuario,
                'metodo_pago' => $upper($request->metodo_pago),
                'concepto_pago' => $request->concepto_pago,
                'fecha_pago' => now(),
                'monto_cobrado' => $request->monto_cobrado,
                'monto_recibido' => $request->monto_recibido,
                'cambio' => $request->cambio,
                'observaciones' => $upper($request->observaciones),
            ]);

            // ojo: si tipoServicio es relación, mejor cargarla
            $servicio->load('tipoServicio');

            $recibo = Recibo::create([
                'folio' => $this->generarFolio(),
                'fecha_emision' => now()->toDateString(),
                'detalle' => "PAGO DEL SERVICIO REALIZZADO: {$servicio->tipoServicio->nombre} ({$pago->concepto_pago})",
                'id_pago' => $pago->id_pago,
            ]);
        });

        return redirect()->route('admin.servicios.index')
            ->with('pdf_recibo_servicio', $servicio->id_servicio)
            ->with('mensaje', 'Se programó un nuevo servicio')
            ->with('icono', 'success');
    }
    public function pagardeuda(Request $request, PagoDeudaService $service)
    {
        $request->validate([
            'id_contrato' => 'required|integer',
            'monto_cobrado' => 'required|numeric|min:0.01',
            'monto_recibido' => 'required|numeric|min:0.01',
            'metodo_pago' => 'required|string',
            'observaciones' => 'nullable|string',
            'contrato' => 'required|string',

            'modo_pago' => 'required|in:todo,abono,meses',
            'abono_deseado' => 'nullable|numeric|min:0.01',
            'adeudos_seleccionados' => 'nullable|array',
            'adeudos_seleccionados.*' => 'integer|exists:adeudos,id_adeudo',
        ]);

        [$pago, $recibo] = $service->pagarAdeudos(
            $request->id_contrato,
            $request->monto_recibido,
            $request->only(
                'metodo_pago',
                'contrato',
                'observaciones',
                'modo_pago',
                'abono_deseado',
                'adeudos_seleccionados'
            )
        );

        return redirect()->route('admin.adeudos.recibo')
            ->with('pdf_recibo_pago', $pago->id_pago)
            ->with('mensaje', 'Pago de deuda registrado correctamente')
            ->with('icono', 'success');
    }

    private function generarFolio(): string
    {
        $ultimo = (Recibo::max('id_recibo') ?? 0) + 1;
        return 'R-' . now()->format('Y') . '-' . str_pad($ultimo, 5, '0', STR_PAD_LEFT);
    }
}
