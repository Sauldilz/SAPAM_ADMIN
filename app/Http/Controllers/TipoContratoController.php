<?php

namespace App\Http\Controllers;

use App\Models\TipoContrato;
use Illuminate\Http\Request;

class TipoContratoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$tipocontratos=tipocontrato::all();
        //return view('admin.tipocontratos.index',compact('tipocontratos'));

        // 1. Obtener tipocontratoes Activos
        $tiposcontratos_activos = TipoContrato::where('estado', 'activo')->get();


        // 3. Pasar ambas colecciones a la vista
        return view('admin.tiposcontratos.index', [
            'tiposcontratos_activos' => $tiposcontratos_activos
        ]);
    }

    public function baja()
    {

        // 2. Obtener cajaes de Baja
        $tiposcontratos_bajas = TipoContrato::where('estado', 'baja')->get();

        // 3. Pasar ambas colecciones a la vista
        return view('admin.tiposcontratos.baja', [
            'tiposcontratos_bajas' => $tiposcontratos_bajas,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tiposcontratos.create');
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
            'nombre' => 'required',
            'sigla' => 'required',
            'descripcion' => 'required',
            'costo_fijo' => 'required',
        ]);
        $tipocontrato = new TipoContrato();
        $tipocontrato->nombre = $upper($request->nombre);
        $tipocontrato->sigla = $request->sigla;
        $tipocontrato->descripcion = $upper($request->descripcion);
        $tipocontrato->costo_fijo =$request->costo_fijo;
        $tipocontrato->tarifa_mensual =$request->tarifa_mensual;
        $tipocontrato->save();

        return redirect()->route('admin.tiposcontratos.index')
            ->with('mensaje', 'Se registro un nuevo tipo de contrato')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show( $id_tipocon)
    {
        
        $tipocontrato = TipoContrato::find($id_tipocon);
        return view('admin.tiposcontratos.show', compact('tipocontrato'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id_tipocon)
    {
        $tipocontrato = TipoContrato::find($id_tipocon);
        return view('admin.tiposcontratos.edit', compact('tipocontrato'));//
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_tipocon)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        //$datos = r equest()->all();
        //return response()->json($datos);
        $request->validate([
            'nombre' => 'required',
            'sigla' => 'required',
            'descripcion' => 'required',
            'costo_fijo' => 'required',
        ]);
        $tipocontrato = TipoContrato::find($id_tipocon);
        $tipocontrato->nombre = $upper($request->nombre);
        $tipocontrato->sigla = $request->sigla;
        $tipocontrato->descripcion = $upper($request->descripcion);
        $tipocontrato->costo_fijo =$request->costo_fijo;
        $tipocontrato->tarifa_mensual =$request->tarifa_mensual;
        $tipocontrato->save();

        return redirect()->route('admin.tiposcontratos.index')
            ->with('mensaje', 'Se Modifico El Tipo De Contrato')
            ->with('icono', 'success');
    }

    public function darDeBaja(Request $request, $id_tipocon)
    {
        // 1. Cambia el campo de estado a 'baja'
        $tipocontrato = TipoContrato::find($id_tipocon);
        $tipocontrato->estado = 'baja';
        $tipocontrato->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.tiposcontratos.index')
            ->with('mensaje', 'El tipo de contrato ha sido dado de baja correctamente.')
            ->with('icono', 'success');
    }

    public function showbaja($id_tipocon)
    {
        $tipocontrato = TipoContrato::find($id_tipocon);
        return view('admin.tiposcontratos.showbaja', compact('tipocontrato'));
    }
    public function restaurar(Request $request, $id_tipocon)
    {
        // 1. Cambia el campo de estado a 'baja'
        $tipocontrato = TipoContrato::find($id_tipocon);
        $tipocontrato->estado = 'activo';
        $tipocontrato->save(); // Guarda el cambio en la base de datos

        // 2. Redirecciona a la vista de índice con una alerta de éxito
        return redirect()->route('admin.tiposcontratos.baja')
            ->with('mensaje', value: 'El tipo de contrato ha sido activado correctamente.')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_tipocon)
    {
        TipoContrato::destroy($id_tipocon);
        return redirect()->route('admin.tiposcontratos.baja')
            ->with('mensaje', 'Se eliminó de manera correcta el tipo de contrato')
            ->with('icono', 'success');
    }
}
