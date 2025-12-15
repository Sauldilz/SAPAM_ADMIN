@extends('adminlte::page')

@section('content_header')
<h1><b>Contribuyente /Datos Registrados</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Datos Registrados </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">

                <div class="row">
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tipo</label>
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <select name="tipo" class="form-control" id="tipo_persona" disabled>
                                            <option value="{{ $contribuyente->tipo }}">{{ $contribuyente->tipo }}
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="">Nombre del Contribuyente</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <input name="nombre" value="{{ $contribuyente->nombre }}" type="text"
                                            class="form-control" placeholder="Ingrese El Nombre Completo" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4" id="curp_container">
                                <div class="form-group">
                                    <label for="curp_input">CURP</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                        <input name="curp" value="{{ $contribuyente->curp }}" type="text"
                                            class="form-control" id="curp_input" placeholder="CURP" maxlength="18"
                                            disabled>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-4" id="rfc_container">
                        <div class="form-group">
                            <label for="rfc_input">RFC</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                                <input name="rfc" value="{{ $contribuyente->rfc }}" type="text" class="form-control"
                                    id="rfc_input" placeholder="RFC" maxlength="13" disabled>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Correo Electrónico</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                </div>
                                <input name="correo" value="{{ $contribuyente->correo }}" type="email"
                                    class="form-control" placeholder="Ingrese El Correo Electrónico" disabled>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="">Teléfono</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                </div>
                                <input name="telefono" value="{{ $contribuyente->telefono }}" type="text"
                                    class="form-control" placeholder="Ingrese el numero de Télefono" disabled>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Direccion</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-home"></i></span>
                                </div>
                                <input name="direccion" value="{{ $contribuyente->direccion }}" type="text"
                                    class="form-control" placeholder="Ingrese la Direccion del Contribuyente" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="">Observasciones</label>
                            <div class="input-group mb-3">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                </div>
                                <input name="observacion" type="text" value="{{ $contribuyente->observacion }}"
                                    class="form-control" placeholder="Observaciones" disabled>
                            </div>
                            @error('observacion')
                                <small style="color: red">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <a href="{{url('/admin/contribuyentes')}}" class="btn btn-secondary"> Volver</a>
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