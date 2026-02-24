@extends('pacientes.resultados.index')

@section('resultados_title', 'Pendientes')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        .todo-item {
            transition: all 0.3s ease;
            position: relative;
        }
        
        .todo-item.completed {
            opacity: 0.8;
            background-color: #f8f9fa;
        }
        
        .todo-item .card-body {
            padding: 1rem;
        }
        
        .text-decoration-line-through {
            text-decoration: line-through;
        }
        
        .fecha-badge {
            font-size: 0.8rem;
            padding: 0.25rem 0.5rem;
        }
        
        .resultado-text {
            background-color: #e8f5e8;
            border-left: 3px solid #28a745;
            padding: 8px 12px;
            margin-top: 8px;
            border-radius: 4px;
            font-size: 0.9rem;
        }
        
        .todo-checkbox {
            cursor: pointer;
            width: 20px;
            height: 20px;
        }
        
        .checkbox-container {
            margin-top: 3px;
        }
        
        .loading-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            border-radius: 0.375rem;
        }
        
        .spinner-border-sm {
            width: 1.5rem;
            height: 1.5rem;
        }
    </style>
@endsection

@section('resultados_content')
<div class="card-form">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><i class="fas fa-tasks mr-2"></i> Lista de Pendientes</h5>
    </div>
    
    <!-- Estadísticas rápidas -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body text-center">
                    @php
                        $totalPendientes = $resultadosPendientes->count();
                    @endphp
                    <h3 class="mb-0 text-primary" id="total-pendientes">{{ $totalPendientes }}</h3>
                    <p class="mb-0 text-muted">Total Pendientes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body text-center">
                    @php
                        $completados = $resultadosPendientes->where('completado', true)->count();
                    @endphp
                    <h3 class="mb-0 text-success" id="total-completados">{{ $completados }}</h3>
                    <p class="mb-0 text-muted">Completados</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-light">
                <div class="card-body text-center">
                    <h3 class="mb-0 text-warning" id="total-pendientes-activos">{{ $totalPendientes - $completados }}</h3>
                    <p class="mb-0 text-muted">Pendientes Activos</p>
                </div>
            </div>
        </div>
    </div>
    
    @if($resultadosPendientes->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i> No hay pendientes registrados para este paciente.
        </div>
    @else
        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body py-2">
                <div class="d-flex">
                    <button class="btn btn-sm btn-outline-secondary mr-2" id="btnMostrarTodos">
                        <i class="fas fa-list mr-1"></i> Mostrar Todos
                    </button>
                    <button class="btn btn-sm btn-outline-success mr-2" id="btnMostrarCompletados">
                        <i class="fas fa-check-circle mr-1"></i> Solo Completados
                    </button>
                    <button class="btn btn-sm btn-outline-warning" id="btnMostrarPendientes">
                        <i class="fas fa-clock mr-1"></i> Solo Pendientes
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Lista tipo To-Do simplificada -->
        <div id="todo-list">
            @foreach($resultadosPendientes->sortByDesc('fec_registro') as $pendiente)
                <div class="card mb-3 todo-item {{ $pendiente['completado'] ? 'completed border-success' : 'border-warning' }}" 
                     data-id="{{ $pendiente['cod_secuencia'] }}"
                     data-cita="{{ $pendiente['cod_cita'] }}"
                     data-completed="{{ $pendiente['completado'] ? 'true' : 'false' }}">
                    <div class="card-body">
                        <div class="d-flex align-items-start">
                            <!-- Checkbox -->
                            <div class="checkbox-container mr-3">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" 
                                           class="custom-control-input todo-checkbox" 
                                           id="todo-{{ $pendiente['cod_secuencia'] }}-{{ $pendiente['cod_cita'] }}"
                                           {{ $pendiente['completado'] ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="todo-{{ $pendiente['cod_secuencia'] }}-{{ $pendiente['cod_cita'] }}"></label>
                                </div>
                            </div>
                            
                            <!-- Contenido -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 {{ $pendiente['completado'] ? 'text-success text-decoration-line-through' : 'text-dark' }}">
                                            {{ $pendiente['laboratorio'] }}
                                        </h6>
                                        
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            @if($pendiente['fecha_cita'])
                                                <span class="badge badge-info fecha-badge">
                                                    <i class="fas fa-calendar-alt mr-1"></i>
                                                    Cita: {{ \Carbon\Carbon::parse($pendiente['fecha_cita'])->format('d/m/Y') }}
                                                </span>
                                            @endif
                                            
                                            @if($pendiente['fec_laboratorio'])
                                                <span class="badge badge-secondary fecha-badge">
                                                    <i class="fas fa-clock mr-1"></i>
                                                    Fecha: {{ \Carbon\Carbon::parse($pendiente['fec_laboratorio'])->format('d/m/Y') }}
                                                </span>
                                            @endif
                                            
                                            <span class="badge {{ $pendiente['completado'] ? 'badge-success' : 'badge-warning' }} fecha-badge">
                                                {{ $pendiente['completado'] ? 'Completado' : 'Pendiente' }}
                                            </span>
                                        </div>
                                        
                                        @if($pendiente['completado'])
                                            <div class="resultado-text">
                                                <strong><i class="fas fa-check-circle mr-1"></i> Resultado:</strong> 
                                                Completado
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                
                                @if($pendiente['fec_registro'])
                                    <small class="text-muted">
                                        <i class="fas fa-calendar-plus mr-1"></i>
                                        Creado: {{ \Carbon\Carbon::parse($pendiente['fec_registro'])->format('d/m/Y H:i') }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    
    // Botón Cancelar (si existe)
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.resultados', $paciente->codigo) }}";
    });
    
    // ===== FUNCIONALIDAD PARA PENDIENTES =====
    
    // Función para actualizar estadísticas
    function updateStatistics() {
        const totalPendientes = $('.todo-item').length;
        const completados = $('.todo-item[data-completed="true"]').length;
        const pendientesActivos = totalPendientes - completados;
        
        // Actualizar los números en las tarjetas de estadísticas
        $('#total-pendientes').text(totalPendientes);
        $('#total-completados').text(completados);
        $('#total-pendientes-activos').text(pendientesActivos);
    }
    
    // Función para mostrar/ocultar loading
    function showLoading(checkbox, show) {
        const todoItem = checkbox.closest('.todo-item');
        if (show) {
            // Agregar overlay de loading
            if (!todoItem.find('.loading-overlay').length) {
                todoItem.css('position', 'relative');
                todoItem.append(`
                    <div class="loading-overlay">
                        <div class="spinner-border spinner-border-sm text-primary" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                    </div>
                `);
            }
        } else {
            // Remover overlay de loading
            todoItem.find('.loading-overlay').remove();
        }
    }
    
    // Función para actualizar UI después de cambiar estado
    function updateUIAfterToggle(checkbox, completado) {
        const todoItem = checkbox.closest('.todo-item');
        const resultadoDiv = todoItem.find('.resultado-text');
        
        // Actualizar atributo data
        todoItem.attr('data-completed', completado.toString());
        
        if (completado) {
            // Marcar como completado
            todoItem.addClass('completed border-success').removeClass('border-warning');
            todoItem.find('h6').addClass('text-success text-decoration-line-through').removeClass('text-dark');
            todoItem.find('.badge-warning').removeClass('badge-warning').addClass('badge-success').text('Completado');
            
            // Mostrar resultado "Completado" si no existe
            if (!resultadoDiv.length) {
                todoItem.find('.flex-grow-1 > div:first-child').append(`
                    <div class="resultado-text">
                        <strong><i class="fas fa-check-circle mr-1"></i> Resultado:</strong> Completado
                    </div>
                `);
            }
        } else {
            // Marcar como pendiente
            todoItem.removeClass('completed border-success').addClass('border-warning');
            todoItem.find('h6').removeClass('text-success text-decoration-line-through').addClass('text-dark');
            todoItem.find('.badge-success').removeClass('badge-success').addClass('badge-warning').text('Pendiente');
            
            // Eliminar resultado "Completado" si existe
            if (resultadoDiv.length && resultadoDiv.text().includes('Completado')) {
                resultadoDiv.remove();
            }
        }
        
        // Actualizar estadísticas
        updateStatistics();
    }
    
    // Marcar pendiente como completado/incompleto
    $(document).on('change', '.todo-checkbox', function() {
        const checkbox = $(this);
        const todoItem = checkbox.closest('.todo-item');
        const codSecuencia = todoItem.data('id');
        const codCita = todoItem.data('cita');
        const completado = checkbox.is(':checked');
        
        // Deshabilitar checkbox y mostrar loading
        checkbox.prop('disabled', true);
        showLoading(checkbox, true);
        
        // Actualizar UI inmediatamente
        updateUIAfterToggle(checkbox, completado);
        
        // Enviar petición al servidor
        $.ajax({
            url: '{{ route("paciente.resultados.pendientes.toggle", $paciente->codigo) }}',
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                cod_secuencia: codSecuencia,
                cod_cita: codCita,
                completado: completado
            },
            success: function(response) {
                // Habilitar checkbox y quitar loading
                showLoading(checkbox, false);
                checkbox.prop('disabled', false);
                
                if (!response.success) {
                    // Revertir cambios si hay error
                    checkbox.prop('checked', !completado);
                    updateUIAfterToggle(checkbox, !completado);
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: response.message || 'Error al actualizar el estado'
                    });
                } else {
                    // Mostrar notificación de éxito
                    const message = completado ? 'Marcado como completado' : 'Marcado como pendiente';
                    const icon = completado ? 'success' : 'info';
                    
                    Swal.fire({
                        icon: icon,
                        title: '¡Actualizado!',
                        text: message,
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                }
            },
            error: function(xhr) {
                // Habilitar checkbox y quitar loading
                showLoading(checkbox, false);
                checkbox.prop('disabled', false);
                
                // Revertir cambios
                checkbox.prop('checked', !completado);
                updateUIAfterToggle(checkbox, !completado);
                
                console.error('Error en la petición:', xhr);
                Swal.fire({
                    icon: 'error',
                    title: 'Error de conexión',
                    text: 'No se pudo actualizar el estado. Por favor, intente nuevamente.'
                });
            }
        });
    });
    
    // Filtros
    $('#btnMostrarTodos').click(function() {
        $('.todo-item').show();
        $(this).addClass('active').removeClass('btn-outline-secondary').addClass('btn-secondary');
        $('#btnMostrarCompletados, #btnMostrarPendientes').removeClass('active btn-secondary').addClass('btn-outline-success btn-outline-warning');
    });
    
    $('#btnMostrarCompletados').click(function() {
        $('.todo-item').hide();
        $('.todo-item[data-completed="true"]').show();
        $(this).addClass('active').removeClass('btn-outline-success').addClass('btn-success');
        $('#btnMostrarTodos, #btnMostrarPendientes').removeClass('active btn-secondary btn-warning').addClass('btn-outline-secondary btn-outline-warning');
    });
    
    $('#btnMostrarPendientes').click(function() {
        $('.todo-item').hide();
        $('.todo-item[data-completed="false"]').show();
        $(this).addClass('active').removeClass('btn-outline-warning').addClass('btn-warning');
        $('#btnMostrarTodos, #btnMostrarCompletados').removeClass('active btn-secondary btn-success').addClass('btn-outline-secondary btn-outline-success');
    });
    
    // Inicializar con filtro de pendientes activos
    $('#btnMostrarPendientes').trigger('click');
    
});
</script>
@endsection