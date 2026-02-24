@extends('pacientes.resultados.index')

@section('resultados_title', 'Resultados de No Farmacológicos')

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

        .nofarmacologico-name {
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
        <h5 class="mb-0">Historial de No Farmacológicos por Fecha de Resultado</h5>
        <div>
            <button class="btn btn-sm btn-outline-secondary mr-2" id="toggle-view-nof">
                <i class="fas fa-exchange-alt mr-1"></i> Cambiar Vista
            </button>
            <button class="btn btn-sm btn-primary" id="btnAbrirModalResultadosNof">
                <i class="fas fa-plus-circle mr-1"></i> Agregar Resultados
            </button>
        </div>
    </div>
    
    @if($fechasNoFarmacologicos->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i> No hay tratamientos no farmacológicos registrados con fecha para este paciente.
        </div>
    @elseif($nofarmacologicosUnicos->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i> No se han registrado tratamientos no farmacológicos para este paciente.
        </div>
    @else
        <!-- Preparar datos para la tabla -->
        @php
            $resultadosNoFarmacologicos = $nofarmacologicos->map(function($item) {
                return [
                    'laboratorio' => $item->laboratorio,
                    'fecha_cita' => $item->cita->fecha ?? null,
                    'fec_laboratorio' => $item->fec_laboratorio,
                    'resultado' => $item->resultado,
                    'fec_registro' => $item->fec_registro,
                    'cod_cita' => $item->cod_cita,
                    'cod_secuencia' => $item->cod_secuencia
                ];
            })->filter(function($item) {
                return !is_null($item['fec_laboratorio']);
            });
        @endphp

        <!-- Vista de tabla con scroll horizontal -->
        <div class="table-responsive horizontal-scroll" id="table-view-nof">
            <table class="table table-bordered table-hover table-sm" style="min-width: {{ count($fechasNoFarmacologicos) * 120 + 250 }}px;">
                <thead class="thead-light sticky-header">
                    <tr>
                        <th class="sticky-column">Tratamiento No Farmacológico</th>
                        @foreach($fechasNoFarmacologicos as $fechaNof)
                            <th class="text-center sticky-date-header" style="min-width: 120px;">
                                {{ \Carbon\Carbon::parse($fechaNof)->format('d/m/Y') }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($nofarmacologicosUnicos as $nofarmacologico)
                        <tr>
                            <td class="font-weight-bold sticky-column" style="max-width: 250px; background-color: #f8f9fa;">
                                <span class="nofarmacologico-name" data-toggle="tooltip" title="{{ $nofarmacologico }}">
                                    {{ Str::limit($nofarmacologico, 35) }}
                                </span>
                            </td>
                            @foreach($fechasNoFarmacologicos as $fechaNof)
                                @php
                                    $resultado = $resultadosNoFarmacologicos
                                        ->where('laboratorio', $nofarmacologico)
                                        ->where('fec_laboratorio', $fechaNof)
                                        ->first();
                                @endphp
                                <td class="text-center">
                                    @if($resultado)
                                        @if($resultado['resultado'])
                                            <span class="badge badge-success resultado-badge" data-toggle="tooltip"
                                                title="
                                                    &#10;Resultado: {{ $resultado['resultado'] }}
                                                    &#10; - Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}">
                                                <i class="fas fa-check-circle mr-1"></i> 
                                                {{ Str::limit($resultado['resultado'], 15) }}
                                            </span>
                                        @else
                                            <span class="badge badge-info resultado-badge" data-toggle="tooltip"
                                                title="Tratamiento indicado - Pendiente de resultado
                                                    &#10;Fecha cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                                    &#10;Fecha resultado: {{ \Carbon\Carbon::parse($resultado['fec_laboratorio'])->format('d/m/Y') }}">
                                                <i class="fas fa-spa mr-1"></i> Indicado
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
        <div class="d-none" id="list-view-nof">
            @foreach($nofarmacologicosUnicos as $nofarmacologico)
                <div class="card mb-3">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">{{ $nofarmacologico }}</h6>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($resultadosNoFarmacologicos->where('laboratorio', $nofarmacologico) as $resultado)
                                <div class="col-md-6 mb-3">
                                    <div class="border rounded p-3">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="font-weight-medium text-primary">
                                                <i class="fas fa-calendar-alt mr-2"></i>
                                                Fecha Resultado: {{ \Carbon\Carbon::parse($resultado['fec_laboratorio'])->format('d/m/Y') }}
                                            </span>
                                            @if($resultado['resultado'])
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle mr-1"></i> 
                                                    Completado
                                                </span>
                                            @else
                                                <span class="badge badge-info">
                                                    <i class="fas fa-spa mr-1"></i> Indicado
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
                                            <i class="fas fa-calendar-check mr-1"></i>
                                            Fecha Cita: {{ \Carbon\Carbon::parse($resultado['fecha_cita'])->format('d/m/Y') }}
                                        </div>
                                        <div class="small text-muted">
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

<!-- Modal para agregar resultados de no farmacológicos -->
<div class="modal fade" id="modalAgregarResultadosNof" tabindex="-1" role="dialog" aria-labelledby="modalAgregarResultadosNofLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalAgregarResultadosNofLabel">
                    <i class="fas fa-plus-circle mr-2"></i>Agregar Resultados de No Farmacológicos
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <form id="formNoFarmacologicos" action="{{ route('paciente.resultados.nofarmacologicos.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_cita_nof">Seleccionar Fecha de Cita:</label>
                                <select class="form-control" id="fecha_cita_nof" name="fecha_cita" required>
                                    <option value="">-- Seleccione una fecha --</option>
                                   @php
                                        // Obtener solo fechas de citas que tienen nofarmacologicos
                                        $citasConNoFarma = $citasResultado->filter(function($cita) use ($nofarmacologicos) {
                                            return $nofarmacologicos->where('cod_cita', $cita->cod_secuencia)->count() > 0;
                                        });
                                    @endphp
                                    @foreach($citasConNoFarma as $cita)
                                        <option value="{{ $cita->fecha }}">{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fecha_laboratorio_nof">Fecha del Resultado:</label>
                                <input type="date" class="form-control" id="fecha_laboratorio_nof" name="fecha_laboratorio" required>
                                <small class="form-text text-muted">Fecha en que se realizó/recibió el resultado</small>
                            </div>
                        </div>
                    </div>
                    
                    <div id="nofarmacologicos-container" class="mt-4" style="display: none;">
                        <h6 class="mb-3">Resultados de No Farmacológicos:</h6>
                        
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i> 
                            Ingrese el resultado para cada tratamiento no farmacológico
                        </div>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="50%">Tratamiento</th>
                                        <th width="50%">Resultado</th>
                                    </tr>
                                </thead>
                                <tbody id="lista-nofarmacologicos">
                                    <!-- Los no farmacológicos se cargarán aquí dinámicamente -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnGuardarNoFarmacologicos">
                        <i class="fas fa-save mr-2"></i> Guardar No Farmacológicos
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

    // ===== FUNCIONALIDAD PARA NO FARMACOLÓGICOS =====
    // Toggle entre vistas para no farmacológicos
    const toggleViewNofBtn = document.getElementById('toggle-view-nof');
    if (toggleViewNofBtn) {
        const tableViewNof = document.getElementById('table-view-nof');
        const listViewNof = document.getElementById('list-view-nof');
        
        toggleViewNofBtn.addEventListener('click', function() {
            const isTableViewVisible = !tableViewNof.classList.contains('d-none');
            
            if (isTableViewVisible) {
                tableViewNof.classList.add('d-none');
                listViewNof.classList.remove('d-none');
                toggleViewNofBtn.innerHTML = '<i class="fas fa-table mr-1"></i> Vista Tabla';
            } else {
                tableViewNof.classList.remove('d-none');
                listViewNof.classList.add('d-none');
                toggleViewNofBtn.innerHTML = '<i class="fas fa-list mr-1"></i> Vista Lista';
            }
        });
    }

    // Abrir modal de resultados para no farmacológicos
    const btnAbrirModalNof = document.getElementById('btnAbrirModalResultadosNof');
    if (btnAbrirModalNof) {
        btnAbrirModalNof.addEventListener('click', function() {
            $('#modalAgregarResultadosNof').modal('show');
        });
    }

    // Variables para el modal
    const fechaCitaSelectNof = document.getElementById('fecha_cita_nof');
    const fechaLaboratorioInputNof = document.getElementById('fecha_laboratorio_nof');
    const nofarmacologicosContainer = document.getElementById('nofarmacologicos-container');
    const listaNofarmacologicos = document.getElementById('lista-nofarmacologicos');
    const btnGuardarNoFarmacologicos = document.getElementById('btnGuardarNoFarmacologicos');

    // Función para cargar no farmacológicos
    function cargarNoFarmacologicos() {
        const fechaCita = fechaCitaSelectNof.value;
        const fechaLaboratorio = fechaLaboratorioInputNof.value;
        
        if (fechaCita && fechaLaboratorio) {
            // Mostrar loading
            listaNofarmacologicos.innerHTML = `
                <tr>
                    <td colspan="2" class="text-center">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="sr-only">Cargando...</span>
                        </div>
                        Cargando tratamientos no farmacológicos...
                    </td>
                </tr>
            `;
            nofarmacologicosContainer.style.display = 'block';
            
            // Hacer petición AJAX para obtener no farmacológicos de la fecha seleccionada
            fetch(`/pacientes/{{ $paciente->codigo }}/nofarmacologicos-por-fecha?fecha=${fechaCita}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.nofarmacologicos.length > 0) {
                        listaNofarmacologicos.innerHTML = '';
                        
                        data.nofarmacologicos.forEach(nofarmaco => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>
                                    ${nofarmaco.laboratorio}
                                    <input type="hidden" name="nofarmacologicos[${nofarmaco.cod_secuencia}][laboratorio]" value="${nofarmaco.laboratorio}">
                                    <input type="hidden" name="nofarmacologicos[${nofarmaco.cod_secuencia}][cod_cita]" value="${nofarmaco.cod_cita}">
                                </td>
                                <td>
                                    <input type="text" 
                                        class="form-control form-control-sm resultado-nof-input" 
                                        name="nofarmacologicos[${nofarmaco.cod_secuencia}][resultado]" 
                                        value="${nofarmaco.resultado || ''}"
                                        placeholder="Ingrese resultado"
                                        maxlength="25">
                                </td>
                            `;
                            listaNofarmacologicos.appendChild(row);
                        });
                        
                        // Habilitar botón de guardar
                        if (btnGuardarNoFarmacologicos) {
                            btnGuardarNoFarmacologicos.disabled = false;
                        }
                        
                    } else {
                        listaNofarmacologicos.innerHTML = `
                            <tr>
                                <td colspan="2" class="text-center text-muted">
                                    No hay tratamientos no farmacológicos registrados para esta fecha.
                                </td>
                            </tr>
                        `;
                        if (btnGuardarNoFarmacologicos) {
                            btnGuardarNoFarmacologicos.disabled = true;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    listaNofarmacologicos.innerHTML = `
                        <tr>
                            <td colspan="2" class="text-center text-danger">
                                Error al cargar los tratamientos no farmacológicos.
                            </td>
                        </tr>
                    `;
                    if (btnGuardarNoFarmacologicos) {
                        btnGuardarNoFarmacologicos.disabled = true;
                    }
                });
        } else {
            nofarmacologicosContainer.style.display = 'none';
            if (btnGuardarNoFarmacologicos) {
                btnGuardarNoFarmacologicos.disabled = true;
            }
        }
    }

    // Event listeners para cargar no farmacológicos
    if (fechaCitaSelectNof) {
        fechaCitaSelectNof.addEventListener('change', cargarNoFarmacologicos);
    }

    if (fechaLaboratorioInputNof) {
        fechaLaboratorioInputNof.addEventListener('change', cargarNoFarmacologicos);
    }

    // Envío del formulario de no farmacológicos
    $('#formNoFarmacologicos').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardarNoFarmacologicos');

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
                         .html('<i class="fas fa-save mr-2"></i> Guardar No Farmacológicos');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Resultados de no farmacológicos guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                // Cerrar modal
                $('#modalAgregarResultadosNof').modal('hide');
                
                // Recargar la página después de un tiempo
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar No Farmacológicos');
                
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

    // Limpiar modal al cerrarse (no farmacológicos)
    $('#modalAgregarResultadosNof').on('hidden.bs.modal', function () {
        if (fechaCitaSelectNof) fechaCitaSelectNof.value = '';
        if (fechaLaboratorioInputNof) fechaLaboratorioInputNof.value = '';
        if (nofarmacologicosContainer) nofarmacologicosContainer.style.display = 'none';
        if (listaNofarmacologicos) listaNofarmacologicos.innerHTML = '';
        if (btnGuardarNoFarmacologicos) btnGuardarNoFarmacologicos.disabled = true;
    });
});
</script>
@endsection