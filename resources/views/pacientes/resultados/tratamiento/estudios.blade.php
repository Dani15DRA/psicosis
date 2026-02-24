@extends('pacientes.resultados.index')

@section('resultados_title', 'Resultados de Estudios')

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

        .estudio-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .tooltip-inner {
            max-width: 300px;
            text-align: left;
        }
        
        /* Estilos para el modal de edición */
        .estudio-card {
            transition: all 0.3s ease;
        }
        
        .estudio-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .cita-separator {
            border-left: 4px solid #007bff;
            padding-left: 15px;
            margin-bottom: 20px;
        }
    </style>
@endsection

@section('resultados_content')
<div class="card-form">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Historial de Estudios por Fecha de Estudio</h5>
        <div>
            <button class="btn btn-sm btn-outline-secondary mr-2" id="toggle-view-est">
                <i class="fas fa-exchange-alt mr-1"></i> Cambiar Vista
            </button>
            <button class="btn btn-sm btn-primary" id="btnAbrirModalResultadosEst">
                <i class="fas fa-plus-circle mr-1"></i> Agregar Resultados
            </button>
        </div>
    </div>
    
    @if($fechasEstudios->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i> No hay estudios registrados con fecha para este paciente.
        </div>
    @elseif($estudiosUnicos->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i> No se han registrado estudios para este paciente.
        </div>
    @else
        <!-- Vista de tabla con scroll horizontal -->
        <div class="table-responsive horizontal-scroll" id="table-view-est">
            <table class="table table-bordered table-hover table-sm" style="min-width: {{ count($fechasEstudios) * 150 + 250 }}px;">
                <thead class="thead-light sticky-header">
                    <tr>
                        <th class="sticky-column">Estudio</th>
                        @foreach($fechasEstudios as $fechaEstudio)
                            <th class="text-center sticky-date-header" style="min-width: 140px;">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span>{{ \Carbon\Carbon::parse($fechaEstudio)->format('d/m/Y') }}</span>
                                    <button type="button" 
                                        class="btn btn-sm btn-outline-primary btn-editar-fecha-est ml-1" 
                                        data-fecha="{{ $fechaEstudio }}"
                                        data-toggle="tooltip" 
                                        title="Editar resultados de esta fecha">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($estudiosUnicos as $estudio)
                        <tr>
                            <td class="font-weight-bold sticky-column" style="max-width: 250px; background-color: #f8f9fa;">
                                <span class="estudio-name" data-toggle="tooltip" title="{{ $estudio }}">
                                    {{ Str::limit($estudio, 35) }}
                                </span>
                            </td>
                            @foreach($fechasEstudios as $fechaEstudio)
                                @php
                                    $resultado = $resultadosEstudios
                                        ->where('estudio', $estudio)
                                        ->where('fec_estudio', $fechaEstudio)
                                        ->first();
                                @endphp
                                <td class="text-center">
                                    @if($resultado)
                                        @if($resultado['resultado'])
                                            <span class="badge badge-success resultado-badge" data-toggle="tooltip"
                                                title="Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                                    &#10;Resultado: {{ $resultado['resultado'] ?? 'No registrado' }}">
                                                <i class="fas fa-check-circle mr-1"></i> 
                                                {{ Str::limit($resultado['resultado'], 20) }}
                                            </span>
                                        @else
                                            <span class="badge badge-info resultado-badge" data-toggle="tooltip"
                                                title="Estudio solicitado - Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                                    &#10;Fecha estudio: {{ \Carbon\Carbon::parse($resultado['fec_estudio'])->format('d/m/Y') }}">
                                                <i class="fas fa-x-ray mr-1"></i> Solicitado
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
        <div class="d-none" id="list-view-est">
            @foreach($estudiosUnicos as $estudio)
                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ $estudio }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($resultadosEstudios->where('estudio', $estudio) as $resultado)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="font-weight-medium text-primary">
                                                    <i class="fas fa-calendar-alt mr-2"></i>
                                                    Fecha Estudio: {{ \Carbon\Carbon::parse($resultado['fec_estudio'])->format('d/m/Y') }}
                                                </span>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-check mr-1"></i>
                                                    Fecha Cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                                </small>
                                            </div>
                                            @if($resultado['resultado'])
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle mr-1"></i> 
                                                    {{ Str::limit($resultado['resultado'], 30) }}
                                                </span>
                                            @else
                                                <span class="badge badge-info">
                                                    <i class="fas fa-x-ray mr-1"></i> Solicitado
                                                </span>
                                            @endif
                                        </div>
                                        @if($resultado['observaciones'])
                                            <div class="mt-2">
                                                <strong>Observaciones:</strong>
                                                <p class="mb-1 text-muted">{{ $resultado['observaciones'] }}</p>
                                            </div>
                                        @endif
                                        @if($resultado['resultado'])
                                            <div class="mt-2">
                                                <strong>Resultado:</strong>
                                                <p class="mb-1 text-info">{{ $resultado['resultado'] }}</p>
                                            </div>
                                        @endif
                                        <div class="small text-muted mt-2">
                                            <i class="fas fa-clock mr-1"></i>
                                            Registrado: {{ \Carbon\Carbon::parse($resultado['fec_registro'])->format('d/m/Y H:i') }}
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

<!-- Modal para agregar resultados -->
<div class="modal fade" id="modalAgregarResultadosEst" tabindex="-1" role="dialog" aria-labelledby="modalAgregarResultadosEstLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAgregarResultadosEstLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Agregar Resultados de Estudios
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="formEstudios" action="{{ route('paciente.resultados.estudios.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_cita_est">Seleccionar Fecha de Cita:</label>
                                <select class="form-control" id="fecha_cita_est" name="fecha_cita" required>
                                    <option value="">-- Seleccione una fecha --</option>
                                    @php
                                        // Obtener solo fechas de citas que tienen estudios SIN resultados
                                        $citasConEstudiosPendientes = $citasResultado->filter(function($cita) use ($estudios) {
                                            $estudiosCita = $estudios->where('cod_cita', $cita->cod_secuencia);
                                            return $estudiosCita->count() > 0 && $estudiosCita->every(function($est) {
                                                return empty($est->resultado);
                                            });
                                        });
                                    @endphp
                                    @foreach($citasConEstudiosPendientes as $cita)
                                        <option value="{{ $cita->fecha }}">
                                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} 
                                            ({{ $estudios->where('cod_cita', $cita->cod_secuencia)->count() }} estudios pendientes)
                                        </option>
                                    @endforeach
                                    
                                    @if($citasConEstudiosPendientes->isEmpty())
                                        <option value="" disabled>No hay fechas con estudios pendientes</option>
                                    @endif
                                </select>
                                <small class="form-text text-muted">
                                    Solo se muestran fechas con estudios pendientes de resultado
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_estudio">Fecha del Estudio:</label>
                                <input type="date" class="form-control" id="fecha_estudio" name="fecha_estudio" required>
                                <small class="form-text text-muted">Fecha en que se realizó el estudio</small>
                            </div>
                        </div>
                    </div>
                    
                    <div id="estudios-container" class="mt-4" style="display: none;">
                        <h6 class="mb-3">Resultados de Estudios:</h6>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i> 
                            Ingrese el resultado para cada estudio
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="30%">Estudio</th>
                                        <th width="30%">Observaciones</th>
                                        <th width="40%">Resultado</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-estudios">
                                    <!-- Los estudios se cargarán aquí dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarEstudios">
                        <i class="fas fa-save mr-2"></i> Guardar Estudios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar resultados por fecha (NUEVO) -->
