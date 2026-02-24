@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Próxima Cita')

@section('css')
   @parent
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature-pad.min.css">
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Tus estilos existentes se mantienen igual */
        .card-body {
            padding: 2rem !important;
        }
        
        .contenido-cita h5 {
            color: var(--color-primario);
            font-weight: 600;
            font-size: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid rgba(31, 49, 86, 0.1);
            margin-bottom: 1.5rem;
        }
        
        .custom-switch {
            padding-left: 2.25rem;
        }
        
        .custom-switch .custom-control-label::before {
            left: -2.25rem;
            width: 1.75rem;
            pointer-events: all;
            border-radius: 0.5rem;
        }
        
        .custom-switch .custom-control-label::after {
            top: calc(0.25rem + 2px);
            left: calc(-2.25rem + 2px);
            width: calc(1rem - 4px);
            height: calc(1rem - 4px);
            background-color: #adb5bd;
            border-radius: 0.5rem;
            transition: transform 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .custom-switch .custom-control-input:checked ~ .custom-control-label::after {
            background-color: #fff;
            transform: translateX(0.75rem);
        }
        
        .campos-proxima-cita {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
            border: 1px solid rgba(31, 49, 86, 0.1);
            transition: all 0.3s ease;
        }
        
        .campos-proxima-cita.hidden {
            display: none;
        }
        
        #formProximaCita textarea.form-control {
            min-height: 150px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            padding: 1rem;
            background-color: #f8f9fc;
            border: 1px solid rgba(31, 49, 86, 0.1);
            transition: all 0.3s ease;
        }
        
        #formProximaCita textarea.form-control:focus {
            background-color: white;
            border-color: var(--color-primario);
            box-shadow: 0 0 0 3px rgba(31, 49, 86, 0.1);
        }
        
        #formProximaCita .form-group label.col-form-label {
            color: var(--color-secundario);
            font-weight: 600;
            padding-top: 0.75rem;
            font-size: 1rem;
        }
        
        .contenido-cita {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 8px;
            border: 1px solid rgba(31, 49, 86, 0.1);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }
        
        #btnGuardar, #btnCancelar {
            padding: 0.75rem 2rem;
            font-weight: 600;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        #btnGuardar:hover, #btnCancelar:hover {
            transform: translateY(-2px);
        }
        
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
        
        /* Estilos para el selector de hora */
        .hora-selector {
            position: relative;
        }
        
        .hora-selector .form-control:invalid {
            border-color: #dc3545;
        }
        
        .hora-selector .hora-ocupada {
            color: #dc3545;
            font-style: italic;
        }
        
        .hora-selector .hora-disponible {
            color: #28a745;
            font-weight: 500;
        }
        
        .loading-spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--color-primario);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-left: 0.5rem;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .horas-disponibles-info {
            font-size: 0.875rem;
            margin-top: 0.5rem;
            padding: 0.5rem;
            border-radius: 4px;
        }
        
        .horas-disponibles-info.alert-success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        
        .horas-disponibles-info.alert-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
        }
        
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            #formProximaCita textarea.form-control {
                min-height: 120px;
            }
            
            .campos-proxima-cita {
                padding: 1rem;
            }
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-calendar-check mr-2"></i>Próxima Cita
    </h4>
    
    <div class="card-body">
        @if($proximasCitas->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-calendar-times"></i>
                <h5 class="mt-3">No hay próximas citas registradas</h5>
                <p class="text-muted">No se encontraron registros de próxima cita para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            @php
                // Determinar qué cita mostrar
                $citaActual = null;
                
                if ($citaSeleccionada) {
                    $citaActual = $proximasCitas->firstWhere('cod_secuencia', $citaSeleccionada);
                }
                
                if (!$citaActual) {
                    $citaActual = $proximasCitas->sortByDesc('fec_registro')->first();
                }
            @endphp

            @if($citaActual)
                <form id="formProximaCita" action="{{ route('paciente.seguimiento.proximaCita.store', $paciente->codigo) }}" method="POST">
                    @csrf
                    
                    <div class="contenido-cita">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Cita del {{ $citaActual->fecha ? date('d/m/Y', strtotime($citaActual->fecha)) : 'Sin fecha' }}
                                @if($citaActual->hora)
                                    - {{ substr($citaActual->hora, 0, 5) }} hrs
                                @endif
                            </h5>
                            
                            @if($proximasCitas->count() > 1)
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" id="dropdownCitas" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-history mr-1"></i> Ver otras citas
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownCitas">
                                        @foreach($proximasCitas->sortByDesc('fec_registro') as $cita)
                                            <a class="dropdown-item {{ $cita->cod_secuencia == $citaActual->cod_secuencia ? 'active' : '' }}" 
                                               href="{{ route('paciente.seguimiento.proximaCita', [$paciente->codigo, 'cita' => $cita->cod_secuencia]) }}">
                                                <i class="fas fa-calendar-alt mr-2"></i>
                                                {{ $cita->fecha ? date('d/m/Y', strtotime($cita->fecha)) : 'Sin fecha' }}
                                                @if($cita->hora)
                                                    - {{ substr($cita->hora, 0, 5) }} hrs
                                                @endif
                                                @if($cita->cod_secuencia == $ultimaSecuencia)
                                                    <span class="badge badge-primary ml-2">Última</span>
                                                @endif
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                        
                        <input type="hidden" name="cod_secuencia" value="{{ $citaActual->cod_secuencia }}">
                        
                        <!-- Switch para indicar si hay próxima cita -->
                        <div class="form-group">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" 
                                       class="custom-control-input" 
                                       id="tieneProximaCita" 
                                       name="tiene_proxima_cita" 
                                       value="1"
                                       {{ $citaActual->proximaCitaEst == 1 ? 'checked' : '' }}>
                                <label class="custom-control-label" for="tieneProximaCita">
                                    <strong>¿Programar próxima cita?</strong>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Campos de próxima cita (se muestran si está marcado) -->
                        <div class="campos-proxima-cita {{ $citaActual->proximaCitaEst != 1 ? 'hidden' : '' }}" id="camposProximaCita">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-form-label">
                                            <i class="fas fa-calendar-alt mr-2 text-primary"></i>
                                            Fecha de próxima cita:
                                        </label>
                                        <input type="date" 
                                               class="form-control" 
                                               name="proximaCitaFecha" 
                                               id="proximaCitaFecha"
                                               value="{{ old('proximaCitaFecha', $citaActual->proximaCitaFecha) }}"
                                               min="{{ date('Y-m-d') }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group hora-selector">
                                        <label class="col-form-label">
                                            <i class="fas fa-clock mr-2 text-primary"></i>
                                            Hora de próxima cita:
                                        </label>
                                        <div class="input-group">
                                            <select class="form-control" 
                                                    name="proximaCitaHora" 
                                                    id="proximaCitaHora"
                                                    required>
                                                <option value="">Seleccione una hora</option>
                                                @if($citaActual->proximaCitaFecha && $citaActual->proximaCitaHora)
                                                    <option value="{{ $citaActual->proximaCitaHora }}" selected>
                                                        {{ substr($citaActual->proximaCitaHora, 0, 5) }} hrs (hora actual)
                                                    </option>
                                                @endif
                                            </select>
                                            <div class="input-group-append">
                                                <span class="input-group-text" id="hora-loading" style="display: none;">
                                                    <span class="loading-spinner"></span>
                                                </span>
                                            </div>
                                        </div>
                                        <div id="horas-disponibles-info" class="horas-disponibles-info" style="display: none;"></div>
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Solo se muestran horas disponibles sin citas programadas
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- CHECKBOX PARA ACTIVAR FIRMA DIGITAL -->
                        <div class="form-group mt-4">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" 
                                       class="custom-control-input" 
                                       id="firma_digital" 
                                       name="firma_digital" 
                                       value="1"
                                       {{ $citaActual->firma_digital == 1 ? 'checked' : '' }}>
                                <label class="custom-control-label" for="firma_digital">
                                    <strong>Firmar digitalmente este documento</strong>
                                    <small class="text-muted d-block">(La firma aparecerá en las impresiones)</small>
                                </label>
                            </div>
                        </div>
                        
                        <!-- Contenedor para la firma digital -->
                        <div id="firma_container" style="{{ $citaActual->firma_digital != 1 ? 'display: none;' : '' }}" class="mt-3">
                            <label>Firma digital:</label>
                            <div class="border rounded p-3 bg-light">
                                <canvas id="signature-pad" class="signature-pad" width="300" height="200" style="border: 1px solid #ddd; background: white;"></canvas>
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-secondary" id="clear-signature">Limpiar</button>
                                    <input type="hidden" name="firma_data" id="firma_data">
                                </div>
                                <small class="text-muted d-block mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Firme en el recuadro usando el mouse o dedo (en dispositivos táctiles)
                                </small>
                            </div>
                        </div>
                    </div>
                
                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-outline-secondary" id="btnCancelar">
                                <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                            </a>
                            
                            @if($citaActual->cod_secuencia == $ultimaSecuencia)
                                <button type="submit" class="btn btn-primary" id="btnGuardar">
                                    <i class="fas fa-save mr-2"></i> Guardar Cambios
                                </button>
                            @else
                                <div class="alert alert-info mb-0 py-2">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Solo puede editar la última cita registrada.
                                </div>
                            @endif
                        </div>
                    </div>
                </form>
            @endif
        @endif
    </div>
</div>
@endsection

@section('js')
    @parent
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@2.3.2/dist/signature_pad.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ultimaSecuencia = "{{ $ultimaSecuencia }}";
    const formProximaCita = document.getElementById('formProximaCita');
    const tieneProximaCita = document.getElementById('tieneProximaCita');
    const camposProximaCita = document.getElementById('camposProximaCita');
    const fechaInput = document.getElementById('proximaCitaFecha');
    const horaSelect = document.getElementById('proximaCitaHora');
    const horaLoading = document.getElementById('hora-loading');
    const horasInfo = document.getElementById('horas-disponibles-info');
    
    // Función para cargar horas disponibles
    // Reemplaza la función cargarHorasDisponibles en tu vista con esta:

async function cargarHorasDisponibles(fecha) {
    if (!fecha) {
        horaSelect.innerHTML = '<option value="">Seleccione una fecha primero</option>';
        horasInfo.style.display = 'none';
        return;
    }
    
    // Mostrar loading
    horaLoading.style.display = 'inline-block';
    horaSelect.disabled = true;
    
    try {
        const response = await fetch(`/citas/horas-disponibles/${fecha}`);
        const data = await response.json();
        
        if (data.error) {
            throw new Error(data.error);
        }
        
        // Limpiar selector
        horaSelect.innerHTML = '<option value="">Seleccione una hora</option>';
        
        // Obtener la hora actualmente seleccionada (si existe)
        const horaActual = "{{ $citaActual->proximaCitaHora ?? '' }}".substring(0, 5);
        
        // Crear un mapa de horas disponibles para fácil acceso
        const horasDisponiblesMap = {};
        data.horas.forEach(h => {
            horasDisponiblesMap[h.value] = h;
        });
        
        // Generar TODAS las horas del día (incluyendo las ocupadas)
        const todasLasHoras = generarTodasLasHoras();
        
        // Variables para estadísticas
        let disponibles = 0;
        let ocupadas = 0;
        
        // Recorrer todas las horas posibles
        todasLasHoras.forEach(horaValue => {
            const option = document.createElement('option');
            option.value = horaValue;
            
            // Verificar si esta hora está disponible
            if (horasDisponiblesMap[horaValue]) {
                // Hora disponible
                option.textContent = horaValue + ' hrs (Disponible)';
                option.classList.add('hora-disponible');
                option.disabled = false;
                disponibles++;
            } else {
                // Hora ocupada (está en data.ocupadas o no está disponible)
                option.textContent = horaValue + ' hrs (Ocupada)';
                option.classList.add('hora-ocupada');
                option.disabled = true;
                ocupadas++;
            }
            
            // Si es la hora actual y está disponible, seleccionarla
            if (horaActual && horaValue === horaActual && horasDisponiblesMap[horaValue]) {
                option.selected = true;
            }
            
            horaSelect.appendChild(option);
        });
        
        // Mostrar información
        if (disponibles > 0) {
            horasInfo.className = 'horas-disponibles-info alert-success';
            horasInfo.innerHTML = `
                <i class="fas fa-check-circle mr-1"></i>
                <strong>${disponibles} hora(s) disponible(s)</strong> | 
                <span class="text-danger">${ocupadas} hora(s) ocupada(s)</span>
                <br>
                <small class="text-muted">Las horas en rojo no están disponibles</small>
            `;
            horasInfo.style.display = 'block';
        } else {
            horasInfo.className = 'horas-disponibles-info alert-warning';
            horasInfo.innerHTML = `
                <i class="fas fa-exclamation-triangle mr-1"></i>
                No hay horas disponibles para esta fecha
                <br>
                <small>Todas las ${ocupadas} horas están ocupadas</small>
            `;
            horasInfo.style.display = 'block';
        }
        
        horaSelect.disabled = false;
        
    } catch (error) {
        console.error('Error cargando horas:', error);
        horaSelect.innerHTML = '<option value="">Error al cargar horas</option>';
        horasInfo.className = 'horas-disponibles-info alert-warning';
        horasInfo.innerHTML = `
            <i class="fas fa-exclamation-circle mr-1"></i>
            Error al cargar horas disponibles
        `;
        horasInfo.style.display = 'block';
    } finally {
        horaLoading.style.display = 'none';
    }
}

// Función para generar todas las horas del día (8:00 a 21:00 cada 30 min)
function generarTodasLasHoras() {
    const horas = [];
    const horaInicio = 8;  // 8:00 AM
    const horaFin = 20;     // 9:00 PM
    const intervalo = 30;   // 30 minutos
    
    for (let h = horaInicio; h <= horaFin; h++) {
        for (let m = 0; m < 60; m += intervalo) {
            const horaFormateada = `${h.toString().padStart(2, '0')}:${m.toString().padStart(2, '0')}`;
            horas.push(horaFormateada);
        }
    }
    
    return horas;
}
    
    // Mostrar/ocultar campos de próxima cita según el switch
    if (tieneProximaCita && camposProximaCita) {
        tieneProximaCita.addEventListener('change', function() {
            if (this.checked) {
                camposProximaCita.classList.remove('hidden');
                // Si hay una fecha seleccionada, cargar horas
                if (fechaInput && fechaInput.value) {
                    cargarHorasDisponibles(fechaInput.value);
                }
            } else {
                camposProximaCita.classList.add('hidden');
                // Limpiar campos si se desmarca
                document.querySelectorAll('#camposProximaCita input, #camposProximaCita select').forEach(field => {
                    if (field.type !== 'hidden') {
                        field.value = '';
                    }
                });
            }
        });
    }
    
    // Cargar horas cuando cambia la fecha
    if (fechaInput) {
        fechaInput.addEventListener('change', function() {
            if (this.value) {
                cargarHorasDisponibles(this.value);
            } else {
                horaSelect.innerHTML = '<option value="">Seleccione una fecha primero</option>';
                horasInfo.style.display = 'none';
            }
        });
        
        // Si ya hay una fecha seleccionada, cargar horas al inicio
        if (fechaInput.value && tieneProximaCita && tieneProximaCita.checked) {
            cargarHorasDisponibles(fechaInput.value);
        }
    }
    
    // Lógica para la firma digital
    const firmaCheck = document.getElementById('firma_digital');
    const firmaContainer = document.getElementById('firma_container');
    const canvas = document.getElementById('signature-pad');
    const clearButton = document.getElementById('clear-signature');
    const firmaData = document.getElementById('firma_data');
    
    let signaturePad;
    
    if (canvas) {
        signaturePad = new SignaturePad(canvas, {
            backgroundColor: 'rgb(255, 255, 255)',
            penColor: 'rgb(0, 0, 0)'
        });
    }
    
    if (firmaCheck && firmaContainer) {
        firmaCheck.addEventListener('change', function() {
            if (this.checked) {
                firmaContainer.style.display = 'block';
                if (signaturePad) {
                    signaturePad.clear();
                }
            } else {
                firmaContainer.style.display = 'none';
                firmaData.value = '';
            }
        });
    }
    
    if (clearButton && signaturePad) {
        clearButton.addEventListener('click', function() {
            signaturePad.clear();
            firmaData.value = '';
        });
    }
    
    if (formProximaCita) {
        formProximaCita.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validaciones
            if (tieneProximaCita && tieneProximaCita.checked) {
                const fecha = fechaInput.value;
                const hora = horaSelect.value;
                
                if (!fecha) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campo requerido',
                        text: 'Debe seleccionar una fecha para la próxima cita.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                
                if (!hora) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Campo requerido',
                        text: 'Debe seleccionar una hora para la próxima cita.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                
                // Verificar que la hora seleccionada esté disponible
                const selectedOption = horaSelect.options[horaSelect.selectedIndex];
                if (selectedOption.disabled) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Hora no disponible',
                        text: 'La hora seleccionada no está disponible. Por favor elija otra.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                
                const fechaSeleccionada = new Date(fecha);
                const hoy = new Date();
                hoy.setHours(0, 0, 0, 0);
                
                if (fechaSeleccionada < hoy) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Fecha inválida',
                        text: 'La fecha de la próxima cita no puede ser anterior a hoy.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
            }
            
            // Validar firma si está marcada
            if (firmaCheck && firmaCheck.checked) {
                if (!signaturePad || signaturePad.isEmpty()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Firma requerida',
                        text: 'Debe dibujar su firma en el recuadro.',
                        confirmButtonText: 'Entendido'
                    });
                    return;
                }
                
                // Guardar la firma como base64
                firmaData.value = signaturePad.toDataURL('image/png');
            }
            
            const form = this;
            const formData = new FormData(form);
            const btnGuardar = document.getElementById('btnGuardar');
            
            // Mostrar loading
            if (btnGuardar) {
                btnGuardar.disabled = true;
                btnGuardar.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Guardando...';
            }
            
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
                    return response.json().then(err => { throw err; });
                }
                return response.json();
            })
            .then(data => {
                console.log('Respuesta del servidor:', data);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Cambios';
                }
                
                if (data.success) {
                    let mensaje = data.message || 'Cambios guardados correctamente';
                    
                    if (data.cita_creada) {
                        mensaje += ` Se ha creado una nueva cita para el ${data.fecha_proxima}.`;
                    }
                    
                    Swal.fire({
                        icon: 'success',
                        title: '¡Guardado!',
                        text: mensaje,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        if (data.cita_creada && data.nueva_cita_url) {
                            window.location.href = data.nueva_cita_url;
                        } else {
                            window.location.reload();
                        }
                    });
                } else {
                    throw new Error(data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Cambios';
                }
                
                let errorMessage = 'Error al guardar los datos. Por favor, intente nuevamente.';
                
                if (error.errors) {
                    errorMessage = Object.values(error.errors).flat().join('\n');
                } else if (error.message) {
                    errorMessage = error.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMessage,
                    confirmButtonText: 'Entendido'
                });
            });
        });
    }
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== INFO PRÓXIMA CITA ===');
    console.log('Código paciente:', "{{ $paciente->codigo }}");
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Cita seleccionada:', "{{ $citaSeleccionada ?? 'ninguna' }}");
    console.log('Tiene próxima cita:', "{{ $citaActual->proximaCitaEst ?? 'N/A' }}");
});
</script>
@endsection