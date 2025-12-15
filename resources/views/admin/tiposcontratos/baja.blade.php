@extends('adminlte::page')

@section('content_header')
<h1><b>Listado de tipos de contrato que son baja</b></h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-danger mt-5">
            <div class="card-header">
                <h3 class="card-title">Tipo de contratos de Baja</h3>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <th style="text-align: center">Nro</th>
                        <th style="text-align: center">Tipo</th>
                        <th style="text-align: center">Sigla</th>
                        <th style="text-align: center">Descripción </th>
                        <th style="text-align: center">Tarifa mensual</th>
                        <th style="text-align: center">Baja desde</th>
                        <th style="text-align: center">Acción</th>
                    </thead>
                    <tbody>
                        @php
                            $contador = 1;
                        @endphp
                        @foreach ($tiposcontratos_bajas as $tipocontrato)
                            <tr>
                                <td style="text-align: center">{{$contador++}}</td>
                                <td>{{$tipocontrato->nombre}}</td>
                                <td>{{$tipocontrato->sigla}}</td>
                                <td>{{$tipocontrato->descripcion}}</td>
                                <td>{{$tipocontrato->tarifa_mensual}}</td>
                                <td>{{$tipocontrato->updated_at}}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ url('admin/tiposcontratos/baja', $tipocontrato->id_tipocon) }}"
                                            style="border-radius: 4px 0px 0px 4px" class="btn btn-info btn-sm"><i
                                                class="fas fa-eye"></i></a>
                                        <form
                                            action="{{ url('admin/tiposcontratos/' . $tipocontrato->id_tipocon . '/restaurar')}}"
                                            method="POST"
                                            onclick="confirmarRestauracion{{$tipocontrato->id_tipocon}}(event)"
                                            id="formRestore{{ $tipocontrato->id_tipocon }}">
                                            @csrf
                                            {{-- Usaremos PUT o PATCH para la restauración, aunque POST es aceptable --}}
                                            @method('PUT')

                                            {{-- Cambia la clase y el icono --}}
                                            <button type="submit" class="btn btn-warning btn-sm"
                                                style="border-radius: 0px 0px 0px 0px">
                                                <i class="fas fa-undo"></i></button>
                                        </form>

                                        <form action="{{url('admin/tiposcontratos', $tipocontrato->id_tipocon)}}"
                                            method="post" onclick="preguntar{{$tipocontrato->id_tipocon}}(event)"
                                            id="miFormulario{{ $tipocontrato->id_tipocon }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                style="border-radius: 0px 4px 4px 0px"><i class="fas fa-trash"></i></button>
                                        </form>
                                        <script>
                                            function confirmarRestauracion{{ $tipocontrato->id_tipocon }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea restaurar esta tipocontrato?',
                                                    text: 'El registro se moverá a la lista de tipo de contratos Activos.',
                                                    icon: 'warning',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Restaurar',
                                                    confirmButtonColor: '#28a745', // Color verde (éxito)
                                                    denyButtonColor: '#6c757d',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#formRestore{{ $tipocontrato->id_tipocon }}'); // Usa el nuevo ID
                                                        form.submit();
                                                    }
                                                });
                                            }
                                        </script>
                                        <script>
                                            function preguntar{{ $tipocontrato->id_tipocon }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea Eliminar este tipo de contrato?',
                                                    text: '',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Confirmar',
                                                    confirmButtonColor: '#a5161d',
                                                    denyButtonColor: '#270a0a',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#miFormulario{{ $tipocontrato->id_tipocon }}');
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
            </div>
        </div>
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
            $("#example1").DataTable({
                "pageLength": 5,
                // Agregamos 'B' al 'dom' para asegurarnos de que el contenedor de botones se cree
                "dom": 'lBfrtip',
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ tiposcontratos",
                    "infoEmpty": "Mostrando 0 a 0 de 0 tiposcontratos",
                    "infoFiltered": "(Filtrado de _MAX_ total tiposcontratos)",
                    "lengthMenu": "Mostrar _MENU_ tiposcontratos",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscador:",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior",
                    }
                },
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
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