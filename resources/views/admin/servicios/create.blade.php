@extends('adminlte::page')

@section('content_header')
<h1><b>Servicio / Nuevo Servicio</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Llene los datos del formulario </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <label>Buscar Contrato</label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>

                            </div>
                            <select id="select_contrato" class="form-control select2">
                                <option value="">Escribe para buscar...</option>
                            </select>


                        </div>
                    </div>


                </div>
                <hr>
                <form action="{{ route('admin.servicios.pagarservicio') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Servicio</b></h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Contrato </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-invoice"></i></span>
                                            </div>
                                            <input type="text" id="buscar_contrato" class="form-control"
                                                placeholder="Buscar contrato..." disabled>
                                            <input type="hidden" name="id_contrato" id="id_contrato">
                                            <input type="hidden" id="tipocontrato">
                                            <input type="hidden" id="id_vivienda">

                                        </div>
                                        @error('id_contrato')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="">Vivienda </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                            </div>
                                            <input type="text" id="nombre_vivienda_mostrar" class="form-control"
                                                placeholder="Vivienda relacionada..." disabled>
                                            <input type="hidden" name="id_vivienda" id="id_vivienda">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tipo de Servicio </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-hand-holding"></i></span>
                                            </div>
                                            <select name="id_tiposervicio" id="id_tiposervicio" class="form-control"
                                                required>
                                                <option value="">Seleccione...</option>
                                                @foreach ($tiposervicios as $tipo)
                                                    <option value="{{ $tipo->id_tiposervicio }}"
                                                        data-costo="{{ $tipo->costo_fijo }}"
                                                        data-tipocon="{{ $tipo->id_tipocon }}"
                                                        data-descripcion="{{ $tipo->descripcion }}">
                                                        {{ $tipo->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('id_tiposervicio')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Costo</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input id="costo_fijo1" type="number" step="0.01" min="0"
                                                class="form-control" placeholder="Costo del servicio..." disabled>
                                            <input type="hidden" name="costo" id="costo_fijo2">
                                            <input type="hidden" name="monto_cobrado" id="monto_cobrado">

                                        </div>
                                        @error('costo')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Fecha Programada</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-calendar-days"></i></span>
                                            </div>
                                            <input name="fecha_programada" type="date" class="form-control"
                                                value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required>
                                        </div>
                                        @error('fecha_programada')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-9">
                                            <div class="form-group">
                                                <label for="">Descripción</label>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-info"></i></span>
                                                    </div>
                                                    <input id="descripcion" type="text" class="form-control"
                                                        placeholder="descripcion del servicio..." disabled>
                                                </div>
                                            </div>
                                        </div>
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
                                            <input type="hidden" name="concepto_pago" value="SERVICIO">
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
                                        <label for="">Cambio </label>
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
                        <a href="{{ route('admin.servicios.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Pagar</button>
                    </div>
                </form>
            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@stop
@section('css')
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    <style>
        .select2-container .select2-selection--single {
            height: 40px !important;
            /* background-color: #343a40 !important;
                                color: #fff !important; */
        }
    </style>


@endsection



@section('js')
    <script>
        $(function () {

            $('#select_contrato').select2({
                placeholder: 'Escribe contrato, contribuyente o calle...',
                minimumInputLength: 2,
                language: {
                    inputTooShort: function () {
                        return "Escribe al menos 2 caracteres";
                    },
                    noResults: function () {
                        return "No se encontraron resultados";
                    },
                    searching: function () {
                        return "Buscando...";
                    },
                    loadingMore: function () {
                        return "Cargando más resultados...";
                    },
                    errorLoading: function () {
                        return "No se pudieron cargar los resultados";
                    }
                },
                ajax: {
                    url: "{{ route('admin.contratos.searchcontrato') }}",
                    dataType: 'json',
                    delay: 250, // evita bombardear server mientras escribe
                    data: function (params) {
                        return {
                            q: params.term,  // texto buscado
                            page: params.page || 1
                        };
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: { more: data.more }
                        };
                    },
                    cache: true
                }
            });

            // cuando selecciona un contrato, tu lógica igual que antes:
            $('#select_contrato').on('change', function () {
                let id_contrato = $(this).val();
                if (!id_contrato) return;

                $.ajax({
                    url: "{{ url('/admin/servicios/contratos') }}/" + id_contrato,
                    type: 'GET',
                    success: function (resp) {
                        let contratos = resp.contratos;

                        $("#buscar_contrato").val(contratos.contrato);
                        $("#id_contrato").val(contratos.id_contrato);
                        $("#tipocontrato").val(contratos.id_tipocon);
                        $("#id_vivienda").val(contratos.id_vivienda);
                        $("#nombre_vivienda_mostrar").val(resp.nombre_vivienda);

                        filtrarServicios();
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const selectServicio = document.getElementById('id_tiposervicio');
            const inputCosto = document.getElementById('costo_fijo1');
            const inputCosto2 = document.getElementById('costo_fijo2');
            const inputmonto_cobrado = document.getElementById('monto_cobrado');
            const inputdescripcion = document.getElementById('descripcion');
            const inputMonto = document.querySelector('input[name="monto_recibido"]');
            const inputCambio = document.querySelector('input[name="cambio"]');
            const inputCambio2 = document.querySelector('input[name="cambio2"]');


            if (selectServicio.options.length > 0) {
                const costoInicial = selectServicio.options[selectServicio.selectedIndex].dataset.costo;
                const descripcioninicial = selectServicio.options[selectServicio.selectedIndex].dataset.descripcion;
                inputCosto.value = costoInicial ? parseFloat(costoInicial).toFixed(2) : '';
                inputCosto2.value = costoInicial ? parseFloat(costoInicial).toFixed(2) : '';
                inputmonto_cobrado.value = costoInicial ? parseFloat(costoInicial).toFixed(2) : '';
                inputdescripcion.value = descripcioninicial ? descripcioninicial : '';

            }

            selectServicio.addEventListener('change', function () {
                const costo = this.options[this.selectedIndex].dataset.costo;
                const descripcion = this.options[this.selectedIndex].dataset.descripcion;
                inputCosto.value = costo ? parseFloat(costo).toFixed(2) : '';
                inputCosto2.value = costo ? parseFloat(costo).toFixed(2) : '';
                inputmonto_cobrado.value = costo ? parseFloat(costo).toFixed(2) : '';
                inputdescripcion.value = descripcion ? descripcion : '';
                calcularCambio();
            });

            inputMonto.addEventListener('input', calcularCambio);

            function calcularCambio() {
                const costo = parseFloat(inputCosto.value) || 0;
                const monto = parseFloat(inputMonto.value) || 0;
                let cambio = monto - costo;

                if (cambio < 0) cambio = 0;

                inputCambio.value = cambio.toFixed(2);
                inputCambio2.value = cambio.toFixed(2);
            }
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.querySelector('form[action="{{ route('admin.servicios.pagarservicio') }}"]');
            const inputCosto = document.getElementById('costo_fijo2');
            const inputMonto = document.querySelector('input[name="monto_recibido"]');

            form.addEventListener('submit', function (event) {

                const costo = parseFloat(inputCosto.value) || 0;
                const monto = parseFloat(inputMonto.value) || 0;

                if (monto < costo) {
                    event.preventDefault();

                    Swal.fire({
                        icon: 'error',
                        title: 'Pago insuficiente',
                        text: 'El monto es menor que el costo del servicio. Falta por pagar.',
                        confirmButtonColor: '#d33',
                    });

                    return false;
                }
            });

        });
    </script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>


    <script>

        function filtrarServicios() {
            let tipoContrato = $("#tipocontrato").val();
            let select = $("#id_tiposervicio");
            25
            select.find("option").each(function () {
                let tipoServicioContrato = $(this).data("tipocon");

                // Comparación exacta
                if (tipoServicioContrato == tipoContrato) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });

            // Seleccionar el primer visible
            let visible = select.find("option:visible").first();
            if (visible.length) {
                visible.prop("selected", true);

                let costo = visible.data("costo");
                $("#costo_fijo1").val(costo);
                $("#costo_fijo2").val(costo);
                $("#monto_cobrado").val(costo);
            }
        }
    </script>

@endsection