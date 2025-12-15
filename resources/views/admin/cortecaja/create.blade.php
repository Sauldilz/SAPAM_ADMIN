@extends('adminlte::page')

@section('content_header')
<h1><b>Corte de caja / Aperturar corte de caja</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-outline card-primary">
            <div class="card-header ">
                <h3 class="card-title">Aperturar Caja </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">

                {{-- SI YA HAY CORTE ABIERTO --}}
                @if($corteAbierto)
                    <div class="alert alert-warning">
                        Ya existe un corte abierto desde:
                        <b>{{ $corteAbierto->fecha_apertura }}</b>
                        <br>
                        No puedes aperturar otro corte.
                    </div>

                    <div class="d-flex justify-content-center">
                        <a href="{{ route('admin.index') }}" class="btn btn-secondary mr-2">
                            Volver
                        </a>

                        <form id="formCancelarCorte" action="{{ url('/admin/cortecaja/cancelar') }}" method="POST">
                            @csrf
                            {{-- usa PUT solo si tu ruta es PUT --}}
                            @method('PUT')

                            <input type="hidden" name="motivo_cancelacion" id="motivo_cancelacion">

                            <button type="button" class="btn btn-danger" onclick="confirmarCancelacion(event)">
                                <i class="fas fa-ban"></i> Cancelar corte (sin movimientos)
                            </button>
                        </form>
                    </div>

                    {{-- SI NO HAY CORTE ABIERTO --}}
                @else
                    <form action="{{ url('/admin/cortecaja/create') }}" method="post">
                        @csrf

                        <div class="row">
                            <div class="col-md-8 mx-auto">
                                <div class="form-group">
                                    <label>Saldo Inicial</label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input name="saldo_inicial" type="number" min="0" step="0.01" class="form-control"
                                            placeholder="Escriba aquí..." required>
                                    </div>
                                    @error('saldo_inicial')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('admin.index') }}" class="btn btn-secondary mr-2">Cancelar</a>
                                    <button type="submit" class="btn btn-success">Aperturar</button>
                                </div>
                            </div>
                        </div>

                    </form>
                @endif

            </div>
            <!-- /.card-body -->
        </div>
        <!-- /.card -->
    </div>
</div>

@stop
@section('css')

@endsection

@section('js')
<script>
function confirmarCancelacion(event){
    event.preventDefault();

    Swal.fire({
        title: 'Cancelar corte abierto',
        text: 'Escribe el motivo de la cancelación:',
        icon: 'warning',
        input: 'textarea',
        inputPlaceholder: 'Ej. Se abrió por error ',
        inputAttributes: {
            'aria-label': 'Motivo de cancelación'
        },
        showCancelButton: true,
        confirmButtonText: 'Sí, cancelar',
        cancelButtonText: 'No, volver',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        inputValidator: (value) => {
            if (!value) {
                return 'Debes escribir un motivo';
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('motivo_cancelacion').value = result.value;
            document.getElementById('formCancelarCorte').submit();
        }
    });
}
</script>
@endsection