@extends('adminlte::page')

@section('content_header')
<h1><b>Contrato / Editar Contrato</b></h1>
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
                <form action="{{ url('admin/contratos', $contrato->id_contrato) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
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
                                            <select id="tipo_contrato" name="id_tipocon" class="form-control" required>
                                                @foreach ($tipocontrato as $tipo)
                                                    <option value="{{ $tipo->id_tipocon }}" {{ $tipo->nombre == $contrato->TipoContrato->pluck('nombre') ? 'selected' : '' }}>
                                                        {{ $tipo->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label for="codigo">Código de Contrato</label>
                                    <input value="{{ $contrato->contrato }}" id="codigo" name="codigo" type="text"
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
                                    <h3 class="card-title ">Llene los datos del Contribuyente </h3>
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
                                                            <select name="tipo" class="form-control" id="tipo_persona">
                                                                <option value="fisica" {{ $contribuyente->tipo == 'fisica' ? 'selected' : ''}}>
                                                                    Física</option>
                                                                <option value="moral" {{ $contribuyente->tipo == 'moral' ? 'selected' : ''}}>Moral</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="form-group">
                                                        <label for="">Nombre del Contribuyente o empresa</label><b>(*)</b>
                                                        <div class="input-group mb-3">
                                                            <div class="input-group-prepend">
                                                                <span class="input-group-text"><i
                                                                        class="fas fa-user"></i></span>
                                                            </div>
                                                            <input value="{{ $contribuyente->nombre }}" name="nombre"
                                                                type="text" class="form-control"
                                                                placeholder="Ingrese el nombre completo, apellidos primero" required>

                                                            <input type="hidden"
                                                                value="{{ $contribuyente->id_contribuyente }}"
                                                                name="id_contribuyente" id="id_contribuyente">
                                                        </div>
                                                        @error('nombre')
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
                                                    <input value="{{ $contribuyente->curp }}" name="curp" type="text"
                                                        class="form-control" id="curp_input" placeholder="CURP"
                                                        maxlength="18">
                                                </div>

                                            </div>
                                        </div>
                                        <div class="col-md-4" id="rfc_container">
                                            <div class="form-group">
                                                <label for="rfc_input">RFC</label><b>(*)</b>
                                                <div class="input-group">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-file-invoice"></i></span>
                                                    <input value="{{ $contribuyente->rfc }}" name="rfc" type="text"
                                                        class="form-control" id="rfc_input" placeholder="RFC"
                                                        maxlength="13">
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
                                                    <input value="{{ $contribuyente->correo }}" name="correo"
                                                        type="email" class="form-control"
                                                        placeholder="Ingrese El Correo Electrónico">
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
                                                    <input value="{{ $contribuyente->telefono }}" name="telefono"
                                                        type="text" class="form-control"
                                                        placeholder="Ingrese el numero de Télefono">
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
                                                    <input value="{{ $contribuyente->direccion }}" name="direccion"
                                                        type="text" class="form-control"
                                                        placeholder="Ingrese la Direccion del Contribuyente" required>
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
                                                    <input value="{{ $contribuyente->observacion }}" name="observacion"
                                                        type="text" class="form-control" placeholder="Observaciones"
                                                        required>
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
                                                            <input value="{{ $vivienda->calle }}" name="calle"
                                                                id="calle_input" type="text" class="form-control"
                                                                placeholder="Escriba aqui..." required>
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
                                                            <input value="{{ $vivienda->barrio }}" name="barrio"
                                                                type="text" class="form-control"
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
                                                            <input value="{{ $vivienda->numero_casa }}"
                                                                name="numero_casa" id="numero_casa_input" type="text"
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
                                                            <input value="{{ $vivienda->codigo_postal }}"
                                                                name="codigo_postal" type="text" class="form-control"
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
                                                            <input value="{{ $vivienda->lote }}" name="lote" type="text"
                                                                class="form-control" placeholder="Escriba aquí..."
                                                                required>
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
                                                            <input value="{{ $vivienda->manzana }}" name="manzana"
                                                                type="text" class="form-control"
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
                                                                placeholder="Escriba aquí..."
                                                                required>{{ $vivienda->descripcion }}</textarea>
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
                                            <textarea value="{{ $contrato->comentarios }}" name="comentarios"
                                                class="form-control" rows="2"
                                                placeholder="...">{{ $contrato->comentarios }}</textarea>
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
                                <button type="submit" class="btn btn-success"> Actualizar</button>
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
        $(document).ready(function () {
            // Detectar cuando el usuario termina de escribir CURP o RFC
            $('#curp_input, #rfc_input').on('blur', function () {
                let valor = $(this).val().trim();
                if (valor === '') return; // Si no hay nada, no hacemos nada

                $.ajax({
                    url: "{{ url('admin/contribuyentes/search') }}",
                    type: 'GET',
                    data: { valor: valor },
                    success: function (response) {
                        if (response.existe) {
                            Swal.fire({
                                title: response.mensaje,
                                icon: response.icono,
                                showCancelButton: true,
                                confirmButtonText: 'Cargar datos',
                                cancelButtonText: 'Cancelar'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    let c = response.contribuyente;
                                    $('input[name="id_contribuyente"]').val(c.id_contribuyente);
                                    $('input[name="nombre"]').val(c.nombre);
                                    $('input[name="correo"]').val(c.correo);
                                    $('input[name="telefono"]').val(c.telefono);
                                    $('input[name="direccion"]').val(c.direccion);
                                    $('input[name="observacion"]').val(c.observacion);
                                    $('input[name="rfc"]').val(c.rfc);
                                    $('input[name="curp"]').val(c.curp);
                                }
                            });
                        }
                        // Si no existe, no mostramos nada: el usuario puede crear uno nuevo
                    },
                    error: function () {
                        Swal.fire('Error', 'Hubo un problema al verificar el contribuyente.', 'error');
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function () {
            // 1. Obtener los elementos por su ID
            const selectorTipo = $('#tipo_persona');
            const curpContainer = $('#curp_container');
            const curpInput = $('#curp_input');
            const rfcContainer = $('#rfc_container');
            const rfcInput = $('#rfc_input');

            // Función para aplicar la lógica de visibilidad y requerimiento
            function aplicarLogicaTipoPersona(tipoSeleccionado) {
                if (tipoSeleccionado === 'fisica') {
                    // ✅ PERSONA FÍSICA: Activar/Requerir CURP y Desactivar RFC

                    // CURP: Visible, requerido y habilitado
                    curpContainer.show();
                    curpInput.prop('disabled', false);

                    // RFC: Visible (ya que la PF también tiene RFC), NO requerido y NO deshabilitado
                    // Si quieres que el RFC NO se pueda "aceptar" (tu solicitud), se debe deshabilitar y no requerir.
                    rfcContainer.hide();
                    rfcInput.prop('disabled', true); // Deshabilita el RFC al ser PF para priorizar CURP
                    rfcInput.val(''); // Limpia el valor

                } else if (tipoSeleccionado === 'moral') {
                    // ✅ PERSONA MORAL: Activar/Requerir RFC y Desactivar CURP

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
    </script>
@endsection