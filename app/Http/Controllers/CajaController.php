<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use Illuminate\Http\Request;

class CajaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$cajas=Caja::all();
        //return view('admin.cajas.index',compact('cajas'));

        // 1. Obtener cajaes Activos
        $cajas_activas = Caja::where('estado', 'activo')->get();


        // 3. Pasar ambas colecciones a la vista
        return view('admin.cajas.index', [
            'cajas_activas' => $cajas_activas
        ]);
    }

    public function baja()
    {

        // 2. Obtener cajaes de Baja
        $cajas_bajas = Caja::where('estado', 'baja')->get();

        // 3. Pasar ambas colecciones a la vista
        return view('admin.cajas.baja', [
            'cajas_bajas' => $cajas_bajas,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cajas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([
            'nombre_caja' => 'required',
            'ubicacion' => 'required'
        ]);
        $caja = new Caja();
        $caja->nombre_caja = $upper($request->nombre_caja);
        $caja->ubicacion = $upper($request->ubicacion);
        $caja->save();

        return redirect()->route('admin.cajas.index')
            ->with('mensaje', 'Se registro una nuevo caja')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_caja)
    {
        $caja = Caja::find($id_caja);
        return view('admin.cajas.show', compact('caja'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_caja)
    {
        $caja = Caja::find($id_caja);
        return view('admin.cajas.edit', compact('caja'));//
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_caja)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $request->validate([
            'nombre_caja' => 'required',
            'ubicacion' => 'required'
        ]);

        $caja = Caja::find($id_caja);
        $caja->nombre_caja= $upper($request->nombre_caja);
        $caja->ubicacion = $upper($request->ubicacion);
        $caja->save();

        return redirect()->route('admin.cajas.index')
            ->with('mensaje', 'Se modificó una caja exitosamente')
            ->with('icono', 'success');
    }

    public function darDeBaja(Request $request, $id_caja)
    {
        // 1. Cambia el campo de estado a 'baja'
        $caja = Caja::find($id_caja);
        $caja->estado = 'baja';
        $caja->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.cajas.index')
            ->with('mensaje', 'El caja ha sido dado de baja correctamente.')
            ->with('icono', 'success');
    }

    public function showbaja($id_caja)
    {
        $caja = Caja::find($id_caja);
        return view('admin.cajas.showbaja', compact('caja'));
    }
    public function restaurar(Request $request, $id_caja)
    {
        // 1. Cambia el campo de estado a 'baja'
        $contribuyent = Caja::find($id_caja);
        $contribuyent->estado = 'activo';
        $contribuyent->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.cajas.baja')
            ->with('mensaje', 'La caja ha sido activado correctamente.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_caja)
    {
        Caja::destroy($id_caja);
        return redirect()->route('admin.cajas.baja')
            ->with('mensaje', 'Se Elimino la caja De Manera Correcta')
            ->with('icono', 'success');
    }
}
