@extends('adminlte::page')

@section('content_header')
<h1><b>Adeudos / Buscar Adeudos</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Datos del Contrato</h3>
                <!-- /.card-tools -->

                <div class="card-tools">
                    <a href="{{ url('admin/adeudos/recibo') }}" class="btn btn-primary">Mostrar Recibos</a>
                </div>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-10">
                        <label for=""> Buscar Contrato </label>
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                            </div>

                            <select id="select_contrato" class="form-control select2 ">
                                <option value="">Buscar contrato</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="" id="contenido_contrato" style="display: none;">
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Contribuyente</b></h5>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Tipo Contribuyente</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                    </div>
                                    <input type="text" id="tipo" class="form-control" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Contrato </label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Nombre del contribuyente </label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" id="nombre" class="form-control"
                                        placeholder="Vivienda relacionada..." disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">CURP o RFC</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    </div>
                                    <input type="text" id="curp_rfc" class="form-control" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Telefono</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input type="text" id="telefono" class="form-control"
                                        placeholder="Vivienda relacionada..." disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos de la vivienda</b></h5>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Calle</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-road"></i></span>
                                    </div>
                                    <input type="text" id="calle" class="form-control"
                                        placeholder="Vivienda relacionada..." disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Número de casa</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                    </div>
                                    <input type="text" id="numero_casa" class="form-control" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Barrio</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-location-dot"></i></span>
                                    </div>
                                    <input type="text" id="barrio" class="form-control" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Descripción</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-home"></i></span>
                                    </div>
                                    <input type="text" id="descripcion" class="form-control" disabled>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="form-group text-center">
                        <a id="btn_pagar" data-url="{{ route('admin.adeudos.pagar', ':id') }}" href="#"
                            class="btn btn-success disabled" aria-disabled="true">
                            Pagar
                        </a>
                        <a href="{{ route('admin.adeudos.index') }}" class="btn btn-secondary">Cancelar</a>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Adeudos Pendiente del contrato</b></h5>
                        </div>

                        <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                            <thead>
                                <tr>
                                    <th style="text-align:center">Nro</th>
                                    <th style="text-align:center">Mes deuda</th>
                                    <th style="text-align:center">Monto</th>
                                    <th style="text-align:center">Saldo</th>
                                    <th style="text-align:center">Estado</th>
                                </tr>
                            </thead>

                            <tbody id="tabla_adeudos_body">
                                {{-- Inicialmente vacío. Se llenará por AJAX --}}
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Seleccione un contrato para ver sus adeudos
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <hr>


                    </div>

                </div>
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

        /* Hace que select2 se comporte como form-control dentro de input-group */
        .input-group>.select2-container {
            flex: 1 1 auto !important;
            width: 1% !important;
            /* truco bootstrap para que se estire */
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            /* igual al input-group */
            display: flex !important;
            align-items: center !important;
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
            $('.select2').on('change', function () {
                let id_contrato = $(this).val();
                if (!id_contrato) return;

                // setear link de pagar con el id elegido
                let plantilla = $("#btn_pagar").data("url");  // ".../admin/adeudos/:id/pagar"
                let urlFinal = plantilla.replace(':id', id_contrato);

                $("#btn_pagar")
                    .removeClass("disabled")
                    .attr("aria-disabled", "false")
                    .attr("href", urlFinal);

                // ...tu ajax para traer contrato
                $.ajax({
                    url: "{{ url('/admin/adeudos/contratos') }}/" + id_contrato,
                    type: "GET",
                    success: function (resp) {
                        let contratos = resp.contratos;
                        let vivi = resp.vivienda;

                        $("#contenido_contrato").css('display', 'block');
                        $("#buscar_contrato").val(contratos.contrato);
                        $("#id_contrato").val(contratos.id_contrato);
                        $("#tipocontrato").val(contratos.id_tipocon);
                        $("#tipo").val(vivi.contribuyente.tipo);
                        $("#nombre").val(vivi.contribuyente.nombre);
                        const curp = (vivi.contribuyente.curp || "").trim();
                        const rfc = (vivi.contribuyente.rfc || "").trim();
                        $("#curp_rfc").val(curp || rfc || "");
                        $("#telefono").val(vivi.contribuyente.telefono);
                        $("#calle").val(vivi.calle);
                        $("#numero_casa").val(vivi.numero_casa);
                        $("#barrio").val(vivi.barrio);
                        $("#descripcion").val(vivi.descripcion);
                        $("#nombre_vivienda_mostrar").val(resp.nombre_vivienda);

                        cargarAdeudos(id_contrato);
                    }
                });
            });


            // ==========================
            // AJAX 2: TRAER ADEUDOS
            // ==========================
            function cargarAdeudos(id_contrato) {
                $.ajax({
                    url: "{{ url('/admin/adeudos/lista') }}/" + id_contrato,
                    type: "GET",
                    success: function (resp) {

                        let adeudos = resp.adeudos;
                        let $tbody = $("#tabla_adeudos_body");
                        $tbody.empty();

                        if (!adeudos || adeudos.length === 0) {
                            $tbody.append(`
                                                                            <tr>
                                                                                <td colspan="6" style="text-align:center">
                                                                                    No hay adeudos para este contrato
                                                                                </td>
                                                                            </tr>
                                                                        `);
                            return;
                        }

                        adeudos.forEach((adeudo, index) => {
                            $tbody.append(`
                                                                            <tr>
                                                                                <td style="text-align:center">${index + 1}</td>
                                                                                <td>${adeudo.mes_anio ?? ''}</td>
                                                                                <td>${adeudo.monto ?? 0}</td>
                                                                                <td>${adeudo.saldo ?? 0}</td>
                                                                                <td>${adeudo.estado ?? ''}</td>
                                                                            </tr>
                                                                        `);
                        });
                    },
                    error: function () {
                        alert("No se pudo obtener los adeudos del contrato");
                    }
                });
            }
        });
    </script>
    



@endsection