@extends('adminlte::page')

@section('content_header')
<h1><b>Viviendas / Registro de Nueva Vivienda</b></h1>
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
                <form action="{{ url('admin/viviendas/create') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Contribuyente </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-house-user"></i></span>
                                            </div>
                                            <select name="id_contribuyente" class="form-control" required>
                                                @foreach ($contribuyentes as $contribuyente)
                                                    <option value="{{ $contribuyente->id_contribuyente}}">
                                                        {{ $contribuyente->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('id_contribuyente')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="">Calle</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-road"></i></span>
                                            </div>
                                            <input name="calle" type="text" class="form-control"
                                                placeholder="Escriba aqui..." required>
                                        </div>
                                        @error('calle')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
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
                                                <span class="input-group-text"><i class="fas fa-hashtag"></i></span>
                                            </div>
                                            <input name="numero_casa" type="text" class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('numero_casa')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Barrio</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-location-dot"></i></span>
                                            </div>
                                            <input name="barrio" type="text" class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('barrio')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="">Codigo Postal</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-flag"></i></span>
                                            </div>
                                            <input name="codigo_postal" type="text" class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('codigo_postal')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="">Lote</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-border-all"></i></span>
                                            </div>
                                            <input name="lote" type="text" class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('lote')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="">Manzana</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-border-all"></i></span>
                                            </div>
                                            <input name="manzana" type="text" class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('manzana')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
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
                                                <span class="input-group-text"><i class="fas fa-info"></i></span>
                                            </div>
                                            <textarea name="descripcion" class="form-control" rows="2"
                                                placeholder="Escriba aquí..." required></textarea>
                                        </div>
                                        @error('descripcion')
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
                            <div class="form-group">
                                <a href="{{url('/admin/viviendas')}}" class="btn btn-secondary"> Cancelar</a>
                                <button type="submit" class="btn btn-success"> Registrar</button>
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