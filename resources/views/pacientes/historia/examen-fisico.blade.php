@extends('pacientes.historia.index')

@section('historia_title', 'Examen Físico')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-file-medical-alt mr-2"></i>Examen Físico</h4>
    <div class="card-body">
        <form id="formExamenFisico" action="{{ route('paciente.historia.examen.fisico.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <!-- SECCIÓN: PARÁMETROS VITALES -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-heartbeat mr-2"></i>Parámetros Vitales</h5>
                
                <div class="row">
                    <!-- Primera fila de parámetros -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fc" class="form-label font-weight-bold">Frecuencia Cardíaca (FC):</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="fc" name="fc" value="{{ $primerExamenFisico->fc ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">/min</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="pa" class="form-label font-weight-bold">Presión Arterial (PA):</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="pa" name="pa" value="{{ $primerExamenFisico->pa ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">mmHg</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="fr" class="form-label font-weight-bold">Frecuencia Respiratoria (FR):</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="fr" name="fr" value="{{ $primerExamenFisico->fr ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">/min</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Segunda fila de parámetros -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="temp" class="form-label font-weight-bold">Temperatura:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="temp" name="temp" value="{{ $primerExamenFisico->temp ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">°C</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="peso" class="form-label font-weight-bold">Peso:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="peso" name="peso" value="{{ $primerExamenFisico->peso ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="talla" class="form-label font-weight-bold">Talla:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="talla" name="talla" value="{{ $primerExamenFisico->talla ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">Mt</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <!-- Tercera fila con el último parámetro -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="imc" class="form-label font-weight-bold">IMC</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="imc" name="imc" readonly
                                value="{{ $primerExamenFisico && $primerExamenFisico->peso && $primerExamenFisico->talla ? number_format($primerExamenFisico->peso / pow($primerExamenFisico->talla, 2), 2) : '' }}">
                            </div>
                            <small class="text-muted">Calculado automáticamente</small>
                        </div>
                    </div>   
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="per_abd" class="form-label font-weight-bold">Perímetro Abdominal:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="per_abd" name="per_abd" value="{{ $primerExamenFisico->per_abd ?? '' }}">
                                <div class="input-group-append">
                                    <span class="input-group-text">Cm</span>
                                </div>
                            </div>
                        </div>
                    </div>   
                </div>
            </div>

            <!-- SECCIÓN: SISTEMAS CORPORALES -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-user-md mr-2"></i>Sistemas Corporales</h5>
                
                @php
                    $sistemas = [
                        'general' => [
                            'label' => 'General',
                            'ejemplos' => 'Ej: Nutrición, edad aparente, nivel de confort',
                            'icon' => 'fas fa-user'
                        ],
                        'piel' => [
                            'label' => 'Piel',
                            'ejemplos' => 'Ej: Rash, hematomas, petequias, tatuajes, piercings, turgor',
                            'icon' => 'fas fa-hand-paper'
                        ],
                        'cabeza' => [
                            'label' => 'Cabeza y Cuello',
                            'ejemplos' => 'Ej: Trauma, craneo, articulación temporo-maxilar, escleras y conjuntivas, sangrado, polipos, zonas sensibles, flexibilidad, lifadenopatia, tiroides',
                            'icon' => 'fas fa-head-side-virus'
                        ],
                        'cardiovascular' => [
                            'label' => 'Cardiovascular',
                            'ejemplos' => 'Ej: Frecuencia, ritmo, S1, S2, soplos, galopes, distensión jugular',
                            'icon' => 'fas fa-heartbeat'
                        ],
                        'torax' => [
                            'label' => 'Tórax y Pulmones',
                            'ejemplos' => 'Ej: Amplitud de movimiento, percusión, crepitantes, roncos, sibilante',
                            'icon' => 'fas fa-lungs'
                        ],
                        'gastrointestinal' => [
                            'label' => 'Gastrointestinal',
                            'ejemplos' => 'Ej: Distensión, Ruidos hidroaereos, rigidez, dolor, organomegalia',
                            'icon' => 'fas fa-stomach'
                        ],
                        'extremidades' => [
                            'label' => 'Extremidades',
                            'ejemplos' => 'Ej: Rango de movimiento, dolor a la movilización, dolor a la palpación, edemas, pulsos',
                            'icon' => 'fas fa-walking'
                        ],
                        'neurologico' => [
                            'label' => 'Neurológico',
                            'ejemplos' => 'Pares craneales (II-XII), posición y marcha, motricidad (simetría, tono y fuerza), sensorio (palpación, dolor y vibración), propiocepción, reflejos',
                            'icon' => 'fas fa-brain'
                        ]
                    ];
                @endphp

                @foreach($sistemas as $sistema => $data)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label font-weight-bold">
                                <i class="{{ $data['icon'] }} mr-2"></i>{{ $data['label'] }}:
                            </label>
                            
                            <div class="mb-2">
                                <div class="btn-group-toggle-simple">
                                    <input type="radio" 
                                           name="{{ $sistema }}" 
                                           id="{{ $sistema }}_normal" 
                                           value="1" 
                                           autocomplete="off"
                                           {{ $primerExamenFisico?->$sistema == 1 ? 'checked' : '' }}
                                           onchange="updateEstado('{{ $sistema }}', 'normal')">
                                    <label for="{{ $sistema }}_normal" class="btn-radio-simple">
                                        <i class="fas fa-check mr-1"></i> Normal
                                    </label>
                                    
                                    <input type="radio" 
                                           name="{{ $sistema }}" 
                                           id="{{ $sistema }}_anormal" 
                                           value="2" 
                                           autocomplete="off"
                                           {{ $primerExamenFisico?->$sistema == 2 ? 'checked' : '' }}
                                           onchange="updateEstado('{{ $sistema }}', 'anormal')">
                                    <label for="{{ $sistema }}_anormal" class="btn-radio-simple">
                                        <i class="fas fa-exclamation-triangle mr-1"></i> Anormal
                                    </label>
                                </div>
                            </div>
                            
                            <small class="text-muted d-block mb-2">{{ $data['ejemplos'] }}</small>
                            
                            <!-- Textarea siempre visible -->
                            <div class="mt-2">
                                <textarea class="form-control" 
                                          id="{{ $sistema }}_texto" 
                                          name="{{ $sistema }}_texto" 
                                          rows="3" 
                                          placeholder="Observaciones {{ strtolower($data['label']) }}...">{{ $primerExamenFisico?->{$sistema . '_texto'} ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Examen Físico
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
.btn-group-toggle-simple {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.btn-group-toggle-simple input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.btn-radio-simple {
    min-width: 120px;
    padding: 0.5rem 1rem;
    border: 1.5px solid #d1d5db;
    color: #4b5563;
    background-color: #f9fafb;
    font-weight: 500;
    transition: all 0.2s ease;
    border-radius: 6px;
    cursor: pointer;
    text-align: center;
    display: inline-block;
    position: relative;
}

.btn-radio-simple:hover {
    border-color: #9ca3af;
    background-color: #ffffff;
    color: #1f2937;
}

.btn-radio-simple.selected {
    border-color: #1f3156 !important;
    background-color: rgba(31, 49, 86, 0.1) !important;
    color: #1f3156 !important;
    font-weight: 600 !important;
    box-shadow: 0 0 0 1px #1f3156 !important;
}

.btn-radio-simple i {
    margin-right: 6px;
    font-size: 1rem;
}

/* Estilos para tarjetas de sistemas */
.card {
    border: 1px solid rgba(31, 49, 86, 0.1);
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.card:hover {
    border-color: rgba(31, 49, 86, 0.2);
    box-shadow: 0 2px 8px rgba(31, 49, 86, 0.1);
}

.card-body {
    padding: 1.25rem;
}

/* Estilos específicos para estado normal/anormal */
.estado-normal .card {
    border-left: 4px solid #10b981;
}

.estado-anormal .card {
    border-left: 4px solid #ef4444;
}
</style>
@endsection

@section('js')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
$(document).ready(function() {
    
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Calcular IMC automáticamente cuando cambia peso o talla
    $('#peso, #talla').on('input', function() {
        calcularIMC();
    });
    
    function calcularIMC() {
        const peso = parseFloat($('#peso').val().replace(',', '.'));
        const talla = parseFloat($('#talla').val().replace(',', '.'));
        
        if (!isNaN(peso) && !isNaN(talla) && talla > 0) {
            const imc = peso / Math.pow(talla, 2);
            $('#imc').val(imc.toFixed(2));
        } else {
            $('#imc').val('');
        }
    }
    
    // Event listeners para botones radio personalizados
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('btn-radio-simple')) {
            const radioId = e.target.getAttribute('for');
            if (radioId) {
                const radio = document.getElementById(radioId);
                if (radio) {
                    // Marcar el radio button como seleccionado
                    radio.checked = true;
                    
                    // Remover la clase 'selected' de todos los botones en este grupo
                    const group = e.target.closest('.btn-group-toggle-simple');
                    group.querySelectorAll('.btn-radio-simple').forEach(btn => {
                        btn.classList.remove('selected');
                    });
                    
                    // Añadir clase 'selected' al botón clickeado
                    e.target.classList.add('selected');
                    
                    // Disparar el evento onchange
                    if (radio.onchange) {
                        radio.onchange();
                    } else if (radio.hasAttribute('onchange')) {
                        eval(radio.getAttribute('onchange'));
                    }
                }
            }
        }
    });
    
    // Inicializar estado de botones radio al cargar la página
    document.querySelectorAll('input[type="radio"]:checked').forEach(function(radio) {
        var labelFor = document.querySelector('label[for="' + radio.id + '"]');
        if (labelFor) {
            labelFor.classList.add('selected');
            // Aplicar clase de estado a la tarjeta
            const estado = radio.id.includes('_normal') ? 'normal' : 'anormal';
            const sistema = radio.id.replace('_normal', '').replace('_anormal', '');
            const card = document.querySelector(`input[name="${sistema}"]`).closest('.card');
            if (card) {
                card.parentElement.classList.add(`estado-${estado}`);
            }
        }
    });
    
    // Envío del formulario
    $('#formExamenFisico').submit(function(e) {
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Examen Físico');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Examen Físico guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Examen Físico');
                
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
});

// Función para actualizar el estado visual de la tarjeta
function updateEstado(fieldName, estado) {
    const card = document.querySelector(`input[name="${fieldName}"]`).closest('.card');
    if (card) {
        // Remover clases anteriores
        card.parentElement.classList.remove('estado-normal', 'estado-anormal');
        // Agregar nueva clase
        card.parentElement.classList.add(`estado-${estado}`);
    }
}

// Calcular IMC inicial si hay datos
document.addEventListener('DOMContentLoaded', function() {
    if ($('#peso').val() && $('#talla').val()) {
        calcularIMC();
    }
});
</script>
@endsection