@extends('adminlte::page')

@section('content_header')
<h1><b>Servicio / Actualizar Servicio</b></h1>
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
                <form action="{{url('admin/servicios', $servicios->id_servicio)}}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Servicio</b></h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Contrato </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                            </div>
                                            <input value="{{ $servicios->contrato->contrato }}" type="text"
                                                id="buscar_contrato" class="form-control"
                                                placeholder="Buscar contrato..." disabled>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="">Vivienda </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                            </div>
                                            <input
                                                value="{{ $servicios->contrato->vivienda->calle ?? '' }} #{{ $servicios->contrato->vivienda->numero_casa ?? '' }}, Barrio: {{ $servicios->contrato->vivienda->barrio ?? '' }}"
                                                type="text" id="nombre_vivienda_mostrar" class="form-control"
                                                placeholder="Vivienda relacionada..." disabled>
                                            <input type="hidden" name="id_vivienda" id="id_vivienda">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Tipo de Servicio </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                            </div>
                                            <input value="{{ $servicios->tipoServicio->nombre }}" type="text"
                                                id="buscar_contrato" class="form-control"
                                                placeholder="Buscar contrato..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Costo</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input value="{{ $servicios->costo }}" type="number" step="0.01" min="0"
                                                class="form-control" placeholder="Costo del servicio..." disabled>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Fecha Programada</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-calendar-days"></i></span>
                                            </div>
                                            <input value="{{ $servicios->fecha_programada }}" name="fecha_programada"
                                                type="date" rows="2" class="form-control" placeholder="Escriba aquí..."
                                                disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Descripción del servicio</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-info"></i></span>
                                            </div>
                                            <input value="{{ $servicios->tipoServicio->descripcion ?? '' }}" type="text"
                                                class="form-control" placeholder="descripcion del servicio..." disabled>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="">Observaciones</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                            </div>
                                            <textarea name="descripcion" class="form-control" rows="1"
                                                placeholder="Escriba aquí..." required></textarea>
                                        </div>
                                        @error('descripcion')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Fecha de Atención</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-calendar-days"></i></span>
                                            </div>
                                            <input name="fecha_atencion" type="datetime-local"  rows="2" class="form-control"
                                                value="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}"  required>
                                        </div>
                                        @error('fecha_atencion')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group text-center">
                                <a href="{{ route('admin.servicios.index') }}" class="btn btn-secondary">Regresar</a>
                                <button type="submit" class="btn btn-success"><i class="fas fa-check"></i>
                                    Realizado</button>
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