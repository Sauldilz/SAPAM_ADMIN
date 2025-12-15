<?php

namespace App\Http\Controllers;

use App\Models\CorteCaja;
use App\Models\Egreso;
use App\Models\Pago;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CorteCajaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q'));

        $cortes = CorteCaja::query()
            ->where('estado', 'CANCELADO')
            ->orWhere('estado',  'CERRADO')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {

                    // Buscar por campos propios del contrato
                    $sub->where('fecha_cierre', 'like', "%{$q}%")
                        ->orWhere('observaciones', 'like', "%{$q}%");

                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('cajas', function ($v) use ($q) {
                        $v->where('nombre_caja', 'like', "%{$q}%")
                        ->orWhere('ubicacion', 'like', "%{$q}%");
                    });

                    // Buscar por nombre del contribuyente (vía vivienda)
                    $sub->orWhereHas('usuario', function ($c) use ($q) {
                        $c->where('name', 'like', "%{$q}%")
                        ->orWhere('username', 'like', "%{$q}%");
                    });
                });
            })
            ->orderBy('fecha_cierre', 'desc')
            ->paginate(25)
            ->withQueryString();

        return view('admin.cortecaja.index', compact('cortes','q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuario = auth()->user();
        $id_caja = $usuario->id_caja;

        $corteAbierto = CorteCaja::where('id_caja', $id_caja)
            ->whereNull('fecha_cierre')
            ->first(); // null si no hay abierto

        return view('admin.cortecaja.create', compact('corteAbierto'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $idCajaUsuario = $user->id_caja;   // 👈 caja del usuario logueado
        $id_usuario = $user->id;

        $request->validate([
            'saldo_inicial' => 'required|numeric',
        ]);

        // Validar que NO haya otro corte abierto en esa caja
        $existeAbierto = CorteCaja::where('id_caja', $idCajaUsuario)
            ->whereNull('fecha_cierre')
            ->exists();

        if ($existeAbierto) {
            return redirect()->route('admin.index')
                ->with('mensaje', 'Ya existe un corte abierto para esta caja')
                ->with('icono', 'danger');
        }

        $corte = CorteCaja::create([
            'fecha_apertura' => now(),
            'saldo_inicial' => $request->saldo_inicial,
            'ingresos_total' => 0,
            'egresos_total' => 0,
            'esperado_total' => $request->saldo_inicial,
            'contado_total' => 0,
            'diferencia' => 0,
            'observaciones' => null,
            'id_caja' => $idCajaUsuario,
            'user_id' => $id_usuario,
        ]);

        return redirect()->route('admin.index')
            ->with('mensaje', 'Se Aperturo la caja de cobro correctamente')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_corte)
    {
        $corte = CorteCaja::find($id_corte);
        return view('admin.cortecaja.show', compact('corte'));
    }
    public function cancelar(Request $request)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $request->validate([
            'motivo_cancelacion' => 'required|string|max:255'
        ]);

        $usuario = auth()->user();
        $id_caja = $usuario->id_caja;

        $corte = CorteCaja::where('id_caja', $id_caja)
            ->whereNull('fecha_cierre')
            ->firstOrFail();

        $hasta = now();

        $tienePagos = Pago::where('id_caja', $id_caja)
            ->whereBetween('fecha_pago', [$corte->fecha_apertura, $hasta])
            ->exists();

        $tieneEgresos = Egreso::where('id_caja', $id_caja)
            ->whereBetween('created_at', [$corte->fecha_apertura, $hasta])
            ->exists();

        if ($tienePagos || $tieneEgresos) {
            return back()
            ->with('mensaje', 'No se puede realizar canceclacion, haga corte de caja')
            ->with('icono', 'error');
        }

        $corte->update([
            'estado' => 'CANCELADO',
            'fecha_cierre' => $hasta,
            'ingresos_total' => 0,
            'egresos_total' => 0,
            'esperado_total' => $corte->saldo_inicial,
            'contado_total' => $corte->saldo_inicial,
            'diferencia' => 0,
            'observaciones' => $upper($request->motivo_cancelacion), // 👈 motivo guardado
        ]);

        return redirect()->route('admin.index')
            ->with('mensaje', 'Corte cancelado correctamente')
            ->with('icono', 'success');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $hasta = now();
        $usuario = auth()->user();
        $id_caja = $usuario->id_caja;

        // ✅ buscar corte abierto
        $corte = CorteCaja::where('id_caja', $id_caja)
            ->whereNull('fecha_cierre')
            ->first();

        // ✅ si no hay corte abierto, regresar al index
        if (!$corte) {
            return redirect()->route('admin.index')
                ->with('mensaje', 'No hay un corte abierto para cerrar.')
                ->with('icono', 'warning');
        }


        $ingresos = Pago::where('id_caja', $corte->id_caja)
            ->whereBetween('fecha_pago', [$corte->fecha_apertura, $hasta])
            ->sum('monto_cobrado');


        $egresos = Egreso::where('id_caja', $corte->id_caja)
            ->whereBetween('created_at', [$corte->fecha_apertura, $hasta])
            ->sum('monto');

        $esperado = $corte->saldo_inicial + $ingresos - $egresos;

        return view('admin.cortecaja.cerrar', compact('corte', 'ingresos', 'egresos', 'esperado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id_corte)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'contado_total' => 'required|numeric',
            'ingresos_total' => 'required|numeric',
            'egresos_total' => 'required|numeric',
            'esperado_total' => 'required|numeric',
            'diferencia' => 'required|numeric',
            'observaciones' => 'nullable|string',
        ]);
        $corte_caja=CorteCaja::find($id_corte);
        $corte_caja->estado = 'CERRADO';
        $corte_caja->fecha_cierre = now();
        $corte_caja->contado_total = $request->contado_total;
        $corte_caja->ingresos_total = $request->ingresos_total;
        $corte_caja->egresos_total = $request->egresos_total;
        $corte_caja->esperado_total = $request->esperado_total;
        $corte_caja->diferencia = $request->diferencia;
        $corte_caja->observaciones = $upper($request->observaciones);
        $corte_caja->save();        

        return redirect()
            ->route('admin.index')
            ->with('pdf_corte_id', $corte_caja->id_corte)   // 👈 mandas el id al index
            ->with('mensaje', 'Se hizo el corte de caja correctamente')
            ->with('icono', 'success');
    }
    public function imprimir($id_corte)
    {
        $corte = CorteCaja::findOrFail($id_corte);

        // Query base: pagos pertenecientes a la caja y dentro del rango del corte
        $basePagos = Pago::query()
            ->where('id_caja', $corte->id_caja)
            ->whereBetween('fecha_pago', [$corte->fecha_apertura, $corte->fecha_cierre]);

        // Resumen por método de pago (cantidad y total)
        $pagosPorMetodo = (clone $basePagos)
            ->select(
                'metodo_pago',
                DB::raw('COUNT(*) as cantidad'),
                DB::raw('SUM(monto_cobrado) as total')
            )
            ->groupBy('metodo_pago')
            ->orderBy('metodo_pago')
            ->get();

        // Resumen por concepto (cantidad y total)
        $pagosPorConcepto = (clone $basePagos)
            ->select(
                'concepto_pago',
                DB::raw('COUNT(*) as cantidad'),
                DB::raw('SUM(monto_cobrado) as total')
            )
            ->groupBy('concepto_pago')
            ->orderBy('concepto_pago')
            ->get();

        // (Opcional) detalle de pagos del corte si quieres listarlos en el PDF:
        $pagosDetalle = (clone $basePagos)
            ->orderBy('fecha_pago')
            ->get();

        // logos ...
        $logoSapamPath = public_path('images/sapam.png');
        $logoSapamBase64 = file_exists($logoSapamPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoSapamPath))
            : null;

        $logoBerriozabalPath = public_path('images/BErriozabal.png');
        $logoBerriozabalBase64 = file_exists($logoBerriozabalPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoBerriozabalPath))
            : null;

        $pdf = Pdf::loadView('admin.cortecaja.imprimir', [
            'corte' => $corte,
            'pagosPorMetodo' => $pagosPorMetodo,
            'pagosPorConcepto' => $pagosPorConcepto,
            'pagosDetalle' => $pagosDetalle, // si lo usas en la vista
            'logoSapamBase64' => $logoSapamBase64,
            'logoBerriozabalBase64' => $logoBerriozabalBase64,
        ])->setPaper('legal', 'portrait');

        return $pdf->stream("Corte -{$corte->id_caja} -{$corte->fecha_cierre}.pdf");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_corte)
    {
        CorteCaja::destroy($id_corte);
        return redirect()->route('admin.cortecaja.index')
            ->with('mensaje', 'Se eliminó de manera correcta el corte de caja')
            ->with('icono', 'success');
    }
}
