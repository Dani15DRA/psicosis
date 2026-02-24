@extends('pacientes.resultados.index')

@section('resultados_title', 'Resultados de Laboratorios')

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

        .laboratorio-name {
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
        <h5 class="mb-0">Historial de Laboratorios por Fecha de Laboratorio</h5>
        <div>
            <button class="btn btn-sm btn-outline-secondary mr-2" id="toggle-view-lab">
                <i class="fas fa-exchange-alt mr-1"></i> Cambiar Vista
            </button>
            <button class="btn btn-sm btn-primary" id="btnAbrirModalResultadosLab">
                <i class="fas fa-plus-circle mr-1"></i> Agregar Resultados
            </button>
        </div>
    </div>

    @if($fechasLaboratorios->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i> No hay laboratorios registrados con fecha para este paciente.
        </div>
    @elseif($laboratoriosUnicos->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i> No se han registrado laboratorios para este paciente.
        </div>
    @else
        <!-- Vista de tabla con scroll horizontal -->
        <div class="table-responsive horizontal-scroll" id="table-view-lab">
            <table class="table table-bordered table-hover table-sm" style="min-width: {{ count($fechasLaboratorios) * 120 + 250 }}px;">
                <thead class="thead-light sticky-header">
                    <tr>
                        <th class="sticky-column">Laboratorio</th>
                        @foreach($fechasLaboratorios as $fechaLab)
                            <th class="text-center sticky-date-header" style="min-width: 140px;">
                                <div class="d-flex align-items-center justify-content-between">
                                    <span>{{ \Carbon\Carbon::parse($fechaLab)->format('d/m/Y') }}</span>
                                    <button type="button" 
                                        class="btn btn-sm btn-outline-primary btn-editar-fecha ml-1" 
                                        data-fecha="{{ $fechaLab }}"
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
                    @foreach($laboratoriosUnicos as $laboratorio)
                        <tr>
                            <td class="font-weight-bold sticky-column" style="max-width: 250px; background-color: #f8f9fa;">
                                <span class="laboratorio-name" data-toggle="tooltip" title="{{ $laboratorio }}">
                                    {{ Str::limit($laboratorio, 35) }}
                                </span>
                            </td>
                            @foreach($fechasLaboratorios as $fechaLab)
                                @php
                                    $resultado = $resultadosLaboratorios
                                        ->where('laboratorio', $laboratorio)
                                        ->where('fec_laboratorio', $fechaLab)
                                        ->first();
                                @endphp
                                <td class="text-center">
                                    @if($resultado)
                                        @if($resultado['resultado'])
                                            <span class="badge badge-success resultado-badge" data-toggle="tooltip"
                                                title="Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                                    &#10;Resultado: {{ $resultado['resultado'] ?? 'No registrado' }}
                                                    ">
                                                <i class="fas fa-check-circle mr-1"></i> 
                                                {{ Str::limit($resultado['resultado'], 20) }}
                                            </span>
                                        @else
                                            <span class="badge badge-info resultado-badge" data-toggle="tooltip"
                                                title="Laboratorio solicitado - Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                                    &#10;Fecha lab: {{ \Carbon\Carbon::parse($resultado['fec_laboratorio'])->format('d/m/Y') }}">
                                                <i class="fas fa-flask mr-1"></i> Solicitado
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
        <div class="d-none" id="list-view-lab">
            @foreach($laboratoriosUnicos as $laboratorio)
                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ $laboratorio }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($resultadosLaboratorios->where('laboratorio', $laboratorio) as $resultado)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <span class="font-weight-medium text-primary">
                                                    <i class="fas fa-calendar-alt mr-2"></i>
                                                    Fecha Lab: {{ \Carbon\Carbon::parse($resultado['fec_laboratorio'])->format('d/m/Y') }}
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
                                                    {{ $resultado['resultado'] }}
                                                </span>
                                            @else
                                                <span class="badge badge-info">
                                                    <i class="fas fa-flask mr-1"></i> Solicitado
                                                </span>
                                            @endif
                                        </div>
                                        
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
<div class="modal fade" id="modalAgregarResultadosLab" tabindex="-1" role="dialog" aria-labelledby="modalAgregarResultadosLabLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAgregarResultadosLabLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Agregar Resultados de Laboratorios
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="formLaboratorios" action="{{ route('paciente.resultados.laboratorio.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_cita_lab">Seleccionar Fecha de Cita:</label>
                                <select class="form-control" id="fecha_cita_lab" name="fecha_cita" required>
                                    <option value="">-- Seleccione una fecha --</option>
                                    
                                    @php
                                        // Obtener solo fechas de citas que tienen estudios SIN resultados
                                        $citasConLaboratoriosPendientes = $citasResultado->filter(function($cita) use ($laboratorios) {
                                            $laboratoriosCita = $laboratorios->where('cod_cita', $cita->cod_secuencia);
                                            // Verificar si hay laboratorios sin resultado en esta cita
                                            return $laboratoriosCita->count() > 0 && $laboratoriosCita->every(function($lab) {
                                                return empty($lab->resultado);
                                            });
                                        });
                                    @endphp
                                    @foreach($citasConLaboratoriosPendientes as $cita)
                                        <option value="{{ $cita->fecha }}">
                                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} 
                                            ({{ $laboratorios->where('cod_cita', $cita->cod_secuencia)->count() }} labs pendientes)
                                        </option>
                                    @endforeach
                                    
                                    @if($citasConLaboratoriosPendientes->isEmpty())
                                        <option value="" disabled>No hay fechas con laboratorios pendientes</option>
                                    @endif
                                </select>
                                <small class="form-text text-muted">
                                    Solo se muestran fechas con laboratorios pendientes de resultado
                                </small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fec_laboratorio">Fecha del Laboratorio:</label>
                                <input type="date" class="form-control" id="fec_laboratorio" name="fec_laboratorio" required>
                                <small class="form-text text-muted">Fecha en que se realizó el laboratorio</small>
                            </div>
                        </div>
                    </div>
                    
                    <div id="laboratorios-container" class="mt-4" style="display: none;">
                        <h6 class="mb-3">Resultados de Laboratorios:</h6>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i> 
                            Ingrese el resultado para cada laboratorio
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50%">Laboratorio</th>
                                        <th width="50%">Resultado</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-laboratorios">
                                    <!-- Los laboratorios se cargarán aquí dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarLaboratorios">
                        <i class="fas fa-save mr-2"></i> Guardar Laboratorios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal para editar resultados por fecha -->
<div class="modal fade" id="modalEditarResultadosFecha" tabindex="-1" role="dialog" aria-labelledby="modalEditarResultadosFechaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title" id="modalEditarResultadosFechaLabel">
                    <i class="fas fa-edit mr-2"></i>Editar Resultados - Fecha: <span id="fechaSeleccionada"></span>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="formEditarLaboratorios" method="POST" enctype="multipart/form-data">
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
                                        id="documento_general"
                                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                    <label class="custom-file-label" for="documento_general" id="documento_general_label">
                                        Seleccionar archivo...
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    Este documento se aplicará a todos los laboratorios de esta fecha.
                                </small>
                                <div id="documento_actual_container" class="mt-2" style="display: none;">
                                    <div class="alert alert-info">
                                        <i class="fas fa-paperclip mr-2"></i>
                                        <strong>Documento actual:</strong> 
                                        <a href="#" id="documento_actual_link" target="_blank" class="ml-2">
                                            <i class="fas fa-eye"></i> Ver documento
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Laboratorios de la fecha -->
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        Modifique los resultados de los laboratorios para esta fecha.
                    </div>
                    
                    <div id="laboratorios-edicion-container">
                        <!-- Los laboratorios se cargarán aquí dinámicamente -->
                        <div class="text-center p-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="sr-only">Cargando...</span>
                            </div>
                            <p class="mt-2">Cargando laboratorios...</p>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-warning" id="btnActualizarLaboratorios">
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

    // ===== FUNCIONALIDAD PARA CAMBIAR VISTA =====
    const toggleViewLabBtn = document.getElementById('toggle-view-lab');
    if (toggleViewLabBtn) {
        const tableViewLab = document.getElementById('table-view-lab');
        const listViewLab = document.getElementById('list-view-lab');
        
        toggleViewLabBtn.addEventListener('click', function() {
            const isTableViewVisible = !tableViewLab.classList.contains('d-none');
            
            if (isTableViewVisible) {
                tableViewLab.classList.add('d-none');
                listViewLab.classList.remove('d-none');
                toggleViewLabBtn.innerHTML = '<i class="fas fa-table mr-1"></i> Vista Tabla';
            } else {
                tableViewLab.classList.remove('d-none');
                listViewLab.classList.add('d-none');
                toggleViewLabBtn.innerHTML = '<i class="fas fa-list mr-1"></i> Vista Lista';
            }
        });
    }

    // ===== FUNCIONALIDAD PARA AGREGAR RESULTADOS =====
    const btnAbrirModalLab = document.getElementById('btnAbrirModalResultadosLab');
    if (btnAbrirModalLab) {
        btnAbrirModalLab.addEventListener('click', function() {
            $('#modalAgregarResultadosLab').modal('show');
        });
    }

    // Variables para el modal de agregar
    const fechaCitaSelectLab = document.getElementById('fecha_cita_lab');
    const fechaLaboratorioInput = document.getElementById('fec_laboratorio');
    const laboratoriosContainer = document.getElementById('laboratorios-container');
    const listaLaboratorios = document.getElementById('lista-laboratorios');
    const btnGuardarLaboratorios = document.getElementById('btnGuardarLaboratorios');

    // Función para cargar laboratorios en modal de agregar
    function cargarLaboratorios() {
        const fechaCita = fechaCitaSelectLab.value;
        const fechaLab = fechaLaboratorioInput.value;
        
        if (fechaCita && fechaLab) {
            listaLaboratorios.innerHTML = `
                <tr>
                    <td colspan="2" class="text-center">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        Cargando laboratorios...
                    </td>
                </tr>
            `;
            laboratoriosContainer.style.display = 'block';
            
            fetch(`/pacientes/{{ $paciente->codigo }}/laboratorios-por-fecha?fecha=${fechaCita}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.laboratorios.length > 0) {
                        listaLaboratorios.innerHTML = '';
                        
                        data.laboratorios.forEach(laboratorio => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>
                                    ${laboratorio.laboratorio}
                                    <input type="hidden" name="laboratorios[${laboratorio.cod_secuencia}][laboratorio]" value="${laboratorio.laboratorio}">
                                    <input type="hidden" name="laboratorios[${laboratorio.cod_secuencia}][cod_cita]" value="${laboratorio.cod_cita}">
                                </td>
                                <td>
                                    <input type="text" 
                                        class="form-control form-control-sm resultado-lab-input" 
                                        name="laboratorios[${laboratorio.cod_secuencia}][resultado_lab]" 
                                        value="${laboratorio.resultado || ''}"
                                        placeholder="Ingrese resultado"
                                        maxlength="200">
                                </td>
                            `;
                            listaLaboratorios.appendChild(row);
                        });
                        
                        if (btnGuardarLaboratorios) {
                            btnGuardarLaboratorios.disabled = false;
                        }
                        
                    } else {
                        listaLaboratorios.innerHTML = `
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No hay laboratorios pendientes para esta fecha.
                                </td>
                            </tr>
                        `;
                        if (btnGuardarLaboratorios) {
                            btnGuardarLaboratorios.disabled = true;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    listaLaboratorios.innerHTML = `
                        <tr>
                            <td colspan="2" class="text-center text-danger">
                                Error al cargar los laboratorios.
                            </td>
                        </tr>
                    `;
                    if (btnGuardarLaboratorios) {
                        btnGuardarLaboratorios.disabled = true;
                    }
                });
        } else {
            laboratoriosContainer.style.display = 'none';
            if (btnGuardarLaboratorios) {
                btnGuardarLaboratorios.disabled = true;
            }
        }
    }

    if (fechaCitaSelectLab) {
        fechaCitaSelectLab.addEventListener('change', cargarLaboratorios);
    }

    if (fechaLaboratorioInput) {
        fechaLaboratorioInput.addEventListener('change', cargarLaboratorios);
    }
    // Envío del formulario de agregar laboratorios (NUEVO)
    $('#formLaboratorios').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardarLaboratorios');
        const fechaCita = $('#fecha_cita_lab').val();
        const fechaLab = $('#fec_laboratorio').val();

        // Validar que haya al menos un resultado ingresado
        let hayResultados = false;
        $('.resultado-lab-input').each(function() {
            if ($(this).val().trim() !== '') {
                hayResultados = true;
            }
        });

        if (!hayResultados) {
            Swal.fire({
                icon: 'warning',
                title: 'Sin resultados',
                text: 'Debe ingresar al menos un resultado para guardar',
                confirmButtonText: 'Entendido'
            });
            return;
        }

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
                        .html('<i class="fas fa-save mr-2"></i> Guardar Laboratorios');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Resultados de laboratorios guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Cerrar modal
                $('#modalAgregarResultadosLab').modal('hide');
                
                // Recargar la página después de un tiempo
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                        .html('<i class="fas fa-save mr-2"></i> Guardar Laboratorios');
                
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
   // ===== FUNCIONALIDAD PARA EDITAR POR FECHA =====
    $('.btn-editar-fecha').click(function() {
        const fecha = $(this).data('fecha');
        $('#fechaSeleccionada').text(fecha);
        
        // Formatear fecha para mostrar (opcional)
        const fechaFormateada = fecha.split('-').reverse().join('/');
        $('#fechaSeleccionada').text(fechaFormateada);
        
        // Configurar la URL del formulario
        const form = $('#formEditarLaboratorios');
        form.attr('action', `/pacientes/{{ $paciente->codigo }}/laboratorios/fecha/${fecha}`);
        
        // Resetear el campo de documento
        $('#documento_general').val('');
        $('#documento_general_label').text('Seleccionar archivo...');
        $('#documento_actual_container').hide();
        
        // Mostrar modal con loading
        $('#modalEditarResultadosFecha').modal('show');
        
        // Cargar laboratorios de esa fecha
        $.ajax({
            url: `/pacientes/{{ $paciente->codigo }}/laboratorios/fecha/${fecha}`,
            type: 'GET',
            // En la parte de edición, cuando carga los laboratorios:
success: function(response) {
    if (response.success) {
        let html = '';
        let laboratoriosCount = 0;
        
        // response.citas es un array de citas (puede haber múltiples en la misma fecha)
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
            
            // Laboratorios de esta cita
            cita.laboratorios.forEach(lab => {
                laboratoriosCount++;
                html += `
                    <div class="card mb-3 border" data-cod-cita="${cita.cod_cita}">
                        <div class="card-header bg-light">
                            <strong>${lab.laboratorio}</strong>
                            <input type="hidden" name="laboratorios[${lab.cod_secuencia}][cod_secuencia]" value="${lab.cod_secuencia}">
                            <input type="hidden" name="laboratorios[${lab.cod_secuencia}][cod_cita]" value="${lab.cod_cita}">
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Resultado:</label>
                                        <input type="text" 
                                            class="form-control resultado-input" 
                                            name="laboratorios[${lab.cod_secuencia}][resultado]" 
                                            value="${lab.resultado || ''}"
                                            placeholder="Ingrese resultado"
                                            data-cod-secuencia="${lab.cod_secuencia}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            // Separador entre citas
            if (index < response.citas.length - 1) {
                html += '<hr class="my-4 border-primary">';
            }
        });
        
        $('#laboratorios-edicion-container').html(html);
        
        // Log para verificar que se cargaron correctamente
        console.log('Laboratorios cargados:', laboratoriosCount);
        
        // Inicializar custom file input para el documento general
        $('#documento_general').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $('#documento_general_label').text(fileName);
        });
        
    } else {
        $('#laboratorios-edicion-container').html(`
            <div class="alert alert-warning">
                No se encontraron laboratorios para esta fecha.
            </div>
        `);
    }
},
            error: function() {
                $('#laboratorios-edicion-container').html(`
                    <div class="alert alert-danger">
                        Error al cargar los laboratorios.
                    </div>
                `);
            }
        });
    });

    // Envío del formulario de edición (actualizado)
// Envío del formulario de edición (CORREGIDO)
$('#formEditarLaboratorios').submit(function(e) {
    e.preventDefault();
    
    const form = $(this);
    const formData = new FormData(this);
    const btnActualizar = $('#btnActualizarLaboratorios');
    
    // Verificar qué datos se están enviando
    console.log('=== DATOS A ENVIAR ===');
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
    const tieneArchivo = $('#documento_general').get(0).files.length > 0;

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
            
            $('#modalEditarResultadosFecha').modal('hide');
            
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

    // Limpiar modales al cerrarse
    $('#modalAgregarResultadosLab').on('hidden.bs.modal', function () {
        if (fechaCitaSelectLab) fechaCitaSelectLab.value = '';
        if (fechaLaboratorioInput) fechaLaboratorioInput.value = '';
        if (laboratoriosContainer) laboratoriosContainer.style.display = 'none';
        if (listaLaboratorios) listaLaboratorios.innerHTML = '';
        if (btnGuardarLaboratorios) btnGuardarLaboratorios.disabled = true;
    });

    $('#modalEditarResultadosFecha').on('hidden.bs.modal', function () {
        $('#laboratorios-edicion-container').html(`
            <div class="text-center p-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Cargando...</span>
                </div>
                <p class="mt-2">Cargando laboratorios...</p>
            </div>
        `);
    });
});
</script>
@endsection