@extends('pacientes.historia.index')

@section('historia_title', 'Antecedentes Adolescencia')

@section('css')
<link href="{{ asset('css/form.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-user-graduate mr-2"></i>Antecedentes Adolescencia</h4>

    <div class="card-body">
        <form id="formAdolescencia" action="{{ route('paciente.historia.adolescencia.store', $paciente->codigo) }}" method="POST">
            @csrf

            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Conductas Disociales:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-2">
                            <!-- Opción 1: Sí -->
                            <input type="radio" 
                                   name="conductas_disociales" 
                                   id="conductas_si" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesAdolescente->conductas_disociales == 1 ? 'checked' : '' }}>
                            <label for="conductas_si" class="btn-radio">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Sí
                            </label>
                            
                            <!-- Opción 2: No -->
                            <input type="radio" 
                                   name="conductas_disociales" 
                                   id="conductas_no" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesAdolescente->conductas_disociales == 2 ? 'checked' : '' }}>
                            <label for="conductas_no" class="btn-radio">
                                <i class="fas fa-check mr-1"></i> No
                            </label>
                        </div>
                        <input type="text" class="form-control" name="conductas_disociales_texto" id="conductas_disociales_texto" 
                               value="{{ $paciente->antecedentesAdolescente->conductas_disociales_texto ?? '' }}" 
                               placeholder="Especifique las conductas disociales">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Servicio Militar:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-2">
                            <!-- Opción 1: Sí -->
                            <input type="radio" 
                                   name="servicio_militar" 
                                   id="militar_si" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesAdolescente->servicio_militar == 1 ? 'checked' : '' }}>
                            <label for="militar_si" class="btn-radio">
                                <i class="fas fa-shield-alt mr-1"></i> Sí
                            </label>
                            
                            <!-- Opción 2: No -->
                            <input type="radio" 
                                   name="servicio_militar" 
                                   id="militar_no" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesAdolescente->servicio_militar == 2 ? 'checked' : '' }}>
                            <label for="militar_no" class="btn-radio">
                                <i class="fas fa-times mr-1"></i> No
                            </label>
                        </div>
                        <input type="text" class="form-control" name="servicio_militar_texto" id="servicio_militar_texto" 
                               value="{{ $paciente->antecedentesAdolescente->servicio_militar_texto ?? '' }}" 
                               placeholder="Detalles del servicio militar">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-heart mr-2"></i>Historia Sexual y Marital</h5>
                
                <div class="row">
                    <!-- Edad de inicio de relaciones sexuales -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="iniciosexo" class="form-label">Edad inicio relaciones sexuales:</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="iniciosexo" id="iniciosexo" 
                                       value="{{ $paciente->antecedentesAdolescente->iniciosexo ?? '' }}" 
                                       placeholder="Edad" min="0" max="30">
                                <div class="input-group-append">
                                    <span class="input-group-text">Años</span>
                                </div>
                            </div>
                            <input type="text" class="form-control mt-1" name="iniciosexo_texto" id="iniciosexo_texto" 
                                   value="{{ $paciente->antecedentesAdolescente->iniciosexo_texto ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>
                    </div>

                    <!-- Número de matrimonios -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="matrimonios" class="form-label">Número de matrimonios:</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="matrimonios" id="matrimonios" 
                                       value="{{ $paciente->antecedentesAdolescente->matrimonios ?? '' }}" 
                                       placeholder="Cantidad" min="0" max="10">
                                <input type="text" class="form-control" name="matrimonios_texto" id="matrimonios_texto" 
                                       value="{{ $paciente->antecedentesAdolescente->matrimonios_texto ?? '' }}" 
                                       placeholder="Observaciones">
                            </div>
                        </div>
                    </div>

                    <!-- Número de hijos -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="hijos" class="form-label">Número de hijos:</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="hijos" id="hijos" 
                                       value="{{ $paciente->antecedentesAdolescente->hijos ?? '' }}" 
                                       placeholder="Cantidad" min="0" max="20">
                                <input type="text" class="form-control" name="hijos_texto" id="hijos_texto" 
                                       value="{{ $paciente->antecedentesAdolescente->hijos_texto ?? '' }}" 
                                       placeholder="Observaciones">
                            </div>
                        </div>
                    </div>

                    <!-- Abortos -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="aborto" class="form-label">Número de abortos:</label>
                            <div class="input-group">
                                <input type="number" class="form-control" name="aborto" id="aborto" 
                                       value="{{ $paciente->antecedentesAdolescente->aborto ?? '' }}" 
                                       placeholder="Cantidad" min="0" max="10">
                                <input type="text" class="form-control" name="aborto_texto" id="aborto_texto" 
                                       value="{{ $paciente->antecedentesAdolescente->aborto_texto ?? '' }}" 
                                       placeholder="Observaciones">
                            </div>
                        </div>
                    </div>

                    <!-- Uso de métodos anticonceptivos -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label class="form-label">Métodos anticonceptivos:</label>
                            <div class="btn-group btn-group-toggle mb-2">
                                <!-- Opción 1: Sí -->
                                <input type="radio" 
                                       name="metodo" 
                                       id="metodo_si" 
                                       value="1" 
                                       autocomplete="off"
                                       {{ $paciente->antecedentesAdolescente->metodo == 1 ? 'checked' : '' }}>
                                <label for="metodo_si" class="btn-radio">
                                    <i class="fas fa-check mr-1"></i> Sí
                                </label>
                                
                                <!-- Opción 2: No -->
                                <input type="radio" 
                                       name="metodo" 
                                       id="metodo_no" 
                                       value="2" 
                                       autocomplete="off"
                                       {{ $paciente->antecedentesAdolescente->metodo == 2 ? 'checked' : '' }}>
                                <label for="metodo_no" class="btn-radio">
                                    <i class="fas fa-times mr-1"></i> No
                                </label>
                            </div>
                            <input type="text" class="form-control" name="metodo_texto" id="metodo_texto" 
                                   value="{{ $paciente->antecedentesAdolescente->metodo_texto ?? '' }}" 
                                   placeholder="Especifique métodos utilizados">
                        </div>
                    </div>

                    <!-- Enfermedades de transmisión sexual -->
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label class="form-label">Enfermedades de transmisión sexual:</label>
                            <div class="btn-group btn-group-toggle mb-2">
                                <!-- Opción 1: Sí -->
                                <input type="radio" 
                                       name="enfermedad" 
                                       id="enfermedad_si" 
                                       value="1" 
                                       autocomplete="off"
                                       {{ $paciente->antecedentesAdolescente->enfermedad == 1 ? 'checked' : '' }}>
                                <label for="enfermedad_si" class="btn-radio">
                                    <i class="fas fa-virus mr-1"></i> Sí
                                </label>
                                
                                <!-- Opción 2: No -->
                                <input type="radio" 
                                       name="enfermedad" 
                                       id="enfermedad_no" 
                                       value="2" 
                                       autocomplete="off"
                                       {{ $paciente->antecedentesAdolescente->enfermedad == 2 ? 'checked' : '' }}>
                                <label for="enfermedad_no" class="btn-radio">
                                    <i class="fas fa-check mr-1"></i> No
                                </label>
                            </div>
                            <input type="text" class="form-control" name="enfermedad_texto" id="enfermedad_texto" 
                                   value="{{ $paciente->antecedentesAdolescente->enfermedad_texto ?? '' }}" 
                                   placeholder="Especifique enfermedades">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-group">
                    <label for="informacion_adicional_adolescencia" class="form-label mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>Información Adicional
                    </label>
                    <textarea class="form-control" id="informacion_adicional_adolescencia" 
                              name="informacion_adicional_adolescencia" rows="4"
                              placeholder="Agregue cualquier información adicional relevante sobre la adolescencia...">{{ $paciente->antecedentesAdolescente->informacion_adicional }}</textarea>
                </div>
            </div>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Antecedentes
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Envío del formulario
    $('#formAdolescencia').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardar');
        
        // Mostrar loading
        btnGuardar.prop('disabled', true)
                 .html('<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Antecedentes');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Antecedentes guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Antecedentes');
                
                let errorMsg = 'Error al guardar los datos';
                if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                } else if (xhr.responseJSON?.errors) {
                    errorMsg = '<div class="text-left"><small>';
                    Object.values(xhr.responseJSON.errors).forEach(error => {
                        errorMsg += `• ${error}<br>`;
                    });
                    errorMsg += '</small></div>';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    html: errorMsg,
                    confirmButtonText: 'Entendido'
                });
            }
        });
    });
    
    // Mejorar la experiencia de usuario con los botones radio
    $('.btn-radio').click(function() {
        // Obtener el radio asociado a este label
        var radioId = $(this).attr('for');
        if (radioId) {
            // Marcar el radio button como seleccionado
            $('#' + radioId).prop('checked', true);
            
            // Remover la clase 'selected' de todos los botones en este grupo
            $(this).closest('.btn-group-toggle').find('.btn-radio').removeClass('selected');
            // Añadir clase 'selected' al botón clickeado
            $(this).addClass('selected');
        }
    });
    
    // Inicializar estado de botones radio al cargar la página
    $('input[type="radio"]:checked').each(function() {
        var labelFor = $('label[for="' + $(this).attr('id') + '"]');
        if (labelFor.length) {
            labelFor.addClass('selected');
        }
    });
    
    // Añadir clase CSS para el estado seleccionado
    $('head').append('<style>.btn-radio.selected { border-color: #1f3156 !important; background-color: rgba(31, 49, 86, 0.1) !important; color: #1f3156 !important; font-weight: 600 !important; box-shadow: 0 0 0 1px #1f3156 !important; }</style>');
});
</script>
@endsection