<div class="modal fade" id="modalEditarResultadosFechaEst" tabindex="-1" role="dialog" aria-labelledby="modalEditarResultadosFechaEstLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="modalEditarResultadosFechaEstLabel">
                    <i class="fas fa-edit mr-2"></i>Editar Resultados de Estudios - Fecha: <span id="fechaSeleccionadaEst"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="formEditarEstudios" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="modal-body">
                    <!-- Documento General para toda la fecha -->
                    <div class="card mb-4 border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-file-pdf mr-2"></i>Documento General de la Fecha</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label>Adjuntar documento (PDF, imagen, Word):</label>
                                <div class="custom-file">
                                    <input type="file" 
                                        class="custom-file-input" 
                                        name="documento_general" 
                                        id="documento_general_est"
                                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                    <label class="custom-file-label" for="documento_general_est" id="documento_general_label_est">
                                        Seleccionar archivo...
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Este documento se aplicará a todos los estudios de esta fecha.
                                </small>
                                <div id="documento_actual_container_est" class="mt-2" style="display: none;">
                                    <div class="alert alert-info">
                                        <i class="fas fa-paperclip mr-2"></i>
                                        <strong>Documento actual:</strong> 
                                        <a href="#" id="documento_actual_link_est" target="_blank" class="ml-2">
                                            <i class="fas fa-eye"></i> Ver documento
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Estudios de la fecha -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        Modifique los resultados de los estudios para esta fecha.
                    </div>
                    
                    <div id="estudios-edicion-container">
                        <!-- Los estudios se cargarán aquí dinámicamente -->
                        <div class="text-center p-4">
                            <div class="spinner-border text-warning" role="status">
                                <span class="sr-only">Cargando...</span>
                            </div>
                            <p class="mt-2">Cargando estudios...</p>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning" id="btnActualizarEstudios">
                        <i class="fas fa-save mr-2"></i> Actualizar Resultados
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

    // ===== FUNCIONALIDAD PARA ESTUDIOS =====
    // Toggle entre vistas para estudios
    const toggleViewEstBtn = document.getElementById('toggle-view-est');
    if (toggleViewEstBtn) {
        const tableViewEst = document.getElementById('table-view-est');
        const listViewEst = document.getElementById('list-view-est');
        
        toggleViewEstBtn.addEventListener('click', function() {
            const isTableViewVisible = !tableViewEst.classList.contains('d-none');
            
            if (isTableViewVisible) {
                tableViewEst.classList.add('d-none');
                listViewEst.classList.remove('d-none');
                toggleViewEstBtn.innerHTML = '<i class="fas fa-table mr-1"></i> Vista Tabla';
            } else {
                tableViewEst.classList.remove('d-none');
                listViewEst.classList.add('d-none');
                toggleViewEstBtn.innerHTML = '<i class="fas fa-list mr-1"></i> Vista Lista';
            }
        });
    }

    // Abrir modal de resultados para estudios
    const btnAbrirModalEst = document.getElementById('btnAbrirModalResultadosEst');
    if (btnAbrirModalEst) {
        btnAbrirModalEst.addEventListener('click', function() {
            $('#modalAgregarResultadosEst').modal('show');
        });
    }

    // ===== FUNCIONALIDAD PARA EDITAR POR FECHA (ESTUDIOS) =====
    $('.btn-editar-fecha-est').click(function() {
        const fecha = $(this).data('fecha');
        
        // Formatear fecha para mostrar
        const fechaObj = new Date(fecha + 'T00:00:00');
        const fechaFormateada = fechaObj.toLocaleDateString('es-ES', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        }).replace(/\//g, '/');
        
        $('#fechaSeleccionadaEst').text(fechaFormateada);
        
        // Configurar la URL del formulario
        const form = $('#formEditarEstudios');
        form.attr('action', `/pacientes/{{ $paciente->codigo }}/estudios/fecha/${fecha}`);
        
        // Resetear el campo de documento
        $('#documento_general_est').val('');
        $('#documento_general_label_est').text('Seleccionar archivo...');
        $('#documento_actual_container_est').hide();
        
        // Mostrar modal con loading
        $('#modalEditarResultadosFechaEst').modal('show');
        
        // Cargar estudios de esa fecha
        $.ajax({
            url: `/pacientes/{{ $paciente->codigo }}/estudios/fecha/${fecha}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let html = '';
                    let estudiosCount = 0;
                    
                    response.citas.forEach((cita, index) => {
                        // Si hay múltiples citas, agregar un separador
                        if (response.citas.length > 1) {
                            html += `
                                <div class="alert alert-primary mb-3">
                                    <i class="fas fa-calendar-alt mr-2"></i>
                                    <strong>Cita del: ${cita.fecha_cita ? new Date(cita.fecha_cita).toLocaleDateString('es-ES') : 'No especificada'}</strong>
                                    <small class="ml-2">(Código: ${cita.cod_cita})</small>
                                </div>
                            `;
                        }
                        
                        // Mostrar documento actual si existe para esta cita
                        if (cita.documento_general) {
                            const docUrl = cita.documento_url ?? `/storage/${cita.documento_general}`;
                            html += `
                                <div class="alert alert-info mb-3">
                                    <i class="fas fa-paperclip mr-2"></i>
                                    <strong>Documento de la cita ${cita.cod_cita}:</strong> 
                                    <a href="${docUrl}" target="_blank" class="ml-2">
                                        <i class="fas fa-eye"></i> Ver documento
                                    </a>
                                </div>
                            `;
                        }
                        
                        // Estudios de esta cita
                        cita.estudios.forEach(est => {
                            estudiosCount++;
                            html += `
                                <div class="card mb-3 border estudio-card" data-cod-cita="${cita.cod_cita}">
                                    <div class="card-header bg-light">
                                        <strong>${est.estudio}</strong>
                                        <input type="hidden" name="estudios[${est.cod_secuencia}][cod_secuencia]" value="${est.cod_secuencia}">
                                        <input type="hidden" name="estudios[${est.cod_secuencia}][cod_cita]" value="${est.cod_cita}">
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Observaciones:</label>
                                                    <input type="text" 
                                                        class="form-control" 
                                                        name="estudios[${est.cod_secuencia}][observaciones]" 
                                                        value="${est.observaciones || ''}"
                                                        placeholder="Observaciones del resultado">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Resultado:</label>
                                                    <textarea 
                                                        class="form-control resultado-input" 
                                                        name="estudios[${est.cod_secuencia}][resultado]" 
                                                        rows="3"
                                                        placeholder="Ingrese resultado">${est.resultado || ''}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        
                        // Separador entre citas
                        if (index < response.citas.length - 1) {
                            html += '<hr class="my-4 border-warning">';
                        }
                    });
                    
                    $('#estudios-edicion-container').html(html);
                    
                    console.log('Estudios cargados:', estudiosCount);
                    
                    // Inicializar custom file input para el documento general
                    $('#documento_general_est').on('change', function() {
                        let fileName = $(this).val().split('\\').pop();
                        $('#documento_general_label_est').text(fileName);
                    });
                    
                } else {
                    $('#estudios-edicion-container').html(`
                        <div class="alert alert-warning">
                            No se encontraron estudios para esta fecha.
                        </div>
                    `);
                }
            },
            error: function() {
                $('#estudios-edicion-container').html(`
                    <div class="alert alert-danger">
                        Error al cargar los estudios.
                    </div>
                `);
            }
        });
    });

    // Variables para el modal de agregar
    const fechaCitaSelectEst = document.getElementById('fecha_cita_est');
    const fechaEstudioInput = document.getElementById('fecha_estudio');
    const estudiosContainer = document.getElementById('estudios-container');
    const listaEstudios = document.getElementById('lista-estudios');
    const btnGuardarEstudios = document.getElementById('btnGuardarEstudios');

    // Función para cargar estudios
    function cargarEstudios() {
        const fechaCita = fechaCitaSelectEst.value;
        const fechaEstudio = fechaEstudioInput.value;
        
        if (fechaCita && fechaEstudio) {
            // Mostrar loading
            listaEstudios.innerHTML = `
                <tr>
                    <td colspan="3" class="text-center">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        Cargando estudios...
                    </td>
                </tr>
            `;
            estudiosContainer.style.display = 'block';
            
            // Hacer petición AJAX para obtener estudios de la fecha seleccionada
            fetch(`/pacientes/{{ $paciente->codigo }}/estudios-por-fecha?fecha=${fechaCita}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.estudios.length > 0) {
                        listaEstudios.innerHTML = '';
                        
                        data.estudios.forEach(estudio => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>
                                    ${estudio.estudio}
                                    <input type="hidden" name="estudios[${estudio.cod_secuencia}][estudio]" value="${estudio.estudio}">
                                    <input type="hidden" name="estudios[${estudio.cod_secuencia}][cod_cita]" value="${estudio.cod_cita}">
                                </td>
                                <td>
                                    <input type="text" 
                                        class="form-control form-control-sm" 
                                        name="estudios[${estudio.cod_secuencia}][observaciones_resultado]" 
                                        value="${estudio.observaciones || ''}"
                                        placeholder="Observaciones del resultado"
                                        maxlength="100">
                                </td>
                                <td>
                                    <textarea class="form-control form-control-sm resultado-est-input" 
                                            name="estudios[${estudio.cod_secuencia}][resultado]"  
                                            rows="4" 
                                            placeholder="Ingrese resultado" 
                                            maxlength="990">${estudio.resultado || ''}</textarea>
                                </td>
                            `;
                            listaEstudios.appendChild(row);
                        });
                        
                        // Habilitar botón de guardar
                        if (btnGuardarEstudios) {
                            btnGuardarEstudios.disabled = false;
                        }
                        
                    } else {
                        listaEstudios.innerHTML = `
                            <tr>
                                <td colspan="3" class="text-center text-muted">
                                    No hay estudios registrados para esta fecha.
                                </td>
                            </tr>
                        `;
                        if (btnGuardarEstudios) {
                            btnGuardarEstudios.disabled = true;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    listaEstudios.innerHTML = `
                        <tr>
                            <td colspan="3" class="text-center text-danger">
                                Error al cargar los estudios.
                            </td>
                        </tr>
                    `;
                    if (btnGuardarEstudios) {
                        btnGuardarEstudios.disabled = true;
                    }
                });
        } else {
            estudiosContainer.style.display = 'none';
            if (btnGuardarEstudios) {
                btnGuardarEstudios.disabled = true;
            }
        }
    }

    // Event listeners para cargar estudios
    if (fechaCitaSelectEst) {
        fechaCitaSelectEst.addEventListener('change', cargarEstudios);
    }

    if (fechaEstudioInput) {
        fechaEstudioInput.addEventListener('change', cargarEstudios);
    }

    // Envío del formulario de estudios (agregar)
    $('#formEstudios').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardarEstudios');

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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Estudios');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Resultados de estudios guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Cerrar modal
                $('#modalAgregarResultadosEst').modal('hide');
                
                // Recargar la página después de un tiempo
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Estudios');
                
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

    // Envío del formulario de edición de estudios
    $('#formEditarEstudios').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = new FormData(this);
        const btnActualizar = $('#btnActualizarEstudios');
        
        // Verificar qué datos se están enviando
        console.log('=== DATOS A ENVIAR (ESTUDIOS) ===');
        for (let pair of formData.entries()) {
            console.log(pair[0] + ': ' + pair[1]);
        }
        
        // Validar que haya al menos un resultado modificado
        let hayModificaciones = false;
        $('.resultado-input').each(function() {
            if ($(this).val().trim() !== '') {
                hayModificaciones = true;
            }
        });

        // Verificar si hay archivo
        const tieneArchivo = $('#documento_general_est').get(0).files.length > 0;

        if (!hayModificaciones && !tieneArchivo) {
            Swal.fire({
                icon: 'warning',
                title: 'Sin cambios',
                text: 'No hay resultados para actualizar ni archivo para subir',
                confirmButtonText: 'Entendido'
            });
            return;
        }

        btnActualizar.prop('disabled', true)
                    .html('<i class="fas fa-spinner fa-spin mr-2"></i> Actualizando...');
        
        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Respuesta del servidor:', response);
                
                btnActualizar.prop('disabled', false)
                            .html('<i class="fas fa-save mr-2"></i> Actualizar Resultados');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Actualizado',
                    text: response.message || 'Resultados actualizados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                $('#modalEditarResultadosFechaEst').modal('hide');
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                console.error('Error en la petición:', xhr);
                console.error('Respuesta:', xhr.responseText);
                
                btnActualizar.prop('disabled', false)
                            .html('<i class="fas fa-save mr-2"></i> Actualizar Resultados');
                
                let errorMsg = 'Error al actualizar los datos';
                if (xhr.responseJSON?.message) {
                    errorMsg = xhr.responseJSON.message;
                } else {
                    errorMsg = 'Error de conexión o del servidor';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonText: 'Entendido'
                });
            }
        });
    });

    // Limpiar modal al cerrarse (agregar estudios)
    $('#modalAgregarResultadosEst').on('hidden.bs.modal', function () {
        if (fechaCitaSelectEst) fechaCitaSelectEst.value = '';
        if (fechaEstudioInput) fechaEstudioInput.value = '';
        if (estudiosContainer) estudiosContainer.style.display = 'none';
        if (listaEstudios) listaEstudios.innerHTML = '';
        if (btnGuardarEstudios) btnGuardarEstudios.disabled = true;
    });

    // Limpiar modal al cerrarse (editar estudios)
    $('#modalEditarResultadosFechaEst').on('hidden.bs.modal', function () {
        $('#estudios-edicion-container').html(`
            <div class="text-center p-4">
                <div class="spinner-border text-warning" role="status">
                    <span class="sr-only">Cargando...</span>
                </div>
                <p class="mt-2">Cargando estudios...</p>
            </div>
        `);
    });
});
</script>
@endsection