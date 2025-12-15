<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.roles.create');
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
        ]);
        $rol = new Role();
        $rol->name = $upper($request->name);
        $rol->save();

        return redirect()->route('admin.roles.index')
            ->with('mensaje', 'Se registro un nuevo Rol')
            ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $rol = Role::find($id);
        return view('admin.roles.show', compact('rol'));
    }
    public function asignar_roles(string $id)
    {
        $rol = Role::find($id);

        // 1. Obtener todos los permisos
        $permisos = Permission::all()
            // 2. Agrupar la colección por el nombre del grupo
            ->groupBy(function ($permiso) {
                // Usamos un 'switch' para una lógica más limpia que múltiples 'if-elseif'
                if (stripos($permiso->name, 'contrib') !== false) {
                    return 'Contribuyentes';
                } elseif (stripos($permiso->name, 'admin.serv') !== false) {
                    return 'Servicios';
                } elseif (stripos($permiso->name, 'admin.adeudos') !== false) {
                    return 'Adeudos';
                } elseif (stripos($permiso->name, 'admin.contratos.') !== false) {
                    return 'Contratos';
                } elseif (stripos($permiso->name, 'admin.vivi') !== false) {
                    return 'Viviendas';
                } elseif (stripos($permiso->name, 'egresos') !== false) {
                    return 'Egresos';
                } elseif (stripos($permiso->name, 'cortecaja') !== false) {
                    return 'Cortecaja';
                } elseif (stripos($permiso->name, 'rol') !== false) {
                    return 'Roles';
                } elseif (stripos($permiso->name, 'usu') !== false) {
                    return 'Usuarios';
                } elseif (stripos($permiso->name, 'cajas') !== false) {
                    return 'Cajas';
                } elseif (stripos($permiso->name, 'tiposcontratos') !== false) {
                    return 'Tiposcontratos';
                } elseif (stripos($permiso->name, 'tiposervicios') !== false) {
                    return 'Tiposervicios';
                }
                // Si no coincide con nada, agrégalo a un grupo por defecto
                return 'Otros';
            })
            // 3. ¡Nuevo! Ordena las llaves de la colección (los nombres de los grupos)
            ->sortKeys() // Esto ordena alfabéticamente las llaves (Adeudos, Cajas, Contratos, etc.)

            // 4. Opcional: Ordenar los permisos dentro de cada grupo
            ->map(function ($group) {
                return $group->sortBy('name'); // Ordena los permisos dentro de cada grupo por el nombre del permiso
            });

        return view('admin.roles.asignar', compact('rol', 'permisos'));
    }
    public function update_asignar(Request $request, $id)
    {

        //$datos = request()->all();
        //return response()->json($datos);
        $rol = Role::find($id);
        $rol->permissions()->sync($request->input('permisos'));

        return redirect()->route('admin.roles.index')
            ->with('mensaje', 'Se Actualizo los permisos del rol de manera correcta ')
            ->with('icono', 'success');
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $rol = Role::find($id);
        return view('admin.roles.edit', compact('rol'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $upper = fn($v) => $v ? mb_strtoupper($v) : null;
        $request->validate([
            'name' => 'required',
        ]);
        //$datos = request()->all();
        //return response()->json($datos);
        $rol = Role::find($id);
        $rol->name = $upper($request->name);
        $rol->save();

        return redirect()->route('admin.roles.index')
            ->with('mensaje', 'Se Actualizo El Rol ')
            ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $rol = Role::find($id);
        $rol::destroy($id);

        return redirect()->route('admin.roles.index')
            ->with('mensaje', 'Se Elimino El Rol de Manera correcta')
            ->with('icono', 'success');
    }
}
