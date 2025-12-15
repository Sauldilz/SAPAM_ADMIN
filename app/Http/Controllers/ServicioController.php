<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Contrato;
use App\Models\Pago;
use App\Models\Recibo;
use App\Models\Servicio;
use App\Models\TipoServicio;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q'));

        $servicios = Servicio::query()
            ->where('estado', 'pendiente')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {

                    // Buscar por campos propios del contrato
                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $q)) {
                        $qFecha = Carbon::createFromFormat('d-m-Y', $q)->format('Y-m-d');
                        $sub->orWhereDate('fecha_solicitud', $qFecha);
                    } else {
                        $sub->orWhereDate('fecha_solicitud', $q);
                    }

                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('Contrato', function ($v) use ($q) {
                        $v->where('contrato', 'like', "%{$q}%");
                    });

                    // Buscar por nombre del contribuyente (vía vivienda)
                    $sub->orWhereHas('tipoServicio', function ($c) use ($q) {
                        $c->where('nombre', 'like', "%{$q}%");
                    });
                });
            })
            ->whereNotNull('id_tiposervicio')
            ->orderBy('id_servicio', 'asc')
            ->paginate(50)
            ->withQueryString();
        
        return view('admin.servicios.index', compact('servicios','q'));
    }
    public function realizado(Request $request)
    {
        $q = trim($request->get('q'));

        $servicios = Servicio::query()
            ->where('estado', 'realizado')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {

                    // Buscar por campos propios del contrato
                    if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $q)) {
                        $qFecha = Carbon::createFromFormat('d-m-Y', $q)->format('Y-m-d');
                        $sub->orWhereDate('fecha_atencion', $qFecha);
                    } else {
                        $sub->orWhereDate('fecha_atencion', $q);
                    }

                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('Contrato', function ($v) use ($q) {
                        $v->where('contrato', 'like', "%{$q}%");
                    });

                    // Buscar por nombre del contribuyente (vía vivienda)
                    $sub->orWhereHas('tipoServicio', function ($c) use ($q) {
                        $c->where('nombre', 'like', "%{$q}%");
                    });
                });
            })
            ->whereNotNull('id_tiposervicio')
            ->orderBy('id_servicio', 'desc')
            ->paginate(50)
            ->withQueryString();
        return view('admin.servicios.realizado', compact('servicios','q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $cajas = Caja::where('estado', 'activo')->get();
        $contratos = Contrato::where('estado_contrato', 'activo')->get();
        $tiposervicios = TipoServicio::where('estado', 'activo')->get();
        return view('admin.servicios.create', compact('contratos', 'tiposervicios', 'cajas'));
    }
    /**
     * Display the specified resource.
     */
    public function show($id_servicio)
    {
        $servicios = Servicio::find($id_servicio);
        $pagos = Pago::where('id_servicio', $servicios->id_servicio)->first();
        return view('admin.servicios.show', compact('servicios', 'pagos'));
    }
    public function showrealizados($id_servicio)
    {
        $servicios = Servicio::find($id_servicio);
        $pagos = Pago::where('id_servicio', $servicios->id_servicio)->first();
        return view('admin.servicios.showrealizados', compact('servicios', 'pagos'));
    }
    public function imprimir($id_servicio)
    {
        $servicios = Servicio::findOrFail($id_servicio);
        $pagos = Pago::where('id_servicio', $servicios->id_servicio)->firstOrFail();
        $recibos = Recibo::where('id_pago', $pagos->id_pago)->first(); // 👈 first()

        $logoSapamPath = public_path('images/sapam.png');
        $logoSapamBase64 = file_exists($logoSapamPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoSapamPath))
            : null;

        $logoBerriozabalPath = public_path('images/BErriozabal.png');
        $logoBerriozabalBase64 = file_exists($logoBerriozabalPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoBerriozabalPath))
            : null;

        $pdf = Pdf::loadView('admin.servicios.imprimir', [
            'servicios' => $servicios,
            'pagos' => $pagos,
            'recibos' => $recibos,
            'logoSapamBase64' => $logoSapamBase64,
            'logoBerriozabalBase64' => $logoBerriozabalBase64,
        ])->setPaper('letter'); // o 'A4'

        return $pdf->stream("servicio-{$id_servicio}.pdf");
    }
    public function obtenerContrato($id_contrato)
    {
        $contrato = Contrato::find($id_contrato);

        if (!$contrato) {
            return response()->json(['error' => 'Contrato no encontrado'], 404);
        }

        // Crear nombre vivienda
        $nombreVivienda = '';
        if ($contrato->vivienda) {
            $nombreVivienda =
                $contrato->vivienda->calle . ' #' .
                $contrato->vivienda->numero_casa .
                ', Barrio: ' . $contrato->vivienda->barrio;
        }

        return response()->json([
            'contratos' => $contrato,
            'nombre_vivienda' => $nombreVivienda
        ]);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_servicio)
    {
        $servicios = Servicio::find($id_servicio);

        return view('admin.servicios.edit', compact('servicios'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_servicio)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $request->validate([
            'fecha_atencion' => 'required',
            'descripcion' => 'required',
        ]);

        $servicios = Servicio::find($id_servicio);
        $servicios->estado = 'realizado';
        $servicios->descripcion = $upper($request->descripcion);
        $servicios->fecha_atencion = $request->fecha_atencion;
        $servicios->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.servicios.index')
            ->with('mensaje', value: 'El Servicio fue atendido con exito.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_servicio)
    {
        Contrato::destroy($id_servicio);
        return redirect()->route('admin.servicios.realizado')
            ->with('mensaje', 'Se eliminó de manera correcta el registro')
            ->with('icono', 'success');
    }
    private function generarFolio(): string
    {
        $ultimo = (Recibo::max('id_recibo') ?? 0) + 1;
        return 'R-' . now()->format('Y') . '-' . str_pad($ultimo, 5, '0', STR_PAD_LEFT);
    }
}
