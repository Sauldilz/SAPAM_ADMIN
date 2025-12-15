@extends('adminlte::page')

@section('content_header')
<h1><b>Listado de Contratos que son baja</b></h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-danger mt-5">
            <div class="card-header">
                <h3 class="card-title">Contratos de baja</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('admin.contratos.baja') }}" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control"
                            placeholder="Buscar por nombre, RFC, CURP, teléfono, dirección...">
                        <button class="btn btn-primary" type="submit">
                            Buscar
                        </button>
                        @if(!empty($q))
                            <a href="{{ route('admin.contratos.baja') }}" class="btn btn-secondary">
                                Limpiar
                            </a>
                        @endif
                    </div>
                </form>
                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <th style="text-align: center">Nro</th>
                        <th style="text-align: center">Contrato</th>
                        <th style="text-align: center">Contribuyente</th>
                        <th style="text-align: center">Vivienda</th>
                        <th style="text-align: center">Comentarios</th>
                        <th style="text-align: center">Acción</th>
                    </thead>
                    <tbody>
                        @php $contador = ($contratos->currentPage() - 1) * $contratos->perPage() + 1; @endphp
                        @foreach ($contratos as $contrato)
                            <tr>
                                <td style="text-align: center">{{$contador++}}</td>
                                <td>{{$contrato->contrato}}</td>
                                <td>{{ $contrato->Vivienda->contribuyente->nombre }}</td>
                                <td>{{$contrato->Vivienda->calle}}</td>
                                <td>{{$contrato->comentarios ?? 'BAJA POR RETRASO DE PAGOS' }}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ url('admin/contratos/baja', $contrato->id_contrato) }}"
                                            style="border-radius: 4px 0px 0px 4px" class="btn btn-info btn-sm"><i
                                                class="fas fa-eye"></i></a>
                                        <a href="{{ url('admin/contratos/imprimir', $contrato->id_contrato) }}"
                                            style="border-radius: 0px 0px 0px 0px" class="btn btn-warning btn-sm"><i
                                                class="fas fa-print"></i></a>
                                        <form action="{{ url('admin/contratos/' . $contrato->id_contrato . '/restaurar')}}"
                                            method="POST" onclick="confirmarRestauracion{{$contrato->id_contrato}}(event)"
                                            id="formRestore{{ $contrato->id_contrato }}">
                                            @csrf
                                            {{-- Usaremos PUT o PATCH para la restauración, aunque POST es aceptable --}}
                                            @method('PUT')

                                            {{-- Cambia la clase y el icono --}}
                                            <button type="submit" class="btn btn-warning btn-sm"
                                                style="border-radius: 0px 0px 0px 0px">
                                                <i class="fas fa-undo"></i></button>
                                        </form>
                                        @role('ADMINISTRADOR')
                                        <form action="{{url('admin/contratos', $contrato->id_contrato)}}" method="post"
                                            onclick="preguntar{{$contrato->id_contrato}}(event)"
                                            id="miFormulario{{ $contrato->id_contrato }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                style="border-radius: 0px 4px 4px 0px"><i class="fas fa-trash"></i></button>
                                        </form>
                                        @endrole
                                        <script>
                                            function confirmarRestauracion{{ $contrato->id_contrato }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea restaurar esta contrato?',
                                                    text: 'El registro se moverá a la lista de contratos Activos.',
                                                    icon: 'warning',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Restaurar',
                                                    confirmButtonColor: '#28a745', // Color verde (éxito)
                                                    denyButtonColor: '#6c757d',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#formRestore{{ $contrato->id_contrato }}'); // Usa el nuevo ID
                                                        form.submit();
                                                    }
                                                });
                                            }
                                        </script>
                                        <script>
                                            function preguntar{{ $contrato->id_contrato }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea Eliminar este contrato?',
                                                    text: '',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Confirmar',
                                                    confirmButtonColor: '#a5161d',
                                                    denyButtonColor: '#270a0a',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#miFormulario{{ $contrato->id_contrato }}');
                                                        form.submit();
                                                    }
                                                });
                                            }
                                        </script>

                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
                <div class="mt-3 d-flex justify-content-center">
                    {{ $contratos->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>

            </div>
            <!-- /.card-body -->
        </div>

        <!-- /.card -->

    </div>
</div>

@stop
@section('css')
    <style>
        /* Fondo transparente y sin borde en el contenedo */
        #example1_wrapper .dt-buttons {
            background-color: transparent;
            box-shadow: none;
            border: none;
            display: flex;
            justify-content: center;
            /* Central los botones */
            gap: 10px;
            /* Espaciade entre botones */
            margin-bottom: 15px;
            /* Separaz botones de la tabla */
        }

        /* Estilo personalizado para los botones */
        #example1_wrapper .btn {
            color: #fff;
            /* Color del texto en blanco*/
            border-radius: 4px;
            /* Bordes redondeados*/
            padding: 5px 15px;
            /* Espaciado interne  */
            font-size: 14px;
            /* Iamaño de fuente  */

        }

        /* Colores por tipo de botón */
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-info {
            background-color: #17a2b8;
            border: none;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
            border: none;
        }

        .btn-default {
            background-color: #6e7176;
            color: #212529;
            border: none;
        }
    </style>



@endsection

@section('js')
    <script>
        $(function () {

            // DataTables (si SOLO quieres frontend)
            $("#example1").DataTable({
                paging: false,        // ⛔ quita paginación de DataTables
                searching: false,     // ⛔ quita buscador de DataTables
                info: false,          // ⛔ quita texto "Showing X to Y..."
                lengthChange: false,  // ⛔ quita "Mostrar X"
                dom: 'Bfrtip',        // ✅ solo botones + filtro (si quieres quitar filtro usa 'Brtip')
                responsive: true,
                autoWidth: false,
                language: {
                    emptyTable: "No hay información",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ Contribuyentes",
                    infoEmpty: "Mostrando 0 a 0 de 0 Contribuyentes",
                    infoFiltered: "(Filtrado de _MAX_ total Contribuyentes)",
                    lengthMenu: "Mostrar _MENU_ Contribuyentes",
                    loadingRecords: "Cargando...",
                    processing: "Procesando...",
                    search: "Buscador:",
                    zeroRecords: "Sin resultados encontrados",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior",
                    }
                },
                responsive: true,
                lengthChange: true,
                autoWidth: false,
                buttons: [
                    { text: '<i class="fas fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-default' },
                    { text: '<i class="fas fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-danger' },
                    { text: '<i class="fas fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-info' },
                    { text: '<i class="fas fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-success' },
                    { text: '<i class="fas fa-print"></i> IMPRIMIR', extend: 'print', className: 'btn btn-warning' },
                ]
            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
        });
    </script>
@endsection