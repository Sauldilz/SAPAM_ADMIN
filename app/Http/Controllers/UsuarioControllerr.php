<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UsuarioControllerr extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = User::all();
        return view('admin.usuarios.index', compact('usuarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        $cajas = Caja::all();
        return view('admin.usuarios.create', compact('roles', 'cajas'));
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
            'name' => 'required',
            'username' => 'required',
            'email' => 'required | unique:users',
            'password' => 'required|confirmed',
            'id_caja' => 'required',
        ]);
        $usuario = new User();
        $usuario->name = $upper($request->name);
        $usuario->username = $request->username;
        $usuario->email = $request->email;
        $usuario->password = Hash::make($request->password);
        $usuario->id_caja =$request->id_caja;
        $usuario->save();

        $usuario->assignRole($request->rol);

        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Se registro al Usuario de la manera correcta')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $usuario = User::find($id);
        return view('admin.usuarios.show', compact('usuario'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $roles = Role::all();        
        $cajas = Caja::all();
        $usuario = User::find($id);
        return view('admin.usuarios.edit', compact('usuario', 'roles', 'cajas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $request->validate([
            'name' => 'required',
            'username' => 'required',
            'email' => 'required | unique:users,email,' . $id,
            'password' => 'confirmed',
            'id_caja' => 'required',
        ]);
        $usuario = User::find($id);
        $usuario->name = $upper($request->name);
        $usuario->username = $request->username;
        $usuario->email = $request->email;
        $usuario->id_caja =$request->id_caja;

        if ($request->filled('password')) {
            $usuario->password = Hash::make($request->password);
        }
        $usuario->save();

        $usuario->syncRoles($request->rol);
        //$datos = request()->all();
        //return response()->json($datos);

        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Se Modifico al usuario de manera correcta')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        User::destroy($id);
        return redirect()->route('admin.usuarios.index')
            ->with('mensaje', 'Se Elimino El Usuario De Manera Correcta')
            ->with('icono', 'success');

    }
}
