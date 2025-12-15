@extends('adminlte::page')

@section('content_header')
<h1><b>Listado de Contribuyentes</b></h1>



@stop

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card card-outline card-primary ">
      <div class="card-header">
        <h3 class="card-title">Contribuyentes registrados</h3>
        <div class="card-tools">
        </div>
        <!-- /.card-tools -->
      </div>
      <!-- /.card-header -->
      <div class="card-body">
        <form method="GET" action="{{ route('admin.contribuyentes.index') }}" class="mb-3">
          <div class="input-group">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control"
              placeholder="Buscar por nombre, RFC, CURP, teléfono, dirección...">
            <button class="btn btn-primary" type="submit">
              Buscar
            </button>
            @if(!empty($q))
              <a href="{{ route('admin.contribuyentes.index') }}" class="btn btn-secondary">
                Limpiar
              </a>
            @endif
          </div>
        </form>

        <table id="example1" class="table table-bordered table-hover table-striped table-sm">
          <thead>
            <th style="text-align: center">Nro</th>
            <th style="text-align: center">Tipo</th>
            <th style="text-align: center">Nombre</th>
            <th style="text-align: center">RFC/Curp</th>
            <th style="text-align: center">Teléfono</th>
            <th style="text-align: center">Observación</th>
            <th style="text-align: center">Acción</th>
          </thead>
          <tbody>
            @php $contador = ($contribuyentes_activos->currentPage() - 1) * $contribuyentes_activos->perPage() + 1; @endphp

            @foreach ($contribuyentes_activos as $contribuyents)
              <tr>
                <td style="text-align: center">{{ $contador++ }}</td>

                {{-- Campos directos con null -> "-" --}}
                <td>{{ $contribuyents->tipo ?? '-' }}</td>
                <td>{{ $contribuyents->nombre ?? '-' }}</td>

                <td style="text-align: center">
                  @if (($contribuyents->tipo ?? null) == 'fisica')
                    {{ $contribuyents->curp ?? '-' }}
                  @elseif (($contribuyents->tipo ?? null) == 'moral')
                    {{ $contribuyents->rfc ?? '-' }}
                  @else
                    -
                  @endif
                </td>

                <td>{{ $contribuyents->telefono ?? '-' }}</td>
                <td>{{ $contribuyents->observacion ?? '-' }}</td>

                <td style="text-align: center">
                  <div class="btn-group" role="group" aria-label="Basic example">
                    <a href="{{ url('admin/contribuyentes', $contribuyents->id_contribuyente) }}"
                      style="border-radius: 4px 0px 0px 4px" class="btn btn-info btn-sm">
                      <i class="fas fa-eye"></i>
                    </a>

                    <a href="{{ url('admin/contribuyentes/' . $contribuyents->id_contribuyente . '/edit') }}"
                      style="border-radius: 0px 0px 0px 0px" class="btn btn-success btn-sm">
                      <i class="fas fa-pencil-alt"></i>
                    </a>

                    <form action="{{ url('admin/contribuyentes/' . $contribuyents->id_contribuyente . '/dar-de-baja') }}"
                      method="post" onclick="confirmarBaja{{$contribuyents->id_contribuyente}}(event)"
                      id="formBaja{{ $contribuyents->id_contribuyente }}">
                      @csrf
                      @method('PUT')
                      <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0px 4px 4px 0px">
                        <i class="fas fa-user-minus"></i>
                      </button>
                    </form>

                    <script>
                      function confirmarBaja{{ $contribuyents->id_contribuyente }}(event) {
                        event.preventDefault();
                        Swal.fire({
                          title: '¿Desea dar de baja a este contribuyente?',
                          text: 'El registro pasará a la lista de "Baja" y no será eliminado permanentemente.',
                          icon: 'warning',
                          showDenyButton: true,
                          confirmButtonText: 'Dar de Baja',
                          confirmButtonColor: '#dc3545',
                          denyButtonColor: '#6c757d',
                          denyButtonText: 'Cancelar',
                        }).then((result) => {
                          if (result.isConfirmed) {
                            var form = $('#formBaja{{ $contribuyents->id_contribuyente }}');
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
          {{ $contribuyentes_activos->onEachSide(1)->links('pagination::bootstrap-4') }}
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