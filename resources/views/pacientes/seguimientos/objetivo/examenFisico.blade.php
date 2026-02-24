@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Examen Físico')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de examen físico */
        .card-body {
            padding: 2rem !important;
        }
        
        .contenido-cita {
            display: none;
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Estilo para el header interno */
        .contenido-cita h5 {
            color: var(--color-primario);
            font-weight: 600;
            font-size: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid rgba(31, 49, 86, 0.1);
            margin-bottom: 1.5rem;
        }
        
        /* Mejorar textareas y inputs */
        .contenido-cita textarea.form-control,
        .contenido-cita input.form-control {
            border: 1px solid rgba(31, 49, 86, 0.1);
            transition: all 0.3s ease;
        }
        
        .contenido-cita textarea.form-control:focus,
        .contenido-cita input.form-control:focus {
            border-color: var(--color-primario);
            box-shadow: 0 0 0 3px rgba(31, 49, 86, 0.1);
        }
        
        /* Botón de arrastrar información */
        .btn-arrastrar-info {
            background: linear-gradient(135deg, rgba(31, 49, 86, 0.1), rgba(31, 49, 86, 0.05));
            border: 1px solid rgba(31, 49, 86, 0.2);
            color: var(--color-primario);
            font-weight: 500;
            transition: all 0.3s ease;
            white-space: nowrap;
        }
        
        .btn-arrastrar-info:hover {
            background: linear-gradient(135deg, rgba(31, 49, 86, 0.2), rgba(31, 49, 86, 0.1));
            border-color: var(--color-primario);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(31, 49, 86, 0.15);
        }
        
        .btn-arrastrar-info i {
            margin-right: 0.5rem;
        }
        
        /* Estilo para grupos de inputs con unidades */
        .input-group-text {
            background-color: #f8f9fc;
            border-color: rgba(31, 49, 86, 0.1);
            color: var(--color-gris-oscuro);
        }
        
        /* Mejorar radio buttons */
        .form-check-inline {
            margin-right: 1.5rem;
        }
        
        .form-check-input:checked {
            background-color: var(--color-primario);
            border-color: var(--color-primario);
        }
        
        /* Estilo para labels de secciones */
        .form-group label.font-weight-bold {
            color: var(--color-secundario);
            margin-bottom: 0.5rem;
            display: block;
        }
        
        /* Espaciado mejorado */
        .contenido-cita {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            border: 1px solid rgba(31, 49, 86, 0.1);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        /* Estilo para observaciones */
        small.text-muted {
            font-size: 0.85rem;
            color: var(--color-gris-oscuro) !important;
            display: block;
            margin-top: 0.25rem;
            font-style: italic;
        }
        
        /* Para mostrar el contenido activo */
        .contenido-cita[data-cita].visible {
            display: block !important;
        }
        
        /* Estilo para cuando no hay seguimientos */
        .no-seguimientos {
            text-align: center;
            padding: 3rem;
            color: var(--color-gris-oscuro);
        }
        
        .no-seguimientos i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--color-gris-medio);
        }
        
        /* Estilo para el badge de estado */
        .cita-badge {
            font-size: 0.8rem;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
        }
        
        .badge-actual {
            background-color: rgba(31, 49, 86, 0.1);
            color: var(--color-primario);
        }
        
        .badge-anterior {
            background-color: #e9ecef;
            color: #495057;
        }
        
        /* Tooltip personalizado */
        [data-tooltip] {
            position: relative;
            cursor: help;
        }
        
        [data-tooltip]:before {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            padding: 0.5rem 1rem;
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            font-size: 0.85rem;
            white-space: nowrap;
            border-radius: 4px;
            display: none;
            z-index: 1000;
            margin-bottom: 5px;
        }
        
        [data-tooltip]:hover:before {
            display: block;
        }
        
        /* Estilo para el preview en el modal */
        .preview-content {
            max-height: 200px;
            overflow-y: auto;
            text-align: left;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 1rem;
            font-size: 0.9rem;
            line-height: 1.5;
            white-space: pre-wrap;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            .form-group.row .col-md-10,
            .form-group.row .col-md-2 {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .btn-arrastrar-info {
                font-size: 0.8rem;
                padding: 0.25rem 0.5rem;
            }
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-stethoscope mr-2"></i>Examen Físico
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $examenFisico->count() }} examen(es) físico(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        @if($examenFisico->isEmpty() && $citasSeguimiento->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-stethoscope"></i>
                <h5 class="mt-3">No hay exámenes físicos registrados</h5>
                <p class="text-muted">No se encontraron registros de examen físico para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            @foreach($citasSeguimiento as $index => $cita)
                @php
                    $fisico = $examenFisico->firstWhere('cod_cita', $cita->cod_secuencia);
                    $esUltima = ($cita->cod_secuencia == $ultimaSecuencia);
                    
                    // Determinar la cita anterior (la que está en el índice + 1 porque están ordenadas descendente)
                    $citaAnterior = null;
                    if ($index < count($citasSeguimiento) - 1) {
                        $citaAnterior = $citasSeguimiento[$index + 1];
                    }
                    
                    $fechaFormateada = \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y');
                    $fechaAnteriorFormateada = $citaAnterior ? \Carbon\Carbon::parse($citaAnterior->fecha)->format('d/m/Y') : '';
                @endphp
                
                <div class="contenido-cita" data-cita="{{ $cita->cod_secuencia }}" 
                     data-fecha="{{ $cita->fecha }}"
                     data-index="{{ $index }}"
                     style="display: {{ $cita->cod_secuencia == ($citaSeleccionada ?: $ultimaSecuencia) ? 'block' : 'none' }};">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
                        <div>
                            <h5 class="mb-1">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Examen Físico - Cita #{{ $cita->cod_secuencia }}
                            </h5>
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt mr-1"></i>
                                Fecha: {{ $fechaFormateada }}
                                <i class="fas fa-clock ml-3 mr-1"></i>
                                Hora: {{ $cita->hora }}
                            </small>
                        </div>
                        
                        <div class="d-flex align-items-center mt-2 mt-sm-0">
                            @if($citaAnterior)
                                <button type="button" class="btn btn-arrastrar-info btn-sm mr-2 arrastrar-info-fisico" 
                                        data-cita-actual="{{ $cita->cod_secuencia }}"
                                        data-cita-anterior="{{ $citaAnterior->cod_secuencia }}"
                                        data-fecha-anterior="{{ $fechaAnteriorFormateada }}"
                                        data-tooltip="Copiar información del examen físico anterior ({{ $fechaAnteriorFormateada }})"
                                        title="Copiar información del examen físico anterior">
                                    <i class="fas fa-copy mr-1"></i> Copiar info. anterior
                                </button>
                            @endif
                            
                            <span class="badge cita-badge {{ $esUltima ? 'badge-actual' : 'badge-anterior' }}">
                                <i class="fas {{ $esUltima ? 'fa-star' : 'fa-history' }} mr-1"></i>
                                {{ $esUltima ? 'Cita Actual' : 'Cita Anterior' }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Formulario individual para cada cita -->
                    <form id="formExamenFisico_{{ $cita->cod_secuencia }}" 
                          class="formExamenFisicoIndividual" 
                          action="{{ route('paciente.seguimiento.examenFisico.store', $paciente->codigo) }}" 
                          method="POST">
                        @csrf
                        <input type="hidden" name="cod_cita" value="{{ $cita->cod_secuencia }}">
                        
                        <!-- Signos Vitales -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-heartbeat mr-2"></i>Signos Vitales
                            </h6>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fc_{{ $cita->cod_secuencia }}" class="font-weight-bold">Frecuencia Cardíaca (FC):</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="fc_{{ $cita->cod_secuencia }}" name="fc" value="{{ $fisico->fc ?? '' }}">
                                            <div class="input-group-append"><span class="input-group-text">/min</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pa_{{ $cita->cod_secuencia }}" class="font-weight-bold">Presión Arterial (PA):</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="pa_{{ $cita->cod_secuencia }}" name="pa" value="{{ $fisico->pa ?? '' }}">
                                            <div class="input-group-append"><span class="input-group-text">mmHg</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="fr_{{ $cita->cod_secuencia }}" class="font-weight-bold">Frecuencia Respiratoria (FR):</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="fr_{{ $cita->cod_secuencia }}" name="fr" value="{{ $fisico->fr ?? '' }}">
                                            <div class="input-group-append"><span class="input-group-text">/min</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="temp_{{ $cita->cod_secuencia }}" class="font-weight-bold">Temperatura:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="temp_{{ $cita->cod_secuencia }}" name="temp" value="{{ $fisico->temp ?? '' }}">
                                            <div class="input-group-append"><span class="input-group-text">°C</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="peso_{{ $cita->cod_secuencia }}" class="font-weight-bold">Peso:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control imc-input" id="peso_{{ $cita->cod_secuencia }}" name="peso" value="{{ $fisico->peso ?? '' }}" data-cita="{{ $cita->cod_secuencia }}">
                                            <div class="input-group-append"><span class="input-group-text">kg</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="talla_{{ $cita->cod_secuencia }}" class="font-weight-bold">Talla:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control imc-input" id="talla_{{ $cita->cod_secuencia }}" name="talla" value="{{ $fisico->talla ?? '' }}" data-cita="{{ $cita->cod_secuencia }}">
                                            <div class="input-group-append"><span class="input-group-text">Mt</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="per_abd_{{ $cita->cod_secuencia }}" class="font-weight-bold">Perímetro Abdominal:</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="per_abd_{{ $cita->cod_secuencia }}" name="per_abd" value="{{ $fisico->per_abd ?? '' }}">
                                            <div class="input-group-append"><span class="input-group-text">Cm</span></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="imc_{{ $cita->cod_secuencia }}" class="font-weight-bold">IMC</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control imc-result" id="imc_{{ $cita->cod_secuencia }}" name="imc" readonly 
                                                value="{{ $fisico && $fisico->peso && $fisico->talla ? number_format($fisico->peso / pow($fisico->talla, 2), 2) : '' }}">
                                        </div>
                                    </div>
                                </div>                                                 
                            </div>
                        </div>
                        
                        <!-- Examen por Sistemas -->
                        <div class="mb-4">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user-md mr-2"></i>Examen por Sistemas
                            </h6>
                            
                            @php
                                $secciones = [
                                    'general' => ['label' => 'General', 'ejemplo' => 'Nutrición, edad aparente, nivel de confort'],
                                    'piel' => ['label' => 'Piel', 'ejemplo' => 'Rash, hematomas, petequias, tatuajes, piercings, turgor'],
                                    'cabeza' => ['label' => 'Cabeza y Cuello', 'ejemplo' => 'Trauma, craneo, articulacion temporo-maxilar, escleras y conjuntivas, sangrado, polipos, zonas sensibles, flexibilidad, lifadenopatia, tiroides'],
                                    'cardiovascular' => ['label' => 'Cardiovascular', 'ejemplo' => 'Frecuencia, ritmo, S1, S2, soplos, galopes, distension jugular'],
                                    'torax' => ['label' => 'Torax y Pulmones', 'ejemplo' => 'Amplitud de movimiento, percussion, crepitantes, roncos, sibilante'],
                                    'gastrointestinal' => ['label' => 'Gastrointestinal', 'ejemplo' => 'Distensión, Ruidos hidroaereos, rigidez, dolor, organomegalia'],
                                    'extremidades' => ['label' => 'Extremidades', 'ejemplo' => 'Rango de movimiento, dolor a la movilizacion, dolor a la palpación, edemas, pulsos'],
                                    'neurologico' => ['label' => 'Neurológico', 'ejemplo' => 'Pares craneales (II-XII), posicion y marcha, motricidad (simetria, tono y fuerza), sensorio (palpacion, dolor y vibracion), propiocepcion, reflejos']
                                ];
                            @endphp
                            
                            @foreach($secciones as $key => $seccion)
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold">{{ $seccion['label'] }}:</label>
                                    
                                    <div class="mb-2">
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" 
                                                   name="{{ $key }}" 
                                                   id="{{ $key }}_1_{{ $cita->cod_secuencia }}" 
                                                   value="1" 
                                                   {{ isset($fisico->$key) && $fisico->$key == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ $key }}_1_{{ $cita->cod_secuencia }}">Normal</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio" 
                                                   name="{{ $key }}" 
                                                   id="{{ $key }}_2_{{ $cita->cod_secuencia }}" 
                                                   value="2" 
                                                   {{ isset($fisico->$key) && $fisico->$key == 2 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ $key }}_2_{{ $cita->cod_secuencia }}">Anormal</label>
                                        </div>
                                    </div>
                                    
                                    <small class="text-muted">Ej: {{ $seccion['ejemplo'] }}</small>
                                    
                                    <textarea class="form-control mt-2" 
                                              id="{{ $key }}_texto_{{ $cita->cod_secuencia }}" 
                                              name="{{ $key }}_texto" 
                                              rows="2" 
                                              placeholder="Observaciones {{ strtolower($seccion['label']) }}...">{{ $fisico->{$key . '_texto'} ?? '' }}</textarea>
                                </div>
                            @endforeach
                        </div>
                        
                        <small class="form-text text-muted mt-2 d-block mb-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            Última modificación: {{ $fisico && $fisico->fec_modifica ? \Carbon\Carbon::parse($fisico->fec_modifica)->format('d/m/Y H:i') : 'No registrada' }}
                        </small>
                        
                        <!-- Botones de acción para cada formulario -->
                        <div class="border-top pt-4 mt-4">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary btn-cancelar-fisico">
                                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                                </button>
                                <button type="submit" class="btn btn-primary btn-guardar-fisico" data-cita="{{ $cita->cod_secuencia }}">
                                    <i class="fas fa-save mr-2"></i> Guardar Examen Físico
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ultimaSecuencia = "{{ $ultimaSecuencia }}";
    
    // Función para calcular IMC
    function calcularIMC() {
        const citaId = this.getAttribute('data-cita');
        const pesoInput = document.querySelector(`#peso_${citaId}`);
        const tallaInput = document.querySelector(`#talla_${citaId}`);
        const imcInput = document.querySelector(`#imc_${citaId}`);
        
        if (pesoInput && tallaInput && imcInput) {
            const peso = parseFloat(pesoInput.value) || 0;
            const talla = parseFloat(tallaInput.value) || 0;
            
            if (peso > 0 && talla > 0) {
                const imc = peso / (talla * talla);
                imcInput.value = imc.toFixed(2);
            } else {
                imcInput.value = '';
            }
        }
    }
    
    // Configurar eventos para cálculo de IMC
    const imcInputs = document.querySelectorAll('.imc-input');
    imcInputs.forEach(input => {
        input.addEventListener('input', calcularIMC);
        input.addEventListener('change', calcularIMC);
    });
    
    // Función para obtener la información de una cita específica
    function obtenerInfoCita(codCita) {
        const contenedor = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
        if (!contenedor) return null;
        
        const form = contenedor.querySelector('form');
        if (!form) return null;
        
        return {
            contenedor,
            form
        };
    }
    
    // Función para formatear fecha de Y-m-d a d/m/Y
    function formatearFecha(fecha) {
        if (!fecha || fecha === 'undefined') return 'desconocida';
        const partes = fecha.split('-');
        if (partes.length === 3) {
            return `${partes[2]}/${partes[1]}/${partes[0]}`;
        }
        return fecha;
    }
    
    // Función para arrastrar información de examen físico
    function arrastrarInformacionFisico(citaActual, citaAnterior, fechaAnterior) {
        console.log('Copiando información de cita:', citaAnterior, 'a cita:', citaActual);
        
        const infoAnterior = obtenerInfoCita(citaAnterior);
        const infoActual = obtenerInfoCita(citaActual);
        
        if (!infoAnterior || !infoActual) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo encontrar la información de las citas.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        // Verificar si hay información para copiar (al menos un campo con valor)
        const camposSignos = ['fc', 'pa', 'fr', 'temp', 'peso', 'talla', 'per_abd'];
        let tieneInfo = false;
        
        camposSignos.forEach(campo => {
            const valor = document.querySelector(`#${campo}_${citaAnterior}`)?.value;
            if (valor && valor.trim() !== '') tieneInfo = true;
        });
        
        const sistemas = ['general', 'piel', 'cabeza', 'cardiovascular', 'torax', 'gastrointestinal', 'extremidades', 'neurologico'];
        sistemas.forEach(sistema => {
            const radioSeleccionado = document.querySelector(`input[name="${sistema}"][id$="_${citaAnterior}"]:checked`);
            if (radioSeleccionado) tieneInfo = true;
            
            const textoObs = document.querySelector(`#${sistema}_texto_${citaAnterior}`)?.value;
            if (textoObs && textoObs.trim() !== '') tieneInfo = true;
        });
        
        if (!tieneInfo) {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: 'La cita anterior no tiene información para copiar.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        // Mostrar confirmación
        Swal.fire({
            title: '¿Copiar información?',
            html: `
                <div class="text-left">
                    <p class="mb-3">Se copiará toda la información del examen físico de la cita anterior <strong>(${fechaAnterior})</strong>:</p>
                    <ul class="text-left pl-3">
                        <li>Signos vitales</li>
                        <li>Evaluación por sistemas (Normal/Anormal)</li>
                        <li>Observaciones de cada sistema</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1f3156',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, copiar todo',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Copiar signos vitales
                const signosVitales = ['fc', 'pa', 'fr', 'temp', 'peso', 'talla', 'per_abd'];
                signosVitales.forEach(campo => {
                    const origen = document.querySelector(`#${campo}_${citaAnterior}`);
                    const destino = document.querySelector(`#${campo}_${citaActual}`);
                    
                    if (origen && destino) {
                        destino.value = origen.value;
                    }
                });
                
                // Copiar radio buttons de sistemas
                const sistemas = ['general', 'piel', 'cabeza', 'cardiovascular', 'torax', 'gastrointestinal', 'extremidades', 'neurologico'];
                sistemas.forEach(sistema => {
                    // Buscar el radio button seleccionado en la cita anterior
                    const radioOrigen = document.querySelector(`input[name="${sistema}"][id$="_${citaAnterior}"]:checked`);
                    if (radioOrigen) {
                        // Buscar el radio button correspondiente en la cita actual
                        const radioDestino = document.querySelector(`input[name="${sistema}"][id$="_${citaActual}"][value="${radioOrigen.value}"]`);
                        if (radioDestino) {
                            radioDestino.checked = true;
                        }
                    }
                    
                    // Copiar observaciones
                    const obsOrigen = document.querySelector(`#${sistema}_texto_${citaAnterior}`);
                    const obsDestino = document.querySelector(`#${sistema}_texto_${citaActual}`);
                    
                    if (obsOrigen && obsDestino) {
                        obsDestino.value = obsOrigen.value;
                    }
                });
                
                // Recalcular IMC
                const pesoInput = document.querySelector(`#peso_${citaActual}`);
                if (pesoInput) {
                    calcularIMC.call(pesoInput);
                }
                
                Swal.fire({
                    icon: 'success',
                    title: 'Información copiada',
                    text: `Se ha copiado la información del examen físico de la cita del ${fechaAnterior}.`,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Event listener para los botones de arrastrar información
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-fisico');
        if (button) {
            e.preventDefault();
            const citaActual = button.dataset.citaActual;
            const citaAnterior = button.dataset.citaAnterior;
            const fechaAnterior = button.dataset.fechaAnterior;
            
            if (citaActual && citaAnterior) {
                arrastrarInformacionFisico(citaActual, citaAnterior, fechaAnterior);
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo identificar la cita anterior.',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#1f3156'
                });
            }
        }
    });
    
    // Función para mostrar/ocultar contenido según la fecha seleccionada
    function mostrarSeguimientoPorFecha(codCita) {
        // Ocultar todos los contenidos primero
        document.querySelectorAll('.contenido-cita').forEach(div => {
            div.style.display = 'none';
        });
        
        // Mostrar solo el contenido de la cita seleccionada
        const contenidoSeleccionado = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
        if (contenidoSeleccionado) {
            contenidoSeleccionado.style.display = 'block';
        }
    }
    
    // Manejar la redirección cuando se cambia la fecha
    const selectFecha = document.getElementById('fechaSeguimiento');
    if (selectFecha) {
        // Configurar valor inicial del select
        const urlParams = new URLSearchParams(window.location.search);
        const citaSeleccionada = urlParams.get('cita');
        
        if (citaSeleccionada) {
            selectFecha.value = citaSeleccionada;
            mostrarSeguimientoPorFecha(citaSeleccionada);
        } else if (ultimaSecuencia) {
            selectFecha.value = ultimaSecuencia;
            mostrarSeguimientoPorFecha(ultimaSecuencia);
        }
        
        // Event listener para cambios en el selector de fecha
        selectFecha.addEventListener('change', function() {
            const codCita = this.value;
            if (codCita) {
                mostrarSeguimientoPorFecha(codCita);
                
                // Actualizar URL sin recargar la página
                const url = new URL(window.location);
                url.searchParams.set('cita', codCita);
                window.history.pushState({}, '', url);
            }
        });
    }
    
    // Botones Cancelar
    document.querySelectorAll('.btn-cancelar-fisico').forEach(btn => {
        btn.addEventListener('click', function() {
            window.location.href = "{{ route('paciente.seguimiento', $paciente->codigo) }}";
        });
    });
    
    // Envío de formularios individuales
    document.querySelectorAll('.formExamenFisicoIndividual').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formElement = this;
            const formData = new FormData(formElement);
            const btnGuardar = formElement.querySelector('.btn-guardar-fisico');
            const contenidoVisible = formElement.closest('.contenido-cita');
            
            // Mostrar loading
            if (btnGuardar) {
                btnGuardar.disabled = true;
                btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...';
            }
            
            fetch(formElement.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => { throw new Error(err.message || 'Error en la respuesta del servidor'); });
                }
                return response.json();
            })
            .then(data => {
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Examen Físico';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Examen físico guardado correctamente',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    
                    // Actualizar la información de última modificación
                    const infoModificacion = contenidoVisible.querySelector('.form-text.text-muted');
                    if (infoModificacion) {
                        const ahora = new Date();
                        const fechaFormateada = ahora.toLocaleDateString('es-ES') + ' ' + 
                                                ahora.toLocaleTimeString('es-ES', {hour: '2-digit', minute: '2-digit'});
                        infoModificacion.innerHTML = `<i class="fas fa-info-circle mr-1"></i>Última modificación: ${fechaFormateada}`;
                    }
                } else {
                    throw new Error(data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Examen Físico';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Error al guardar los datos. Por favor, intente nuevamente.',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#1f3156'
                });
            });
        });
    });
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== DEBUG INFO - EXAMEN FÍSICO ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Select fecha value:', selectFecha?.value);
    console.log('Total citas:', document.querySelectorAll('.contenido-cita').length);
    
    // Mostrar todas las citas disponibles
    document.querySelectorAll('.contenido-cita').forEach((contenido, index) => {
        const citaId = contenido.dataset.cita;
        const fecha = contenido.dataset.fecha;
        const fechaFormateada = formatearFecha(fecha);
        const boton = contenido.querySelector('.arrastrar-info-fisico');
        
        console.log(`\nCita ${index + 1}: ID=${citaId}, Fecha=${fechaFormateada}`);
        if (boton) {
            console.log(`  - Botón copia: de cita ${boton.dataset.citaAnterior} a cita ${boton.dataset.citaActual}`);
        } else {
            console.log(`  - Sin botón de copia (es la primera/más antigua?)`);
        }
    });
});
</script>
@endsection