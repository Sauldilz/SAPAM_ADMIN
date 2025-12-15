@extends('adminlte::page')

@section('content_header')
<h1><b>Adeudo / Pagar Adeudos</b></h1>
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
                <form action="{{ url('admin/adeudos/pagar') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Adeudo</b></h5>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Contrato </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-file-invoice"></i></span>
                                            </div>
                                            <input value='{{ $contratos->contrato }}' type="text" class="form-control"
                                                placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="id_contrato"
                                                value="{{ $contratos->id_contrato }}">
                                            <input type="hidden" name="contrato"
                                                value="{{ $contratos->contrato }}">

                                        </div>
                                        @error('id_contrato')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Nombre del Contribuyente </label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                            </div>
                                            <input value='{{$contratos->vivienda->contribuyente->nombre}}' type="text"
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="descripcion" value="CONTRATO NUEVO">

                                        </div>
                                        @error('descripcion')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Total a pagar</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            {{-- Mostrar total --}}
                                            <input value="{{ number_format($totalAdeudo, 2, '.', '') }}"
                                                id="costo_fijo1" type="number" step="0.01" min="0" class="form-control"
                                                disabled>

                                            <input type="hidden" name="monto_cobrado"
                                                value="{{ number_format($totalAdeudo, 2, '.', '') }}" id="costo_fijo2">
                                        </div>
                                        @error('monto_cobrado')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group" id="restante_texto" style="display:none;">
                                        <label>Saldo restante</label>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <div class="form-control d-flex align-items-center">
                                                $ <span id="restante_valor">0.00</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><b>¿Cómo quieres pagar?</b></label>

                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" name="modo_pago"
                                                id="pago_todo" value="todo" checked>
                                            <label for="pago_todo" class="custom-control-label">Pagar todo el
                                                adeudo</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" name="modo_pago"
                                                id="pago_abono" value="abono">
                                            <label for="pago_abono" class="custom-control-label">Abonar una
                                                parte</label>
                                        </div>

                                        <div class="custom-control custom-radio">
                                            <input class="custom-control-input" type="radio" name="modo_pago"
                                                id="pago_meses" value="meses">
                                            <label for="pago_meses" class="custom-control-label">Pagar solo algunos
                                                meses</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    {{-- ABONO (solo aparece si modo abono) --}}
                            <div class="row mt-3" id="bloque_abono" style="display:none;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="abono_deseado">¿Cuánto quieres abonar?</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input id="abono_deseado" name="abono_deseado" type="number" min="0"
                                                max="{{ number_format($totalAdeudo, 2, '.', '') }}" step="0.50"
                                                class="form-control" placeholder="Escriba el abono...">
                                        </div>
                                    </div>
                                </div>
                            </div>



                            {{-- MESES (solo aparece si modo meses) --}}
                            <div class="row mt-3" id="bloque_meses" style="display:none;">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="num_meses">¿Cuántos meses quieres pagar?</label><b>(*)</b>
                                        <select id="num_meses" name="num_meses" class="form-control">
                                            <option value="">-- Selecciona --</option>
                                            @for($i = 1; $i <= count($adeudos); $i++)
                                                <option value="{{ $i }}">{{ $i }} mes(es)</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                                </div>
                            </div>

                            

                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h5><b>Datos del Pago</b></h5>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>Tipo de Pago</label><b>(*)</b>
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-money-bill"></i></span>
                                            <select name="metodo_pago" class="form-control" id="tipo_pago" required>
                                                <option value="Efectivo">Efectivo</option>
                                                <option value="Transferencia">Transferencia</option>
                                            </select>
                                        </div>
                                        @error('metodo_pago')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Monto </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input name="monto_recibido" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." required>
                                        </div>
                                        @error('monto_recibido')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Cambio </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                                            </div>
                                            <input name="cambio2" type="number" type="number" min="0" step="0.01"
                                                class="form-control" placeholder="Escriba aquí..." disabled>
                                            <input type="hidden" name="cambio">
                                        </div>
                                        @error('cambio')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="">Observaciones / Referencia</label><b>(*)</b>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                                    </div>
                                                    <textarea name="observaciones" class="form-control" rows="2"
                                                        placeholder="Escriba aquí..." ></textarea>
                                                    <input type="hidden" name="concepto_pago" value="DEUDA">

                                                </div>
                                                @error('observaciones')
                                                    <small style="color: red">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-center">
                        <a href="{{ route('admin.servicios.index') }}" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Pagar</button>
                    </div>
                    <div class="card-body">

                        <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                            <thead>
                                <th style="text-align: center">Nro</th>
                                <th style="text-align: center">Mes deuda</th>
                                <th style="text-align: center">Monto</th>
                                <th style="text-align: center">Saldo</th>
                                <th style="text-align: center">Estado</th>
                            </thead>
                            <tbody id="tabla_adeudos_body">
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach ($adeudos as $adeudo)
                                    <tr data-id="{{ $adeudo->id_adeudo }}" data-saldo="{{ $adeudo->saldo }}">
                                        <td style="text-align: center">{{$contador++}}</td>
                                        @php \Carbon\Carbon::setLocale('es'); @endphp
                                        <td>{{ ucfirst($adeudo->mes_anio->translatedFormat('F/Y')) }}</td>
                                        <td>{{ $adeudo->monto}}</td>
                                        <td>{{$adeudo->saldo}}</td>
                                        <td>{{$adeudo->estado}}</td>
                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                        <div id="inputs_meses"></div>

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
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
@endsection



