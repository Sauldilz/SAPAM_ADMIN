@extends('adminlte::page')

@section('content_header')
<h1><b>Tipos de Servicios / Datos del Tipo de Servicio</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Datos registrados </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Para Contrato de: </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-contract"></i></span>
                                            </div>
                                            <input value="{{ $tiposervicio->tipocontrato->nombre }}" name="nombre" type="text" class="form-control"
                                                placeholder="Escriba aqui..." disabled>
                                            
                                        </div>
                                        @error('id_tipocon')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Nombre del Tipo de Servicio</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-hand-holding"></i></span>
                                            </div>
                                            <input value="{{ $tiposervicio->nombre }}" name="nombre" type="text" class="form-control"
                                                placeholder="Escriba aqui..." disabled>
                                        </div>
                                        @error('nombre')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Costo Fijo</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input value="{{ $tiposervicio->costo_fijo }}" name="costo_fijo" type="number" step="0.01" min="0"
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                        </div>
                                        @error('costo_fijo')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="">Descripción</label>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-info"></i></span>
                                    </div>
                                    <textarea name="descripcion" class="form-control" rows="2"
                                        placeholder="Escriba aquí..." disabled>{{ $tiposervicio->descripcion }}</textarea>
                                </div>
                                @error('descripcion')
                                    <small style="color: red">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{url('/admin/tiposervicios/baja')}}" class="btn btn-secondary"> Regresar</a>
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