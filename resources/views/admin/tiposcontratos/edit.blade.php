@extends('adminlte::page')

@section('content_header')
<h1><b>Tipos de Contratos / Registro de Nuevo Tipo</b></h1>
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
                <form action="{{ url('admin/tiposcontratos',$tipocontrato->id_tipocon) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="">Nombre del Tipo de Contrato</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-contract"></i></span>
                                            </div>
                                            <input value="{{ $tipocontrato->nombre }}" name="nombre" type="text" class="form-control"
                                                placeholder="Escriba aqui..." required>
                                        </div>
                                        @error('nombre')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="">Siglas del tipo Contrato</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-contract"></i></span>
                                            </div>
                                            <input value="{{ $tipocontrato->sigla }}" name="sigla" type="text" class="form-control"
                                                placeholder="Escriba aqui..." maxlength="10" required>
                                        </div>
                                        @error('sigla')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="">Costo Fijo</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                            </div>
                                            <input value="{{ $tipocontrato->costo_fijo }}" name="costo_fijo" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('costo_fijo')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="">Tarifa Mensual</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                            </div>
                                            <input value="{{ $tipocontrato->tarifa_mensual }}" name="tarifa_mensual" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('tarifa_mensual')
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
                                        placeholder="Escriba aquí..." required>{{ $tipocontrato->descripcion }}</textarea>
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
                                <a href="{{url('/admin/tiposcontratos')}}" class="btn btn-secondary"> Cancelar</a>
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