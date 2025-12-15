@extends('adminlte::page')
@auth
    @php
        $user = auth()->user();

        // ✅ Detectar admin con Spatie
        $esAdmin = method_exists($user, 'hasRole') && $user->hasRole('ADMINISTRADOR');
        // si tu rol se llama 'admin' en minúsculas, cambia a ->hasRole('admin')

        // ✅ Revisar si corte está abierto (solo no-admin)
        $corteAbierto = true;
        if (!$esAdmin && $user->id_caja) {
            $corteAbierto = \App\Models\CorteCaja::where('id_caja', $user->id_caja)
                ->where('user_id', $user->id)
                ->whereNull('fecha_cierre')
                ->exists();
        }
    @endphp
@endauth
@section(section: 'content_header')
<h1><b>Bienvenido</b></h1>
@stop

@section('content')
<div class="row">
    @auth
        @if(!$esAdmin && !$corteAbierto)
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ url('admin/cortecaja/aperturar') }}">
                                <img src="{{ url('images/caja-registradora.gif') }}" width="100%" alt="imagen">
                            </a>
                        </div>
                        <div class="col-md-9" style="margin-top: 5px">
                            <h5><b>Aperturar</b></h5>
                            <h5><b>Caja</b></h5>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        @if(!$esAdmin && $corteAbierto)
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ url('admin/cortecaja/cerrar') }}">
                                <img src="{{ url('images/cerrado.gif') }}" width="100%" alt="imagen">
                            </a>
                        </div>
                        <div class="col-md-9" style="margin-top: 5px">
                            <h5><b>Hacer</b></h5>
                            <h5><b>Corte de caja</b></h5>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ url('admin/egresos/create') }}">
                                <img src="{{ url('images/devolucion-de-dinero.gif') }}" width="100%" alt="imagen">
                            </a>
                        </div>
                        <div class="col-md-9" style="margin-top: 5px">
                            <h5><b>Registrar</b></h5>
                            <h5><b>Egreso</b></h5>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endauth


    @unlessrole('ADMINISTRADOR')

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/adeudos') }}">
                        <img src="{{ url('images/factura-de-agua.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Pagar</b></h5>
                    <h5><b>Recibo</b></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/contratos/create') }}">
                        <img src="{{ url('images/crear-contrato.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Nuevo</b></h5>
                    <h5><b>Contrato</b></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/servicios/create') }}">
                        <img src="{{ url('images/servicios-agua.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Nuevo</b></h5>
                    <h5><b>Servicio</b></h5>
                </div>
            </div>
        </div>
    </div>
    @endrole
    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/servicios') }}">
                        <img src="{{ url('images/esperando.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Servicios</b></h5>
                    <h5><b>Pendientes</b></h5>
                    {{ $total_servicios }} servicios
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/contratos') }}">
                        <img src="{{ url('images/contrato.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Contratos</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_contratos }} contratos
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/contribuyentes') }}">
                        <img src="{{ url('images/contribuyente.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Contribuyentes</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_contribuyentes }} Contribuyentes
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/viviendas') }}">
                        <img src="{{ url('images/viviendas.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Viviendas</b></h5>
                    <h5><b>registradas</b></h5>
                    {{ $total_viviendas }} Vivienda(s)
                </div>
            </div>
        </div>
    </div>

    @role('ADMINISTRADOR')

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/roles') }}">
                        <img src="{{ url('images/empleados.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Roles</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_roles }} Roles
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/usuarios') }}">
                        <img src="{{ url('images/empleado.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Usuarios</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_usuarios }} Usuarios
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/cajas') }}">
                        <img src="{{ url('images/caja-cobro.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Cajas de cobro</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_cajas }} Cajas de cobro
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/tiposcontratos') }}">
                        <img src="{{ url('images/tipos_contratos.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Tipos de Contratos</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_tiposcontratos }} Tipos
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6 col-12">
        <div class="info-box zoomP">
            <div class="row">
                <div class="col-md-3">
                    <a href="{{ url('admin/tiposervicios') }}">
                        <img src="{{ url('images/servicios.gif') }}" width="100%" alt="imagen">
                    </a>
                </div>
                <div class="col-md-9" style="margin-top: 5px">
                    <h5><b>Tipos de servicios</b></h5>
                    <h5><b>registrados</b></h5>
                    {{ $total_tiposcontratos }} Tipos
                </div>
            </div>
        </div>
    </div>
@endrole





</div>
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Total de ingresos al mes</h3>
            </div>
            <div class="card-body">
                <div>
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Total de contratos al año</h3>
            </div>
            <div class="card-body">
                <div>
                    <canvas id="myChart2"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
@endsection

@section('js')
    @php
        $meses = array_fill(1, 12, 0);
        $suma_pagos = array_fill(1, 12, 0);
        foreach ($pagos as $pago) {
            $fecha = strtotime($pago['fecha_pago']);
            $mes = date('m', $fecha);
            $meses[(int) $mes]++;
            $suma_pagos[(int) $mes] += $pago['monto_cobrado'];
        }
        $reporte_prestamos = implode(',', $suma_pagos)

    @endphp
    @push('js')
        <script>
            var meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
            var datos = [{{ $reporte_prestamos }}]; // pon 12 si quieres todo el año

            var ctx = document.getElementById('myChart').getContext('2d');

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: meses,
                    datasets: [{
                        label: '$MXM',
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        data: datos,
                        borderWidth: 1,
                        fill: true
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{
                            ticks: { beginAtZero: true }
                        }]
                    }
                }
            });
        </script>


    @endpush
    @php
        $conteo_contratos_por_anio = [];

        foreach ($contratos as $contrato) {
            $timestamp = strtotime($contrato['fecha_inicio']);
            $anio = date('Y', $timestamp);

            $conteo_contratos_por_anio[$anio] = ($conteo_contratos_por_anio[$anio] ?? 0) + 1;
        }

        // ✅ ordenar años 2021, 2022, 2023...
        ksort($conteo_contratos_por_anio);

        $reporte_conteo = implode(',', $conteo_contratos_por_anio);
        $etiquetas_anios = implode(',', array_keys($conteo_contratos_por_anio));

    @endphp
    <script>
        var meses = [{{$etiquetas_anios}}];
        var datos2 = [{{$reporte_conteo}}];
        var ctx2 = document.getElementById('myChart2');
        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: meses,
                datasets: [{
                    label: 'Total de contratos al año',
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    data: datos2,
                    borderWidth: 1,
                    fill: true
                }]
            },
            options: {
                scales: {
                    yAxes: [{
                        ticks: { beginAtZero: true }
                    }]
                }
            }
        });
    </script>
    @if(session('pdf_corte_id'))
        <script>
            // abre el PDF en otra pestaña
            window.open("{{ route('admin.cortecaja.imprimir', session('pdf_corte_id')) }}", "_blank");
        </script>
    @endif

@endsection