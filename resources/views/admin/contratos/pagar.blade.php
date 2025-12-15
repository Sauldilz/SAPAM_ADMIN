@extends('adminlte::page')

@section('classes_body', 'sidebar-collapse layout-top-nav')

@section('content_header')
<h1><b>Contrato / Nuevo Contrato</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-9">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Llene los datos del formulario </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ url('admin/contratos/pagar') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Servicio</b></h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Contrato </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                                            </div>
                                            <input value='{{ $contratos->contrato }}' type="text" class="form-control"
                                                placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="id_contrato"
                                                value="{{ $contratos->id_contrato }}">

                                        </div>
                                        @error('id_contrato')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Descripcion del Servicio </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-circle-info"></i></span>
                                            </div>
                                            <input value='CONTRATO NUEVO' type="text" class="form-control"
                                                placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="descripcion" value="CONTRATO NUEVO">

                                        </div>
                                        @error('descripcion')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Costo</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input value='{{ $contratos->tipoContrato->costo_fijo }}' id="costo_fijo1"
                                                type="number" step="0.01" min="0" class="form-control"
                                                placeholder="Costo del servicio..." disabled>
                                            <input type="hidden" name="costo"
                                                value='{{ $contratos->tipoContrato->costo_fijo }}' id="costo_fijo2">
                                            <input type="hidden" name="monto_cobrado"
                                                value='{{ $contratos->tipoContrato->costo_fijo }}' id="costo_fijo2">

                                        </div>
                                        @error('costo')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Pago</b></h5>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tipo de Pago</label><b>(*)</b>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-money-bill"></i></span>
                                            <select name="metodo_pago" class="form-control" id="tipo_pago" required>
                                                <option value="Efectivo">Efectivo</option>
                                                <option value="Transferencia">Transferencia</option>
                                            </select>
                                        </div>
                                        @error('metodo_pago')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Monto </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input name="monto_recibido" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('monto_recibido')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Cambio </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input name="cambio2" type="number" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="cambio">
                                        </div>
                                        @error('cambio')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="">Observaciones / Referencia</label><b>(*)</b>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                                    </div>
                                                    <textarea name="observaciones" class="form-control" rows="2"
                                                        placeholder="Escriba aquí..."></textarea>
                                                    <input type="hidden" name="concepto_pago" value="CONTRATO">

                                                </div>
                                                @error('observaciones')
                                                    <small style="color: red">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group text-center">
                        <button type="submit" class="btn btn-success">Pagar</button>
                    </div>
                </form>

                <form action="{{url('admin/contratos/cancelar', $contratos->id_contrato)}}" method="POST"
                    id="miFormulario{{ $contratos->id_contrato }}">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="preguntar{{ $contratos->id_contrato }}(event)"
                        class="btn btn-danger btn-sm">
                        Cancelar <i class="fas fa-trash"></i>
                    </button>
                </form>
                <form id="cancelAuto" action="{{ url('admin/contratos/cancelar', $contratos->id_contrato) }}"
                    method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>

                <script>
                    function preguntar{{ $contratos->id_contrato }}(event) {
                        event.preventDefault();
                        Swal.fire({
                            title: '¿Desea Cancelar el pago y Eliminar este contrato?',
                            icon: 'question',
                            showDenyButton: true,
                            confirmButtonText: 'Confirmar',
                            confirmButtonColor: '#a5161d',
                            denyButtonColor: '#270a0a',
                            denyButtonText: 'Cancelar',
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('miFormulario{{ $contratos->id_contrato }}').submit();
                            }
                        });
                    }
                </script>

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@stop
@section('css')
    <style>
        .main-header {
            display: none !important;
        }
    </style>

    <style>
        body {
            background-color: #454d55 !important;
        }

        .content-wrapper,
        .content {
            background-color: #454d55 !important;
            color: #ffffff !important;
        }

        .card,
        .card-body,
        .card-header,
        .main-header {
            background-color: #343a40 !important;
            color: #ffffff !important;
        }

        .form-control,
        .input-group-text,
        select {
            background-color: #343a40 !important;
            color: #fff !important;
            border-color: #555 !important;
        }

        textarea {
            background-color: #3a3a3a !important;
            color: #fff !important;
            border-color: #555 !important;
        }

        label {
            color: #e0e0e0 !important;
        }
    </style>
@endsection



@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const inputCosto = document.getElementById('costo_fijo2');
            const inputmonto_recibido = document.querySelector('input[name="monto_recibido"]');
            const inputCambio = document.querySelector('input[name="cambio"]');
            const inputCambio2 = document.querySelector('input[name="cambio2"]');

            function calcularCambio() {
                const costo = parseFloat(inputCosto.value) || 0;
                const monto_recibido = parseFloat(inputmonto_recibido.value) || 0;
                let cambio = monto_recibido - costo;

                if (cambio < 0) cambio = 0;

                inputCambio.value = cambio.toFixed(2);
                inputCambio2.value = cambio.toFixed(2);
            }
            // 3. Asignar Evento 'input' para cálculo en tiempo real
            inputmonto_recibido.addEventListener('input', calcularCambio);

            // Inicializa el cálculo al cargar la página
            calcularCambio();
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.querySelector('form[action="{{ url('admin/contratos/pagar') }}"]');
            const inputCosto = document.getElementById('costo_fijo2');
            const inputmonto_recibido = document.querySelector('input[name="monto_recibido"]');

            form.addEventListener('submit', function (event) {

                const costo = parseFloat(inputCosto.value) || 0;
                const monto_recibido = parseFloat(inputmonto_recibido.value) || 0;

                if (monto_recibido < costo) {
                    event.preventDefault();

                    Swal.fire({
                        icon: 'error',
                        title: 'Pago insuficiente',
                        text: 'El monto_recibido es menor que el costo del servicio. Falta por pagar.',
                        confirmButtonColor: '#d33',
                    });

                    return false;
                }
            });

        });
    </script>
    <script>
        history.pushState(null, null, location.href);

        window.onpopstate = function () {
            alertaSalidaActiva = false;
            document.getElementById('cancelAuto').submit();
        };

        let alertaSalidaActiva = true;


    </script>



@endsection