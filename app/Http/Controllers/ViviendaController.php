<?php

namespace App\Http\Controllers;

use App\Models\Contribuyente;
use App\Models\Vivienda;
use Illuminate\Http\Request;

class ViviendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $q = trim($request->get('q'));

        $viviendas = Vivienda::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('calle', 'like', "%{$q}%")
                        ->orWhere('numero_casa', 'like', "%{$q}%")
                        ->orWhere('barrio', 'like', "%{$q}%")
                        ->orWhere('codigo_postal', 'like', "%{$q}%")
                        ->orWhere('lote', 'like', "%{$q}%")
                        ->orWhere('manzana', 'like', "%{$q}%")
                        ->orWhere('descripcion', 'like', "%{$q}%");
                    // Buscar por calle de la vivienda
                    $sub->orWhereHas('contribuyente', function ($v) use ($q) {
                        $v->where('nombre', 'like', "%{$q}%");
                    });
                });
            })
            ->orderBy('id_vivienda', 'desc')
            ->paginate(50)
            ->withQueryString();

        return view('admin.viviendas.index', compact('viviendas', 'q'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $contribuyentes = Contribuyente::all();
        return view('admin.viviendas.create', compact('contribuyentes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([

            'id_contribuyente' => 'required|exists:contribuyentes,id_contribuyente',
            'calle' => 'required',
            'numero_casa' => 'required',
            'barrio' => 'required',
            'codigo_postal' => 'required',
            'descripcion' => 'required'
        ]);
        $viviendas = new Vivienda();
        $viviendas->id_contribuyente = $request->id_contribuyente;
        $viviendas->calle = $request->calle;
        $viviendas->numero_casa = $request->numero_casa;
        $viviendas->barrio = $request->barrio;
        $viviendas->codigo_postal = $request->codigo_postal;
        $viviendas->lote = $request->lote;
        $viviendas->manzana = $request->manzana;
        $viviendas->descripcion = $request->descripcion;
        $viviendas->save();

        return redirect()->route('admin.viviendas.index')
            ->with('mensaje', 'Se registro una Nueva vivienda')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show($id_vivienda)
    {
        $vivienda = Vivienda::find($id_vivienda);
        return view('admin.viviendas.show', compact('vivienda'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id_vivienda)
    {
        $contribuyentes = Contribuyente::all();
        $vivienda = Vivienda::find($id_vivienda);
        return view('admin.viviendas.edit', compact('contribuyentes', 'vivienda'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id_vivienda)
    {
        //$datos = request()->all();
        //return response()->json($datos);
        $request->validate([

            'id_contribuyente' => 'required|exists:contribuyentes,id_contribuyente',
            'calle' => 'required',
            'numero_casa' => 'required',
            'barrio' => 'required',
            'codigo_postal' => 'required',
            'descripcion' => 'required'
        ]);
        $viviendas = Vivienda::find($id_vivienda);
        $viviendas->id_contribuyente = $request->id_contribuyente;
        $viviendas->calle = $request->calle;
        $viviendas->numero_casa = $request->numero_casa;
        $viviendas->barrio = $request->barrio;
        $viviendas->codigo_postal = $request->codigo_postal;
        $viviendas->lote = $request->lote;
        $viviendas->manzana = $request->manzana;
        $viviendas->descripcion = $request->descripcion;
        $viviendas->save();

        return redirect()->route('admin.viviendas.index')
            ->with('mensaje', 'La vivienda se Modificó Correctamente')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id_vivienda)
    {
        Vivienda::destroy($id_vivienda);
        return redirect()->route('admin.viviendas.index')
            ->with('mensaje', 'Se eliminó de manera correcta la vivienda')
            ->with('icono', 'success');
    }
}
