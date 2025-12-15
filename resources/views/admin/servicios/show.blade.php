@extends('adminlte::page')

@section('content_header')
<h1><b>Servicio / Datos del Servicio</b></h1>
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
                        <h5><b>Datos del Servicio</b></h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Contrato </label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                                        </div>
                                        <input value="{{ $servicios->contrato->contrato }}" type="text" id="buscar_contrato"
                                            class="form-control" placeholder="Buscar contrato..." disabled>
                                        <input type="hidden" name="id_contrato" id="id_contrato">
                                        <input type="hidden" id="tipocontrato">

                                    </div>
                                    @error('id_contrato')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Servicio </label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-fa-hand-holding"></i></span>
                                        </div>
                                        <input value="{{ $servicios->tipoServicio->nombre }}" type="text" id="buscar_contrato"
                                            class="form-control" placeholder="Buscar contrato..." disabled>
                                    </div>
                                    @error('id_tiposervicio')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Costo</label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                        </div>
                                        <input value="{{ $servicios->costo }}" type="number" step="0.01" min="0" class="form-control"
                                            placeholder="Costo del servicio..." disabled>
                                        <input type="hidden" name="costo" id="costo_fijo2">

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Fecha Programada</label><b>(*)</b>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-calendar-days"></i></span>
                                                    </div>
                                                        <input value="{{ $servicios->fecha_programada }}" name="fecha_programada" type="date" rows="2" class="form-control"
                                                                placeholder="Escriba aquí..." disabled>
                                                </div>
                                                @error('fecha_programada')
                                                    <small style="color: red">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    <div class="col-md-8">
                                        <div class="form-group">
                                            <label for="">Descripción</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-info"></i></span>
                                                </div>
                                                <textarea name="descripcion"  class="form-control" rows="2"
                                                    placeholder="Descripción..." disabled>{{ $servicios->descripcion }}</textarea>
                                            </div>
                                            @error('descripcion')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <h5><b>Datos del Pago</b></h5>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo de Pago</label><b>(*)</b>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-money-bill"></i></span>
                                        <input value="{{ $pagos->metodo_pago }}" type="text" id="buscar_contrato"
                                            class="form-control" placeholder="Buscar contrato..." disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Monto </label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                        </div>
                                        <input value="{{ $pagos->monto_recibido }}" name="monto_recibido" type="number" min="0" step="0.01" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Cambio </label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                        </div>
                                        <input value="{{ $pagos->cambio }}" type="number" type="number" min="0" step="0.01"
                                            class="form-control" placeholder="Escriba aquí..." disabled>
                                        <input type="hidden" name="cambio">
                                    </div>
                                    @error('cambio')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="">Observaciones / Referencia</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                                </div>
                                                <textarea name="observaciones" class="form-control" rows="2"
                                                    placeholder="No hay observaciones" disabled>{{ $pagos->observaciones }}</textarea>
                                            </div>
                                            @error('observaciones')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="form-group text-center">
                    <a href="{{ route('admin.servicios.index') }}" class="btn btn-secondary">Regresar</a>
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