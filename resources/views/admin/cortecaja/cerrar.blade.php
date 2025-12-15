@extends('adminlte::page')

@section('content_header')
<h1><b>Corte caja / Cerrar corte de caja</b></h1>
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
                <form action="{{ url('admin/cortecaja', $corte->id_corte) }}" method="post" >
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos Calculados</b></h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Saldo Inicial</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input name="saldo_inicial" value="{{ $corte->saldo_inicial }}"
                                                type="number" min="0" step="0.01" class="form-control"
                                                placeholder="Escriba aquí..." disabled>
                                        </div>
                                        @error('saldo_inicial')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Fecha de Cierre</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input name="fecha_cierre" type="datetime-local" rows="2"
                                                class="form-control"
                                                value="{{ \Carbon\Carbon::now()->format('Y-m-d\TH:i') }}" required>
                                        </div>
                                        @error('saldo_inicial')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Ingresos totales</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input value="{{ $ingresos }}" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="ingresos_total" value="{{ $ingresos }}">
                                        </div>
                                        @error('ingresos_total')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Egresos Total</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input value="{{ $egresos }}" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." disabled>

                                            <input type="hidden" name="egresos_total" value="{{ $egresos }}">
                                        </div>
                                        @error('egresos_total')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mx-auto">
                                    <div class="form-group">
                                        <label>Esperado total</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input id="esperado_total" value="{{ $esperado }}" type="number" min="0"
                                                step="0.01" class="form-control" disabled>
                                            <input type="hidden" name="esperado_total" value="{{ $esperado }}">
                                        </div>
                                        @error('esperado_total')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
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
                                        <label>Cantidad de dinero contado en caja</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>
                                            <input name="contado_total" id="contado_total" type="number" min="0"
                                                step="0.01" class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('saldo_inicial')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Diferencias</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar"></i></span>
                                            </div>

                                            <input name="diferencia" id="diferencia" type="number" step="0.01"
                                                class="form-control" placeholder="Se calcula sola..." readonly>
                                        </div>
                                        @error('diferencia')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-10 mx-auto">
                                    <div class="form-group">
                                        <label>Observaciones </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                            </div>
                                            <textarea name="observaciones" class="form-control" rows="1"
                                                placeholder="Escriba aquí..."></textarea>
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
                                <button type="submit" class="btn btn-danger"> Hacer corte</button>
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
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const contadoInput = document.getElementById('contado_total');
            const esperadoInput = document.getElementById('esperado_total');
            const diferenciaInput = document.getElementById('diferencia');

            function calcularDiferencia() {
                // esperado está disabled, pero sí tiene value
                const esperado = parseFloat(esperadoInput.value) || 0;
                const contado = parseFloat(contadoInput.value) || 0;

                const diff = contado - esperado;

                // 2 decimales
                diferenciaInput.value = diff.toFixed(2);
            }

            contadoInput.addEventListener('input', calcularDiferencia);

            // calcular al cargar por si ya hay valor
            calcularDiferencia();
            // --- recargar después de hacer submit ---
            const form = document.querySelector('form');
            form.addEventListener('submit', function () {
                // deja que se envíe el form y se abra el PDF,
                // luego recarga esta pestaña
                setTimeout(() => {
                    window.location.href = "{{ route('admin.cortecaja.index') }}";
                }, 300); // 300ms suele bastar
            });
        });
    </script>
@endsection