<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::create(['name' => 'ADMINISTRADOR']);

        //rutas para contribuyentes
        Permission::create(['name' => 'admin.contribuyentes.search'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.baja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.showbaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.darDeBaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.restaurar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contribuyentes.destroy'])->syncRoles([$admin]);

        //rutas para roles    
        Permission::create(['name' => 'admin.roles.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.asignar_roles'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.asignar.update_asignar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.roles.destroy'])->syncRoles([$admin]);

        //rutas para usuarios
        Permission::create(['name' => 'admin.usuarios.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.usuarios.destroy'])->syncRoles([$admin]);

        //Rutas para cajas
        Permission::create(['name' => 'admin.cajas.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.baja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.showbaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.darDeBaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.restaurar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cajas.destroy'])->syncRoles([$admin]);

        //Rutas para tiposcontratos
        Permission::create(['name' => 'admin.tiposcontratos.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.baja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.showbaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.darDeBaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.restaurar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposcontratos.destroy'])->syncRoles([$admin]);

        //Rutas para tiposervicios
        Permission::create(['name' => 'admin.tiposervicios.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.baja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.showbaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.darDeBaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.restaurar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.tiposervicios.destroy'])->syncRoles([$admin]);

        //rutas para viviendas
        Permission::create(['name' => 'admin.viviendas.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.viviendas.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.viviendas.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.viviendas.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.viviendas.destroy'])->syncRoles([$admin]);
        
        //Rutas para el contrato
        Permission::create(['name' => 'admin.contratos.searchcontrato'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.searchvivienda'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.obtenerUltimoNumero'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.baja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.pagar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.pagarcontrato'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.imprimir'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.showbaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.darDeBaja'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.restaurar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.destroy'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.contratos.cancelarPago'])->syncRoles([$admin]);

        //Ruta de Servicios
        Permission::create(['name' => 'admin.servicios.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.realizado'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.contratos.obtenerContrato'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.pagarservicio'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.imprimir'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.showrealizados'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.servicios.destroy'])->syncRoles([$admin]);

        //Rutas de Adeudos
        Permission::create(['name' => 'admin.adeudos.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.recibo'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.contratos.obtenerContratoSolo'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.lista.obtenerAdeudosSolo'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.pagar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.pagardeuda'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.imprimir'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.adeudos.destroy'])->syncRoles([$admin]);

        //rutas para egresos
        Permission::create(['name' => 'admin.egresos.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.todos'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.store'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.egresos.destroy'])->syncRoles([$admin]);

        //rutas para Corte caja
        Permission::create(['name' => 'admin.cortecaja.index'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cortecaja.create'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cortecaja.store'])->syncRoles([$admin]);;
        Permission::create(['name' => 'admin.cortecaja.cancelar'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cortecaja.show'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cortecaja.edit'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cortecaja.update'])->syncRoles([$admin]);
        Permission::create(['name' => 'admin.cortecaja.destroy'])->syncRoles([$admin]);        
        Permission::create(['name' => 'admin.cortecaja.imprimir'])->syncRoles([$admin]);


    }
}
