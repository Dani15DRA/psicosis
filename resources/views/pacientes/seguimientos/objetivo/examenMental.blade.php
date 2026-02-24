@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Examen Mental')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de examen mental */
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
        .contenido-cita textarea.form-control {
            border: 1px solid rgba(31, 49, 86, 0.1);
            transition: all 0.3s ease;
            min-height: 80px;
        }
        
        .contenido-cita textarea.form-control:focus {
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
        <i class="fas fa-brain mr-2"></i>Examen Mental
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $examenMental->count() }} examen(es) mental(es) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        @if($examenMental->isEmpty() && $citasSeguimiento->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-brain"></i>
                <h5 class="mt-3">No hay exámenes mentales registrados</h5>
                <p class="text-muted">No se encontraron registros de examen mental para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            @foreach($citasSeguimiento as $index => $cita)
                @php
                    $mental = $examenMental->firstWhere('cod_cita', $cita->cod_secuencia);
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
                                Examen Mental - Cita #{{ $cita->cod_secuencia }}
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
                                <button type="button" class="btn btn-arrastrar-info btn-sm mr-2 arrastrar-info-mental" 
                                        data-cita-actual="{{ $cita->cod_secuencia }}"
                                        data-cita-anterior="{{ $citaAnterior->cod_secuencia }}"
                                        data-fecha-anterior="{{ $fechaAnteriorFormateada }}"
                                        data-tooltip="Copiar información del examen mental anterior ({{ $fechaAnteriorFormateada }})"
                                        title="Copiar información del examen mental anterior">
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
                    <form id="formExamenMental_{{ $cita->cod_secuencia }}" 
                          class="formExamenMentalIndividual" 
                          action="{{ route('paciente.seguimiento.examenMental.store', $paciente->codigo) }}" 
                          method="POST">
                        @csrf
                        <input type="hidden" name="cod_cita" value="{{ $cita->cod_secuencia }}">
                        
                        @php
                            $secciones = [
                                'aspecto' => [
                                    'label' => 'Aspecto General y Conducta', 
                                    'ejemplo' => 'Edad aparente, expresión facial, vestimenta, aliño, olor, usa silla de ruedas/bastón/lentes/audífonos, actividad motora, movimientos discineticos/rueda dentada, cooperativo/evasivo/manipulativo/guarda informacion/suspicaz, calmado/agitado, contacto visual, interesado en entrevista (evita la Mirada, Mirada fija al espacio), Musitar'
                                ],
                                'lenguaje' => [
                                    'label' => 'Lenguaje', 
                                    'ejemplo' => 'velocidad (callado, enlentecido, normal, acelerado) y volumen (bajo, normal, alto), ritmo (monocorde, disartrico, latencia), calidad (espontaneo, pomposo), nivel del lenguaje (neologismo, palabras por aproximacion, fonetica)'
                                ],
                                'animo' => [
                                    'label' => 'Ánimo', 
                                    'ejemplo' => 'Molesto, triste, frustrado, alegre (intensidad 0-10)'
                                ],
                                'afecto' => [
                                    'label' => 'Afecto', 
                                    'ejemplo' => 'Tipo de afecto (deprimido, normal, alegre, euforico, ansioso, irritable), estabilidad (estable, inestable), congruente con el animo, cantidad de afecto (plano, restringido, adecuado)'
                                ],
                                'percepcion' => [
                                    'label' => 'Percepción', 
                                    'ejemplo' => 'Ilusiones, alucinaciones, despersonalización, desrealización, etc'
                                ],
                                'pensamiento' => [
                                    'label' => 'Pensamiento', 
                                    'ejemplo' => 'Flujo de ideas (logico, circunstancial, tangencial, descarrilado, fuga de ideas, incoherente, reververante, ecolalia, perseverancia), Contenido del pensamiento (Suicida/homicida), delusions, obsesiones, fobias, pobreza/abundancia'
                                ],
                                'sensorio' => [
                                    'label' => 'Sensorio y Orientación', 
                                    'ejemplo' => 'Orientacion (persona, lugar y tiempo), memoria reciente y remota, atencion/concentracion'
                                ],
                                'conciencia' => [
                                    'label' => 'Conciencia de Enfermedad', 
                                    'ejemplo' => 'Reconocer enfermedad (sintomas, necesidad de ayuda, porque acude a consulta), entiende el contexto social'
                                ]
                            ];
                        @endphp
                        
                        @foreach($secciones as $key => $seccion)
                            <div class="form-group mb-4">
                                <label class="font-weight-bold">{{ $seccion['label'] }}:</label>
                                
                                <div class="mb-2">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" 
                                               name="{{ $key }}" 
                                               id="{{ $key }}_1_{{ $cita->cod_secuencia }}" 
                                               value="1" 
                                               {{ isset($mental->$key) && $mental->$key == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $key }}_1_{{ $cita->cod_secuencia }}">Normal</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" 
                                               name="{{ $key }}" 
                                               id="{{ $key }}_2_{{ $cita->cod_secuencia }}" 
                                               value="2" 
                                               {{ isset($mental->$key) && $mental->$key == 2 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="{{ $key }}_2_{{ $cita->cod_secuencia }}">Anormal</label>
                                    </div>
                                </div>
                                
                                <small class="text-muted">Ej: {{ $seccion['ejemplo'] }}</small>
                                
                                <textarea class="form-control mt-2" 
                                          id="{{ $key }}_texto_{{ $cita->cod_secuencia }}" 
                                          name="{{ $key }}_texto" 
                                          rows="2" 
                                          placeholder="Observaciones {{ strtolower($seccion['label']) }}...">{{ $mental->{$key . '_texto'} ?? '' }}</textarea>
                            </div>
                        @endforeach
                        
                        <small class="form-text text-muted mt-2 d-block mb-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            Última modificación: {{ $mental && $mental->fec_modifica ? \Carbon\Carbon::parse($mental->fec_modifica)->format('d/m/Y H:i') : 'No registrada' }}
                        </small>
                        
                        <!-- Botones de acción para cada formulario -->
                        <div class="border-top pt-4 mt-4">
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary btn-cancelar-mental">
                                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                                </button>
                                <button type="submit" class="btn btn-primary btn-guardar-mental" data-cita="{{ $cita->cod_secuencia }}">
                                    <i class="fas fa-save mr-2"></i> Guardar Examen Mental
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
    
    // Función para arrastrar información de examen mental
    function arrastrarInformacionMental(citaActual, citaAnterior, fechaAnterior) {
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
        const secciones = ['aspecto', 'lenguaje', 'animo', 'afecto', 'percepcion', 'pensamiento', 'sensorio', 'conciencia'];
        let tieneInfo = false;
        
        secciones.forEach(seccion => {
            // Verificar radios
            const radioSeleccionado = document.querySelector(`#formExamenMental_${citaAnterior} input[name="${seccion}"]:checked`);
            if (radioSeleccionado) tieneInfo = true;
            
            // Verificar observaciones
            const obsValor = document.querySelector(`#${seccion}_texto_${citaAnterior}`)?.value;
            if (obsValor && obsValor.trim() !== '') tieneInfo = true;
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
                    <p class="mb-3">Se copiará toda la información del examen mental de la cita anterior <strong>(${fechaAnterior})</strong>:</p>
                    <ul class="text-left pl-3">
                        <li>Evaluación de cada área (Normal/Anormal)</li>
                        <li>Observaciones de cada área</li>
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
                // Copiar radio buttons de secciones
                const secciones = ['aspecto', 'lenguaje', 'animo', 'afecto', 'percepcion', 'pensamiento', 'sensorio', 'conciencia'];
                
                secciones.forEach(seccion => {
                    // Buscar el radio button seleccionado en la cita anterior
                    const formAnterior = document.querySelector(`#formExamenMental_${citaAnterior}`);
                    const radioOrigen = formAnterior ? formAnterior.querySelector(`input[name="${seccion}"]:checked`) : null;
                    
                    if (radioOrigen) {
                        // Buscar el formulario actual
                        const formActual = document.querySelector(`#formExamenMental_${citaActual}`);
                        if (formActual) {
                            // Buscar el radio button correspondiente en la cita actual con el mismo valor
                            const radioDestino = formActual.querySelector(`input[name="${seccion}"][value="${radioOrigen.value}"]`);
                            if (radioDestino) {
                                radioDestino.checked = true;
                            }
                        }
                    }
                });
                
                // Copiar observaciones de secciones
                const observaciones = ['aspecto_texto', 'lenguaje_texto', 'animo_texto', 'afecto_texto', 
                                       'percepcion_texto', 'pensamiento_texto', 'sensorio_texto', 'conciencia_texto'];
                
                observaciones.forEach(obs => {
                    const elementoOrigen = document.querySelector(`#${obs}_${citaAnterior}`);
                    const elementoDestino = document.querySelector(`#${obs}_${citaActual}`);
                    
                    if (elementoOrigen && elementoDestino) {
                        elementoDestino.value = elementoOrigen.value;
                    }
                });
                
                Swal.fire({
                    icon: 'success',
                    title: 'Información copiada',
                    text: `Se ha copiado la información del examen mental de la cita del ${fechaAnterior}.`,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Event listener para el botón de arrastrar información
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-mental');
        if (button) {
            e.preventDefault();
            const citaActual = button.dataset.citaActual;
            const citaAnterior = button.dataset.citaAnterior;
            const fechaAnterior = button.dataset.fechaAnterior;
            
            if (citaActual && citaAnterior) {
                arrastrarInformacionMental(citaActual, citaAnterior, fechaAnterior);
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
    document.querySelectorAll('.btn-cancelar-mental').forEach(btn => {
        btn.addEventListener('click', function() {
            window.location.href = "{{ route('paciente.seguimiento', $paciente->codigo) }}";
        });
    });
    
    // Envío de formularios individuales
    document.querySelectorAll('.formExamenMentalIndividual').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formElement = this;
            const formData = new FormData(formElement);
            const btnGuardar = formElement.querySelector('.btn-guardar-mental');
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
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Examen Mental';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Examen mental guardado correctamente',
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
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Examen Mental';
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
    console.log('=== DEBUG INFO - EXAMEN MENTAL ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Select fecha value:', selectFecha?.value);
    console.log('Total citas:', document.querySelectorAll('.contenido-cita').length);
    
    // Mostrar todas las citas disponibles
    document.querySelectorAll('.contenido-cita').forEach((contenido, index) => {
        const citaId = contenido.dataset.cita;
        const fecha = contenido.dataset.fecha;
        const fechaFormateada = formatearFecha(fecha);
        const boton = contenido.querySelector('.arrastrar-info-mental');
        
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