@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Subjetivo')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de subjetivo */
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
        
        /* Mejorar el textarea específico para seguimiento */
        #formSubjetivo textarea.form-control {
            min-height: 200px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            padding: 1rem;
            background-color: #f8f9fc;
            border: 1px solid rgba(31, 49, 86, 0.1);
            transition: all 0.3s ease;
        }
        
        #formSubjetivo textarea.form-control:focus {
            background-color: white;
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
        
        /* Estilo para el label */
        #formSubjetivo .form-group label.col-form-label {
            color: var(--color-secundario);
            font-weight: 600;
            padding-top: 0.75rem;
            font-size: 1rem;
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
        
        /* Botones de acción */
        #btnGuardar, #btnCancelar {
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        #btnGuardar:hover, #btnCancelar:hover {
            transform: translateY(-2px);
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
        
        /* Responsive para el label y textarea */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            #formSubjetivo .form-group label.col-form-label {
                padding-top: 0;
                margin-bottom: 0.75rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            #formSubjetivo textarea.form-control {
                min-height: 150px;
            }
            
            .btn-arrastrar-info {
                font-size: 0.8rem;
                padding: 0.25rem 0.5rem;
            }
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
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-file-medical-alt mr-2"></i>Subjetivo
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $citasSeguimiento->count() }} seguimiento(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        @if($subjetivos->isEmpty() && $citasSeguimiento->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-clipboard-list"></i>
                <h5 class="mt-3">No hay seguimientos registrados</h5>
                <p class="text-muted">No se encontraron registros de subjetivo para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            <form id="formSubjetivo" action="{{ route('paciente.seguimiento.subjetivo.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                @foreach($citasSeguimiento as $index => $cita)
                    @php
                        $subjetivo = $subjetivos->firstWhere('cod_cita', $cita->cod_secuencia);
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
                        
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <div>
                                <h5 class="mb-1">
                                    <i class="fas fa-calendar-check mr-2"></i>
                                    Subjetivo - Cita #{{ $cita->cod_secuencia }}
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
                                    <button type="button" class="btn btn-arrastrar-info btn-sm mr-2 arrastrar-info-subjetivo" 
                                            data-cita-actual="{{ $cita->cod_secuencia }}"
                                            data-cita-anterior="{{ $citaAnterior->cod_secuencia }}"
                                            data-fecha-anterior="{{ $fechaAnteriorFormateada }}"
                                            data-tooltip="Copiar información de la cita anterior ({{ $fechaAnteriorFormateada }})"
                                            title="Copiar información de la cita anterior">
                                        <i class="fas fa-copy mr-1"></i> Copiar info. anterior
                                    </button>
                                @endif
                                
                                <span class="badge cita-badge {{ $esUltima ? 'badge-actual' : 'badge-anterior' }}">
                                    <i class="fas {{ $esUltima ? 'fa-star' : 'fa-history' }} mr-1"></i>
                                    {{ $esUltima ? 'Cita Actual' : 'Cita Anterior' }}
                                </span>
                            </div>
                        </div>
                        
                        <input type="hidden" name="cod_cita" value="{{ $cita->cod_secuencia }}">
                        
                        <div class="form-group">
                            <label class="col-form-label d-flex align-items-center">
                                <i class="fas fa-user-md mr-2 text-primary"></i>
                                Aspecto General y Conducta:
                            </label>
                            <textarea class="form-control" 
                                      id="observacion_{{ $cita->cod_secuencia }}" 
                                      name="observacion" 
                                      rows="10"
                                      placeholder="Describa el aspecto general, conducta, estado de ánimo, quejas principales, síntomas y cualquier observación relevante del paciente...">{{ $subjetivo->observacion ?? '' }}</textarea>
                            <small class="form-text text-muted mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Última modificación: {{ $subjetivo && $subjetivo->fec_modifica ? \Carbon\Carbon::parse($subjetivo->fec_modifica)->format('d/m/Y H:i') : 'No registrada' }}
                            </small>
                        </div>
                        
                    </div>
                @endforeach

                @if($citasSeguimiento->isNotEmpty())
                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                                <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="fas fa-save mr-2"></i> Guardar Subjetivo
                            </button>
                        </div>
                    </div>
                @endif
            </form>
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
        if (contenedor) {
            const textarea = contenedor.querySelector('textarea');
            return textarea ? textarea.value : '';
        }
        return '';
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
    
    // Función para arrastrar información de la cita anterior
    function arrastrarInformacionSubjetivo(citaActual, citaAnterior, fechaAnterior) {
        console.log('Copiando información de cita:', citaAnterior, 'a cita:', citaActual);
        
        const textoCitaAnterior = obtenerInfoCita(citaAnterior);
        
        if (!textoCitaAnterior || textoCitaAnterior.trim() === '') {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: 'La cita anterior no tiene información para copiar.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        // Buscar el textarea actual
        const contenedorActual = document.querySelector(`.contenido-cita[data-cita="${citaActual}"]`);
        if (!contenedorActual) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo encontrar el formulario actual.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        const textareaActual = contenedorActual.querySelector('textarea');
        if (textareaActual) {
            // Formatear fecha para mostrar
            const fechaMostrar = fechaAnterior || formatearFecha(
                document.querySelector(`.contenido-cita[data-cita="${citaAnterior}"]`)?.dataset.fecha
            );
            
            // Mostrar preview del texto a copiar
            Swal.fire({
                title: '¿Copiar información?',
                html: `
                    <div class="text-left">
                        <p class="mb-3">Se copiará la información de la cita anterior <strong>(${fechaMostrar})</strong>:</p>
                        <div class="preview-content">
                            ${textoCitaAnterior.substring(0, 500)}${textoCitaAnterior.length > 500 ? '...' : ''}
                        </div>
                        ${textoCitaAnterior.length > 500 ? '<p class="text-muted small mt-2">La información es extensa, se mostrará completa al copiar.</p>' : ''}
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1f3156',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, copiar',
                cancelButtonText: 'Cancelar',
                width: 600
            }).then((result) => {
                if (result.isConfirmed) {
                    textareaActual.value = textoCitaAnterior;
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Información copiada',
                        text: `Se ha copiado la información de la cita del ${fechaMostrar}.`,
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        }
    }
    
    // Event listener para los botones de arrastrar información
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-subjetivo');
        if (button) {
            e.preventDefault();
            const citaActual = button.dataset.citaActual;
            const citaAnterior = button.dataset.citaAnterior;
            const fechaAnterior = button.dataset.fechaAnterior;
            
            if (citaActual && citaAnterior) {
                arrastrarInformacionSubjetivo(citaActual, citaAnterior, fechaAnterior);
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
    
    // Inicializar al cargar la página
    const selectFecha = document.getElementById('fechaSeguimiento');
    if (selectFecha) {
        // Si hay una cita seleccionada en la URL, usarla
        const urlParams = new URLSearchParams(window.location.search);
        const citaSeleccionada = urlParams.get('cita');
        
        if (citaSeleccionada) {
            selectFecha.value = citaSeleccionada;
            mostrarSeguimientoPorFecha(citaSeleccionada);
        } else if (selectFecha.value) {
            mostrarSeguimientoPorFecha(selectFecha.value);
        } else if (ultimaSecuencia) {
            // Si no hay nada seleccionado, mostrar la última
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
    
    // Botón Cancelar
    const btnCancelar = document.getElementById('btnCancelar');
    if (btnCancelar) {
        btnCancelar.addEventListener('click', function() {
            window.location.href = "{{ route('paciente.seguimiento', $paciente->codigo) }}";
        });
    }
    
    // Envío del formulario
    const formSubjetivo = document.getElementById('formSubjetivo');
    if (formSubjetivo) {
        formSubjetivo.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Obtener la cita actualmente visible
            const contenidoVisible = document.querySelector('.contenido-cita[style*="display: block"]');
            if (!contenidoVisible) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No hay una cita seleccionada para guardar.',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#1f3156'
                });
                return;
            }
            
            const codCita = contenidoVisible.dataset.cita;
            const textarea = contenidoVisible.querySelector('textarea');
            const observacion = textarea ? textarea.value : '';
            
            const form = this;
            const btnGuardar = document.getElementById('btnGuardar');
            
            // Mostrar loading
            if (btnGuardar) {
                btnGuardar.disabled = true;
                btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...';
            }
            
            // Crear FormData con la información correcta
            const formData = new FormData();
            formData.append('cod_cita', codCita);
            formData.append('observacion', observacion);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            fetch(form.action, {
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
                console.log('Respuesta del servidor:', data);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Subjetivo';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Subjetivo guardado correctamente',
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
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Subjetivo';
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
    }
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== DEBUG INFO ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Select fecha value:', selectFecha?.value);
    console.log('Total citas:', document.querySelectorAll('.contenido-cita').length);
    
    // Mostrar todos los textareas disponibles con sus relaciones
    document.querySelectorAll('.contenido-cita').forEach((contenido, index) => {
        const citaId = contenido.dataset.cita;
        const fecha = contenido.dataset.fecha;
        const fechaFormateada = formatearFecha(fecha);
        const textarea = contenido.querySelector('textarea');
        const boton = contenido.querySelector('.arrastrar-info-subjetivo');
        
        console.log(`\nCita ${index + 1}: ID=${citaId}, Fecha=${fechaFormateada}`);
        console.log(`  - Tiene textarea: ${textarea ? 'Sí' : 'No'}`);
        console.log(`  - Contenido: ${textarea ? (textarea.value ? 'Con información' : 'Vacío') : 'N/A'}`);
        if (boton) {
            console.log(`  - Botón copia: de cita ${boton.dataset.citaAnterior} a cita ${boton.dataset.citaActual}`);
        } else {
            console.log(`  - Sin botón de copia (es la primera/más antigua?)`);
        }
    });
});
</script>
@endsection