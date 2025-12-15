@extends('adminlte::page')

@section('content_header')
<h1><b>Listado de egresos</b></h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary ">
            <div class="card-header">
                <h3 class="card-title">Egresos realizados</h3>
                <div class="card-tools">
                    
                </div>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">

                <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                    <thead>
                        <th style="text-align: center">Nro</th>
                        <th style="text-align: center">Caja</th>
                        <th style="text-align: center">Usuario</th>
                        <th style="text-align: center">Motivo</th>
                        <th style="text-align: center">Monto</th>
                        <th style="text-align: center">creado</th>
                        <th style="text-align: center">Estado</th>
                        <th style="text-align: center">Acción</th>
                    </thead>
                    <tbody>
                        @php
                            $contador = 1;
                        @endphp
                        @foreach ($egresos as $egreso)
                            <tr>
                                <td style="text-align: center">{{$contador++}}</td>                                
                                <td>{{ $egreso->cajas->nombre_caja }}</td>
                                <td>{{$egreso->usuario->name}}</td>
                                <td>{{$egreso->motivo}}</td>
                                <td>{{$egreso->monto}}</td>
                                <td>{{$egreso->created_at}}</td>
                                <td>{{$egreso->estado}}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <a href="{{ url('admin/egresos', $egreso->id_egreso) }}"
                                            style="border-radius: 4px 0px 0px 4px" class="btn btn-info btn-sm"><i
                                                class="fas fa-eye"></i></a>
                                        <a href="{{ url('admin/egresos/' . $egreso->id_egreso . '/edit')}}"
                                            style="border-radius: 0px 0px 0px 0px" class="btn btn-success btn-sm"><i
                                                class="fas fa-pencil-alt"></i></a>

                                        <form
                                            action="{{ url('admin/egresos', $egreso->id_egreso) }}"
                                            method="post" onclick="confirmarBaja{{$egreso->id_egreso}}(event)"
                                            id="formBaja{{ $egreso->id_egreso }}">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                style="border-radius: 0px 4px 4px 0px"><i
                                                    class="fas fa-ban"></i></button>
                                        </form>
                                        <script>
                                            function confirmarBaja{{ $egreso->id_egreso }}(event) {
                                                event.preventDefault();
                                                Swal.fire({
                                                    title: '¿Desea cancelar este egreso?', // Nuevo título
                                                    text: 'El egreso se cancelara y no restara nada.', // Nuevo texto
                                                    icon: 'warning', // Cambia el icono para que refleje una advertencia
                                                    showDenyButton: true,
                                                    confirmButtonText: 'Dar de Baja',
                                                    confirmButtonColor: '#dc3545', // Color rojo para la acción
                                                    denyButtonColor: '#6c757d',
                                                    denyButtonText: 'Cancelar',
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        var form = $('#formBaja{{ $egreso->id_egreso }}'); // Nuevo ID de formulario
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
            $("#example1").DataTable({
                "pageLength": 5,
                // Agregamos 'B' al 'dom' para asegurarnos de que el contenedor de botones se cree
                "dom": 'lBfrtip',
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ egresos",
                    "infoEmpty": "Mostrando 0 a 0 de 0 egresos",
                    "infoFiltered": "(Filtrado de _MAX_ total egresos)",
                    "lengthMenu": "Mostrar _MENU_ egresos",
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