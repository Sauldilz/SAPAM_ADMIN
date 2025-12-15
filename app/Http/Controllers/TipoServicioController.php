<?php

namespace App\Http\Controllers;

use App\Models\TipoContrato;
use App\Models\TipoServicio;
use Illuminate\Http\Request;

class TipoServicioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        // 1. Obtener tipocontratoes Activos
        //$tipo_contrato = TipoContrato::all();
        $tiposervicio_activos = TipoServicio::where('estado', 'activo')->get();


        // 3. Pasar ambas colecciones a la vista
        return view('admin.tiposervicios.index', [
            'tiposervicio_activos' => $tiposervicio_activos
        ]);
    }

    public function baja()
    {

        // 2. Obtener cajaes de Baja
        $tiposervicio_bajas = TipoServicio::where('estado', 'baja')->get();

        // 3. Pasar ambas colecciones a la vista
        return view('admin.tiposervicios.baja', [
            'tiposervicio_bajas' => $tiposervicio_bajas,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tiposcontratos_activos = TipoContrato::where('estado', 'activo')->get();
        return view('admin.tiposervicios.create', compact('tiposcontratos_activos'));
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

            'id_tipocon' => 'required|exists:tipo_contratos,id_tipocon',
            'nombre' => 'required',
            'descripcion' => 'required',
            'costo_fijo' => 'required'
        ]);
        $tiposervicio = new TipoServicio();
        $tiposervicio->nombre = $upper($request->nombre);
        $tiposervicio->descripcion = $upper($request->descripcion);
        $tiposervicio->id_tipocon = $request->id_tipocon;
        $tiposervicio->costo_fijo = $request->costo_fijo;
        $tiposervicio->save();

        return redirect()->route('admin.tiposervicios.index')
            ->with('mensaje', 'Se registro un nuevo tipo de servicio')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_tiposervicio)
    {

        $tiposervicio = TipoServicio::find($id_tiposervicio);
        return view('admin.tiposervicios.show', compact('tiposervicio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_tiposervicio)
    {
        $tiposcontratos_activos = TipoContrato::where('estado', 'activo')->get();
        $tiposervicio = TipoServicio::find($id_tiposervicio);
        return view('admin.tiposervicios.edit', compact('tiposervicio','tiposcontratos_activos'));//
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_tiposervicio)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([

            'id_tipocon' => 'required|exists:tipo_contratos,id_tipocon',
            'nombre' => 'required',
            'descripcion' => 'required',
            'costo_fijo' => 'required'
        ]);
        $tiposervicio = TipoServicio::find($id_tiposervicio);
        $tiposervicio->nombre = $upper($request->nombre);
        $tiposervicio->descripcion = $upper($request->descripcion);
        $tiposervicio->id_tipocon = $request->id_tipocon;
        $tiposervicio->costo_fijo = $request->costo_fijo;
        $tiposervicio->save();

        return redirect()->route('admin.tiposervicios.index')
            ->with('mensaje', 'Se Modifico El Tipo De Servicio')
            ->with('icono', 'success');
    }

    public function darDeBaja(Request $request, $id_tiposervicio)
    {
        // 1. Cambia el campo de estado a 'baja'
        $tiposervicio = TipoServicio::find($id_tiposervicio);
        $tiposervicio->estado = 'baja';
        $tiposervicio->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.tiposervicios.index')
            ->with('mensaje', 'El tipo de Servicio ha sido dado de baja correctamente.')
            ->with('icono', 'success');
    }

    public function showbaja($id_tiposervicio)
    {
        $tiposervicio = TipoServicio::find($id_tiposervicio);
        return view('admin.tiposervicios.showbaja', compact('tiposervicio'));
    }
    public function restaurar(Request $request, $id_tiposervicio)
    {
        // 1. Cambia el campo de estado a 'baja'
        $tiposervicio = TipoServicio::find($id_tiposervicio);
        $tiposervicio->estado = 'activo';
        $tiposervicio->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.tiposervicios.baja')
            ->with('mensaje', value: 'El tipo de Servicio ha sido activado correctamente.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_tiposervicio)
    {
        TipoServicio::destroy($id_tiposervicio);
        return redirect()->route('admin.tiposervicios.baja')
            ->with('mensaje', 'Se eliminó de manera correcta el tipo de servicio')
            ->with('icono', 'success');
    }
}
