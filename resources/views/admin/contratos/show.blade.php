@extends('adminlte::page')

@section('content_header')
<h1><b>Contrato / Contratos registrados</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">Datos registrados en el contrato </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="tipo_contrato">Tipo Contrato </label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                        </div>
                                        <input value='{{ $contratos->TipoContrato->nombre }}' name="nombre" type="text"
                                            class="form-control" placeholder="Ingrese El Nombre Completo" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label for="codigo">Código de Contrato</label>
                                <input value="{{ $contratos->contrato }}" id="codigo" name="codigo" type="text"
                                    class="form-control" disabled>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-primary">
                            <div class="card-header">
                                <h3 class="card-title ">Contribuyente </h3>
                                <!-- /.card-tools -->

                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Tipo</label>
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-user"></i></span>
                                                        <select name="tipo" class="form-control" id="tipo_persona"
                                                            disabled>
                                                            <option value="{{ $vivienda->contribuyente->tipo }}">
                                                                {{ $vivienda->contribuyente->tipo }}
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Nombre del Contribuyente</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-user"></i></span>
                                                        </div>
                                                        <input value="{{ $vivienda->contribuyente->nombre }}"
                                                            name="nombre" type="text" class="form-control"
                                                            placeholder="Ingrese El Nombre Completo" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4" id="curp_container">
                                                <div class="form-group">
                                                    <label for="curp_input">CURP</label><b>(*)</b>
                                                    <div class="input-group">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-id-card"></i></span>
                                                        <input value="{{ $vivienda->contribuyente->curp }}" name="curp"
                                                            type="text" class="form-control" id="curp_input"
                                                            placeholder="CURP" maxlength="18" disabled>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-4" id="rfc_container">
                                        <div class="form-group">
                                            <label for="rfc_input">RFC</label><b>(*)</b>
                                            <div class="input-group">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-invoice"></i></span>
                                                <input value="{{ $vivienda->contribuyente->rfc }}" name="rfc"
                                                    type="text" class="form-control" id="rfc_input" placeholder="RFC"
                                                    maxlength="13" disabled>
                                            </div>

                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Correo Electrónico</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-envelope"></i></span>
                                                </div>
                                                <input value="{{ $vivienda->contribuyente->correo }}" name="correo"
                                                    type="email" class="form-control"
                                                    placeholder="Ingrese El Correo Electrónico" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="">Teléfono</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                                </div>
                                                <input value="{{ $vivienda->contribuyente->telefono }}" name="telefono"
                                                    type="text" class="form-control"
                                                    placeholder="Ingrese el numero de Télefono" disabled>
                                            </div>
                                            @error('telefono')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Direccion</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                                </div>
                                                <input value="{{ $vivienda->contribuyente->direccion }}"
                                                    name="direccion" type="text" class="form-control"
                                                    placeholder="Ingrese la Direccion del Contribuyente" disabled>
                                            </div>
                                            @error('direccion')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Observasciones</label><b>(*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                                </div>
                                                <input value="{{ $vivienda->contribuyente->observacion }}"
                                                    name="observacion" type="text" class="form-control"
                                                    placeholder="Observaciones" disabled>
                                            </div>
                                            @error('observacion')
                                                <small style="color: red">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <hr>


                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-outline card-success">
                            <div class="card-header">
                                <h3 class="card-title"> Vivienda </h3>
                                <!-- /.card-tools -->
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="row">

                                            <div class="col-md-8">
                                                <div class="form-group">
                                                    <label for="">Calle</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-road"></i></span>
                                                        </div>
                                                        <input value="{{ $vivienda->calle }}" name="calle"
                                                            id="calle_input" type="text" class="form-control"
                                                            placeholder="Escriba aqui..." disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label for="">Barrio</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-location-dot"></i></span>
                                                        </div>
                                                        <input value="{{ $vivienda->barrio }}" name="barrio" type="text"
                                                            class="form-control" placeholder="Escriba aquí..." disabled>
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
                                                    <label for="">Número</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-hashtag"></i></span>
                                                        </div>
                                                        <input value="{{ $vivienda->numero_casa }}" name="numero_casa"
                                                            id="numero_casa_input" type="text" class="form-control"
                                                            placeholder="Escriba aquí..." disabled>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="">Codigo Postal</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-flag"></i></span>
                                                        </div>
                                                        <input value="{{ $vivienda->codigo_postal }}"
                                                            name="codigo_postal" type="text" class="form-control"
                                                            placeholder="Escriba aquí..." disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="">Lote</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-border-all"></i></span>
                                                        </div>
                                                        <input value="" {{ $vivienda->lote }} name="lote" type="text"
                                                            class="form-control" placeholder="Escriba aquí..." disabled>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="form-group">
                                                    <label for="">Manzana</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-border-all"></i></span>
                                                        </div>
                                                        <input value="{{ $vivienda->manzana }}" name="manzana"
                                                            type="text" class="form-control"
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
                                                    <label for="">Descripción</label><b>(*)</b>
                                                    <div class="input-group mb-3">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text"><i
                                                                    class="fas fa-info"></i></span>
                                                        </div>
                                                        <textarea value="{{ $vivienda->descripcion }}"
                                                            name="descripcion" class="form-control" rows="2"
                                                            placeholder="Escriba aquí..."
                                                            disabled>{{ $vivienda->descripcion }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Comentarios</label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-info"></i></span>
                                        </div>
                                        <textarea value="{{ $contratos->comentarios }}" name="comentarios"
                                            class="form-control" rows="2" placeholder="..."
                                            disabled>{{ $contratos->comentarios }}</textarea>
                                    </div>
                                    @error('comentarios')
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
                            <a href="{{url('/admin/contratos')}}" class="btn btn-secondary"> Regresar</a>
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