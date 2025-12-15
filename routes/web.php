<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rules\Can;

Route::get('/', function () {
    return redirect('/admin');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\AdminController::class, 'index'])->name('home')->middleware('auth');

Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])->name('admin.index')->middleware('auth');


//rutas para contribuyentes, SOLO TIENE ACCESO EL ADMINISTRADOR Y EL EJECUTIVO
Route::get('/admin/contribuyentes/search', [App\Http\Controllers\ContribuyenteController::class, 'search'])->name('admin.contribuyentes.search')->middleware('auth','can:admin.contribuyentes.search');
Route::get('/admin/contribuyentes', [App\Http\Controllers\ContribuyenteController::class, 'index'])->name('admin.contribuyentes.index')->middleware('auth','can:admin.contribuyentes.index');
Route::get('/admin/contribuyentes/baja', [App\Http\Controllers\ContribuyenteController::class, 'baja'])->name('admin.contribuyentes.baja')->middleware('auth','can:admin.contribuyentes.baja');
Route::get('/admin/contribuyentes/{id_contribuyente}', [App\Http\Controllers\ContribuyenteController::class, 'show'])->name('admin.contribuyentes.show')->middleware('auth','can:admin.contribuyentes.show');
Route::get('/admin/contribuyentes/baja/{id_contribuyente}', [App\Http\Controllers\ContribuyenteController::class, 'showbaja'])->name('admin.contribuyentes.showbaja')->middleware('auth','can:admin.contribuyentes.showbaja');
Route::get('/admin/contribuyentes/{id_contribuyente}/edit', [App\Http\Controllers\ContribuyenteController::class, 'edit'])->name('admin.contribuyentes.edit')->middleware('auth','can:admin.contribuyentes.edit');
Route::put('/admin/contribuyentes/{id_contribuyente}', [App\Http\Controllers\ContribuyenteController::class, 'update'])->name('admin.contribuyentes.update')->middleware('auth','can:admin.contribuyentes.update');
Route::put('/admin/contribuyentes/{id_contribuyente}/dar-de-baja', [App\Http\Controllers\ContribuyenteController::class, 'darDeBaja'])->name('admin.contribuyentes.darDeBaja')->middleware('auth','can:admin.contribuyentes.darDeBaja');
Route::put('/admin/contribuyentes/{id_contribuyente}/restaurar', [App\Http\Controllers\ContribuyenteController::class, 'restaurar'])->name('admin.contribuyentes.restaurar')->middleware('auth','can:admin.contribuyentes.restaurar');
Route::delete('/admin/contribuyentes/{id_contribuyente}', [App\Http\Controllers\ContribuyenteController::class, 'destroy'])->name('admin.contribuyentes.destroy')->middleware('auth','can:admin.contribuyentes.destroy');

//rutas para roles, SOLO TIENE ACCESO EL ADMINISTRADOR

