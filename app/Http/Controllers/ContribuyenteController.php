<?php

namespace App\Http\Controllers;

use App\Models\Contribuyente;
use Illuminate\Http\Request;

class ContribuyenteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q'));  // texto de búsqueda

        $contribuyentes_activos = Contribuyente::where('estado', 'activo')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nombre', 'like', "%{$q}%")
                        ->orWhere('rfc', 'like', "%{$q}%")
                        ->orWhere('curp', 'like', "%{$q}%")
                        ->orWhere('telefono', 'like', "%{$q}%")
                        ->orWhere('direccion', 'like', "%{$q}%");
                });
            })
            ->orderBy('id_contribuyente', 'desc')
            ->paginate(50)
            ->withQueryString(); // 👈 mantiene ?q=... al cambiar de página

        return view('admin.contribuyentes.index', compact('contribuyentes_activos', 'q'));
    }
    public function search(Request $request)
    {
        $valor = $request->input('valor');

        $contribuyente = Contribuyente::where('rfc', $valor)
            ->orWhere('curp', $valor)
            ->first();

        if ($contribuyente) {
            return response()->json([
                'existe' => true,
                'contribuyente' => $contribuyente,
                'mensaje' => 'El contribuyente ya existe en el sistema.',
                'icono' => 'info'
            ]);
        }

        // Si no existe, no hacemos nada especial
        return response()->json(['existe' => false]);
    }
    public function baja(Request $request)
    {
        $q = trim($request->get('q'));  // texto de búsqueda

        $contribuyentes_baja = Contribuyente::where('estado', 'baja')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nombre', 'like', "%{$q}%")
                        ->orWhere('rfc', 'like', "%{$q}%")
                        ->orWhere('curp', 'like', "%{$q}%")
                        ->orWhere('telefono', 'like', "%{$q}%")
                        ->orWhere('direccion', 'like', "%{$q}%");
                });
            })
            ->orderBy('id_contribuyente', 'desc')
            ->paginate(50)
            ->withQueryString(); // 👈 mantiene ?q=... al cambiar de página
        return view('admin.contribuyentes.baja.index', compact('contribuyentes_baja'));
    }

    /**
     * Show the form for creating a new resource.
     */


    /**
     * Store a newly created resource in storage.
     */


    /**
     * Display the specified resource.
     */
    public function show($id_contribuyente)
    {
        $contribuyente = Contribuyente::find($id_contribuyente);
        return view('admin.contribuyentes.show', compact('contribuyente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_contribuyente)
    {
        $contribuyente = Contribuyente::find($id_contribuyente);
        return view('admin.contribuyentes.edit', compact('contribuyente'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_contribuyente)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $request->validate([
            'tipo' => 'required',
            'nombre' => 'required',
            'direccion' => 'required',
            'correo' => 'required',
            'telefono' => 'required'
        ]);

        $contribuyent = Contribuyente::find($id_contribuyente);
        $contribuyent->tipo = $request->tipo;
        $contribuyent->nombre = $upper($request->nombre);
        $contribuyent->rfc = $upper($request->rfc);
        $contribuyent->curp = $upper($request->curp);
        $contribuyent->direccion = $upper($request->direccion);
        $contribuyent->correo = $request->correo;
        $contribuyent->telefono = $request->telefono;
        $contribuyent->observacion = $upper($request->observacion);
        $contribuyent->save();

        return redirect()->route('admin.contribuyentes.index')
            ->with('mensaje', 'Se modificó un contribuyente exitosamente')
            ->with('icono', 'success');
    }
    public function darDeBaja(Request $request, $id_contribuyente)
    {
        // 1. Cambia el campo de estado a 'baja'
        $contribuyent = Contribuyente::find($id_contribuyente);
        $contribuyent->estado = 'baja';
        $contribuyent->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.contribuyentes.index')
            ->with('mensaje', 'El contribuyente ha sido dado de baja correctamente.')
            ->with('icono', 'success');
    }
    public function showbaja($id_contribuyente)
    {
        $contribuyente = Contribuyente::find($id_contribuyente);
        return view('admin.contribuyentes.baja.showbaja', compact('contribuyente'));
    }
    public function restaurar(Request $request, $id_contribuyente)
    {
        // 1. Cambia el campo de estado a 'baja'
        $contribuyent = Contribuyente::find($id_contribuyente);
        $contribuyent->estado = 'activo';
        $contribuyent->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.contribuyentes.baja')
            ->with('mensaje', 'El contribuyente ha sido activado correctamente.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_contribuyente)
    {
        $contribuyente = Contribuyente::find($id_contribuyente);
        $contribuyente::destroy($id_contribuyente);

        return redirect()->route('admin.contribuyentes.baja')
            ->with('mensaje', 'Se Elimino El Contribuyente de Manera correcta')
            ->with('icono', 'success');
    }
}
