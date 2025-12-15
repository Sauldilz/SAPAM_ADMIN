@extends('adminlte::page')

@section('content_header')
<h1><b>Corte caja / Información</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Datos registrados </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">

                <div class="row">
                    <div class="col-md-12">
                        <h5><b>Datos Calculados</b></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Caja donde se realizó el corte</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->cajas->nombre_caja }}" name="name" type="text"
                                            class="form-control" placeholder="Ingrese el nombre" disabled>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Usuario que realizó el corte</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->usuario->name }}" name="name" type="text"
                                            class="form-control" placeholder="Ingrese el nombre" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fecha de Apertura</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->fecha_apertura }}" name="fecha_cierre"
                                            type="datetime-local" rows="2" class="form-control"
                                            value="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}" disabled>
                                    </div>
                                    @error('saldo_inicial')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Fecha de Cierre</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->fecha_cierre }}" name="fecha_cierre"
                                            type="datetime-local" rows="2" class="form-control"
                                            value="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Saldo Inicial</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input name="saldo_inicial" value="{{ $corte->saldo_inicial }}" type="number"
                                            min="0" step="0.01" class="form-control" placeholder="Escriba aquí..."
                                            disabled>
                                    </div>
                                    @error('saldo_inicial')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ingresos totales</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->ingresos_total }}" type="number" min="0" step="0.01"
                                            class="form-control" placeholder="Escriba aquí..." disabled>
                                        @error('saldo_inicial')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Egresos Total</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->egresos_total }}" type="number" min="0" step="0.01"
                                            class="form-control" placeholder="Escriba aquí..." disabled>

                                    </div>
                                    @error('saldo_inicial')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 ">
                                <div class="form-group">
                                    <label>Esperado total</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input id="esperado_total" value="{{ $corte->esperado_total }}" type="number"
                                            min="0" step="0.01" class="form-control" disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <h5><b>Datos en caja fisica</b></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Dinero físico en caja</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <input value="{{ $corte->contado_total }}" name="contado_total"
                                            id="contado_total" type="number" min="0" step="0.01" class="form-control"
                                            placeholder="Escriba aquí..." disabled>
                                    </div>
                                    @error('saldo_inicial')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Diferencias</label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>

                                        <input value="{{ $corte->diferencia }}" name="diferencia" id="diferencia"
                                            type="number" step="0.01" class="form-control"
                                            placeholder="Se calcula sola..." disabled>
                                    </div>
                                    @error('saldo_inicial')
                                        <small style="color: red">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-10 mx-auto">
                                <div class="form-group">
                                    <label>Observaciones </label>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                        </div>
                                        <textarea name="observaciones" class="form-control" rows="1"
                                            placeholder="Escriba aquí...">{{ $corte->observaciones }}</textarea>
                                    </div>
                                    @error('observaciones')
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
                            <a href="{{url('/admin/cortecaja')}}" class="btn btn-secondary"> Cancelar</a>
                            <a href="{{ url('admin/cortecaja/imprimir', $corte->id_corte) }}"
                                class="btn btn-warning "><i class="fas fa-print"></i> Imprimir</a>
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