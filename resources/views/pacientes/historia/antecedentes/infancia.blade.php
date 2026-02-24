@extends('pacientes.historia.index')

@section('historia_title', 'Antecedentes Infancia')

@section('css')
<link href="{{ asset('css/form.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-child mr-2"></i>Antecedentes Infancia</h4>

    <div class="card-body">
        <form id="formInfancia" action="{{ route('paciente.historia.infancia.store', $paciente->codigo) }}" method="POST">
            @csrf

            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Vacunas:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle">
                            <!-- Opción 1: Completas -->
                            <input type="radio" 
                                   name="vacunas" 
                                   id="vacunas_completas" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesInfancia->vacunas == 1 ? 'checked' : '' }}>
                            <label for="vacunas_completas" class="btn-radio">
                                <i class="fas fa-check-circle mr-1"></i> Completas
                            </label>
                            
                            <!-- Opción 2: Incompletas -->
                            <input type="radio" 
                                   name="vacunas" 
                                   id="vacunas_incompletas" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesInfancia->vacunas == 2 ? 'checked' : '' }}>
                            <label for="vacunas_incompletas" class="btn-radio">
                                <i class="fas fa-times-circle mr-1"></i> Incompletas
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Lactancia:</label>
                    <div class="col-md-9">
                        <div class="input-group">
                            <input type="number" class="form-control" name="lactancia" id="lactancia" 
                                   value="{{ $paciente->antecedentesInfancia->lactancia ?? '' }}" 
                                   placeholder="Duración en meses" min="0" max="36">
                            <div class="input-group-append">
                                <span class="input-group-text">Meses</span>
                            </div>
                        </div>
                        <small class="form-text text-muted">Duración de la lactancia materna exclusiva</small>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-baby mr-2"></i>Desarrollo Psicomotor</h5>
                
                <div class="form-group">
                    <label class="form-label">Hitos del Desarrollo:</label>
                    
                    <div class="row">
                        <!-- Levantar la cabeza -->
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Levantar la cabeza:</span>
                                </div>
                                <input type="number" class="form-control" name="dp_levantarcabeza1" id="dp_levantarcabeza1" 
                                       value="{{ $paciente->antecedentesInfancia->dp_levantarcabeza1 ?? '' }}" 
                                       placeholder="Edad" min="0" max="12">
                                <select class="form-control" id="dp_levantarcabeza2" name="dp_levantarcabeza2" style="max-width: 120px;">
                                    <option value="">Unidad</option>
                                    <option value="MESES" {{ $paciente->antecedentesInfancia->dp_levantarcabeza2 == 'MESES' ? 'selected' : '' }}>MESES</option>
                                    <option value="AÑOS" {{ $paciente->antecedentesInfancia->dp_levantarcabeza2 == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                </select>
                            </div>
                            <input type="text" class="form-control mt-1" name="dp_levantarcabeza3" id="dp_levantarcabeza3" 
                                   value="{{ $paciente->antecedentesInfancia->dp_levantarcabeza3 ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>

                        <!-- Gatear -->
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Gatear:</span>
                                </div>
                                <input type="number" class="form-control" name="dp_gatear1" id="dp_gatear1" 
                                       value="{{ $paciente->antecedentesInfancia->dp_gatear1 ?? '' }}" 
                                       placeholder="Edad" min="0" max="18">
                                <select class="form-control" id="dp_gatear2" name="dp_gatear2" style="max-width: 120px;">
                                    <option value="">Unidad</option>
                                    <option value="MESES" {{ $paciente->antecedentesInfancia->dp_gatear2 == 'MESES' ? 'selected' : '' }}>MESES</option>
                                    <option value="AÑOS" {{ $paciente->antecedentesInfancia->dp_gatear2 == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                </select>
                            </div>
                            <input type="text" class="form-control mt-1" name="dp_gatear3" id="dp_gatear3" 
                                   value="{{ $paciente->antecedentesInfancia->dp_gatear3 ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>

                        <!-- Ponerse de pie -->
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Ponerse de pie:</span>
                                </div>
                                <input type="number" class="form-control" name="dp_ponersepie1" id="dp_ponersepie1" 
                                       value="{{ $paciente->antecedentesInfancia->dp_ponersepie1 ?? '' }}" 
                                       placeholder="Edad" min="0" max="18">
                                <select class="form-control" id="dp_ponersepie2" name="dp_ponersepie2" style="max-width: 120px;">
                                    <option value="">Unidad</option>
                                    <option value="MESES" {{ $paciente->antecedentesInfancia->dp_ponersepie2 == 'MESES' ? 'selected' : '' }}>MESES</option>
                                    <option value="AÑOS" {{ $paciente->antecedentesInfancia->dp_ponersepie2 == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                </select>
                            </div>
                            <input type="text" class="form-control mt-1" name="dp_ponersepie3" id="dp_ponersepie3" 
                                   value="{{ $paciente->antecedentesInfancia->dp_ponersepie3 ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>

                        <!-- Caminar con apoyo -->
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Caminar con apoyo:</span>
                                </div>
                                <input type="number" class="form-control" name="dp_caminarapoyo1" id="dp_caminarapoyo1" 
                                       value="{{ $paciente->antecedentesInfancia->dp_caminarapoyo1 ?? '' }}" 
                                       placeholder="Edad" min="0" max="24">
                                <select class="form-control" id="dp_caminarapoyo2" name="dp_caminarapoyo2" style="max-width: 120px;">
                                    <option value="">Unidad</option>
                                    <option value="MESES" {{ $paciente->antecedentesInfancia->dp_caminarapoyo2 == 'MESES' ? 'selected' : '' }}>MESES</option>
                                    <option value="AÑOS" {{ $paciente->antecedentesInfancia->dp_caminarapoyo2 == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                </select>
                            </div>
                            <input type="text" class="form-control mt-1" name="dp_caminarapoyo3" id="dp_caminarapoyo3" 
                                   value="{{ $paciente->antecedentesInfancia->dp_caminarapoyo3 ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>

                        <!-- Caminar solo -->
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Caminar solo:</span>
                                </div>
                                <input type="number" class="form-control" name="dp_caminarsolo1" id="dp_caminarsolo1" 
                                       value="{{ $paciente->antecedentesInfancia->dp_caminarsolo1 ?? '' }}" 
                                       placeholder="Edad" min="0" max="36">
                                <select class="form-control" id="dp_caminarsolo2" name="dp_caminarsolo2" style="max-width: 120px;">
                                    <option value="">Unidad</option>
                                    <option value="MESES" {{ $paciente->antecedentesInfancia->dp_caminarsolo2 == 'MESES' ? 'selected' : '' }}>MESES</option>
                                    <option value="AÑOS" {{ $paciente->antecedentesInfancia->dp_caminarsolo2 == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                </select>
                            </div>
                            <input type="text" class="form-control mt-1" name="dp_caminarsolo3" id="dp_caminarsolo3" 
                                   value="{{ $paciente->antecedentesInfancia->dp_caminarsolo3 ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>

                        <!-- Primeras palabras -->
                        <div class="col-md-6 mb-3">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Primeras palabras:</span>
                                </div>
                                <input type="number" class="form-control" name="dp_primeraspalabras1" id="dp_primeraspalabras1" 
                                       value="{{ $paciente->antecedentesInfancia->dp_primeraspalabras1 ?? '' }}" 
                                       placeholder="Edad" min="0" max="36">
                                <select class="form-control" id="dp_primeraspalabras2" name="dp_primeraspalabras2" style="max-width: 120px;">
                                    <option value="">Unidad</option>
                                    <option value="MESES" {{ $paciente->antecedentesInfancia->dp_primeraspalabras2 == 'MESES' ? 'selected' : '' }}>MESES</option>
                                    <option value="AÑOS" {{ $paciente->antecedentesInfancia->dp_primeraspalabras2 == 'AÑOS' ? 'selected' : '' }}>AÑOS</option>
                                </select>
                            </div>
                            <input type="text" class="form-control mt-1" name="dp_primeraspalabras3" id="dp_primeraspalabras3" 
                                   value="{{ $paciente->antecedentesInfancia->dp_primeraspalabras3 ?? '' }}" 
                                   placeholder="Observaciones">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-user-friends mr-2"></i>Características de la Niñez</h5>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="ni_socializacion" class="form-label">Socialización:</label>
                            <input type="text" class="form-control" name="ni_socializacion" id="ni_socializacion" 
                                   value="{{ $paciente->antecedentesInfancia->ni_socializacion ?? '' }}" 
                                   placeholder="Describa habilidades sociales">
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="ni_timidez" class="form-label">Timidez:</label>
                            <input type="text" class="form-control" name="ni_timidez" id="ni_timidez" 
                                   value="{{ $paciente->antecedentesInfancia->ni_timidez ?? '' }}" 
                                   placeholder="Nivel de timidez">
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="ni_aislamiento" class="form-label">Aislamiento:</label>
                            <input type="text" class="form-control" name="ni_aislamiento" id="ni_aislamiento" 
                                   value="{{ $paciente->antecedentesInfancia->ni_aislamiento ?? '' }}" 
                                   placeholder="Tendencia al aislamiento">
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="ni_enuresis" class="form-label">Enuresis:</label>
                            <input type="text" class="form-control" name="ni_enuresis" id="ni_enuresis" 
                                   value="{{ $paciente->antecedentesInfancia->ni_enuresis ?? '' }}" 
                                   placeholder="Edad de control esfínteres">
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="ni_encopresis" class="form-label">Encopresis:</label>
                            <input type="text" class="form-control" name="ni_encopresis" id="ni_encopresis" 
                                   value="{{ $paciente->antecedentesInfancia->ni_encopresis ?? '' }}" 
                                   placeholder="Control intestinal">
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Rendimiento Académico:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Bajo -->
                            <input type="radio" 
                                   name="rendimiento_academico" 
                                   id="rendimiento_bajo" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesInfancia->rendimiento_academico == 1 ? 'checked' : '' }}>
                            <label for="rendimiento_bajo" class="btn-radio">
                                <i class="fas fa-arrow-down mr-1"></i> Bajo
                            </label>
                            
                            <!-- Opción 2: Normal -->
                            <input type="radio" 
                                   name="rendimiento_academico" 
                                   id="rendimiento_normal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesInfancia->rendimiento_academico == 2 ? 'checked' : '' }}>
                            <label for="rendimiento_normal" class="btn-radio">
                                <i class="fas fa-equals mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 3: Sobresaliente -->
                            <input type="radio" 
                                   name="rendimiento_academico" 
                                   id="rendimiento_sobresaliente" 
                                   value="3" 
                                   autocomplete="off"
                                   {{ $paciente->antecedentesInfancia->rendimiento_academico == 3 ? 'checked' : '' }}>
                            <label for="rendimiento_sobresaliente" class="btn-radio">
                                <i class="fas fa-arrow-up mr-1"></i> Sobresaliente
                            </label>
                        </div>
                        <input type="text" class="form-control" name="rendimiento_academico_texto" id="rendimiento_academico_texto" 
                               value="{{ $paciente->antecedentesInfancia->rendimiento_academico_texto ?? '' }}" 
                               placeholder="Observaciones sobre el rendimiento académico">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-group">
                    <label for="informacion_adicional_infancia" class="form-label mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>Información Adicional
                    </label>
                    <textarea class="form-control" id="informacion_adicional_infancia" 
                              name="informacion_adicional_infancia" rows="4"
                              placeholder="Agregue cualquier información adicional relevante sobre la infancia...">{{ $paciente->antecedentesInfancia->informacion_adicional }}</textarea>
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
    $('#formInfancia').submit(function(e) {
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