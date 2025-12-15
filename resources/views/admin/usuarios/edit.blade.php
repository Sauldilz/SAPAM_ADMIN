@extends('adminlte::page')

@section('content_header')
<h1><b>Usuarios / Editar Usuario</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">Editar formulario </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ url('admin/usuarios',$usuario->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Rol</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                            </div>
                                            <select name="rol" id="" class="form-control">
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->name}}" {{ $role->name == $usuario->roles->pluck('name')->implode(', ') ? 'selected':''}}>{{ $role->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('role_id')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>                                                                        
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Caja a asignar</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-briefcase"></i></span>
                                            </div>
                                            <select name="id_caja" class="form-control" required>
                                                @foreach ($cajas as $caja)
                                                    <option value="{{ $caja->id_caja}}"{{ $caja->id_caja == $usuario->id_caja ?'selected': '' }}>
                                                        {{ $caja->nombre_caja }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('id_caja')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Nombre Completo</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input value="{{ $usuario->name }}" name="name" type="text" class="form-control"
                                                placeholder="Ingrese el nombre" required>
                                        </div>
                                        @error('name')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="">Asignar usuario</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-address-card"></i></span>
                                            </div>
                                            <input value="{{ $usuario->username }}"name="username" type="text" class="form-control"
                                                placeholder="Ingrese el nombre" required>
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
                                                placeholder="Ingrese el correo" required>
                                        </div>
                                        @error('email')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="">Contraseña</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                            </div>
                                            <input name="password" type="password" class="form-control"
                                                placeholder="Ingrese el nombre" >
                                        </div>
                                        @error('password')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="">Confirmar contraseña</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                            </div>
                                            <input name="password_confirmation" type="password" class="form-control"
                                                placeholder="Ingrese el nombre" >
                                        </div>
                                        @error('password_confirmation')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <a href="{{url('/admin/usuarios')}}" class="btn btn-secondary"> Cancelar</a>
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