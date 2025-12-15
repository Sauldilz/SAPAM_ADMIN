@extends('adminlte::page')

@section('content_header')
<h1><b>Usuarios / Datos del Usuario</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Datos del Usuario </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
               
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="">Rol</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                            </div>
                                            <input value="{{ $usuario->roles->pluck('name')->implode(',') }}" name="name" type="text" class="form-control"
                                                placeholder="Ingrese el nombre" disabled>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Nombre Completo</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input value="{{ $usuario->name }}" name="name" type="text" class="form-control"
                                                placeholder="Ingrese el nombre" disabled>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="">Usuario</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-address-card"></i></span>
                                            </div>
                                            <input value="{{ $usuario->username }}"name="username" type="text" class="form-control"
                                                placeholder="Ingrese el nombre" disabled>
                                        </div>
                                        @error('username')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="">Correo electronico</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            </div>
                                            <input value="{{ $usuario->email }}" name="email" type="email" class="form-control"
                                                placeholder="Ingrese el correo" disabled>
                                        </div>
                                    </div>                                    
                                </div>

                            </div>

                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/usuarios')}}" class="btn btn-secondary"> Regresar</a>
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