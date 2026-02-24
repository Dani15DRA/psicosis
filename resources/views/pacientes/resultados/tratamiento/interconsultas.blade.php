@extends('pacientes.resultados.index')

@section('resultados_title', 'Resultados de Interconsultas')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos para la tabla con scroll horizontal */
        .horizontal-scroll {
            overflow-x: auto;
            max-height: 70vh;
            position: relative;
        }

        .sticky-header th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f8f9fa;
        }

        .sticky-column {
            position: sticky;
            left: 0;
            z-index: 5;
            background-color: white;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sticky-date-header {
            z-index: 9;
        }

        .resultado-badge {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
            display: inline-block;
        }

        .interconsulta-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .tooltip-inner {
            max-width: 300px;
            text-align: left;
        }
    </style>
@endsection

@section('resultados_content')
<div class="card-form">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Historial de Interconsultas por Fecha de Resultado</h5>
        <div>
            <button class="btn btn-sm btn-outline-secondary mr-2" id="toggle-view-int">
                <i class="fas fa-exchange-alt mr-1"></i> Cambiar Vista
            </button>
            <button class="btn btn-sm btn-primary" id="btnAbrirModalResultadosInt">
                <i class="fas fa-plus-circle mr-1"></i> Agregar Resultados
            </button>
        </div>
    </div>
    
    @if($fechasInterconsultas->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i> No hay interconsultas registradas con fecha de resultado para este paciente.
        </div>
    @elseif($interconsultasUnicos->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i> No se han registrado interconsultas para este paciente.
        </div>
    @else
        <!-- Preparar datos para la tabla -->
        @php
            $resultadosInterconsultas = $interconsultas->map(function($item) {
                return [
                    'interconsulta' => $item->terapeuta,
                    'fecha_cita' => $item->cita->fecha ?? null,
                    'fec_resultado' => $item->fec_resultado,
                    'terapeuta_externo' => $item->terapeuta_externo,
                    'pregunta' => $item->pregunta,
                    'respuesta' => $item->respuesta,
                    'fec_registro' => $item->fec_registro,
                    'cod_cita' => $item->cod_cita,
                    'cod_secuencia' => $item->cod_secuencia
                ];
            })->filter(function($item) {
                return !is_null($item['fec_resultado']);
            });
        @endphp

        <!-- Vista de tabla con scroll horizontal -->
        <div class="table-responsive horizontal-scroll" id="table-view-int">
            <table class="table table-bordered table-hover table-sm" style="min-width: {{ count($fechasInterconsultas) * 120 + 250 }}px;">
                <thead class="thead-light sticky-header">
                    <tr>
                        <th class="sticky-column">Interconsulta / Especialista</th>
                        @foreach($fechasInterconsultas as $fechaInt)
                            <th class="text-center sticky-date-header" style="min-width: 120px;">
                                {{ \Carbon\Carbon::parse($fechaInt)->format('d/m/Y') }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($interconsultasUnicos as $interconsulta)
                        <tr>
                            <td class="font-weight-bold sticky-column" style="max-width: 250px; background-color: #f8f9fa;">
                                <span class="interconsulta-name" data-toggle="tooltip" title="{{ $interconsulta }}">
                                    {{ Str::limit($interconsulta, 35) }}
                                </span>
                            </td>
                            @foreach($fechasInterconsultas as $fechaInt)
                                @php
                                    $resultado = $resultadosInterconsultas
                                        ->where('interconsulta', $interconsulta)
                                        ->where('fec_resultado', $fechaInt)
                                        ->first();
                                @endphp
                                <td class="text-center">
                                    @if($resultado)
                                        @if($resultado['respuesta'])
                                            <span class="badge badge-success resultado-badge" data-toggle="tooltip"
                                                title="
                                                    @if($resultado['respuesta'])
                                                        &#10;Respuesta: {{ Str::limit($resultado['respuesta'], 100) }}
                                                    @endif
                                                    &#10;Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}">
                                                <i class="fas fa-check-circle mr-1"></i> 
                                                {{ Str::limit($resultado['respuesta'], 15) }}
                                            </span>
                                        @else
                                            <span class="badge badge-info resultado-badge" data-toggle="tooltip"
                                                title="Interconsulta solicitada - Pendiente de respuesta
                                                    &#10;Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}">
                                                <i class="fas fa-user-md mr-1"></i> Pendiente
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Vista de lista (alternativa) -->
        <div class="d-none" id="list-view-int">
            @foreach($interconsultasUnicos as $interconsulta)
                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ $interconsulta }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($resultadosInterconsultas->where('interconsulta', $interconsulta) as $resultado)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="font-weight-medium text-primary">
                                                <i class="fas fa-calendar-alt mr-2"></i>
                                                Fecha Respuesta: {{ \Carbon\Carbon::parse($resultado['fec_resultado'])->format('d/m/Y') }}
                                            </span>
                                            @if($resultado['respuesta'])
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle mr-1"></i> 
                                                    Respondido
                                                </span>
                                            @else
                                                <span class="badge badge-info">
                                                    <i class="fas fa-clock mr-1"></i> Pendiente
                                                </span>
                                            @endif
                                        </div>
                                        <div class="mt-2">
                                            @if($resultado['terapeuta_externo'])
                                                <strong>Especialista:</strong>
                                                <p class="mb-1">{{ $resultado['terapeuta_externo'] }}</p>
                                            @endif
                                            @if($resultado['pregunta'])
                                                <strong>Motivo:</strong>
                                                <p class="mb-1 text-muted">{{ $resultado['pregunta'] }}</p>
                                            @endif
                                            @if($resultado['respuesta'])
                                                <strong>Respuesta:</strong>
                                                <p class="mb-1 text-info">{{ $resultado['respuesta'] }}</p>
                                            @endif
                                            <div class="small text-muted mt-2">
                                                <i class="fas fa-calendar-check mr-1"></i>
                                                Fecha Cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                            </div>
                                            <div class="small text-muted">
                                                <i class="fas fa-clock mr-1"></i>
                                                Registrado: {{ \Carbon\Carbon::parse($resultado['fec_registro'])->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal para agregar resultados de interconsultas -->
<div class="modal fade" id="modalAgregarResultadosInt" tabindex="-1" role="dialog" aria-labelledby="modalAgregarResultadosIntLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAgregarResultadosIntLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Agregar Resultados de Interconsultas
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="formInterconsultas" action="{{ route('paciente.resultados.interconsultas.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_cita_int">Seleccionar Fecha de Cita:</label>
                                <select class="form-control" id="fecha_cita_int" name="fecha_cita" required>
                                    <option value="">-- Seleccione una fecha --</option>
                                    @php
                                        // Obtener solo fechas de citas que tienen interconsultas
                                        $citasConIntercosultas = $citasResultado->filter(function($cita) use ($interconsultas) {
                                            return $interconsultas->where('cod_cita', $cita->cod_secuencia)->count() > 0;
                                        });
                                    @endphp
                                    @foreach($citasConIntercosultas as $cita)
                                        <option value="{{ $cita->fecha }}">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_resultado_int">Fecha del Resultado:</label>
                                <input type="date" class="form-control" id="fecha_resultado_int" name="fecha_resultado" required>
                                <small class="form-text text-muted">Fecha en que se recibió la respuesta</small>
                            </div>
                        </div>
                    </div>
                    
                    <div id="interconsultas-container" class="mt-4" style="display: none;">
                        <h6 class="mb-3">Resultados de Interconsultas:</h6>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i> 
                            Ingrese la respuesta recibida para cada interconsulta
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="20%">Especialidad</th>
                                        <th width="20%">Especialista</th>
                                        <th width="25%">Motivo</th>
                                        <th width="35%">Respuesta</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-interconsultas">
                                    <!-- Las interconsultas se cargarán aquí dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarInterconsultas">
                        <i class="fas fa-save mr-2"></i> Guardar Interconsultas
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    
    // Inicializar tooltips
    $('[data-toggle="tooltip"]').tooltip({
        html: true,
        boundary: 'window',
        container: 'body'
    });

    // ===== FUNCIONALIDAD PARA INTERCONSULTAS =====
    // Toggle entre vistas para interconsultas
    const toggleViewIntBtn = document.getElementById('toggle-view-int');
    if (toggleViewIntBtn) {
        const tableViewInt = document.getElementById('table-view-int');
        const listViewInt = document.getElementById('list-view-int');
        
        toggleViewIntBtn.addEventListener('click', function() {
            const isTableViewVisible = !tableViewInt.classList.contains('d-none');
            
            if (isTableViewVisible) {
                tableViewInt.classList.add('d-none');
                listViewInt.classList.remove('d-none');
                toggleViewIntBtn.innerHTML = '<i class="fas fa-table mr-1"></i> Vista Tabla';
            } else {
                tableViewInt.classList.remove('d-none');
                listViewInt.classList.add('d-none');
                toggleViewIntBtn.innerHTML = '<i class="fas fa-list mr-1"></i> Vista Lista';
            }
        });
    }

    // Abrir modal de resultados para interconsultas
    const btnAbrirModalInt = document.getElementById('btnAbrirModalResultadosInt');
    if (btnAbrirModalInt) {
        btnAbrirModalInt.addEventListener('click', function() {
            $('#modalAgregarResultadosInt').modal('show');
        });
    }

    // Variables para el modal
    const fechaCitaSelectInt = document.getElementById('fecha_cita_int');
    const fechaResultadoInputInt = document.getElementById('fecha_resultado_int');
    const interconsultasContainer = document.getElementById('interconsultas-container');
    const listaInterconsultas = document.getElementById('lista-interconsultas');
    const btnGuardarInterconsultas = document.getElementById('btnGuardarInterconsultas');

    // Función para cargar interconsultas
    function cargarInterconsultas() {
        const fechaCita = fechaCitaSelectInt.value;
        const fechaResultado = fechaResultadoInputInt.value;
        
        if (fechaCita && fechaResultado) {
            // Mostrar loading
            listaInterconsultas.innerHTML = `
                <tr>
                    <td colspan="4" class="text-center">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        Cargando interconsultas...
                    </td>
                </tr>
            `;
            interconsultasContainer.style.display = 'block';
            
            // Hacer petición AJAX para obtener interconsultas de la fecha seleccionada
            fetch(`/pacientes/{{ $paciente->codigo }}/interconsultas-por-fecha?fecha=${fechaCita}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.interconsultas.length > 0) {
                        listaInterconsultas.innerHTML = '';
                        
                        data.interconsultas.forEach(interconsulta => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>
                                    ${interconsulta.terapeuta || 'Sin especialidad'}
                                    <input type="hidden" name="interconsultas[${interconsulta.cod_secuencia}][terapeuta]" value="${interconsulta.terapeuta || ''}">
                                    <input type="hidden" name="interconsultas[${interconsulta.cod_secuencia}][cod_cita]" value="${interconsulta.cod_cita}">
                                </td>
                                <td>
                                    <input type="text" 
                                        class="form-control form-control-sm" 
                                        name="interconsultas[${interconsulta.cod_secuencia}][terapeuta_externo]" 
                                        value="${interconsulta.terapeuta_externo || ''}"
                                        placeholder="Nombre del especialista">
                                </td>
                                <td>
                                    <textarea class="form-control form-control-sm" 
                                        name="interconsultas[${interconsulta.cod_secuencia}][pregunta]" 
                                        rows="2" 
                                        placeholder="Motivo de la interconsulta"
                                        readonly>${interconsulta.pregunta || ''}</textarea>
                                </td>
                                <td>
                                    <textarea class="form-control form-control-sm resultado-int-input" 
                                        name="interconsultas[${interconsulta.cod_secuencia}][respuesta]" 
                                        rows="3" 
                                        placeholder="Respuesta recibida"
                                        maxlength="990">${interconsulta.respuesta || ''}</textarea>
                                </td>
                            `;
                            listaInterconsultas.appendChild(row);
                        });
                        
                        // Habilitar botón de guardar
                        if (btnGuardarInterconsultas) {
                            btnGuardarInterconsultas.disabled = false;
                        }
                        
                    } else {
                        listaInterconsultas.innerHTML = `
                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No hay interconsultas registradas para esta fecha.
                                </td>
                            </tr>
                        `;
                        if (btnGuardarInterconsultas) {
                            btnGuardarInterconsultas.disabled = true;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    listaInterconsultas.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center text-danger">
                                Error al cargar las interconsultas.
                            </td>
                        </tr>
                    `;
                    if (btnGuardarInterconsultas) {
                        btnGuardarInterconsultas.disabled = true;
                    }
                });
        } else {
            interconsultasContainer.style.display = 'none';
            if (btnGuardarInterconsultas) {
                btnGuardarInterconsultas.disabled = true;
            }
        }
    }

    // Event listeners para cargar interconsultas
    if (fechaCitaSelectInt) {
        fechaCitaSelectInt.addEventListener('change', cargarInterconsultas);
    }

    if (fechaResultadoInputInt) {
        fechaResultadoInputInt.addEventListener('change', cargarInterconsultas);
    }

    // Envío del formulario de interconsultas
    $('#formInterconsultas').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardarInterconsultas');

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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Interconsultas');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Resultados de interconsultas guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Cerrar modal
                $('#modalAgregarResultadosInt').modal('hide');
                
                // Recargar la página después de un tiempo
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Interconsultas');
                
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

    // Limpiar modal al cerrarse (interconsultas)
    $('#modalAgregarResultadosInt').on('hidden.bs.modal', function () {
        if (fechaCitaSelectInt) fechaCitaSelectInt.value = '';
        if (fechaResultadoInputInt) fechaResultadoInputInt.value = '';
        if (interconsultasContainer) interconsultasContainer.style.display = 'none';
        if (listaInterconsultas) listaInterconsultas.innerHTML = '';
        if (btnGuardarInterconsultas) btnGuardarInterconsultas.disabled = true;
    });
});
</script>
@endsection