@extends('pacientes.historia.index')

@section('historia_title', 'Diagnóstico')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-diagnoses mr-2"></i>Diagnóstico</h4>

    <div class="card-body">
        <form id="formDiagnostico" action="{{ route('paciente.historia.diagnostico.store', $paciente->codigo) }}" method="POST">
            @csrf

            <!-- Sección de Diagnóstico Biomédico -->
            <div class="mb-5">
                <h5 class="mb-4 text-primary border-bottom pb-2">
                    <i class="fas fa-medkit mr-2"></i>Diagnóstico Biomédico
                </h5>
                
                <div id="diagnosticos-container">
                    @php
                        $bioCount = isset($paciente->diagnostico) ? count(array_filter([
                            $paciente->diagnostico->b_diagnostico1 ?? null,
                            $paciente->diagnostico->b_diagnostico2 ?? null,
                            $paciente->diagnostico->b_diagnostico3 ?? null,
                            $paciente->diagnostico->b_diagnostico4 ?? null,
                            $paciente->diagnostico->b_diagnostico5 ?? null
                        ])) : 1;
                    @endphp
                    
                    @for($i = 1; $i <= $bioCount; $i++)
                        <div class="diagnostico-item mb-4 p-3 bg-light rounded border">
                            <div class="form-group mb-3">
                                <label class="form-label">
                                    <i class="fas fa-stethoscope mr-1"></i>Diagnóstico Biomédico {{$i}}:
                                </label>
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control diagnostico-input" 
                                           name="b_diagnostico{{$i}}" 
                                           value="{{ $paciente->diagnostico->{'b_diagnostico'.$i} ?? '' }}" 
                                           placeholder="Ingrese diagnóstico y presione Enter para buscar en CIE-10" 
                                           data-tipo="b" 
                                           data-numero="{{$i}}">
                                    <div class="input-group-append">
                                        <button type="button" 
                                                class="btn btn-outline-primary buscar-diagnostico" 
                                                data-tipo="b" 
                                                data-numero="{{$i}}"
                                                title="Buscar en CIE-10">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if($i > 1)
                                            <button type="button" 
                                                    class="btn btn-outline-danger remove-diagnostico ml-1" 
                                                    title="Eliminar diagnóstico">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-0">
                                <label class="form-label mb-2">Tipo de diagnóstico:</label>
                                <div class="btn-group btn-group-toggle w-100">
                                    <!-- Opción: Presuntivo -->
                                    <input type="radio" 
                                           name="b_op{{$i}}" 
                                           id="b_op{{$i}}_presuntivo" 
                                           value="1" 
                                           autocomplete="off"
                                           {{ isset($paciente->diagnostico->{'b_op'.$i}) && $paciente->diagnostico->{'b_op'.$i} == 1 ? 'checked' : '' }}>
                                    <label for="b_op{{$i}}_presuntivo" class="btn-radio">
                                        <i class="fas fa-question-circle mr-1"></i> Presuntivo
                                    </label>
                                    
                                    <!-- Opción: Definitivo -->
                                    <input type="radio" 
                                           name="b_op{{$i}}" 
                                           id="b_op{{$i}}_definitivo" 
                                           value="2" 
                                           autocomplete="off"
                                           {{ isset($paciente->diagnostico->{'b_op'.$i}) && $paciente->diagnostico->{'b_op'.$i} == 2 ? 'checked' : '' }}>
                                    <label for="b_op{{$i}}_definitivo" class="btn-radio">
                                        <i class="fas fa-check-circle mr-1"></i> Definitivo
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
                
                <!-- Botón para agregar más diagnósticos biomédicos -->
                <div class="form-group text-center mt-3">
                    <button type="button" id="add-diagnostico" class="btn btn-outline-primary" 
                            {{ $bioCount >= 5 ? 'disabled' : '' }}>
                        <i class="fas fa-plus-circle mr-2"></i>Agregar diagnóstico biomédico
                    </button>
                    <small class="form-text text-muted d-block mt-1">Máximo 5 diagnósticos</small>
                </div>
            </div>

            <!-- Sección de Diagnóstico de Salud Mental -->
            <div class="mb-5">
                <h5 class="mb-4 text-primary border-bottom pb-2">
                    <i class="fas fa-brain mr-2"></i>Diagnóstico de Salud Mental
                </h5>
                
                <div id="salud-mental-container">
                    @php
                        $smCount = isset($paciente->diagnostico) ? count(array_filter([
                            $paciente->diagnostico->s_diagnostico1 ?? null,
                            $paciente->diagnostico->s_diagnostico2 ?? null,
                            $paciente->diagnostico->s_diagnostico3 ?? null,
                            $paciente->diagnostico->s_diagnostico4 ?? null,
                            $paciente->diagnostico->s_diagnostico5 ?? null
                        ])) : 1;
                    @endphp
                    
                    @for($i = 1; $i <= $smCount; $i++)
                        <div class="salud-mental-item mb-4 p-3 bg-light rounded border">
                            <div class="form-group mb-3">
                                <label class="form-label">
                                    <i class="fas fa-mental-health mr-1"></i>Diagnóstico Salud Mental {{$i}}:
                                </label>
                                <div class="input-group">
                                    <input type="text" 
                                           class="form-control diagnostico-input" 
                                           name="s_diagnostico{{$i}}" 
                                           value="{{ $paciente->diagnostico->{'s_diagnostico'.$i} ?? '' }}" 
                                           placeholder="Ingrese diagnóstico y presione Enter para buscar en CIE-10" 
                                           data-tipo="s" 
                                           data-numero="{{$i}}">
                                    <div class="input-group-append">
                                        <button type="button" 
                                                class="btn btn-outline-primary buscar-diagnostico" 
                                                data-tipo="s" 
                                                data-numero="{{$i}}"
                                                title="Buscar en CIE-10">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if($i > 1)
                                            <button type="button" 
                                                    class="btn btn-outline-danger remove-salud-mental ml-1" 
                                                    title="Eliminar diagnóstico">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group mb-0">
                                <label class="form-label mb-2">Tipo de diagnóstico:</label>
                                <div class="btn-group btn-group-toggle w-100">
                                    <!-- Opción: Presuntivo -->
                                    <input type="radio" 
                                           name="s_op{{$i}}" 
                                           id="s_op{{$i}}_presuntivo" 
                                           value="1" 
                                           autocomplete="off"
                                           {{ isset($paciente->diagnostico->{'s_op'.$i}) && $paciente->diagnostico->{'s_op'.$i} == 1 ? 'checked' : '' }}>
                                    <label for="s_op{{$i}}_presuntivo" class="btn-radio">
                                        <i class="fas fa-question-circle mr-1"></i> Presuntivo
                                    </label>
                                    
                                    <!-- Opción: Definitivo -->
                                    <input type="radio" 
                                           name="s_op{{$i}}" 
                                           id="s_op{{$i}}_definitivo" 
                                           value="2" 
                                           autocomplete="off"
                                           {{ isset($paciente->diagnostico->{'s_op'.$i}) && $paciente->diagnostico->{'s_op'.$i} == 2 ? 'checked' : '' }}>
                                    <label for="s_op{{$i}}_definitivo" class="btn-radio">
                                        <i class="fas fa-check-circle mr-1"></i> Definitivo
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endfor
                </div>
                
                <!-- Botón para agregar más diagnósticos de salud mental -->
                <div class="form-group text-center mt-3">
                    <button type="button" id="add-salud-mental" class="btn btn-outline-primary" 
                            {{ $smCount >= 5 ? 'disabled' : '' }}>
                        <i class="fas fa-plus-circle mr-2"></i>Agregar diagnóstico salud mental
                    </button>
                    <small class="form-text text-muted d-block mt-1">Máximo 5 diagnósticos</small>
                </div>
            </div>
            
            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Diagnóstico
                    </button>
                </div>
            </div>

            <!-- Plantillas para nuevos diagnósticos -->
            <template id="diagnostico-template">
                <div class="diagnostico-item mb-4 p-3 bg-light rounded border">
                    <div class="form-group mb-3">
                        <label class="form-label">
                            <i class="fas fa-stethoscope mr-1"></i>Diagnóstico Biomédico <span class="diagnostico-number">X</span>:
                        </label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control diagnostico-input" 
                                   name="b_diagnosticoX" 
                                   placeholder="Ingrese diagnóstico y presione Enter para buscar en CIE-10" 
                                   data-tipo="b" 
                                   data-numero="X">
                            <div class="input-group-append">
                                <button type="button" 
                                        class="btn btn-outline-primary buscar-diagnostico" 
                                        data-tipo="b" 
                                        data-numero="X"
                                        title="Buscar en CIE-10">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-danger remove-diagnostico ml-1" 
                                        title="Eliminar diagnóstico">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0">
                        <label class="form-label mb-2">Tipo de diagnóstico:</label>
                        <div class="btn-group btn-group-toggle w-100">
                            <input type="radio" 
                                   name="b_opX" 
                                   id="b_opX_presuntivo" 
                                   value="1" 
                                   autocomplete="off">
                            <label for="b_opX_presuntivo" class="btn-radio">
                                <i class="fas fa-question-circle mr-1"></i> Presuntivo
                            </label>
                            
                            <input type="radio" 
                                   name="b_opX" 
                                   id="b_opX_definitivo" 
                                   value="2" 
                                   autocomplete="off">
                            <label for="b_opX_definitivo" class="btn-radio">
                                <i class="fas fa-check-circle mr-1"></i> Definitivo
                            </label>
                        </div>
                    </div>
                </div>
            </template>

            <template id="salud-mental-template">
                <div class="salud-mental-item mb-4 p-3 bg-light rounded border">
                    <div class="form-group mb-3">
                        <label class="form-label">
                            <i class="fas fa-mental-health mr-1"></i>Diagnóstico Salud Mental <span class="salud-mental-number">X</span>:
                        </label>
                        <div class="input-group">
                            <input type="text" 
                                   class="form-control diagnostico-input" 
                                   name="s_diagnosticoX" 
                                   placeholder="Ingrese diagnóstico y presione Enter para buscar en CIE-10" 
                                   data-tipo="s" 
                                   data-numero="X">
                            <div class="input-group-append">
                                <button type="button" 
                                        class="btn btn-outline-primary buscar-diagnostico" 
                                        data-tipo="s" 
                                        data-numero="X"
                                        title="Buscar en CIE-10">
                                    <i class="fas fa-search"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-outline-danger remove-salud-mental ml-1" 
                                        title="Eliminar diagnóstico">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group mb-0">
                        <label class="form-label mb-2">Tipo de diagnóstico:</label>
                        <div class="btn-group btn-group-toggle w-100">
                            <input type="radio" 
                                   name="s_opX" 
                                   id="s_opX_presuntivo" 
                                   value="1" 
                                   autocomplete="off">
                            <label for="s_opX_presuntivo" class="btn-radio">
                                <i class="fas fa-question-circle mr-1"></i> Presuntivo
                            </label>
                            
                            <input type="radio" 
                                   name="s_opX" 
                                   id="s_opX_definitivo" 
                                   value="2" 
                                   autocomplete="off">
                            <label for="s_opX_definitivo" class="btn-radio">
                                <i class="fas fa-check-circle mr-1"></i> Definitivo
                            </label>
                        </div>
                    </div>
                </div>
            </template>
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
    $('#formDiagnostico').submit(function(e) {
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Diagnóstico');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Diagnóstico guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Diagnóstico');
                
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
    
    // Contadores
    let counterBio = {{ $bioCount }};
    let counterSM = {{ $smCount }};
    
    // Función para abrir búsqueda de diagnóstico
    function abrirBusquedaDiagnostico(tipo, numero, termino = '') {
        const url = "{{ route('diagnosticos.buscar') }}?tipo=" + tipo + "&numero=" + numero + "&q=" + encodeURIComponent(termino);
        window.open(url, 'buscarDiagnostico', 'width=900,height=700,scrollbars=yes');
    }
    
    // Buscar diagnóstico al hacer clic en el botón de búsqueda
    $(document).on('click', '.buscar-diagnostico', function() {
        const tipo = $(this).data('tipo');
        const numero = $(this).data('numero');
        const input = $(`input[data-tipo="${tipo}"][data-numero="${numero}"]`);
        const termino = input.val().trim();
        abrirBusquedaDiagnostico(tipo, numero, termino);
    });
    
    // Buscar diagnóstico al presionar Enter en el input
    $(document).on('keypress', '.diagnostico-input', function(e) {
        if(e.which === 13) {
            e.preventDefault();
            const tipo = $(this).data('tipo');
            const numero = $(this).data('numero');
            const termino = $(this).val().trim();
            abrirBusquedaDiagnostico(tipo, numero, termino);
        }
    });
    
    // Función para actualizar un diagnóstico desde la ventana emergente
    window.actualizarDiagnostico = function(tipo, numero, codigo, nombre) {
        $(`input[name="${tipo}_diagnostico${numero}"]`).val(`${codigo} - ${nombre}`);
        // Se puede cerrar automáticamente si se desea
        // window.close();
    };
    
    // Función para agregar diagnóstico biomédico
    $('#add-diagnostico').click(function() {
        if(counterBio < 5) {
            counterBio++;
            const template = document.getElementById('diagnostico-template').content.cloneNode(true);
            const newItem = $(template);
            
            // Actualizar números y IDs
            newItem.find('.diagnostico-number').text(counterBio);
            newItem.find('input, label, button').each(function() {
                const $el = $(this);
                const attrs = ['name', 'id', 'for', 'data-numero'];
                attrs.forEach(attr => {
                    if($el.attr(attr)) {
                        $el.attr(attr, $el.attr(attr).replace('X', counterBio));
                    }
                });
            });
            
            $('#diagnosticos-container').append(newItem);
            
            if(counterBio >= 5) {
                $('#add-diagnostico').prop('disabled', true).addClass('disabled');
            }
            
            // Scroll suave al nuevo elemento
            $('html, body').animate({
                scrollTop: newItem.offset().top - 100
            }, 300);
        }
    });
    
    // Función para eliminar diagnóstico biomédico
    $(document).on('click', '.remove-diagnostico', function() {
        const container = $(this).closest('.diagnostico-item');
        if($('.diagnostico-item').length > 1) {
            container.remove();
            counterBio--;
            $('#add-diagnostico').prop('disabled', false).removeClass('disabled');
            
            // Renumerar los elementos restantes
            $('.diagnostico-item').each(function(index) {
                const newNum = index + 1;
                const $item = $(this);
                
                $item.find('.diagnostico-number').text(newNum);
                
                // Actualizar atributos
                $item.find('input, label, button').each(function() {
                    const $el = $(this);
                    const attrs = ['name', 'id', 'for', 'data-numero'];
                    attrs.forEach(attr => {
                        if($el.attr(attr) && $el.attr(attr).includes('_diagnostico') || $el.attr(attr).includes('_op')) {
                            const oldNum = $el.attr(attr).match(/\d+/)?.[0];
                            if(oldNum) {
                                $el.attr(attr, $el.attr(attr).replace(oldNum, newNum));
                            }
                        }
                    });
                });
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: 'Debe mantener al menos un diagnóstico biomédico',
                confirmButtonText: 'Entendido'
            });
        }
    });
    
    // Función para agregar diagnóstico de salud mental
    $('#add-salud-mental').click(function() {
        if(counterSM < 5) {
            counterSM++;
            const template = document.getElementById('salud-mental-template').content.cloneNode(true);
            const newItem = $(template);
            
            // Actualizar números y IDs
            newItem.find('.salud-mental-number').text(counterSM);
            newItem.find('input, label, button').each(function() {
                const $el = $(this);
                const attrs = ['name', 'id', 'for', 'data-numero'];
                attrs.forEach(attr => {
                    if($el.attr(attr)) {
                        $el.attr(attr, $el.attr(attr).replace('X', counterSM));
                    }
                });
            });
            
            $('#salud-mental-container').append(newItem);
            
            if(counterSM >= 5) {
                $('#add-salud-mental').prop('disabled', true).addClass('disabled');
            }
            
            // Scroll suave al nuevo elemento
            $('html, body').animate({
                scrollTop: newItem.offset().top - 100
            }, 300);
        }
    });
    
    // Función para eliminar diagnóstico de salud mental
    $(document).on('click', '.remove-salud-mental', function() {
        const container = $(this).closest('.salud-mental-item');
        if($('.salud-mental-item').length > 1) {
            container.remove();
            counterSM--;
            $('#add-salud-mental').prop('disabled', false).removeClass('disabled');
            
            // Renumerar los elementos restantes
            $('.salud-mental-item').each(function(index) {
                const newNum = index + 1;
                const $item = $(this);
                
                $item.find('.salud-mental-number').text(newNum);
                
                // Actualizar atributos
                $item.find('input, label, button').each(function() {
                    const $el = $(this);
                    const attrs = ['name', 'id', 'for', 'data-numero'];
                    attrs.forEach(attr => {
                        if($el.attr(attr) && $el.attr(attr).includes('_diagnostico') || $el.attr(attr).includes('_op')) {
                            const oldNum = $el.attr(attr).match(/\d+/)?.[0];
                            if(oldNum) {
                                $el.attr(attr, $el.attr(attr).replace(oldNum, newNum));
                            }
                        }
                    });
                });
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: 'Debe mantener al menos un diagnóstico de salud mental',
                confirmButtonText: 'Entendido'
            });
        }
    });
    
    // Inicializar estado de botones radio al cargar la página
    $('input[type="radio"]:checked').each(function() {
        const labelFor = $('label[for="' + $(this).attr('id') + '"]');
        if(labelFor.length) {
            labelFor.addClass('selected');
        }
    });
    
    // Manejar clic en botones radio
    $('.btn-radio').click(function() {
        const radioId = $(this).attr('for');
        if(radioId) {
            $('#' + radioId).prop('checked', true);
            $(this).closest('.btn-group-toggle').find('.btn-radio').removeClass('selected');
            $(this).addClass('selected');
        }
    });
});
</script>
@endsection