@extends('adminlte::page')

@section('content_header')
<h1><b>Listado de tipos de Servicios que son baja</b></h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-danger mt-5">
            <div class="card-header">
                <h3 class="card-title">Tipo de Servicios de Baja</h3>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <th style="text-align: center">Nro</th>
                        <th style="text-align: center">Nombre del Servicio</th>
                        <th style="text-align: center">Para </th>
                        <th style="text-align: center">Costo Fijo</th>
                        <th style="text-align: center">Descripción </th>
                        <th style="text-align: center">Baja desde</th>
                        <th style="text-align: center">Acción</th>
                    </thead>
                    <tbody>
                        @php
                            $contador = 1;
                        @endphp
                        @foreach ($tiposervicio_bajas as $tiposervicio)
                            <tr>
                                <td style="text-align: center">{{$contador++}}</td>
                                <td>{{$tiposervicio->nombre}}</td>
                                <td>{{ $tiposervicio->tipoContrato->nombre }}</td>
                                <td>{{$tiposervicio->costo_fijo}}</td>
                                <td>{{$tiposervicio->descripcion}}</td>
                                <td>{{$tiposervicio->updated_at}}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ url('admin/tiposervicios/baja', $tiposervicio->id_tiposervicio) }}"
                                            style="border-radius: 4px 0px 0px 4px" class="btn btn-info btn-sm"><i
                                                class="fas fa-eye"></i></a>
                                        <form
                                            action="{{ url('admin/tiposervicios/' . $tiposervicio->id_tiposervicio . '/restaurar')}}"
                                            method="POST"
                                            onclick="confirmarRestauracion{{$tiposervicio->id_tiposervicio}}(event)"
                                            id="formRestore{{ $tiposervicio->id_tiposervicio }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-warning btn-sm"
                                                style="border-radius: 0px 0px 0px 0px">
                                                <i class="fas fa-undo"></i></button>
                                        </form>

                                        <form action="{{url('admin/tiposervicios', $tiposervicio->id_tiposervicio)}}"
                                            method="post" onclick="preguntar{{$tiposervicio->id_tiposervicio}}(event)"
                                            id="miFormulario{{ $tiposervicio->id_tiposervicio }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                style="border-radius: 0px 4px 4px 0px"><i class="fas fa-trash"></i></button>
                                        </form>
                                        <script>
                                            function confirmarRestauracion{{ $tiposervicio->id_tiposervicio }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea restaurar esta tiposervicio?',
                                                    text: 'El registro se moverá a la lista de tipo de servicios Activos.',
                                                    icon: 'warning',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Restaurar',
                                                    confirmButtonColor: '#28a745', // Color verde (éxito)
                                                    denyButtonColor: '#6c757d',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#formRestore{{ $tiposervicio->id_tiposervicio }}'); // Usa el nuevo ID
                                                        form.submit();
                                                    }
                                                });
                                            }
                                        </script>
                                        <script>
                                            function preguntar{{ $tiposervicio->id_tiposervicio }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea Eliminar este tipo de Servicio definitivamente?',
                                                    text: '',
                                                    icon: 'question',
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Confirmar',
                                                    confirmButtonColor: '#a5161d',
                                                    denyButtonColor: '#270a0a',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#miFormulario{{ $tiposervicio->id_tiposervicio }}');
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
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ tiposervicios",
                    "infoEmpty": "Mostrando 0 a 0 de 0 tiposervicios",
                    "infoFiltered": "(Filtrado de _MAX_ total tiposervicios)",
                    "lengthMenu": "Mostrar _MENU_ tiposervicios",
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