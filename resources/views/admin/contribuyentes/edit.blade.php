@extends('adminlte::page')

@section('content_header')
<h1><b>Contribuyente / Editar contribuyente</b></h1>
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
                <form action="{{ url('admin/contribuyentes', $contribuyente->id_contribuyente) }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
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
                                            <select name="tipo" class="form-control" id="tipo_persona">
                                                <option value="fisica" {{ $contribuyente->tipo == 'fisica' ? 'selected' : ''}}>Física</option>
                                                <option value="moral" {{ $contribuyente->tipo == 'moral' ? 'selected' : ''}}>Moral</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="">Nombre del Contribuyente</label><b>(*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            </div>
                                            <input name="nombre" value="{{ $contribuyente->nombre }}" type="text"
                                                class="form-control" placeholder="Ingrese El Nombre Completo" required>
                                        </div>
                                        @error('nombre')
                                            <small style="color: red">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4" id="curp_container">
                                    <div class="form-group">
                                        <label for="curp_input">CURP</label><b>(*)</b>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                            <input name="curp" value="{{ $contribuyente->curp }}" type="text"
                                                class="form-control" id="curp_input" placeholder="CURP" maxlength="18">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="row">
                        <div class="col-md-4" id="rfc_container">
                            <div class="form-group">
                                <label for="rfc_input">RFC</label><b>(*)</b>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-file-invoice"></i></span>
                                    <input name="rfc" value="{{ $contribuyente->rfc }}" type="text" class="form-control"
                                        id="rfc_input" placeholder="RFC" maxlength="13">
                                </div>

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="">Correo Electrónico</label><b>(*)</b>
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    </div>
                                    <input name="correo" value="{{ $contribuyente->correo }}" type="email"
                                        class="form-control" placeholder="Ingrese El Correo Electrónico" required>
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
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input name="telefono" value="{{ $contribuyente->telefono }}" type="text"
                                        class="form-control" placeholder="Ingrese el numero de Télefono" required>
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
                                        <span class="input-group-text"><i class="fas fa-home"></i></span>
                                    </div>
                                    <input name="direccion" value="{{ $contribuyente->direccion }}" type="text"
                                        class="form-control" placeholder="Ingrese la Direccion del Contribuyente"
                                        required>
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
                                    <input name="observacion" value="{{ $contribuyente->observacion }}" type="text"
                                        class="form-control" placeholder="Observaciones" required>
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
                        <div class="row">

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="">Comentarios</label><b>(*)</b>
                                    <div class="input-group mb-3">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-info"></i></span>
                                        </div>
                                        <textarea value="{{ $contratos->comentarios }}" name="comentarios"
                                            class="form-control" rows="2" placeholder="..."
                                            disabled>{{ $contratos->comentarios }}</textarea>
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
                                <a href="{{url('/admin/contribuyentes')}}" class="btn btn-secondary"> Cancelar</a>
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
                    curpInput.prop('required', true);
                    curpInput.prop('disabled', false);

                    // RFC: Visible (ya que la PF también tiene RFC), NO requerido y NO deshabilitado
                    // Si quieres que el RFC NO se pueda "aceptar" (tu solicitud), se debe deshabilitar y no requerir.
                    rfcContainer.show();
                    rfcInput.prop('required', false);
                    rfcInput.prop('disabled', true); // Deshabilita el RFC al ser PF para priorizar CURP
                    rfcInput.val(''); // Limpia el valor

                } else if (tipoSeleccionado === 'moral') {
                    // ✅ PERSONA MORAL: Activar/Requerir RFC y Desactivar CURP

                    // RFC: Visible, requerido y habilitado
                    rfcContainer.show();
                    rfcInput.prop('required', true);
                    rfcInput.prop('disabled', false); // Habilita el RFC

                    // CURP: Oculto (no aplica para PM), NO requerido y deshabilitado
                    curpContainer.show(); // Ocultar el campo
                    curpInput.prop('required', false);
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