Route::get('/admin/roles', [App\Http\Controllers\RoleController::class, 'index'])->name('admin.roles.index')->middleware('auth','can:admin.roles.index');
Route::get('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'create'])->name('admin.roles.create')->middleware('auth','can:admin.roles.create');
Route::post('/admin/roles/create', [App\Http\Controllers\RoleController::class, 'store'])->name('admin.roles.store')->middleware('auth','can:admin.roles.store');
Route::get('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'show'])->name('admin.roles.show')->middleware('auth','can:admin.roles.show');
Route::get('/admin/roles/{id}/asignar', [App\Http\Controllers\RoleController::class, 'asignar_roles'])->name('admin.roles.asignar_roles')->middleware('auth','can:admin.roles.asignar_roles');
Route::put('/admin/roles/asignar/{id}', [App\Http\Controllers\RoleController::class, 'update_asignar'])->name('admin.roles.asignar.update_asignar')->middleware('auth','can:admin.roles.asignar.update_asignar');
Route::get('/admin/roles/{id}/edit', [App\Http\Controllers\RoleController::class, 'edit'])->name('admin.roles.edit')->middleware('auth','can:admin.roles.edit');
Route::put('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'update'])->name('admin.roles.update')->middleware('auth','can:admin.roles.update');
Route::delete('/admin/roles/{id}', [App\Http\Controllers\RoleController::class, 'destroy'])->name('admin.roles.destroy')->middleware('auth','can:admin.roles.destroy');

//rutas para Usuarios, SOLO TIENE ACCESO EL ADMINISTRADOR

Route::get('/admin/usuarios', [App\Http\Controllers\UsuarioControllerr::class, 'index'])->name('admin.usuarios.index')->middleware('auth','can:admin.usuarios.index');
Route::get('/admin/usuarios/create', [App\Http\Controllers\UsuarioControllerr::class, 'create'])->name('admin.usuarios.create')->middleware('auth','can:admin.usuarios.create');
Route::post('/admin/usuarios/create', [App\Http\Controllers\UsuarioControllerr::class, 'store'])->name('admin.usuarios.store')->middleware('auth','can:admin.usuarios.store');
Route::get('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioControllerr::class, 'show'])->name('admin.usuarios.show')->middleware('auth','can:admin.usuarios.show');
Route::get('/admin/usuarios/{id}/edit', [App\Http\Controllers\UsuarioControllerr::class, 'edit'])->name('admin.usuarios.edit')->middleware('auth','can:admin.usuarios.edit');
Route::put('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioControllerr::class, 'update'])->name('admin.usuarios.update')->middleware('auth','can:admin.usuarios.update');
Route::delete('/admin/usuarios/{id}', [App\Http\Controllers\UsuarioControllerr::class, 'destroy'])->name('admin.usuarios.destroy')->middleware('auth','can:admin.usuarios.destroy');

//rutas para cajas, SOLO TIENE ACCESO EL ADMINISTRADOR

Route::get('/admin/cajas', [App\Http\Controllers\CajaController::class, 'index'])->name('admin.cajas.index')->middleware('auth','can:admin.cajas.index');
Route::get('/admin/cajas/baja', [App\Http\Controllers\CajaController::class, 'baja'])->name('admin.cajas.baja')->middleware('auth','can:admin.cajas.baja');
Route::get('/admin/cajas/create', [App\Http\Controllers\CajaController::class, 'create'])->name('admin.cajas.create')->middleware('auth','can:admin.cajas.create');
Route::post('/admin/cajas/create', [App\Http\Controllers\CajaController::class, 'store'])->name('admin.cajas.store')->middleware('auth','can:admin.cajas.store');
Route::get('/admin/cajas/{id_caja}', [App\Http\Controllers\CajaController::class, 'show'])->name('admin.cajas.show')->middleware('auth','can:admin.cajas.show');
Route::get('/admin/cajas/baja/{id_caja}', [App\Http\Controllers\CajaController::class, 'showbaja'])->name('admin.cajas.showbaja')->middleware('auth','can:admin.cajas.showbaja');
Route::get('/admin/cajas/{id_caja}/edit', [App\Http\Controllers\CajaController::class, 'edit'])->name('admin.cajas.edit')->middleware('auth','can:admin.cajas.edit');
Route::put('/admin/cajas/{id_caja}', [App\Http\Controllers\CajaController::class, 'update'])->name('admin.cajas.update')->middleware('auth','can:admin.cajas.update');
Route::put('/admin/cajas/{id_caja}/dar-de-baja', [App\Http\Controllers\CajaController::class, 'darDeBaja'])->name('admin.cajas.darDeBaja')->middleware('auth','can:admin.cajas.darDeBaja');
Route::put('/admin/cajas/{id_caja}/restaurar', [App\Http\Controllers\CajaController::class, 'restaurar'])->name('admin.cajas.restaurar')->middleware('auth','can:admin.cajas.restaurar');
Route::delete('/admin/cajas/{id_caja}', [App\Http\Controllers\CajaController::class, 'destroy'])->name('admin.cajas.destroy')->middleware('auth','can:admin.cajas.destroy');

//rutas para Tipo de Contrato, SOLO TIENE ACCESO EL ADMINISTRADOR

Route::get('/admin/tiposcontratos', [App\Http\Controllers\TipoContratoController::class, 'index'])->name('admin.tiposcontratos.index')->middleware('auth','can:admin.tiposcontratos.index');
Route::get('/admin/tiposcontratos/baja', [App\Http\Controllers\TipoContratoController::class, 'baja'])->name('admin.tiposcontratos.baja')->middleware('auth','can:admin.tiposcontratos.baja');
Route::get('/admin/tiposcontratos/create', [App\Http\Controllers\TipoContratoController::class, 'create'])->name('admin.tiposcontratos.create')->middleware('auth','can:admin.tiposcontratos.create');
Route::post('/admin/tiposcontratos/create', [App\Http\Controllers\TipoContratoController::class, 'store'])->name('admin.tiposcontratos.store')->middleware('auth','can:admin.tiposcontratos.store');
Route::get('/admin/tiposcontratos/{id_caja}', [App\Http\Controllers\TipoContratoController::class, 'show'])->name('admin.tiposcontratos.show')->middleware('auth','can:admin.tiposcontratos.show');
Route::get('/admin/tiposcontratos/baja/{id_caja}', [App\Http\Controllers\TipoContratoController::class, 'showbaja'])->name('admin.tiposcontratos.showbaja')->middleware('auth','can:admin.tiposcontratos.showbaja');
Route::get('/admin/tiposcontratos/{id_caja}/edit', [App\Http\Controllers\TipoContratoController::class, 'edit'])->name('admin.tiposcontratos.edit')->middleware('auth','can:admin.tiposcontratos.edit');
Route::put('/admin/tiposcontratos/{id_caja}', [App\Http\Controllers\TipoContratoController::class, 'update'])->name('admin.tiposcontratos.update')->middleware('auth','can:admin.tiposcontratos.update');
Route::put('/admin/tiposcontratos/{id_caja}/dar-de-baja', [App\Http\Controllers\TipoContratoController::class, 'darDeBaja'])->name('admin.tiposcontratos.darDeBaja')->middleware('auth','can:admin.tiposcontratos.darDeBaja');
Route::put('/admin/tiposcontratos/{id_caja}/restaurar', [App\Http\Controllers\TipoContratoController::class, 'restaurar'])->name('admin.tiposcontratos.restaurar')->middleware('auth','can:admin.tiposcontratos.restaurar');
Route::delete('/admin/tiposcontratos/{id_caja}', [App\Http\Controllers\TipoContratoController::class, 'destroy'])->name('admin.tiposcontratos.destroy')->middleware('auth','can:admin.tiposcontratos.destroy');

//rutas para Tipo de Servicios, SOLO TIENE ACCESO EL ADMINISTRADOR

Route::get('/admin/tiposervicios', [App\Http\Controllers\TipoServicioController::class, 'index'])->name('admin.tiposervicios.index')->middleware('auth','can:admin.tiposervicios.index');
Route::get('/admin/tiposervicios/baja', [App\Http\Controllers\TipoServicioController::class, 'baja'])->name('admin.tiposervicios.baja')->middleware('auth','can:admin.tiposervicios.baja');
Route::get('/admin/tiposervicios/create', [App\Http\Controllers\TipoServicioController::class, 'create'])->name('admin.tiposervicios.create')->middleware('auth','can:admin.tiposervicios.create');
Route::post('/admin/tiposervicios/create', [App\Http\Controllers\TipoServicioController::class, 'store'])->name('admin.tiposervicios.store')->middleware('auth','can:admin.tiposervicios.store');
Route::get('/admin/tiposervicios/{id_caja}', [App\Http\Controllers\TipoServicioController::class, 'show'])->name('admin.tiposervicios.show')->middleware('auth','can:admin.tiposervicios.show');
Route::get('/admin/tiposervicios/baja/{id_caja}', [App\Http\Controllers\TipoServicioController::class, 'showbaja'])->name('admin.tiposervicios.showbaja')->middleware('auth','can:admin.tiposervicios.showbaja');
Route::get('/admin/tiposervicios/{id_caja}/edit', [App\Http\Controllers\TipoServicioController::class, 'edit'])->name('admin.tiposervicios.edit')->middleware('auth','can:admin.tiposervicios.edit');
Route::put('/admin/tiposervicios/{id_caja}', [App\Http\Controllers\TipoServicioController::class, 'update'])->name('admin.tiposervicios.update')->middleware('auth','can:admin.tiposervicios.update');
Route::put('/admin/tiposervicios/{id_caja}/dar-de-baja', [App\Http\Controllers\TipoServicioController::class, 'darDeBaja'])->name('admin.tiposervicios.darDeBaja')->middleware('auth','can:admin.tiposervicios.darDeBaja');
Route::put('/admin/tiposervicios/{id_caja}/restaurar', [App\Http\Controllers\TipoServicioController::class, 'restaurar'])->name('admin.tiposervicios.restaurar')->middleware('auth','can:admin.tiposervicios.restaurar');
Route::delete('/admin/tiposervicios/{id_caja}', [App\Http\Controllers\TipoServicioController::class, 'destroy'])->name('admin.tiposervicios.destroy')->middleware('auth','can:admin.tiposervicios.destroy');

//rutas para Viviendas, SOLO TIENE ACCESO EL ADMINISTRADOR Y EL EJECUTIVO

Route::get('/admin/viviendas', [App\Http\Controllers\ViviendaController::class, 'index'])->name('admin.viviendas.index')->middleware('auth','can:admin.viviendas.index');
Route::get('/admin/viviendas/{id_vivienda}', [App\Http\Controllers\ViviendaController::class, 'show'])->name('admin.viviendas.show')->middleware('auth','can:admin.viviendas.show');
Route::get('/admin/viviendas/{id_vivienda}/edit', [App\Http\Controllers\ViviendaController::class, 'edit'])->name('admin.viviendas.edit')->middleware('auth','can:admin.viviendas.edit');
Route::put('/admin/viviendas/{id_vivienda}', [App\Http\Controllers\ViviendaController::class, 'update'])->name('admin.viviendas.update')->middleware('auth','can:admin.viviendas.update');
Route::delete('/admin/viviendas/{id_vivienda}', [App\Http\Controllers\ViviendaController::class, 'destroy'])->name('admin.viviendas.destroy')->middleware('auth','can:admin.viviendas.destroy');

//rutas para Contratos, SOLO TIENE ACCESO EL ADMINISTRADOR Y EL EJECUTIVO
Route::get('/admin/contratos/search', [App\Http\Controllers\ContratoController::class, 'searchcontrato'])->name('admin.contratos.searchcontrato')->middleware('auth','can:admin.contratos.searchcontrato');
Route::get('/admin/contratos/searchvivienda', [App\Http\Controllers\ContratoController::class, 'searchVivienda'])->name('admin.contratos.searchvivienda')->middleware('auth','can:admin.contratos.searchvivienda');
Route::get('admin/contrato/ultimo-numero/{id_tipocon}', [App\Http\Controllers\ContratoController::class, 'obtenerUltimoNumero'])->name('admin.contratos.obtenerUltimoNumero')->middleware('auth','can:admin.contratos.obtenerUltimoNumero');
Route::get('/admin/contratos', [App\Http\Controllers\ContratoController::class, 'index'])->name('admin.contratos.index')->middleware('auth','can:admin.contratos.index');
Route::get('/admin/contratos/baja', [App\Http\Controllers\ContratoController::class, 'baja'])->name('admin.contratos.baja')->middleware('auth','can:admin.contratos.baja');
Route::get('/admin/contratos/create', [App\Http\Controllers\ContratoController::class, 'create'])->name('admin.contratos.create')->middleware('auth','corte.abierto','can:admin.contratos.create');
Route::post('/admin/contratos/create', [App\Http\Controllers\ContratoController::class, 'store'])->name('admin.contratos.store')->middleware('auth','corte.abierto','can:admin.contratos.store');
Route::get('/admin/contratos/{id}/pagar', [App\Http\Controllers\PagoController::class, 'contrato'])->name('admin.contratos.pagar')->middleware('auth','corte.abierto','can:admin.contratos.pagar');
Route::post('/admin/contratos/pagar', [App\Http\Controllers\PagoController::class, 'pagarcontrato'])->name('admin.contratos.pagarcontrato')->middleware('auth','corte.abierto','can:admin.contratos.pagarcontrato');
Route::get('/admin/contratos/{id_contrato}', [App\Http\Controllers\ContratoController::class, 'show'])->name('admin.contratos.show')->middleware('auth','can:admin.contratos.show');
Route::get('/admin/contratos/imprimir/{id_contrato}', [App\Http\Controllers\ContratoController::class, 'imprimir'])->name('admin.contratos.imprimir')->middleware('auth','can:admin.contratos.imprimir');
Route::get('/admin/contratos/baja/{id_contrato}', [App\Http\Controllers\ContratoController::class, 'showbaja'])->name('admin.contratos.showbaja')->middleware('auth','can:admin.contratos.showbaja');
Route::get('/admin/contratos/{id_contrato}/edit', [App\Http\Controllers\ContratoController::class, 'edit'])->name('admin.contratos.edit')->middleware('auth','can:admin.contratos.edit');
Route::put('/admin/contratos/{id_contrato}', [App\Http\Controllers\ContratoController::class, 'update'])->name('admin.contratos.update')->middleware('auth','can:admin.contratos.update');
Route::put('/admin/contratos/{id_contrato}/dar-de-baja', [App\Http\Controllers\ContratoController::class, 'darDeBaja'])->name('admin.contratos.darDeBaja')->middleware('auth','can:admin.contratos.darDeBaja');
Route::put('/admin/contratos/{id_contrato}/restaurar', [App\Http\Controllers\ContratoController::class, 'restaurar'])->name('admin.contratos.restaurar')->middleware('auth','can:admin.contratos.restaurar');
Route::delete('/admin/contratos/{id_contrato}', [App\Http\Controllers\ContratoController::class, 'destroy'])->name('admin.contratos.destroy')->middleware('auth','can:admin.contratos.destroy');
Route::delete('/admin/contratos/cancelar/{id_contrato}', [App\Http\Controllers\ContratoController::class, 'cancelarPago'])->name('admin.contratos.cancelarPago')->middleware('auth','can:admin.contratos.cancelarPago');

//rutas para servicios, SOLO TIENE ACCESO EL ADMINISTRADOR Y EL EJECUTIVO
Route::get('/admin/servicios', [App\Http\Controllers\ServicioController::class, 'index'])->name('admin.servicios.index')->middleware('auth','can:admin.servicios.index');
Route::get('/admin/servicios/realizado', [App\Http\Controllers\ServicioController::class, 'realizado'])->name('admin.servicios.realizado')->middleware('auth','can:admin.servicios.realizado');
Route::get('/admin/servicios/create', [App\Http\Controllers\ServicioController::class, 'create'])->name('admin.servicios.create')->middleware('auth','corte.abierto','can:admin.servicios.create');
Route::get('/admin/servicios/contratos/{id_contrato}', [App\Http\Controllers\ServicioController::class, 'obtenerContrato'])->name('admin.servicios.contratos.obtenerContrato')->middleware('auth','corte.abierto','can:admin.servicios.contratos.obtenerContrato');
Route::post('/admin/servicios/pagar', [App\Http\Controllers\PagoController::class, 'pagarservicio'])->name('admin.servicios.pagarservicio')->middleware('auth','corte.abierto','can:admin.servicios.pagarservicio');
Route::get('/admin/servicios/{id_servicio}', [App\Http\Controllers\ServicioController::class, 'show'])->name('admin.servicios.show')->middleware('auth','can:admin.servicios.show');
Route::get('/admin/servicios/imprimir/{id_servicio}', [App\Http\Controllers\ServicioController::class, 'imprimir'])->name('admin.servicios.imprimir')->middleware('auth','can:admin.servicios.imprimir');
Route::get('/admin/servicios/{id_servicio}/edit', [App\Http\Controllers\ServicioController::class, 'edit'])->name('admin.servicios.edit')->middleware('auth','can:admin.servicios.edit');
Route::put('/admin/servicios/{id_servicio}', [App\Http\Controllers\ServicioController::class, 'update'])->name('admin.servicios.update')->middleware('auth','can:admin.servicios.update');
Route::get('/admin/servicios/showrealizados/{id_servicio}', [App\Http\Controllers\ServicioController::class, 'showrealizados'])->name('admin.servicios.showrealizados')->middleware('auth','can:admin.servicios.showrealizados');
Route::delete('/admin/servicios/{id_servicio}', [App\Http\Controllers\ServicioController::class, 'destroy'])->name('admin.servicios.destroy')->middleware('auth','can:admin.servicios.destroy');

//rutas Adeudos, SOLO TIENE ACCESO EL COBRADOR Y EL EJECUTIVO
Route::get('/admin/adeudos', [App\Http\Controllers\AdeudoController::class, 'index'])->name('admin.adeudos.index')->middleware('auth','corte.abierto','can:admin.adeudos.index');
Route::get('/admin/adeudos/recibo', [App\Http\Controllers\AdeudoController::class, 'recibos'])->name('admin.adeudos.recibo')->middleware('auth','corte.abierto','can:admin.adeudos.recibo');
Route::get('/admin/adeudos/contratos/{id_contrato}', [App\Http\Controllers\AdeudoController::class, 'obtenerContratoSolo'])->name('admin.adeudos.contratos.obtenerContratoSolo')->middleware('auth','can:admin.adeudos.contratos.obtenerContratoSolo');
Route::get('/admin/adeudos/lista/{id_contrato}', [App\Http\Controllers\AdeudoController::class, 'obtenerAdeudosSolo'])->name('admin.adeudos.lista.obtenerAdeudosSolo')->middleware('auth','can:admin.adeudos.lista.obtenerAdeudosSolo');
Route::get('/admin/adeudos/{id_contrato}/pagar', [App\Http\Controllers\AdeudoController::class, 'contrato'])->name('admin.adeudos.pagar')->middleware('auth','corte.abierto','can:admin.adeudos.pagar');
Route::post('/admin/adeudos/pagar', [App\Http\Controllers\PagoController::class, 'pagardeuda'])->name('admin.adeudos.pagardeuda')->middleware('auth','corte.abierto','can:admin.adeudos.pagardeuda');
Route::get('/admin/adeudos/imprimir/{id_pago}', [App\Http\Controllers\AdeudoController::class, 'imprimir'])->name('admin.adeudos.imprimir')->middleware('auth','corte.abierto','can:admin.adeudos.imprimir');
Route::delete('/admin/adeudos/{id_pago}', [App\Http\Controllers\AdeudoController::class, 'destroy'])->name('admin.adeudos.destroy')->middleware('auth','can:admin.adeudos.destroy');

//rutas para corte de egresos, SOLO TIENE ACCESO EL COBRADOR Y EL EJECUTIVO
Route::get('/admin/egresos', [App\Http\Controllers\EgresoController::class, 'index'])->name('admin.egresos.index')->middleware('auth','corte.abierto','can:admin.egresos.index');
Route::get('/admin/egresos/todos', [App\Http\Controllers\EgresoController::class, 'todos'])->name('admin.egresos.todos')->middleware('auth','can:admin.egresos.todos');
Route::get('/admin/egresos/create', [App\Http\Controllers\EgresoController::class, 'create'])->name('admin.egresos.create')->middleware('auth','corte.abierto','can:admin.egresos.create');
Route::post('/admin/egresos/create', [App\Http\Controllers\EgresoController::class, 'store'])->name('admin.egresos.store')->middleware('auth','corte.abierto','can:admin.egresos.store');
Route::get('/admin/egresos/{id}', [App\Http\Controllers\EgresoController::class, 'show'])->name('admin.egresos.show')->middleware('auth','can:admin.egresos.show');
Route::get('/admin/egresos/{id}/edit', [App\Http\Controllers\EgresoController::class, 'edit'])->name('admin.egresos.edit')->middleware('auth','can:admin.egresos.edit');
Route::put('/admin/egresos/{id_egreso}', [App\Http\Controllers\EgresoController::class, 'update'])->name('admin.egresos.update')->middleware('auth','can:admin.egresos.update');
Route::delete('/admin/egresos/{id_egreso}', [App\Http\Controllers\EgresoController::class, 'destroy'])->name('admin.egresos.destroy')->middleware('auth','can:admin.egresos.destroy');

//rutas para corte de caja, TIENE ACCESO EL COBRADOR Y EL EJECUTIVO
Route::get('/admin/cortecaja', [App\Http\Controllers\CorteCajaController::class, 'index'])->name('admin.cortecaja.index')->middleware('auth','can:admin.cortecaja.index');
Route::get('/admin/cortecaja/aperturar', [App\Http\Controllers\CorteCajaController::class, 'create'])->name('admin.cortecaja.create')->middleware('auth','can:admin.cortecaja.create');
Route::put('/admin/cortecaja/cancelar', [App\Http\Controllers\CorteCajaController::class, 'cancelar'])->name('admin.cortecaja.cancelar')->middleware('auth','can:admin.cortecaja.cancelar');
Route::post('/admin/cortecaja/create', [App\Http\Controllers\CorteCajaController::class, 'store'])->name('admin.cortecaja.store')->middleware('auth','can:admin.cortecaja.store');
Route::get('/admin/cortecaja/cerrar', [App\Http\Controllers\CorteCajaController::class, 'edit'])->name('admin.cortecaja.edit')->middleware('auth','can:admin.cortecaja.edit');
Route::get('/admin/cortecaja/{id_corte}', [App\Http\Controllers\CorteCajaController::class, 'show'])->name('admin.cortecaja.show')->middleware('auth','can:admin.cortecaja.show');
Route::put('/admin/cortecaja/{id_corte}', [App\Http\Controllers\CorteCajaController::class, 'update'])->name('admin.cortecaja.update')->middleware('auth','can:admin.cortecaja.update');
Route::delete('/admin/cortecaja/{id}', [App\Http\Controllers\CorteCajaController::class, 'destroy'])->name('admin.cortecaja.destroy')->middleware('auth','can:admin.cortecaja.destroy');
Route::get('/admin/cortecaja/imprimir/{id_corte}', [App\Http\Controllers\CorteCajaController::class, 'imprimir'])->name('admin.cortecaja.imprimir')->middleware('auth','can:admin.cortecaja.imprimir');

