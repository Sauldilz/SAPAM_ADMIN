@extends('adminlte::page')

@section('content_header')
<h1><b>Cajas / Datos de la Caja</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Datos registrados </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Nombre de la caja</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-cash-register"></i></span>
                                            </div>
                                            <input value="{{$caja->nombre_caja }}" name="nombre_caja" type="text" class="form-control"
                                                placeholder="Escriba aqui..." disabled>
                                        </div>                                
                                    </div>
                                    <div class="form-group">
                                        <label for="">Ubicación de la Caja</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-map-pin"></i></span>
                                            </div>
                                            <input value="{{ $caja->ubicacion }}" name="ubicacion" type="text" class="form-control"
                                                placeholder="Escriba aqui..." disabled>
                                        </div>
                                    </div>                                 
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/cajas/baja')}}" class="btn btn-secondary"> Regresar</a>
                                </div>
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

@endsection

@section('js')

@endsection