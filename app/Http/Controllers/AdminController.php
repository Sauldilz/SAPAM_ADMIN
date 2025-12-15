<?php

namespace App\Http\Controllers;

use App\Models\Caja;
use App\Models\Contrato;
use App\Models\Contribuyente;
use App\Models\Pago;
use App\Models\Servicio;
use App\Models\TipoContrato;
use App\Models\TipoServicio;
use App\Models\User;
use App\Models\Vivienda;
use Illuminate\Http\Request;
use SebastianBergmann\CodeCoverage\Report\Xml\Totals;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function index()
    {
        $total_contribuyentes = Contribuyente::where('estado', 'activo')->count();
        $total_roles = Role::count();
        $total_usuarios = User::count();
        $total_viviendas = Vivienda::count();
        $total_cajas = Caja::where('estado', 'activo')->count();
        $total_tiposcontratos = TipoContrato::where('estado', 'activo')->count();
        $total_tipoServicio = TipoServicio::where('estado', 'activo')->count();
        $total_servicios = Servicio::where('estado', 'pendiente')->count();
        $total_pagos = Pago::count();
        $total_contratos = Contrato::where('estado_contrato', 'ACTIVO')->count();
        
        $contratos = Contrato::where('estado_contrato','activo')->get();
        $pagos=Pago::all();


        return view('admin.index', compact(
            'total_contribuyentes',
            'total_roles',
            'total_usuarios',
            'total_viviendas',
            'total_cajas',
            'total_tiposcontratos',
            'total_tipoServicio',
            'total_servicios',
            'total_pagos',
            'total_contratos',
            'contratos',
            'pagos'
        ));
    }
}
