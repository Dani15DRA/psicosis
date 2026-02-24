@extends('pacientes.historia.index')

@section('historia_title', 'Antecedentes Prenatales')

@section('css')
<link href="{{ asset('css/form.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-baby mr-2"></i>Antecedentes Prenatales</h4>

    <div class="card-body">
        <form id="formPrenatales" action="{{ route('paciente.historia.prenatales.store', $paciente->codigo) }}" method="POST">
            @csrf

            <div class="mb-4">                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Embarazo:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle">
                            <!-- Opción 1: Deseado -->
                            <input type="radio" 
                                   name="embarazo" 
                                   id="embarazo_deseado" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->embarazo == 1 ? 'checked' : '' }}>
                            <label for="embarazo_deseado" class="btn-radio">
                                <i class="fas fa-heart mr-1"></i> Deseado
                            </label>
                            
                            <!-- Opción 2: No Deseado -->
                            <input type="radio" 
                                   name="embarazo" 
                                   id="embarazo_no_deseado" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->embarazo == 2 ? 'checked' : '' }}>
                            <label for="embarazo_no_deseado" class="btn-radio">
                                <i class="fas fa-heart-broken mr-1"></i> No Deseado
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Planificación:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Sí -->
                            <input type="radio" 
                                   name="planificacion" 
                                   id="planificacion_si" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->planificacion == 1 ? 'checked' : '' }}>
                            <label for="planificacion_si" class="btn-radio">
                                <i class="fas fa-check mr-1"></i> Sí
                            </label>
                            
                            <!-- Opción 2: No -->
                            <input type="radio" 
                                   name="planificacion" 
                                   id="planificacion_no" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->planificacion == 2 ? 'checked' : '' }}>
                            <label for="planificacion_no" class="btn-radio">
                                <i class="fas fa-times mr-1"></i> No
                            </label>
                        </div>
                        <input type="text" class="form-control" name="planificacion_texto" 
                               value="{{ $paciente->prenatal->planificacion_texto ?? '' }}" 
                               placeholder="Método de planificación utilizado (si aplica)">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Control Prenatal:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Completo -->
                            <input type="radio" 
                                   name="prenatal" 
                                   id="prenatal_completo" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->prenatal == 1 ? 'checked' : '' }}>
                            <label for="prenatal_completo" class="btn-radio">
                                <i class="fas fa-check-circle mr-1"></i> Completo
                            </label>
                            
                            <!-- Opción 2: Incompleto -->
                            <input type="radio" 
                                   name="prenatal" 
                                   id="prenatal_incompleto" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->prenatal == 2 ? 'checked' : '' }}>
                            <label for="prenatal_incompleto" class="btn-radio">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Incompleto
                            </label>
                        </div>
                        <input type="text" class="form-control" name="prenatal_texto" 
                               value="{{ $paciente->prenatal->prenatal_texto ?? '' }}" 
                               placeholder="Detalles del control (n° de consultas, semanas, etc.)">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Complicaciones:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: Sí -->
                            <input type="radio" 
                                   name="obstetricias" 
                                   id="obstetricias_si" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->obstetricias == 1 ? 'checked' : '' }}>
                            <label for="obstetricias_si" class="btn-radio">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Sí
                            </label>
                            
                            <!-- Opción 2: No -->
                            <input type="radio" 
                                   name="obstetricias" 
                                   id="obstetricias_no" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->obstetricias == 2 ? 'checked' : '' }}>
                            <label for="obstetricias_no" class="btn-radio">
                                <i class="fas fa-check mr-1"></i> No
                            </label>
                        </div>
                        <input type="text" class="form-control" name="obstericias_texto" 
                               value="{{ $paciente->prenatal->obstericias_texto ?? '' }}" 
                               placeholder="Especifique complicaciones (si las hubo)">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Tipo de Parto:</label>
                    <div class="col-md-9">
                        <div class="btn-group btn-group-toggle mb-3">
                            <!-- Opción 1: A Término -->
                            <input type="radio" 
                                   name="parto" 
                                   id="parto_termino" 
                                   value="1" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->parto == 1 ? 'checked' : '' }}>
                            <label for="parto_termino" class="btn-radio">
                                <i class="fas fa-calendar-check mr-1"></i> A Término
                            </label>
                            
                            <!-- Opción 2: Pretérmino -->
                            <input type="radio" 
                                   name="parto" 
                                   id="parto_pretermino" 
                                   value="2" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->parto == 2 ? 'checked' : '' }}>
                            <label for="parto_pretermino" class="btn-radio">
                                <i class="fas fa-calendar-minus mr-1"></i> Pretérmino
                            </label>
                            
                            <!-- Opción 3: Post-término -->
                            <input type="radio" 
                                   name="parto" 
                                   id="parto_posttermino" 
                                   value="3" 
                                   autocomplete="off"
                                   {{ $paciente->prenatal->parto == 3 ? 'checked' : '' }}>
                            <label for="parto_posttermino" class="btn-radio">
                                <i class="fas fa-calendar-plus mr-1"></i> Post-término
                            </label>
                        </div>
                        <input type="text" class="form-control" name="parto_texto" 
                               value="{{ $paciente->prenatal->parto_texto ?? '' }}" 
                               placeholder="Detalles adicionales del parto">
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <div class="form-group">
                    <label for="informacion_adicional_prenatal" class="form-label mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>Observaciones Adicionales
                    </label>
                    <textarea class="form-control" id="informacion_adicional_prenatal" 
                              name="informacion_adicional_prenatal" rows="4"
                              placeholder="Agregue cualquier información adicional relevante...">{{ $paciente->prenatal->informacion_adicional }}</textarea>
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
    $('#formPrenatales').submit(function(e) {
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