@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const inputCostoHidden = document.getElementById('costo_fijo2');
            const inputCostoView = document.getElementById('costo_fijo1');

            const inputMonto = document.querySelector('input[name="monto_recibido"]');
            const inputCambio = document.querySelector('input[name="cambio"]');
            const inputCambio2 = document.querySelector('input[name="cambio2"]');

            const radioTodo = document.getElementById('pago_todo');
            const radioAbono = document.getElementById('pago_abono');
            const radioMeses = document.getElementById('pago_meses');

            const bloqueAbono = document.getElementById('bloque_abono');
            const bloqueMeses = document.getElementById('bloque_meses');

            const inputAbono = document.getElementById('abono_deseado');
            const selectMeses = document.getElementById('num_meses');

            const restanteTexto = document.getElementById('restante_texto');
            const restanteValor = document.getElementById('restante_valor');

            const contInputsMeses = document.getElementById('inputs_meses');

            // filas ordenadas por mes asc
            const filasAdeudos = Array.from(document.querySelectorAll('#tabla_adeudos_body tr'));

            const totalAdeudo = parseFloat(inputCostoHidden.value) || 0;

            function setCosto(nuevoCosto) {
                inputCostoHidden.value = nuevoCosto.toFixed(2);
                inputCostoView.value = nuevoCosto.toFixed(2);
            }

            function calcularCambio() {
                const costo = parseFloat(inputCostoHidden.value) || 0;
                const monto = parseFloat(inputMonto.value) || 0;

                let cambio = monto - costo;
                if (cambio < 0) cambio = 0;

                inputCambio.value = cambio.toFixed(2);
                inputCambio2.value = cambio.toFixed(2);
            }

            // ---------------------------
            // Helpers de tabla + hidden inputs
            // ---------------------------
            function mostrarTodasLasFilas() {
                filasAdeudos.forEach(row => row.style.display = '');
            }

            function mostrarSoloPrimerosMeses(n) {
                filasAdeudos.forEach((row, idx) => {
                    row.style.display = (idx < n) ? '' : 'none';
                });
            }

            function limpiarInputsMeses() {
                contInputsMeses.innerHTML = '';
            }

            function crearInputsMeses(ids) {
                limpiarInputsMeses();
                ids.forEach(id => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'adeudos_seleccionados[]';
                    input.value = id;
                    contInputsMeses.appendChild(input);
                });
            }

            function obtenerPrimerosNIds(n) {
                return filasAdeudos.slice(0, n).map(row => row.dataset.id);
            }

            function calcularCostoPrimerosN(n) {
                let suma = 0;
                filasAdeudos.slice(0, n).forEach(row => {
                    suma += parseFloat(row.dataset.saldo) || 0;
                });
                return suma;
            }

            // ==========================
            //  MODO TODO
            // ==========================
            function uiTodo() {
                bloqueAbono.style.display = 'none';
                bloqueMeses.style.display = 'none';
                if (inputAbono) inputAbono.value = "";
                if (selectMeses) selectMeses.value = "";

                limpiarInputsMeses();
                mostrarTodasLasFilas();

                setCosto(totalAdeudo);

                restanteTexto.style.display = 'none';
                calcularCambio();
            }

            // ==========================
            //  MODO ABONO
            // ==========================
            function uiAbono() {
                bloqueAbono.style.display = 'flex';
                bloqueMeses.style.display = 'none';
                if (selectMeses) selectMeses.value = "";

                limpiarInputsMeses();
                mostrarTodasLasFilas();

                setCosto(0);

                restanteTexto.style.display = 'inline';
                restanteValor.textContent = totalAdeudo.toFixed(2);

                calcularCambio();
            }

            function recalcularAbono() {
                let abono = parseFloat(inputAbono.value) || 0;
                if (abono < 0) abono = 0;
                if (abono > totalAdeudo) abono = totalAdeudo;

                setCosto(abono);

                let restante = totalAdeudo - abono;
                if (restante < 0) restante = 0;
                restanteValor.textContent = restante.toFixed(2);

                calcularCambio();
            }

            // ==========================
            //  MODO MESES
            // ==========================
            function uiMeses() {
                bloqueAbono.style.display = 'none';
                bloqueMeses.style.display = 'flex';
                if (inputAbono) inputAbono.value = "";

                limpiarInputsMeses();
                mostrarTodasLasFilas();

                setCosto(0);

                restanteTexto.style.display = 'none';
                calcularCambio();
            }

            selectMeses.addEventListener('change', function () {
                const n = parseInt(this.value) || 0;

                if (n <= 0) {
                    limpiarInputsMeses();
                    mostrarTodasLasFilas();
                    setCosto(0);
                    calcularCambio();
                    return;
                }

                // ✅ mostrar solo primeros N
                mostrarSoloPrimerosMeses(n);

                // ✅ ids primeros N para backend
                const ids = obtenerPrimerosNIds(n);
                crearInputsMeses(ids);

                // ✅ costo suma primeros N
                const suma = calcularCostoPrimerosN(n);
                setCosto(suma);

                // sugerir monto = costo pero editable
                calcularCambio();
            });

            // ==========================
            //  CAMBIO DE MODO
            // ==========================
            function actualizarModoPago() {
                if (radioTodo.checked) return uiTodo();
                if (radioAbono.checked) return uiAbono();
                if (radioMeses.checked) return uiMeses();
            }

            [radioTodo, radioAbono, radioMeses].forEach(r => {
                r.addEventListener('change', actualizarModoPago);
            });

            inputAbono.addEventListener('input', recalcularAbono);
            inputMonto.addEventListener('input', calcularCambio);

            // ==========================
            //  VALIDACIÓN SUBMIT
            // ==========================
            const form = document.querySelector('form[action="{{ url('admin/adeudos/pagar') }}"]');
            form.addEventListener('submit', function (event) {

                const costo = parseFloat(inputCostoHidden.value) || 0;
                const monto = parseFloat(inputMonto.value) || 0;

                if (radioTodo.checked) {
                    if (monto < costo) {
                        event.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Pago insuficiente',
                            text: 'El monto es menor que el adeudo total.',
                            confirmButtonColor: '#d33',
                        });
                        return false;
                    }
                }

                if (radioAbono.checked) {
                    const abono = parseFloat(inputAbono.value) || 0;

                    if (abono <= 0) {
                        event.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Abono inválido',
                            text: 'Debes escribir cuánto quieres abonar.',
                            confirmButtonColor: '#d33',
                        });
                        return false;
                    }

                    if (monto < abono) {
                        event.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Pago insuficiente',
                            text: 'El monto tiene que ser igual o mayor al abono.',
                            confirmButtonColor: '#d33',
                        });
                        return false;
                    }
                }

                if (radioMeses.checked) {
                    const n = parseInt(selectMeses.value) || 0;

                    if (n <= 0 || costo <= 0) {
                        event.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Selecciona meses',
                            text: 'Debes elegir cuántos meses quieres pagar.',
                            confirmButtonColor: '#d33',
                        });
                        return false;
                    }

                    if (monto < costo) {
                        event.preventDefault();
                        Swal.fire({
                            icon: 'error',
                            title: 'Pago insuficiente',
                            text: 'El monto es menor que el total de meses seleccionados.',
                            confirmButtonColor: '#d33',
                        });
                        return false;
                    }
                }
            });

            actualizarModoPago();
        });
    </script>
@endsection