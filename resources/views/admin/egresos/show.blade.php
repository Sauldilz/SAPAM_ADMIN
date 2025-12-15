@extends('adminlte::page')

@section('content_header')
<h1><b>Viviendas / Vivienda Registrada</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Datos registrados de la vivienda </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Contribuyente </label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->Contribuyente->nombre }}" name="nombre" type="text"
                                            class="form-control" placeholder="Escriba aqui..." disabled>
                                    </div>
                                </div>

                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="">Calle</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fas fa-road"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->calle }}" name="calle" type="text" class="form-control"
                                            placeholder="Escriba aqui..." disabled>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Número</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->numero_casa }}" name="numero" type="text" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Barrio</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-location-dot"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->barrio }}" name="barrio" type="text" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Codigo Postal</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-flag"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->codigo_postal }}" name="codigo_postal" type="text" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Lote</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-border-all"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->lote }}" name="lote" type="text" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="">Manzana</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-border-all"></i></span>
                                        </div>
                                        <input value="{{ $vivienda->manzana }}" name="manzana" type="text" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Descripción</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-info"></i></span>
                                        </div>
                                        <textarea name="descripcion" class="form-control" rows="2"
                                            placeholder="Escriba aquí..." disabled>{{ $vivienda->descripcion }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <a href="{{url('/admin/viviendas')}}" class="btn btn-secondary"> Regresar </a>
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