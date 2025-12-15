@extends('adminlte::page')

@section('content_header')
<h1><b>Tipos de Contratos / Información del Tipo</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Dotos Registrados </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="">Nombre del Tipo de Contrato</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-contract"></i></span>
                                            </div>
                                            <input value="{{ $tipocontrato->nombre }}" name="nombre" type="text" class="form-control"
                                                placeholder="Escriba aqui..." disabled>
                                        </div>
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
                                                placeholder="Escriba aqui..." maxlength="10" disabled>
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
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="">Tarifa Mensual</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                            </div>
                                            <input value="{{ $tipocontrato->tarifa_mensual }}" name="tarifa_mensual" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                        </div>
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
                                    <input value="{{ $tipocontrato->descripcion }}" name="descripcion" class="form-control" rows="2"
                                        placeholder="Escriba aquí..." disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{url('/admin/tiposcontratos')}}" class="btn btn-secondary"> Regresar</a>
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