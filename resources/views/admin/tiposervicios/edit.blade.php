@extends('adminlte::page')

@section('content_header')
<h1><b>Tipos de Servicvios / Editar Tipo de Servicio</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Llene los datos del formulario </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ url('admin/tiposervicios',$tiposervicio->id_tiposervicio) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Para Contrato de: </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-contract"></i></span>
                                            </div>
                                            <select name="id_tipocon" class="form-control" required>
                                                @foreach ($tiposcontratos_activos as $tipocontrato)
                                                    <option value="{{ $tipocontrato->id_tipocon}}"{{ $tipocontrato->id_tipocon == $tiposervicio->id_tipocon ?'selected': '' }}>{{ $tipocontrato->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('id_tipocon')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Nombre del Tipo de Servicio</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-hand-holding"></i></span>
                                            </div>
                                            <input value="{{ $tiposervicio->nombre }}" name="nombre" type="text" class="form-control"
                                                placeholder="Escriba aqui..." required>
                                        </div>
                                        @error('nombre')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Costo Fijo</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input value="{{ $tiposervicio->costo_fijo }}" name="costo_fijo" type="number" step="0.01" min="0"
                                                class="form-control" placeholder="Escriba aquí..." required>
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
                                <label for="">Descripción</label><b>(*)</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-info"></i></span>
                                    </div>
                                    <textarea name="descripcion" class="form-control" rows="2"
                                        placeholder="Escriba aquí..." required>{{ $tiposervicio->descripcion }}</textarea>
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
                                <a href="{{url('/admin/tiposervicios')}}" class="btn btn-secondary"> Cancelar</a>
                                <button type="submit" class="btn btn-success"> Actualizar</button>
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