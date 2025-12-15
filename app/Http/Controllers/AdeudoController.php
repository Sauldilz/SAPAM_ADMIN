<?php

namespace App\Http\Controllers;

use App\Models\Adeudo;
use App\Models\Caja;
use App\Models\Contrato;
use App\Models\Pago;
use App\Models\PagoDeuda;
use App\Models\Recibo;
use App\Models\TipoServicio;
use App\Models\Vivienda;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class AdeudoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cajas = Caja::where('estado', 'activo')->get();
        $contratos = Contrato::where('estado_contrato', 'activo')
            ->whereHas('tipoContrato', function ($q) {
                $q->where('tarifa_mensual', '>', 0);
            })
            ->get();
        return view('admin.adeudos.index', compact('contratos', 'cajas'));
    }
    public function obtenerContratoSolo($id_contrato)
    {
        // Trae contrato + vivienda + contribuyente de esa vivienda
        $contrato = Contrato::with('vivienda.contribuyente')->find($id_contrato);

        if (!$contrato) {
            return response()->json(['error' => 'Contrato no encontrado'], 404);
        }

        $vivienda = $contrato->vivienda; // ya viene con contribuyente

        $nombreVivienda = '';
        if ($vivienda) {
            $nombreVivienda =
                $vivienda->calle . ' #' .
                ($vivienda->numero_casa ?? 'S/N') .
                ', Barrio: ' . $vivienda->barrio;
        }

        return response()->json([
            'contratos' => $contrato,
            'nombre_vivienda' => $nombreVivienda,
            'vivienda' => $vivienda
        ]);
    }
    public function obtenerAdeudosSolo($id_contrato)
    {
        $adeudos = Adeudo::where('id_contrato', $id_contrato)
            ->whereIn('estado', ['PENDIENTE', 'PARCIAL']) // si quieres filtrar
            ->orderBy('mes_anio', 'asc')
            ->get()
            ->map(function ($a) {
                return [
                    'id_adeudo' => $a->id_adeudo,
                    'mes_anio' => ucfirst(Carbon::parse($a->mes_anio)->translatedFormat('F/Y')),
                    // Ej: "noviembre/2025"
                    'monto' => $a->monto,
                    'saldo' => $a->saldo,
                    'estado' => $a->estado,
                ];
            });

        return response()->json(['adeudos' => $adeudos]);
    }

    public function contrato($id_contrato)
    {
        $adeudos = Adeudo::where('id_contrato', $id_contrato)
            ->whereIn('estado', ['PENDIENTE', 'PARCIAL'])
            ->orderBy('mes_anio', 'asc')
            ->get();

        // ✅ Total de lo que se debe (usa saldo si manejas pagos parciales)
        $totalAdeudo = $adeudos->sum('saldo');
        // Si quieres sumar el monto original en vez del saldo:
        // $totalAdeudo = $adeudos->sum('monto');

        $cajas = Caja::all();
        $contratos = Contrato::with(['vivienda', 'tipoContrato'])
            ->findOrFail($id_contrato);

        $tiposervicios = TipoServicio::where('id_tipocon', $contratos->id_tipocon)->get();

        return view('admin.adeudos.pagar', compact(
            'contratos',
            'tiposervicios',
            'cajas',
            'adeudos',
            'totalAdeudo' // ✅ lo mandas a la vista
        ));
    }

    /**
     * Show the form for creating a new resource.
     */


    /**
     * Display the specified resource.
     */
    public function recibos(Request $request)
    {
        $user = Auth::user();
        $q = trim($request->get('q'));

        $query = Pago::with([
            'recibo',
            'pagosDeuda.adeudo.Contrato'  // 👈 importante para buscar y evitar N+1
        ])
            ->where('concepto_pago', 'DEUDA')
            ->orderBy('id_pago', 'desc');

        // ✅ Si NO es ADMINISTRADOR => solo sus recibos de hoy
        if (!$user->hasRole('ADMINISTRADOR')) {
            $query->where('user_id', $user->id)
                ->whereDate('fecha_pago', Carbon::today());
        }

        // ✅ BÚSQUEDA
        $query->when($q, function ($query) use ($q) {
            $query->where(function ($sub) use ($q) {

                // 1) Folio del recibo
                $sub->whereHas('recibo', function ($r) use ($q) {
                    $r->where('folio', 'like', "%{$q}%");
                });

                // 2) Contrato (por pagosDeuda -> adeudo -> Contrato)
                $sub->orWhereHas('pagosDeuda.adeudo.Contrato', function ($c) use ($q) {
                    $c->where('contrato', 'like', "%{$q}%")
                        ->orWhere('numero', 'like', "%{$q}%"); // por si también quieres buscar por número
                });

                // 3) Método de pago o tipo_pago
                $sub->orWhere('metodo_pago', 'like', "%{$q}%");

                // 5) Fecha (si el usuario escribe algo tipo 2025-12-01)
                if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $q)) {
                    $qFecha = Carbon::createFromFormat('d-m-Y', $q)->format('Y-m-d');
                    $sub->orWhereDate('fecha_pago', $qFecha);
                } else {
                    $sub->orWhereDate('fecha_pago', $q);
                }
            });
        });

        $pagos = $query->paginate(50)->withQueryString();

        if ($pagos->isEmpty()) {
            return redirect()->back()
                ->with(
                    'mensaje',
                    $q
                    ? "No se encontraron recibos con: {$q}"
                    : "No hay pagos de deuda registrados todavía."
                )
                ->with('icono', 'info');
        }

        $pagoAdeudos = PagoDeuda::all();
        $adeudo = Adeudo::whereIn('estado', ['PAGADO', 'PARCIAL'])->get();

        return view('admin.adeudos.recibo', compact(
            'pagos',
            'pagoAdeudos',
            'adeudo',
            'q'
        ));
    }

    public function imprimir($id_pago)
    {
        $pago = Pago::with([
            'recibo',
            'pagosDeuda.adeudo.contrato.vivienda.contribuyente',
            'pagosDeuda.adeudo.contrato.vivienda',
        ])->findOrFail($id_pago);

        $recibo = $pago->recibo;
        $pagoDeudas = $pago->pagosDeuda;
        $totalAplicado = PagoDeuda::where('id_pago', $id_pago)->sum('monto_aplicado');

        if ($pagoDeudas->isEmpty()) {
            return redirect()->back()
                ->with('mensaje', 'Este pago no tiene adeudos asociados.')
                ->with('icono', 'warning');
        }

        // ===================== NUEVO: rango de meses pagados =====================
        $mesesPagados = $pagoDeudas
            ->pluck('adeudo.mes_anio')
            ->filter() // quita nulls
            ->map(fn($m) => Carbon::parse($m))
            ->sort()
            ->values();

        $mesInicio = $mesesPagados->first();
        $mesFin = $mesesPagados->last();

        $rangoMesesPagados = $mesInicio && $mesFin
            ? $mesInicio->translatedFormat('F Y') . ' a ' . $mesFin->translatedFormat('F Y')
            : 'N/A';

        // ===================== NUEVO: saldo restante del contrato =====================
        $primerAdeudo = optional($pagoDeudas->first())->adeudo;
        $contrato = optional($primerAdeudo)->contrato;

        $saldoRestante = 0;

        if ($contrato) {
            // Asumiendo que Adeudo tiene contrato_id, saldo, estado
            $saldoRestante = Adeudo::where('id_contrato', $contrato->id_contrato ?? $contrato->id)
                ->where('estado', '!=', 'PAGADO')
                ->sum('saldo');
        }

        // logos ...
        $logoSapamPath = public_path('images/sapam.png');
        $logoSapamBase64 = file_exists($logoSapamPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoSapamPath))
            : null;

        $logoBerriozabalPath = public_path('images/BErriozabal.png');
        $logoBerriozabalBase64 = file_exists($logoBerriozabalPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoBerriozabalPath))
            : null;

        $pdf = Pdf::loadView('admin.adeudos.imprimir', [
            'pago' => $pago,
            'recibo' => $recibo,
            'pagoDeudas' => $pagoDeudas,
            'totalAplicado' => $totalAplicado,
            'rangoMesesPagados' => $rangoMesesPagados, // ✅ nuevo
            'saldoRestante' => $saldoRestante,         // ✅ nuevo
            'logoSapamBase64' => $logoSapamBase64,
            'logoBerriozabalBase64' => $logoBerriozabalBase64,
        ])->setPaper('legal', 'portrait');

        $contratoFolio = optional(optional($pagoDeudas->first())->adeudo->contrato)->contrato ?? 'sin-folio';
        $folioSeguro = Str::slug($contratoFolio, '-');

        return $pdf->stream("recibo-{$folioSeguro}.pdf");
    }
    public function destroy($id_pago)
    {
        DB::transaction(function () use ($id_pago) {

            $pago = Pago::with('pagosDeuda.adeudo')->findOrFail($id_pago);

            // 1) Guardamos los adeudos relacionados ANTES de borrar la intermedia
            $adeudosRelacionados = $pago->pagosDeuda
                ->map(fn($pd) => $pd->adeudo)
                ->filter()      // quita nulls
                ->unique('id_adeudo')
                ->values();

            // 2) Borramos la tabla intermedia de este pago
            $pago->pagosDeuda()->delete();

            // 3) Por cada adeudo relacionado:
            foreach ($adeudosRelacionados as $adeudo) {

                // Solo me interesa si estaba PAGADO
                if ($adeudo->estado === 'PAGADO') {

                    // Ver si aún tiene otros pagos relacionados
                    $tieneOtrosPagos = PagoDeuda::where('id_adeudo', $adeudo->id_adeudo)
                        ->exists();

                    // Si ya no tiene otros pagos, ahora sí lo borro
                    if (!$tieneOtrosPagos) {
                        $adeudo->delete();
                    } else {
                        // Si aún tiene otros pagos, NO lo borro.
                        // (opcional) podrías recalcular estado aquí si quieres.
                    }
                } else {
                    // Si no estaba PAGADO, no lo borro.
                    // (opcional) aquí puedes revertir a pendiente/sumar saldo si manejas saldo.
                }
            }

            // 4) Finalmente borro el pago
            $pago->delete();
        });

        return redirect()->route('admin.adeudos.index')
            ->with('mensaje', 'Se eliminó el pago. Se borraron solo adeudos PAGADOS sin otros pagos.')
            ->with('icono', 'success');
    }

}
