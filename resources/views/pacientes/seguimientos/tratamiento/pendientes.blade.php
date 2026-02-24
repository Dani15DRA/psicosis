@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Pendientes')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de pendientes */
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
        
        /* Estado de solo lectura */
        .readonly-field {
            background-color: #f8f9fa !important;
            cursor: not-allowed;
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
        
        /* Tabla de pendientes */
        .tabla-pendientes {
            margin-bottom: 1.5rem;
        }
        
        .tabla-pendientes thead th {
            background-color: rgba(31, 49, 86, 0.05);
            border-bottom: 2px solid rgba(31, 49, 86, 0.1);
        }
        
        .tabla-pendientes tbody tr:hover {
            background-color: rgba(31, 49, 86, 0.02);
        }
        
        .pendiente-input {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            .tabla-pendientes {
                font-size: 0.9rem;
            }
            
            .tabla-pendientes th,
            .tabla-pendientes td {
                padding: 0.5rem;
            }
        }
        
        /* Estilo para filas de "no datos" */
        .no-data-row td {
            background-color: #f8f9fa;
            color: #6c757d;
            font-style: italic;
        }
        
        /* Color especial para pendientes */
        .contenido-cita h5 i {
            color: #ffc107;
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-tasks mr-2"></i>Pendientes
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $citasSeguimiento->count() }} seguimiento(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">

            <form id="formPendientes" action="{{ route('paciente.seguimiento.pendientes.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <!-- Input único para cod_cita que se actualizará dinámicamente -->
                <input type="hidden" name="cod_cita" id="inputCodCita" value="{{ $citaSeleccionada ?: $ultimaSecuencia }}">
                
                @foreach($pendiente2 as $pend2)
                    <div class="contenido-cita" data-cita="{{ $pend2->cod_cita }}" 
                         style="display: {{ $pend2->cod_cita == ($citaSeleccionada ?: $ultimaSecuencia) ? 'block' : 'none' }};">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Pendientes
                            </h5>
                        </div>
                        
                        <!-- Tabla de pendientes -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered tabla-pendientes" id="tablaPendientes-{{ $pend2->cod_cita }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Laboratorio/Pendiente</th>
                                        @if($pend2->cod_cita == $ultimaSecuencia)
                                            <th width="10%" class="text-center">Acciones</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $pendientesCita = $pacientePendientes2->where('cod_cita', $pend2->cod_cita);
                                    @endphp
                                    
                                    @if($pendientesCita->count() > 0)
                                        @foreach($pendientesCita as $index => $pend)
                                            <tr class="pendiente-row">
                                                <td>
                                                    <input type="text" 
                                                           name="pendientesSeg[{{ $pend2->cod_cita }}][{{ $index }}][laboratorio]" 
                                                           class="form-control pendiente-input {{ $pend2->cod_cita != $ultimaSecuencia ? 'readonly-field' : '' }}" 
                                                           value="{{ $pend->laboratorio }}"
                                                           placeholder="Laboratorio o pendiente"
                                                           {{ $pend2->cod_cita != $ultimaSecuencia ? 'readonly' : '' }}>
                                                </td>
                                                @if($pend2->cod_cita == $ultimaSecuencia)
                                                    <td class="text-center">
                                                        <button type="button" 
                                                                class="btn btn-outline-danger btn-sm eliminarFilaPendiente"
                                                                title="Eliminar pendiente">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <!-- Fila inicial vacía solo para la última cita -->
                                        @if($pend2->cod_cita == $ultimaSecuencia)
                                            <tr class="pendiente-row">
                                                <td>
                                                    <input type="text" 
                                                           name="pendientesSeg[{{ $pend2->cod_cita }}][0][laboratorio]" 
                                                           class="form-control pendiente-input"
                                                           placeholder="Laboratorio o pendiente">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm eliminarFilaPendiente"
                                                            title="Eliminar pendiente"
                                                            disabled>
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @else
                                            <tr class="no-data-row">
                                                <td colspan="{{ $pend2->cod_cita == $ultimaSecuencia ? '2' : '1' }}" class="text-center">
                                                    No hay pendientes registrados para esta cita
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        @if($pend2->cod_cita == $ultimaSecuencia)
                            <div class="form-group text-center mb-4">
                                <button type="button" class="btn btn-outline-warning agregar-pendiente" data-cita="{{ $pend2->cod_cita }}">
                                    <i class="fas fa-plus-circle mr-2"></i> Añadir Pendiente
                                </button>
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Agregue los pendientes para esta cita (laboratorios, estudios, trámites, etc.).
                                </small>
                            </div>
                        @endif
                        
                        <!-- Plantilla para nuevas filas (solo para última cita) -->
                        @if($pend2->cod_cita == $ultimaSecuencia)
                            <template id="pendiente-template-{{ $pend2->cod_cita }}">
                                <tr class="pendiente-row">
                                    <td>
                                        <input type="text" 
                                               name="pendientesSeg[{{ $pend2->cod_cita }}][X][laboratorio]" 
                                               class="form-control pendiente-input"
                                               placeholder="Laboratorio o pendiente">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm eliminarFilaPendiente"
                                                title="Eliminar pendiente">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        @endif
                    </div>
                @endforeach

                <!-- Asegurar contenedor para última cita si no existe -->
                @if($pendiente2->count() === 0 || !$pendiente2->contains('cod_cita', $ultimaSecuencia))
                    <div class="contenido-cita" data-cita="{{ $ultimaSecuencia }}" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Pendientes
                            </h5>
                        </div>
                        
                        <!-- Tabla de pendientes -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered tabla-pendientes" id="tablaPendientes-{{ $ultimaSecuencia }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Laboratorio/Pendiente</th>
                                        <th width="10%" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="pendiente-row">
                                        <td>
                                            <input type="text" 
                                                   name="pendientesSeg[{{ $ultimaSecuencia }}][0][laboratorio]" 
                                                   class="form-control pendiente-input"
                                                   placeholder="Laboratorio o pendiente">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm eliminarFilaPendiente"
                                                    title="Eliminar pendiente"
                                                    disabled>
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group text-center mb-4">
                            <button type="button" class="btn btn-outline-warning agregar-pendiente" data-cita="{{ $ultimaSecuencia }}">
                                <i class="fas fa-plus-circle mr-2"></i> Añadir Pendiente
                            </button>
                            <small class="form-text text-muted d-block mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Agregue los pendientes para esta cita (laboratorios, estudios, trámites, etc.).
                            </small>
                        </div>
                        
                        <!-- Plantilla para nuevas filas -->
                        <template id="pendiente-template-{{ $ultimaSecuencia }}">
                            <tr class="pendiente-row">
                                <td>
                                    <input type="text" 
                                           name="pendientesSeg[{{ $ultimaSecuencia }}][X][laboratorio]" 
                                           class="form-control pendiente-input"
                                           placeholder="Laboratorio o pendiente">
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFilaPendiente"
                                            title="Eliminar pendiente">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </div>
                @endif

                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                                <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                            </button>
                            <button type="submit" class="btn btn-warning" id="btnGuardar">
                                <i class="fas fa-save mr-2"></i> Guardar Pendientes
                            </button>
                        </div>
                    </div>
            </form>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ultimaSecuencia = "{{ $ultimaSecuencia }}";
    const inputCodCita = document.getElementById('inputCodCita');
    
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
        
        // ACTUALIZAR el input único con la cita seleccionada
        if (inputCodCita) {
            inputCodCita.value = codCita;
            console.log('Input cod_cita actualizado a:', codCita);
        }
        
        // Actualizar el botón de guardar (mostrar solo para la última secuencia)
        const btnGuardar = document.getElementById('btnGuardar');
        if (btnGuardar) {
            if (codCita === ultimaSecuencia) {
                btnGuardar.style.display = 'inline-block';
            } else {
                btnGuardar.style.display = 'none';
            }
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
    
    // Función para agregar fila de pendiente
    function agregarFilaPendiente(cita, index, laboratorio = '') {
        const templateId = `pendiente-template-${cita}`;
        const template = document.getElementById(templateId);
        
        if (!template) {
            console.error(`Template no encontrado: ${templateId}`);
            return;
        }
        
        const newRow = template.content.cloneNode(true);
        
        // Actualizar el índice X
        newRow.querySelectorAll('input').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                input.setAttribute('name', name.replace('[X]', `[${index}]`));
            }
        });
        
        // Establecer valores si se proporcionan
        if (laboratorio) {
            newRow.querySelector('.pendiente-input').value = laboratorio;
        }
        
        // Agregar a la tabla
        const tableId = `tablaPendientes-${cita}`;
        const table = document.getElementById(tableId);
        if (table) {
            table.querySelector('tbody').appendChild(newRow);
        }
    }
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminarPendiente(cita) {
        const tableId = `tablaPendientes-${cita}`;
        const table = document.getElementById(tableId);
        
        if (!table) return;
        
        const rows = table.querySelectorAll('tbody tr.pendiente-row');
        rows.forEach((row, index) => {
            const deleteBtn = row.querySelector('.eliminarFilaPendiente');
            if (deleteBtn) {
                if (rows.length === 1) {
                    deleteBtn.disabled = true;
                    deleteBtn.classList.add('disabled');
                } else {
                    deleteBtn.disabled = false;
                    deleteBtn.classList.remove('disabled');
                }
                
                // Re-numerar los inputs al eliminar
                row.querySelectorAll('input').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        const newName = name.replace(/pendientesSeg\[\d+\]\[\d+\]/, `pendientesSeg[${cita}][${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
            }
        });
    }
    
    // Agregar nueva fila de pendiente
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.agregar-pendiente');
        if (button) {
            const cita = button.dataset.cita;
            const tableId = `tablaPendientes-${cita}`;
            const table = document.getElementById(tableId);
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr.pendiente-row');
                const nextIndex = rows.length;
                
                agregarFilaPendiente(cita, nextIndex);
                actualizarBotonesEliminarPendiente(cita);
                
                // Hacer scroll suave a la nueva fila
                const newRow = table.querySelector('tbody tr.pendiente-row:last-child');
                if (newRow) {
                    newRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }
        }
    });
    
    // Eliminar fila de pendiente
    document.addEventListener('click', function(e) {
        if (e.target.closest('.eliminarFilaPendiente')) {
            const button = e.target.closest('.eliminarFilaPendiente');
            if (button.disabled) return;
            
            const row = button.closest('tr.pendiente-row');
            const table = row.closest('table');
            const citaActual = inputCodCita.value;
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr.pendiente-row');
                
                if (rows.length > 1) {
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.remove();
                        
                        // Renumerar las filas restantes
                        actualizarBotonesEliminarPendiente(citaActual);
                    }, 300);
                }
            }
        }
    });
    
    // Envío del formulario
    const formPendientes = document.getElementById('formPendientes');
    if (formPendientes) {
        formPendientes.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const btnGuardar = document.getElementById('btnGuardar');
            const codCita = inputCodCita.value;
            
            // DEBUG: Mostrar qué se está enviando
            console.log('=== DEBUG ENVÍO FORMULARIO PENDIENTES ===');
            console.log('CodCita enviado:', codCita);
            console.log('UltimaSecuencia:', ultimaSecuencia);
            
            // Validar que la cita sea la última
            if (codCita !== ultimaSecuencia) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Solo se pueden modificar los pendientes de la última cita.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            // Validar que al menos un pendiente tenga nombre
            let hasValidPendiente = false;
            const contenidoActual = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
            if (contenidoActual) {
                const pendienteInputs = contenidoActual.querySelectorAll('.pendiente-input');
                pendienteInputs.forEach(input => {
                    if (input.value.trim() !== '') {
                        hasValidPendiente = true;
                    }
                });
            }
            
            if (!hasValidPendiente) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validación',
                    text: 'Debe ingresar al menos un pendiente',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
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
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Respuesta HTTP:', response.status, response.statusText);
                if (!response.ok) {
                    // Intentar obtener más detalles del error
                    return response.text().then(text => {
                        console.error('Error del servidor (texto):', text);
                        throw new Error(`Error ${response.status}: ${response.statusText}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Respuesta del servidor (JSON):', data);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Pendientes';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Pendientes guardados correctamente',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    
                    setTimeout(() => {
                        // Recargar para ver cambios
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || data.error || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Pendientes';
                }
                
                let errorMsg = error.message || 'Error al guardar los datos. Por favor, intente nuevamente.';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonText: 'Entendido'
                });
            });
        });
    }
    
    // Inicializar botones de eliminar para todas las citas
    function inicializarBotonesEliminarPendiente() {
        document.querySelectorAll('.contenido-cita').forEach(contenido => {
            const cita = contenido.dataset.cita;
            actualizarBotonesEliminarPendiente(cita);
        });
    }
    
    // Inicializar al cargar
    inicializarBotonesEliminarPendiente();
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== DEBUG INFO PENDIENTES ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Input cod_cita inicial:', inputCodCita?.value);
    console.log('Select fecha value:', selectFecha?.value);
});
</script>
@endsection