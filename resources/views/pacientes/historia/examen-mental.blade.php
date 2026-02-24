@extends('pacientes.historia.index')

@section('historia_title', 'Examen Mental')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-brain mr-2"></i>Examen Mental</h4>

    <div class="card-body">
        <form id="formExamenMental" action="{{ route('paciente.historia.examen.mental.store', $paciente->codigo) }}" method="POST">
            @csrf

            <!-- Aspecto General y Conducta -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Aspecto General y Conducta:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="aspecto" 
                                   id="aspecto_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->aspecto == 1 ? 'checked' : '' }}>
                            <label for="aspecto_normal" class="btn-radio">
                                <i class="fas fa-check-circle mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="aspecto" 
                                   id="aspecto_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->aspecto == 2 ? 'checked' : '' }}>
                            <label for="aspecto_anormal" class="btn-radio">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Edad aparente, expresión facial, vestimenta, aliño, olor, usa silla de ruedas/bastón/lentes/audífonos, actividad motora, movimientos discinéticos/rueda dentada, cooperativo/evasivo/manipulativo/guarda información/suspicaz, calmado/agitado, contacto visual, interesado en entrevista (evita la mirada, mirada fija al espacio), musitar.
                        </small>
                        <textarea class="form-control" name="aspecto_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas del aspecto general y conducta...">{{ $primerExamenMental?->aspecto_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Lenguaje -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Lenguaje:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="lenguaje" 
                                   id="lenguaje_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->lenguaje == 1 ? 'checked' : '' }}>
                            <label for="lenguaje_normal" class="btn-radio">
                                <i class="fas fa-comments mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="lenguaje" 
                                   id="lenguaje_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->lenguaje == 2 ? 'checked' : '' }}>
                            <label for="lenguaje_anormal" class="btn-radio">
                                <i class="fas fa-comment-slash mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: velocidad (callado, enlentecido, normal, acelerado) y volumen (bajo, normal, alto), ritmo (monocorde, disártrico, latencia), calidad (espontáneo, pomposo), nivel del lenguaje (neologismo, palabras por aproximación, fonética).
                        </small>
                        <textarea class="form-control" name="lenguaje_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas del lenguaje...">{{ $primerExamenMental?->lenguaje_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Ánimo -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Ánimo:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="animo" 
                                   id="animo_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->animo == 1 ? 'checked' : '' }}>
                            <label for="animo_normal" class="btn-radio">
                                <i class="fas fa-smile mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="animo" 
                                   id="animo_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->animo == 2 ? 'checked' : '' }}>
                            <label for="animo_anormal" class="btn-radio">
                                <i class="fas fa-frown mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Molesto, triste, frustrado, alegre (intensidad 0-10).
                        </small>
                        <textarea class="form-control" name="animo_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas del ánimo...">{{ $primerExamenMental?->animo_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Afecto -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Afecto:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="afecto" 
                                   id="afecto_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->afecto == 1 ? 'checked' : '' }}>
                            <label for="afecto_normal" class="btn-radio">
                                <i class="fas fa-heart mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="afecto" 
                                   id="afecto_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->afecto == 2 ? 'checked' : '' }}>
                            <label for="afecto_anormal" class="btn-radio">
                                <i class="fas fa-heart-broken mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Tipo de afecto (deprimido, normal, alegre, eufórico, ansioso, irritable), estabilidad (estable, inestable), congruente con el ánimo, cantidad de afecto (plano, restringido, adecuado).
                        </small>
                        <textarea class="form-control" name="afecto_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas del afecto...">{{ $primerExamenMental?->afecto_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Percepción -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Percepción:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="percepcion" 
                                   id="percepcion_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->percepcion == 1 ? 'checked' : '' }}>
                            <label for="percepcion_normal" class="btn-radio">
                                <i class="fas fa-eye mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="percepcion" 
                                   id="percepcion_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->percepcion == 2 ? 'checked' : '' }}>
                            <label for="percepcion_anormal" class="btn-radio">
                                <i class="fas fa-eye-slash mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Ilusiones, alucinaciones, despersonalización, desrealización, etc.
                        </small>
                        <textarea class="form-control" name="percepcion_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas de la percepción...">{{ $primerExamenMental?->percepcion_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Pensamiento -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Pensamiento:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="pensamiento" 
                                   id="pensamiento_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->pensamiento == 1 ? 'checked' : '' }}>
                            <label for="pensamiento_normal" class="btn-radio">
                                <i class="fas fa-lightbulb mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="pensamiento" 
                                   id="pensamiento_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->pensamiento == 2 ? 'checked' : '' }}>
                            <label for="pensamiento_anormal" class="btn-radio">
                                <i class="fas fa-exclamation-circle mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Flujo de ideas (lógico, circunstancial, tangencial, descarrilado, fuga de ideas, incoherente, reverberante, ecolalia, perseverancia), contenido del pensamiento (suicida/homicida), delirios, obsesiones, fobias, pobreza/abundancia.
                        </small>
                        <textarea class="form-control" name="pensamiento_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas del pensamiento...">{{ $primerExamenMental?->pensamiento_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Sensorio y Orientación -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Sensorio y Orientación:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="sensorio" 
                                   id="sensorio_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->sensorio == 1 ? 'checked' : '' }}>
                            <label for="sensorio_normal" class="btn-radio">
                                <i class="fas fa-compass mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="sensorio" 
                                   id="sensorio_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->sensorio == 2 ? 'checked' : '' }}>
                            <label for="sensorio_anormal" class="btn-radio">
                                <i class="fas fa-exclamation mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Orientación (persona, lugar y tiempo), memoria reciente y remota, atención/concentración.
                        </small>
                        <textarea class="form-control" name="sensorio_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas del sensorio...">{{ $primerExamenMental?->sensorio_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Conciencia de Enfermedad -->
            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Conciencia de Enfermedad:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Normal -->
                            <input type="radio" 
                                   name="conciencia" 
                                   id="conciencia_normal" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->conciencia == 1 ? 'checked' : '' }}>
                            <label for="conciencia_normal" class="btn-radio">
                                <i class="fas fa-user-md mr-1"></i> Normal
                            </label>
                            
                            <!-- Opción 2: Anormal -->
                            <input type="radio" 
                                   name="conciencia" 
                                   id="conciencia_anormal" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $primerExamenMental?->conciencia == 2 ? 'checked' : '' }}>
                            <label for="conciencia_anormal" class="btn-radio">
                                <i class="fas fa-question-circle mr-1"></i> Anormal
                            </label>
                        </div>
                        <small class="text-muted mb-2 d-block">
                            <i class="fas fa-info-circle mr-1"></i>
                            Ej: Reconocer enfermedad (síntomas, necesidad de ayuda, por qué acude a consulta), entiende el contexto social.
                        </small>
                        <textarea class="form-control" name="conciencia_texto" rows="3" 
                                  placeholder="Describa las observaciones específicas de la conciencia de enfermedad...">{{ $primerExamenMental?->conciencia_texto ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Examen Mental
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
    $('#formExamenMental').submit(function(e) {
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Examen Mental');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Examen Mental guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Examen Mental');
                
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
    if (!$('style:contains(".btn-radio.selected")').length) {
        $('head').append('<style>.btn-radio.selected { border-color: #1f3156 !important; background-color: rgba(31, 49, 86, 0.1) !important; color: #1f3156 !important; font-weight: 600 !important; box-shadow: 0 0 0 1px #1f3156 !important; }</style>');
    }
});
</script>
@endsection