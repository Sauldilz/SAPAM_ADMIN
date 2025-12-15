@extends('adminlte::page')

@section('content_header')
<h1><b>Contrato / Nuevo Contrato</b></h1>
<hr>
@stop

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Llene los datos del formulario </h3>
                <!-- /.card-tools -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
                <form action="{{ url('admin/contratos/create') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-">
                                    <div class="form-group">
                                        <label for="tipo_contrato">Tipo Contrato </label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-house-user"></i></span>
                                            </div>
                                            <select id="tipo_contrato" name="id_tipocon" class="form-control" required>
                                                @foreach ($tipocontrato as $tipo)
                                                    <option value="{{ $tipo->id_tipocon }}" data-sigla="{{ $tipo->sigla }}">
                                                        {{ $tipo->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error('id_tipocon')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>

                                </div>

                                <div class="col-md-4">
                                    <label for="codigo">Código de Contrato</label>
                                    <input id="codigo" name="codigo" type="text" class="form-control" readonly>
                                    <input type="hidden" id="numero_contrato" name="numero_contrato">
                                    <!-- 👈 nuevo campo -->
                                </div>

                                <script>
                                    function generarCodigo() {
                                        const tipoSelect = document.getElementById('tipo_contrato');
                                        const selectedOption = tipoSelect.options[tipoSelect.selectedIndex];
                                        const sigla = selectedOption.getAttribute('data-sigla');
                                        const idTipo = selectedOption.value;
                                        const anio = new Date().getFullYear().toString().slice(-2);

                                        if (sigla) {
                                            fetch(`{{ url('admin/contrato/ultimo-numero') }}/${idTipo}`)
                                                .then(response => {
                                                    if (!response.ok) throw new Error('Error HTTP ' + response.status);
                                                    return response.json();
                                                })
                                                .then(data => {
                                                    const numero = data.numero || 1;
                                                    const codigo = `${sigla}/${String(numero).padStart(3, '0')}/${anio}`;

                                                    document.getElementById('codigo').value = codigo;
                                                    document.getElementById('numero_contrato').value = numero;
                                                })
                                                .catch(err => {
                                                    console.error('Error al obtener el número:', err);
                                                    Swal.fire('Error', 'No se pudo generar el código del contrato.', 'error');
                                                });
                                        }
                                    }

                                    // Generar código al cambiar tipo
                                    document.getElementById('tipo_contrato').addEventListener('change', generarCodigo);

                                    // Generar código AUTOMÁTICAMENTE al cargar la página
                                    document.addEventListener('DOMContentLoaded', generarCodigo);
                                </script>

                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-outline card-primary">
                                <div class="card-header">
                                    <h3 class="card-title ">Llene los datos del Contribuyente </h3>
                                    <!-- /.card-tools -->

                                </div>
                                <!-- /.card-header -->
                                <div class="card-body">

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Tipo</label>
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                                    <select name="tipo" class="form-control" id="tipo_persona">
                                                        <option value="fisica">Física</option>
                                                        <option value="moral">Moral</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="row" id="nombre_apellidos_container">

                                                <div class="col-md-6" id="nombre_completo_container">
                                                    <div class="form-group">
                                                        <label for="nombre_input" id="nombre_label">Nombre del
                                                            Contribuyente</label><b>(*)</b>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-user"></i></span>
                                                            </div>
                                                            <input name="nombre" id="nombre_input" type="text"
                                                                class="form-control"
                                                                placeholder="Ingrese el Nombre Completo / Razón Social"
                                                                required value="{{ old('nombre') }}">
                                                        </div>
                                                        @error('nombre')
                                                            <small style="color: red">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <div class="col-md-6" id="apellidos_container">
                                                    <div class="form-group">
                                                        <label for="apellidos_input">Apellidos
                                                            Contribuyente</label><b>(*)</b>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-user"></i></span>
                                                            </div>
                                                            <input name="apellidos" id="apellidos_input" type="text"
                                                                class="form-control" placeholder="Ingrese los Apellidos"
                                                                value="{{ old('apellidos') }}">
                                                        </div>
                                                        @error('apellidos')
                                                            <small style="color: red">{{ $message }}</small>
                                                        @enderror
                                                    </div>
                                                </div>

                                            </div>
                                        </div>

                                    </div>
                                    <div class="row">
                                        <div class="col-md-4" id="curp_container">
                                            <div class="form-group">
                                                <label for="curp_input">CURP</label><b>(*)</b>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                                    <input name="curp" type="text" class="form-control" id="curp_input"
                                                        placeholder="CURP" maxlength="18">
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-4" id="rfc_container">
                                            <div class="form-group">
                                                <label for="rfc_input">RFC</label><b>(*)</b>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-file-invoice"></i></span>
                                                    <input name="rfc" type="text" class="form-control" id="rfc_input"
                                                        placeholder="RFC" maxlength="13">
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
                                                    <input name="correo" type="email" class="form-control"
                                                        placeholder="Ingrese El Correo Electrónico" required>
                                                </div>
                                                @error('correo')
                                                    <small style="color: red">{{ $message }}</small>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Teléfono</label><b>(*)</b>
                                                <div class="input-group mb-3">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text"><i
                                                                class="fas fa-phone"></i></span>
                                                    </div>
                                                    <input name="telefono" type="text" class="form-control"
                                                        placeholder="Ingrese el numero de Télefono" maxlength="12">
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
                                                        <span class="input-group-text"><i
                                                                class="fas fa-home"></i></span>
                                                    </div>
                                                    <input name="direccion" type="text" class="form-control"
                                                        placeholder="Ingrese la Direccion del Contribuyente"
                                                        maxlength="120">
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
                                                    <input name="observacion" type="text" class="form-control"
                                                        placeholder="Observaciones">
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
                                    <h3 class="card-title">Llene los datos de la vivienda </h3>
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
                                                            <input name="calle" id="calle_input" type="text"
                                                                class="form-control" placeholder="Escriba aqui..."
                                                                required>
                                                        </div>
                                                        @error('calle')
                                                            <small style="color: red">{{ $message }}</small>
                                                        @enderror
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
                                                            <input name="barrio" type="text" class="form-control"
                                                                placeholder="Escriba aquí..." required>
                                                        </div>
                                                        @error('barrio')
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
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-hashtag"></i></span>
                                                            </div>
                                                            <input name="numero_casa" id="numero_casa_input" type="text"
                                                                class="form-control" placeholder="Escriba aquí..."
                                                                required>
                                                        </div>
                                                        @error('numero_casa')
                                                            <small style="color: red">{{ $message }}</small>
                                                        @enderror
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
                                                            <input name="codigo_postal" type="text" class="form-control"
                                                                placeholder="Escriba aquí..." required>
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
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-border-all"></i></span>
                                                            </div>
                                                            <input name="lote" type="text" class="form-control"
                                                                placeholder="Escriba aquí..." required>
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
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-border-all"></i></span>
                                                            </div>
                                                            <input name="manzana" type="text" class="form-control"
                                                                placeholder="Escriba aquí..." required>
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
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-info"></i></span>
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
                                            <textarea name="comentarios" class="form-control" rows="2"
                                                placeholder="Escriba aquí..."></textarea>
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
                                <a href="{{url('/admin/contratos')}}" class="btn btn-secondary"> Cancelar</a>
                                <button type="submit" class="btn btn-success" id="btnGuardar"> Pagar</button>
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
        $('#curp_input, #rfc_input').on('blur', function () {

            let valor = $(this).val().trim();
            if (valor === '') return;

            $.ajax({
                url: "{{ url('admin/contribuyentes/search') }}",
                type: 'GET',
                data: { valor: valor },
                success: function (response) {

                    if (response.existe) {

                        contribuyenteDetectado = response.contribuyente; // Guardamos dueño

                        Swal.fire({
                            title: response.mensaje,
                            icon: response.icono,
                            showCancelButton: true,
                            confirmButtonText: 'Cargar datos',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {

                            if (result.isConfirmed) {
                                let c = response.contribuyente;

                                $('input[name="nombre"]').val(c.nombre);
                                $('input[name="correo"]').val(c.correo);
                                $('input[name="telefono"]').val(c.telefono);
                                $('input[name="direccion"]').val(c.direccion);
                                $('input[name="observacion"]').val(c.observacion);
                                $('input[name="rfc"]').val(c.rfc);
                                $('input[name="curp"]').val(c.curp);

                            }

                        });

                    } else {
                        contribuyenteDetectado = null;
                    }
                }
            });
        });
    </script>


    <script>
        $(document).ready(function () {
            // 1. Obtener los elementos por su ID
            const selectorTipo = $('#tipo_persona');
            const nombreContainer = $('#nombre_completo_container');
            const nombreLabel = $('#nombre_label');
            const nombreInput = $('#nombre_input');
            const apellidosContainer = $('#apellidos_container');
            const apellidosInput = $('#apellidos_input');
            const curpContainer = $('#curp_container');
            const curpInput = $('#curp_input');
            const rfcContainer = $('#rfc_container');
            const rfcInput = $('#rfc_input');

            // Función para aplicar la lógica de visibilidad y requerimiento
            function aplicarLogicaTipoPersona(tipoSeleccionado) {
                if (tipoSeleccionado === 'fisica') {
                    // ✅ PERSONA FÍSICA: Activar/Requerir CURP y Desactivar RFC
                    // a) Nombre: Cambiar Label a 'Nombre del Contribuyente'
                    nombreContainer.removeClass('col-md-12').addClass('col-md-6');
                    nombreLabel.text('Nombre(s) del Contribuyente');

                    // CURP: Visible, requerido y habilitado
                    curpContainer.show();
                    curpInput.prop('disabled', false);
                    // b) Apellidos: Mostrar y requerir (usando HTML required)
                    apellidosContainer.show().removeClass('col-md-12').addClass('col-md-6');
                    apellidosInput.prop('required', true).prop('disabled', false); // Hacer requerido

                    // RFC: Visible (ya que la PF también tiene RFC), NO requerido y NO deshabilitado
                    // Si quieres que el RFC NO se pueda "aceptar" (tu solicitud), se debe deshabilitar y no requerir.
                    rfcContainer.hide();;
                    rfcInput.prop('disabled', true); // Deshabilita el RFC al ser PF para priorizar CURP
                    rfcInput.val(''); // Limpia el valor

                } else if (tipoSeleccionado === 'moral') {
                    // ✅ PERSONA MORAL: Activar/Requerir RFC y Desactivar CURP
                    // a) Nombre: Cambiar Label a 'Razón Social (Nombre de la Empresa)'
                    nombreContainer.removeClass('col-md-6').addClass('col-md-12');
                    nombreLabel.text('Razón Social (Nombre de la Empresa)');

                    // b) Apellidos: Ocultar y remover requerimiento
                    apellidosContainer.hide();
                    apellidosInput.prop('required', false).prop('disabled', true); // No requerido y deshabilitado
                    apellidosInput.val(''); // Limpia el valor al cambiar

                    // RFC: Visible, requerido y habilitado
                    rfcContainer.show();
                    rfcInput.prop('disabled', false); // Habilita el RFC

                    // CURP: Oculto (no aplica para PM), NO requerido y deshabilitado
                    curpContainer.hide(); // Ocultar el campo
                    curpInput.prop('disabled', true); // Deshabilita el CURP
                    curpInput.val(''); // Limpia el valor
                }
            }

            // 2. Ejecutar la lógica al cargar la página (para el valor inicial)
            aplicarLogicaTipoPersona(selectorTipo.val());

            // 3. Ejecutar la lógica cada vez que el valor del select cambie
            selectorTipo.on('change', function () {
                aplicarLogicaTipoPersona($(this).val());
            });
        });
        $(document).ready(function () {
            // 1. Obtener los elementos por su ID
            const selectorTipo = $('#tipo_persona');
            // ... (variables para CURP/RFC, etc., se mantienen) ...

            // NUEVAS VARIABLES PARA NOMBRE/APELLIDO
            const nombreContainer = $('#nombre_completo_container');
            const nombreLabel = $('#nombre_label');
            const nombreInput = $('#nombre_input');
            const apellidosContainer = $('#apellidos_container');
            const apellidosInput = $('#apellidos_input');
            const curpInput = $('#curp_input'); // Ya existía
            const rfcInput = $('#rfc_input'); // Ya existía

            // Función para aplicar la lógica de visibilidad y requerimiento
            function aplicarLogicaTipoPersona(tipoSeleccionado) {
                if (tipoSeleccionado === 'fisica') {
                    // ----------------------------------------------------
                    // ✅ PERSONA FÍSICA: Nombre y Apellido
                    // ----------------------------------------------------

                    // a) Nombre: Cambiar Label a 'Nombre del Contribuyente'
                    nombreContainer.removeClass('col-md-12').addClass('col-md-6');
                    nombreLabel.text('Nombre(s) del Contribuyente');

                    // b) Apellidos: Mostrar y requerir (usando HTML required)
                    apellidosContainer.show().removeClass('col-md-12').addClass('col-md-6');
                    apellidosInput.prop('required', true).prop('disabled', false); // Hacer requerido

                    // c) Documentos
                    curpContainer.show();
                    curpInput.prop('disabled', false);
                    rfcInput.prop('disabled', true);

                } else if (tipoSeleccionado === 'moral') {
                    // ----------------------------------------------------
                    // ✅ PERSONA MORAL: Razón Social (Nombre de la empresa)
                    // ----------------------------------------------------

                    // a) Nombre: Cambiar Label a 'Razón Social (Nombre de la Empresa)'
                    nombreContainer.removeClass('col-md-6').addClass('col-md-12');
                    nombreLabel.text('Razón Social (Nombre de la Empresa)');

                    // b) Apellidos: Ocultar y remover requerimiento
                    apellidosContainer.hide();
                    apellidosInput.prop('required', false).prop('disabled', true); // No requerido y deshabilitado
                    apellidosInput.val(''); // Limpia el valor al cambiar

                    // c) Documentos
                    curpInput.prop('disabled', true);
                    curpContainer.hide(); // Puedes ocultar el CURP para PM
                    rfcInput.prop('disabled', false);

                }

                // Opcional: Limpiar los campos de identificación al cambiar el tipo de persona
                curpInput.val('');
                rfcInput.val('');
            }

            // 2. Ejecutar la lógica al cargar la página (para el valor inicial)
            aplicarLogicaTipoPersona(selectorTipo.val());

            // 3. Ejecutar la lógica cada vez que el valor del select cambie
            selectorTipo.on('change', function () {
                aplicarLogicaTipoPersona($(this).val());
            });

            // ... (resto de tu código JS se mantiene igual) ...

        });

    </script>
@endsection