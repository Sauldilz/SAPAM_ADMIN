@extends('adminlte::page')

@section('content_header')
<h1><b>Cajas / Editar Caja</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Editar Formulario de la caja </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ url('admin/cajas',$caja->id_caja) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Nombre de la caja</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-cash-register"></i></span>
                                            </div>
                                            <input value="{{ $caja->nombre_caja }}" name="nombre_caja" type="text" class="form-control"
                                                placeholder="Escriba aqui..." required>
                                        </div>
                                        @error('nombre_caja')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="">Ubicación de la Caja</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-map-pin"></i></span>
                                            </div>
                                            <input value="{{ $caja->ubicacion }}" name="ubicacion" type="text" class="form-control"
                                                placeholder="Escriba aqui..." required>
                                        </div>
                                        @error('ubicacion')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>                                 
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/cajas')}}" class="btn btn-secondary"> Cancelar</a>
                                    <button type="submit" class="btn btn-primary"> Actualizar</button>
                                </div>
                            </div>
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

@endsection

@section('js')

@endsection