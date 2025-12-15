<?php

namespace App\Http\Controllers;

use App\Models\Egreso;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class EgresoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $egresos = Egreso::where('estado', 'VALIDO')
            ->where('user_id', auth()->id())
            ->whereDate('created_at', Carbon::today())
            ->orderBy('id_egreso', 'desc')
            ->get();

        return view('admin.egresos.index', compact('egresos'));
    }
    public function todos(Request $request)
    {
        $q = trim($request->get('q'));

        $egresos = Egreso::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('motivo', 'like', "%{$q}%")
                        ->orWhere('monto', 'like', "%{$q}%")
                        ->orWhere('estado', 'like', "%{$q}%");
                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('cajas', function ($c) use ($q) {
                        $c->where('nombre_caja', 'like', "%{$q}%")                      
                            ->orWhere('ubicacion', 'like', "%{$q}%");
                    });
                    $sub->orWhereHas('usuario', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%")
                            ->orWhere('username', 'like', "%{$q}%");
                    });
                });
            })
            ->orderBy('id_egreso', 'desc')
            ->paginate(50)
            ->withQueryString();
        return view('admin.egresos.todos', compact('egresos','q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.egresos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $user = Auth::user();
        $idCajaUsuario = $user->id_caja;   // 👈 caja del usuario logueado
        $id_usuario = $user->id;

        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'motivo' => 'required',
            'monto' => 'required',
        ]);
        $egresos = new Egreso();
        $egresos->motivo = $upper($request->motivo);
        $egresos->monto = $request->monto;
        $egresos->id_caja = $idCajaUsuario;
        $egresos->user_id = $id_usuario;
        $egresos->save();

        return redirect()->route('admin.egresos.index')
            ->with('mensaje', 'Se registro el egreso')
            ->with('icono', 'success');
    }

    public function update($id_egreso)
    {
        // 1. Cambia el campo de estado a 'baja'
        $egreso = Egreso::find($id_egreso);
        $egreso->estado = 'CANCELADO';
        $egreso->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.egresos.index')
            ->with('mensaje', 'El egreso ha sido cancelado correctamente.')
            ->with('icono', 'success');
    }

    public function destroy($id_egreso)
    {
        Egreso::destroy($id_egreso);
        return redirect()->route('admin.egresos.todo')
            ->with('mensaje', 'Se eliminó el egreso correctamente')
            ->with('icono', 'success');
    }
}
