@extends('adminlte::page')

@section('content_header')
<h1><b>Egresos / Crear nuevo egreso</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Llenar datos </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ url('admin/egresos/create') }}" method="post" >
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del egreso</b></h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Motivo del egreso</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-circle-question"></i></span>
                                            </div>
                                            <input name="motivo" type="text" class="form-control"
                                                placeholder="Escriba aqui el motivo..." required>
                                        </div>
                                        @error('saldo_inicial')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Monto egresado</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input name="monto" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('monto')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            


                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <a href="{{url('/admin/cortecaja')}}" class="btn btn-secondary"> Cancelar</a>
                                <button type="submit" class="btn btn-warning"> Registrar</button>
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