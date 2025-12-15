<?php

namespace App\Http\Controllers;

use App\Models\Adeudo;
use App\Models\Contrato;
use App\Models\Contribuyente;
use App\Models\TipoContrato;
use App\Models\Vivienda;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ContratoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q'));

        $contratos = Contrato::query()
            ->where('estado_contrato', 'activo')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {

                    // Buscar por campos propios del contrato
                    $sub->where('contrato', 'like', "%{$q}%")
                        ->orWhere('numero', 'like', "%{$q}%");

                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('vivienda', function ($v) use ($q) {
                        $v->where('calle', 'like', "%{$q}%");
                    });

                    // Buscar por nombre del contribuyente (vía vivienda)
                    $sub->orWhereHas('vivienda.contribuyente', function ($c) use ($q) {
                        $c->where('nombre', 'like', "%{$q}%");
                    });
                });
            })
            ->orderBy('id_contrato', 'desc')
            ->paginate(50)
            ->withQueryString();

        return view('admin.contratos.index', compact('contratos', 'q'));
    }
    public function baja(Request $request)
    {
        $q = trim($request->get('q'));

        $contratos = Contrato::query()
            ->where('estado_contrato', 'baja')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {

                    // Buscar por campos propios del contrato
                    $sub->where('contrato', 'like', "%{$q}%")
                        ->orWhere('numero', 'like', "%{$q}%");

                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('vivienda', function ($v) use ($q) {
                        $v->where('calle', 'like', "%{$q}%");
                    });

                    // Buscar por nombre del contribuyente (vía vivienda)
                    $sub->orWhereHas('vivienda.contribuyente', function ($c) use ($q) {
                        $c->where('nombre', 'like', "%{$q}%");
                    });
                });
            })
            ->orderBy('id_contrato', 'asc')
            ->paginate(50)
            ->withQueryString();
        return view('admin.contratos.baja', compact('contratos', 'q'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipocontrato = TipoContrato::where('estado', 'activo')->get();
        $contribuyentes = Contribuyente::where('estado', 'activo')->get();
        $viviendas = Vivienda::all();
        return view('admin.contratos.create', compact('contribuyentes', 'viviendas', 'tipocontrato'));
    }
    // app/Http/Controllers/ContratoController.php
    public function obtenerUltimoNumero($id_tipocon)
    {
        // Busca el contrato con el mayor número para ese tipo de contrato
        $ultimoContrato = Contrato::where('id_tipocon', $id_tipocon)
            ->orderBy('id_contrato', 'desc')
            ->first();

        $ultimoNumero = $ultimoContrato ? $ultimoContrato->numero : 0;

        return response()->json(['numero' => $ultimoNumero + 1]);
    }

    public function searchVivienda(Request $request)
    {
        $calle = $request->input('calle');
        $numero = $request->input('numero_casa');

        $vivienda = Vivienda::where('calle', 'like', "%$calle%")
            ->where('numero_casa', $numero)
            ->first();

        if ($vivienda) {
            return response()->json([
                'existe' => true,
                'vivienda' => $vivienda,
                'id_contribuyente' => $vivienda->id_contribuyente,
                'mensaje' => 'La vivienda ya existe en el sistema.',
                'icono' => 'info'
            ]);
        }

        return response()->json(['existe' => false]);
    }
    public function searchcontrato(Request $request)
    {
        $q = $request->get('q', '');
        $page = (int) $request->get('page', 1);
        $perPage = 10;

        $query = Contrato::query()
            ->with(['vivienda.contribuyente'])
            ->where('estado_contrato', 'activo')
            ->where(function ($sub) use ($q) {
                $sub->where('contrato', 'like', "%$q%")
                    ->orWhereHas('vivienda', function ($v) use ($q) {
                        $v->where('calle', 'like', "%$q%")
                            ->orWhere('barrio', 'like', "%$q%");
                    })
                    ->orWhereHas('vivienda.contribuyente', function ($c) use ($q) {
                        $c->where('nombre', 'like', "%$q%")
                            ->orWhere('curp', 'like', "%$q%")
                            ->orWhere('rfc', 'like', "%$q%");
                    });
            });

        $total = $query->count();

        $contratos = $query
            ->orderBy('id_contrato', 'desc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        $results = $contratos->map(function ($co) {
            $v = $co->vivienda;
            $c = $v?->contribuyente;

            return [
                'id' => $co->id_contrato,
                'text' =>
                    $co->contrato
                    . " - Contribuyente: " . ($c->nombre ?? 'N/A')
                    . " - Vivienda: " . ($v->calle ?? '') . " #"
                    . ($v->numero_casa ?? 'S/N') . ", "
                    . ($v->barrio ?? ''),
            ];
        });

        return response()->json([
            'results' => $results,
            'more' => ($page * $perPage) < $total
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // -----------------------------------------
        // 1️⃣ Buscar contribuyente según el tipo
        // -----------------------------------------
        $contribuyente = null;
        if ($request->tipo === 'fisica') {
            // Si es física, se busca SOLO por CURP
            $contribuyente = Contribuyente::where('curp', $request->curp)->first();
        } else {
            // Si es moral, se busca SOLO por RFC
            $contribuyente = Contribuyente::where('rfc', $request->rfc)->first();
        }

        // -----------------------------------------
        // 2️⃣ Buscar vivienda por dirección
        // -----------------------------------------
        $vivienda = null;

        if ($contribuyente) {
            $vivienda = Vivienda::where('id_contribuyente', $contribuyente->id_contribuyente)
                ->where('calle', $request->calle)
                ->where('numero_casa', $request->numero_casa)
                ->where('barrio', $request->barrio)
                ->where('codigo_postal', $request->codigo_postal)
                ->where('descripcion', $request->descripcion)
                ->first();
        }

        // -----------------------------------------
        // 3️⃣ Validar si ya existe contrato
        // -----------------------------------------
        if ($contribuyente && $vivienda) {
            $existeContrato = Contrato::where('id_tipocon', $request->id_tipocon)
                ->where('id_vivienda', $vivienda->id_vivienda)
                ->exists();

            if ($existeContrato) {
                return redirect()->route('admin.contratos.index')
                    ->with('mensaje', '❗ Este contribuyente YA tiene un contrato activo para esta vivienda y tipo.')
                    ->with('icono', 'warning');
            }
            // 3.2 **NUEVA VALIDACIÓN: Contar tipos de contrato únicos existentes para la vivienda**
            $tiposContratosExistentes = Contrato::where('id_vivienda', $vivienda->id_vivienda)
                ->distinct()
                ->pluck('id_tipocon')
                ->toArray(); // Obtener un array de los ID de tipos de contrato únicos

            // Si el tipo de contrato propuesto NO está en los existentes, cuenta cuántos tipos diferentes ya hay.
            if (!in_array($request->id_tipocon, $tiposContratosExistentes)) {
                // Contar la cantidad de tipos de contrato diferentes asociados a la vivienda.
                $cantidadTiposDiferentes = count($tiposContratosExistentes);

                // Si ya existen 2 tipos diferentes, NO se permite crear un contrato de un TERCER tipo.
                if ($cantidadTiposDiferentes >= 2) {
                    return redirect()->route('admin.contratos.index')
                        ->with('mensaje', '❌ No se puede crear un tercer tipo de contrato para esta vivienda.')
                        ->with('icono', 'error');
                }
            }
        }

        // -----------------------------------------
        // 4️⃣ Crear todo con transacción
        // -----------------------------------------
        $nombre_original = $request->nombre;
        $apellidos_original = $request->apellidos ?? '';
        $tipo_contribuyente = $request->tipo;

        // Si es Persona Física, concatenar Apellidos + Nombre en el campo 'nombre'
        if ($tipo_contribuyente === 'fisica') {
            // Concatenamos para guardar el nombre completo y formal (Apellido(s) Nombre(s))
            $nombre_completo = trim($apellidos_original . ' ' . $nombre_original);
            // Sobreescribimos el valor que se usará para guardar en la BD
            $request->merge(['nombre' => $nombre_completo]);
            // Opcionalmente, limpiamos 'apellidos' si solo queremos usar 'nombre' en la BD

        } 

        // -----------------------------------------
        // 5️⃣ Crear todo con transacción (La lógica de $upper se mantiene dentro)
        // -----------------------------------------
        $contrato = null;

        DB::transaction(function () use ($request, &$contrato, $contribuyente, $vivienda) {
            $upper = fn($v) => $v ? mb_strtoupper($v) : null;

            // Crear contribuyente si no existe
            if (!$contribuyente) {
                $contribuyente = Contribuyente::create([
                    'tipo' => $request->tipo,
                    'nombre' => $upper($request->nombre),
                    'rfc' => $upper($request->rfc),
                    'curp' => $upper($request->curp),
                    'direccion' => $upper($request->direccion),
                    'correo' => $request->correo,
                    'telefono' => $request->telefono,
                    'observacion' => $upper($request->observacion),
                ]);
                $vivienda = null;
            }

            // Crear vivienda si no existe
            if (!$vivienda) {
                $vivienda = Vivienda::create([
                    'id_contribuyente' => $contribuyente->id_contribuyente,
                    'calle' => $upper($request->calle),
                    'numero_casa' => $request->numero_casa,
                    'barrio' => $upper($request->barrio),
                    'codigo_postal' => $request->codigo_postal,
                    'lote' => $request->lote,
                    'manzana' => $request->manzana,
                    'descripcion' => $upper($request->descripcion),
                ]);
            }

            // Crear contrato
            $contrato = Contrato::create([
                'id_vivienda' => $vivienda->id_vivienda,
                'id_tipocon' => $request->id_tipocon,
                'contrato' => $request->codigo,
                'numero' => $request->numero_contrato ?? 1,
                'fecha_inicio' => now(),
                'ultimo_pago' => now(),
                'comentarios' => $upper($request->comentarios),
                'estado_contrato' => 'activo',
            ]);
            $mesActual = Carbon::parse($contrato->fecha_inicio)->startOfDay();
            // si fecha_inicio es 2025-01-15 => mesActual = 2025-01-01

            $tarifa = $contrato->tipoContrato->tarifa_mensual;

            if ($tarifa > 0) {
                Adeudo::firstOrCreate(
                    [
                        'id_contrato' => $contrato->id_contrato,
                        'mes_anio' => $mesActual,
                    ],
                    [
                        'monto' => $tarifa,
                        'saldo' => 0,
                        'estado' => 'PAGADO'
                    ]
                );
            }

        });

        // -----------------------------------------
        // 5️⃣ Respuesta temporal para pruebas
        // -----------------------------------------
        /* return response()->json([
            $contrato,
            $contribuyente,
            $vivienda
        ]); */
        return redirect()->route('admin.contratos.pagar', ['id' => $contrato->id_contrato])
            ->with('mensaje', 'Contrato creado correctamente. Proceda al pago.')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_contrato)
    {
        $contratos = Contrato::find($id_contrato);
        $vivienda = Vivienda::find($contratos->id_vivienda);
        return view('admin.contratos.show', compact('contratos', 'vivienda'));
    }
    public function imprimir($id_contrato)
    {
        $contrato = Contrato::with(['tipoContrato', 'vivienda'])
            ->findOrFail($id_contrato);

        $logoSapamPath = public_path('images/sapam.png');
        $logoSapamBase64 = file_exists($logoSapamPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoSapamPath))
            : null;

        $logoBerriozabalPath = public_path('images/BErriozabal.png');
        $logoBerriozabalBase64 = file_exists($logoBerriozabalPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoBerriozabalPath))
            : null;

        $pdf = Pdf::loadView('admin.contratos.imprimir', [
            'contratos' => $contrato,
            'contribuyente' => $contrato->contribuyente,
            'vivienda' => $contrato->vivienda,
            'logoSapamBase64' => $logoSapamBase64,
            'logoBerriozabalBase64' => $logoBerriozabalBase64,
        ])
            ->setPaper('legal', 'portrait');

        // Sanitizar nombre (quita / \ y caracteres raros)
        $folioSeguro = Str::slug($contrato->contrato, '-');
        // ejemplo: "ABC/2025" -> "abc-2025"

        return $pdf->stream("contrato-{$folioSeguro}.pdf");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_contrato)
    {

        $contrato = Contrato::find($id_contrato);
        $tipocontrato = TipoContrato::all();
        $vivienda = Vivienda::find($contrato->id_vivienda);
        $contribuyente = Contribuyente::find($vivienda->id_contribuyente);
        return view('admin.contratos.edit', compact('contribuyente', 'vivienda', 'tipocontrato', 'contrato'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_contrato)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $contrato = Contrato::findOrFail($id_contrato);

        // Detectar si cambió contribuyente
        $cambioContribuyente = $request->id_contribuyente != $contrato->vivienda->id_contribuyente;

        if ($cambioContribuyente) {


            // 2) Actualizar también el id_contribuyente de la vivienda asociada
            $vivienda = Vivienda::find($contrato->id_vivienda);
            if ($vivienda) {
                $vivienda->update([
                    'id_contribuyente' => $request->id_contribuyente,
                ]);
            }

        } else {
            // NO cambió contribuyente -> actualizo sus datos
            $contribuyente = Contribuyente::find($contrato->vivienda->id_contribuyente);
            if ($contribuyente) {
                $contribuyente->update([
                    'tipo' => $request->tipo,
                    'nombre' => $upper($request->nombre),
                    'rfc' => $upper($request->rfc),
                    'curp' => $upper($request->curp),
                    'direccion' => $upper($request->direccion),
                    'correo' => $request->correo,
                    'telefono' => $request->telefono,
                    'observacion' => $upper($request->observacion),
                ]);
            }

            // Vivienda se actualiza normal
            $vivienda = Vivienda::find($contrato->id_vivienda);
            if ($vivienda) {
                $vivienda->update([
                    'calle' => $upper($request->calle),
                    'numero_casa' => $request->numero_casa,
                    'barrio' => $upper($request->barrio),
                    'codigo_postal' => $request->codigo_postal,
                    'lote' => $request->lote,
                    'manzana' => $request->manzana,
                    'descripcion' => $upper($request->descripcion),
                ]);
            }
        }

        $contrato->id_tipocon = $request->id_tipocon;
        $contrato->comentarios = $upper($request->comentarios);
        $contrato->save();




        return redirect()->route('admin.contratos.index')
            ->with('mensaje', 'Contrato actualizado correctamente')
            ->with('icono', 'success');
    }

    public function darDeBaja(Request $request, $id_contrato)
    {
        // 1. Cambia el campo de estado a 'baja'
        $contrato = Contrato::find($id_contrato);
        $contrato->estado_contrato = 'baja';
        $contrato->save();
        // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.contratos.index')
            ->with('mensaje', 'El contrato ha sido dado de baja correctamente.')
            ->with('icono', 'success');
    }
    public function showbaja($id_contrato)
    {
        $contratos = Contrato::find($id_contrato);
        $contribuyente = Contribuyente::find($contratos->id_contribuyente);
        $vivienda = Vivienda::find($contratos->id_vivienda);
        return view('admin.contratos.showbaja', compact('contratos', 'contribuyente', 'vivienda'));
    }
    public function restaurar(Request $request, $id_contrato)
    {
        // 1. Cambia el campo de estado a 'baja'
        $contrato = Contrato::find($id_contrato);
        $contrato->estado_contrato = 'activo';
        $contrato->fecha_inicio = now();
        $contrato->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.contratos.baja')
            ->with('mensaje', value: 'El contrato ha sido activado correctamente.')
            ->with('icono', 'success');
    }
    public function cancelarPago($id_contrato)
    {
        Contrato::destroy($id_contrato);
        return redirect()->route('admin.contratos.index')
            ->with('mensaje', 'Se cancelo y elimino de manera correcta el contrato')
            ->with('icono', 'success');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_contrato)
    {
        Contrato::destroy($id_contrato);
        return redirect()->route('admin.contratos.baja')
            ->with('mensaje', 'Se eliminó de manera correcta el contrato')
            ->with('icono', 'success');
    }
}
