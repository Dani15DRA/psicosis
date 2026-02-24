@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Medicamentos')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de medicamentos */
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
        #formMedicamentos .form-group label.col-form-label {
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
        
        /* Tabla de medicamentos */
        .tabla-medicamentos {
            margin-bottom: 1.5rem;
        }
        
        .tabla-medicamentos thead th {
            background-color: rgba(31, 49, 86, 0.05);
            border-bottom: 2px solid rgba(31, 49, 86, 0.1);
        }
        
        .tabla-medicamentos tbody tr:hover {
            background-color: rgba(31, 49, 86, 0.02);
        }
        
        .medicamento-input {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            #formMedicamentos .form-group label.col-form-label {
                padding-top: 0;
                margin-bottom: 0.75rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            .btn-arrastrar-info {
                font-size: 0.8rem;
                padding: 0.25rem 0.5rem;
            }
            
            .tabla-medicamentos {
                font-size: 0.9rem;
            }
            
            .tabla-medicamentos th,
            .tabla-medicamentos td {
                padding: 0.5rem;
            }
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-pills mr-2"></i>Medicamentos
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $citasSeguimiento->count() }} seguimiento(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        @if($citasSeguimiento->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-clipboard-list"></i>
                <h5 class="mt-3">No hay seguimientos registrados</h5>
                <p class="text-muted">No se encontraron registros de seguimiento para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            <!-- UN SOLO FORMULARIO con input único para cod_cita -->
            <form id="formMedicamentos" action="{{ route('paciente.seguimiento.medicamentos.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <!-- Input único para cod_cita que se actualizará dinámicamente -->
                <input type="hidden" name="cod_cita" id="inputCodCita" value="{{ $citaSeleccionada ?: $ultimaSecuencia }}">
                
                @foreach($citasSeguimiento as $index => $cita)
                    @php
                        $esUltima = ($cita->cod_secuencia == $ultimaSecuencia);
                        $medicamentosCita = $pacienteMedicamentos->where('cod_cita', $cita->cod_secuencia);
                        $fechaFormateada = \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y');
                        
                        // Determinar la cita anterior (la que está en el índice + 1 porque están ordenadas descendente)
                        $citaAnterior = null;
                        if ($index < count($citasSeguimiento) - 1) {
                            $citaAnterior = $citasSeguimiento[$index + 1];
                        }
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
                                    Medicamentos - Cita #{{ $cita->cod_secuencia }}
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
                                    <button type="button" class="btn btn-arrastrar-info btn-sm mr-2 arrastrar-info-medicamentos" 
                                            data-cita-actual="{{ $cita->cod_secuencia }}"
                                            data-cita-anterior="{{ $citaAnterior->cod_secuencia }}"
                                            data-fecha-anterior="{{ $fechaAnteriorFormateada }}"
                                            data-tooltip="Copiar medicamentos de la cita anterior ({{ $fechaAnteriorFormateada }})"
                                            title="Copiar medicamentos de la cita anterior">
                                        <i class="fas fa-copy mr-1"></i> Copiar medicamentos
                                    </button>
                                @endif
                                
                                <span class="badge cita-badge {{ $esUltima ? 'badge-actual' : 'badge-anterior' }}">
                                    <i class="fas {{ $esUltima ? 'fa-star' : 'fa-history' }} mr-1"></i>
                                    {{ $esUltima ? 'Cita Actual' : 'Cita Anterior' }}
                                </span>
                                
                                <!-- Botón de imprimir -->
                                <a href="{{ route('paciente.imprimirMedicamentos', ['id' => $paciente->codigo, 'cita' => $cita->cod_secuencia]) }}" 
                                   class="btn btn-primary btn-sm ml-2" 
                                   target="_blank"
                                   title="Imprimir medicamentos de esta cita">
                                    <i class="fas fa-print mr-1"></i> Imprimir
                                </a>
                            </div>
                        </div>
                        
                        <!-- Datalist de medicamentos disponibles (para sugerencias) -->
                        <datalist id="medicamentos-lista-{{ $cita->cod_secuencia }}">
                            @foreach($medicamentosDisponibles as $med)
                                <option value="{{ $med->medicamento }}">
                            @endforeach
                        </datalist>
                        
                        <!-- Tabla de medicamentos -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered tabla-medicamentos" id="tablaMedicamentos-{{ $cita->cod_secuencia }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="45%">Medicamento</th>
                                        <th width="25%">Cantidad</th>
                                        <th width="20%">Observaciones</th>
                                        <th width="10%" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($medicamentosCita->count() > 0)
                                        @foreach($medicamentosCita as $medIndex => $med)
                                            <tr class="medicamento-row">
                                                <td>
                                                    <div class="input-group">
                                                        <input type="text" 
                                                               name="medicamentosSeg[{{ $cita->cod_secuencia }}][{{ $medIndex }}][medicamento]" 
                                                               class="form-control medicamento-input" 
                                                               value="{{ $med->medicamento }}"
                                                               list="medicamentos-lista-{{ $cita->cod_secuencia }}"
                                                               placeholder="Escriba o seleccione un medicamento"
                                                               autocomplete="off"
                                                               data-lista="medicamentos-lista-{{ $cita->cod_secuencia }}">
                                                        <div class="input-group-append">
                                                            <button type="button" 
                                                                    class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                                    title="Ver sugerencias de medicamentos"
                                                                    data-target="medicamentos-lista-{{ $cita->cod_secuencia }}">
                                                                <i class="fas fa-list"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text" 
                                                           name="medicamentosSeg[{{ $cita->cod_secuencia }}][{{ $medIndex }}][cantidad]" 
                                                           class="form-control"
                                                           value="{{ $med->cantidad }}"
                                                           placeholder="Cantidad">
                                                </td>
                                                <td>
                                                    <input type="text" 
                                                           name="medicamentosSeg[{{ $cita->cod_secuencia }}][{{ $medIndex }}][observaciones]" 
                                                           class="form-control"
                                                           value="{{ $med->observaciones }}"
                                                           placeholder="Dosis, frecuencia, duración...">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm eliminarFila"
                                                            title="Eliminar medicamento">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <!-- Fila inicial vacía si no hay medicamentos -->
                                        <tr class="medicamento-row">
                                            <td>
                                                <div class="input-group">
                                                    <input type="text" 
                                                           name="medicamentosSeg[{{ $cita->cod_secuencia }}][0][medicamento]" 
                                                           class="form-control medicamento-input"
                                                           list="medicamentos-lista-{{ $cita->cod_secuencia }}"
                                                           placeholder="Escriba o seleccione un medicamento"
                                                           autocomplete="off"
                                                           data-lista="medicamentos-lista-{{ $cita->cod_secuencia }}">
                                                    <div class="input-group-append">
                                                        <button type="button" 
                                                                class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                                title="Ver sugerencias de medicamentos"
                                                                data-target="medicamentos-lista-{{ $cita->cod_secuencia }}">
                                                            <i class="fas fa-list"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="text" 
                                                       name="medicamentosSeg[{{ $cita->cod_secuencia }}][0][cantidad]" 
                                                       class="form-control"
                                                       placeholder="Cantidad">
                                            </td>
                                            <td>
                                                <input type="text" 
                                                       name="medicamentosSeg[{{ $cita->cod_secuencia }}][0][observaciones]" 
                                                       class="form-control"
                                                       placeholder="Dosis, frecuencia, duración...">
                                            </td>
                                            <td class="text-center">
                                                <button type="button" 
                                                        class="btn btn-outline-danger btn-sm eliminarFila"
                                                        title="Eliminar medicamento"
                                                        disabled>
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        <!-- Botón Añadir Medicamento - AHORA VISIBLE EN TODAS LAS CITAS -->
                        <div class="form-group text-center mb-4">
                            <button type="button" class="btn btn-outline-primary agregar-medicamento" data-cita="{{ $cita->cod_secuencia }}">
                                <i class="fas fa-plus-circle mr-2"></i> Añadir Medicamento
                            </button>
                            <small class="form-text text-muted d-block mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Escriba libremente o seleccione de las sugerencias. Los medicamentos se guardarán para esta cita.
                            </small>
                        </div>
                        
                        <!-- Plantilla para nuevas filas -->
                        <template id="medicamento-template-{{ $cita->cod_secuencia }}">
                            <tr class="medicamento-row">
                                <td>
                                    <div class="input-group">
                                        <input type="text" 
                                               name="medicamentosSeg[{{ $cita->cod_secuencia }}][X][medicamento]" 
                                               class="form-control medicamento-input"
                                               list="medicamentos-lista-{{ $cita->cod_secuencia }}"
                                               placeholder="Escriba o seleccione un medicamento"
                                               autocomplete="off"
                                               data-lista="medicamentos-lista-{{ $cita->cod_secuencia }}">
                                        <div class="input-group-append">
                                            <button type="button" 
                                                    class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                    title="Ver sugerencias de medicamentos"
                                                    data-target="medicamentos-lista-{{ $cita->cod_secuencia }}">
                                                <i class="fas fa-list"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="medicamentosSeg[{{ $cita->cod_secuencia }}][X][cantidad]" 
                                           class="form-control"
                                           placeholder="Cantidad">
                                </td>
                                <td>
                                    <input type="text" 
                                           name="medicamentosSeg[{{ $cita->cod_secuencia }}][X][observaciones]" 
                                           class="form-control"
                                           placeholder="Dosis, frecuencia, duración...">
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFila"
                                            title="Eliminar medicamento">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        
                        <small class="form-text text-muted mt-2 d-block mb-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            Última modificación: {{ $medicamentosCita->isNotEmpty() && $medicamentosCita->first()->fec_modifica ? \Carbon\Carbon::parse($medicamentosCita->first()->fec_modifica)->format('d/m/Y H:i') : 'No registrada' }}
                        </small>
                    </div>
                @endforeach

                @if($citasSeguimiento->isNotEmpty())
                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                                <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="fas fa-save mr-2"></i> Guardar Medicamentos
                            </button>
                        </div>
                    </div>
                @endif
            </form>
        @endif
    </div>
</div>

<!-- Modal para mostrar sugerencias -->
<div class="modal fade" id="modalSugerencias" tabindex="-1" role="dialog" aria-labelledby="modalSugerenciasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSugerenciasLabel">
                    <i class="fas fa-pills mr-2"></i>Medicamentos Disponibles
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <input type="text" id="buscarMedicamentoModal" class="form-control" placeholder="Buscar medicamento...">
                </div>
                <div class="list-group" id="lista-sugerencias" style="max-height: 400px; overflow-y: auto;">
                    @foreach($medicamentosDisponibles as $med)
                        <a href="javascript:void(0)" 
                           class="list-group-item list-group-item-action sugerencia-item"
                           data-valor="{{ $med->medicamento }}">
                            {{ $med->medicamento }}
                        </a>
                    @endforeach
                </div>
                @if($medicamentosDisponibles->isEmpty())
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        No hay medicamentos registrados en el sistema. Puede escribir libremente los medicamentos.
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ultimaSecuencia = "{{ $ultimaSecuencia }}";
    const inputCodCita = document.getElementById('inputCodCita');
    
    // Función para formatear fecha de Y-m-d a d/m/Y
    function formatearFecha(fecha) {
        if (!fecha || fecha === 'undefined') return 'desconocida';
        const partes = fecha.split('-');
        if (partes.length === 3) {
            return `${partes[2]}/${partes[1]}/${partes[0]}`;
        }
        return fecha;
    }
    
    // Función para obtener la información de una cita específica
    function obtenerInfoCita(codCita) {
        const contenedor = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
        if (!contenedor) return null;
        
        return {
            contenedor,
            tablaId: `tablaMedicamentos-${codCita}`,
            templateId: `medicamento-template-${codCita}`
        };
    }
    
    // Función para arrastrar información de medicamentos - CORREGIDA
    function arrastrarInformacionMedicamentos(citaActual, citaAnterior, fechaAnterior) {
        console.log('Copiando medicamentos de cita:', citaAnterior, 'a cita:', citaActual);
        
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
        
        // Obtener todas las filas de medicamentos de la cita anterior
        const tablaAnterior = document.getElementById(infoAnterior.tablaId);
        if (!tablaAnterior) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo encontrar la tabla de medicamentos anterior.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        const filasAnteriores = tablaAnterior.querySelectorAll('tbody tr.medicamento-row');
        
        if (filasAnteriores.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Sin medicamentos anteriores',
                text: 'La cita anterior no tiene medicamentos registrados.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        // Verificar si hay medicamentos con contenido
        let tieneMedicamentos = false;
        filasAnteriores.forEach(fila => {
            const medicamentoInput = fila.querySelector('.medicamento-input');
            if (medicamentoInput && medicamentoInput.value.trim() !== '') {
                tieneMedicamentos = true;
            }
        });
        
        if (!tieneMedicamentos) {
            Swal.fire({
                icon: 'info',
                title: 'Sin medicamentos',
                text: 'La cita anterior no tiene medicamentos registrados.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        // Mostrar confirmación
        Swal.fire({
            title: '¿Copiar medicamentos?',
            html: `
                <div class="text-left">
                    <p class="mb-3">Se copiarán todos los medicamentos de la cita anterior <strong>(${fechaAnterior})</strong>:</p>
                    <ul class="text-left pl-3">
                        <li>${filasAnteriores.length} medicamento(s) encontrado(s)</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1f3156',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, copiar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Limpiar tabla actual
                const tablaActual = document.getElementById(infoActual.tablaId);
                if (tablaActual) {
                    const tbody = tablaActual.querySelector('tbody');
                    tbody.innerHTML = '';
                }
                
                // Copiar cada medicamento
                let filaIndex = 0;
                filasAnteriores.forEach((fila, index) => {
                    const medicamento = fila.querySelector('.medicamento-input')?.value || '';
                    const cantidad = fila.querySelector('input[name*="cantidad"]')?.value || '';
                    const observaciones = fila.querySelector('input[name*="observaciones"]')?.value || '';
                    
                    if (medicamento.trim() !== '') {
                        agregarFilaMedicamento(citaActual, filaIndex, medicamento, cantidad, observaciones);
                        filaIndex++;
                    }
                });
                
                // Si no se copió ningún medicamento, agregar una fila vacía
                if (filaIndex === 0) {
                    agregarFilaMedicamento(citaActual, 0, '', '', '');
                }
                
                // Actualizar botones de eliminar
                actualizarBotonesEliminar(citaActual);
                
                Swal.fire({
                    icon: 'success',
                    title: 'Medicamentos copiados',
                    text: `Se han copiado ${filaIndex} medicamentos de la cita del ${fechaAnterior}.`,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Función para agregar fila de medicamento
    function agregarFilaMedicamento(cita, index, medicamento = '', cantidad = '', observaciones = '') {
        const templateId = `medicamento-template-${cita}`;
        const template = document.getElementById(templateId);
        
        if (!template) {
            console.error(`Template no encontrado: ${templateId}`);
            return;
        }
        
        const tableId = `tablaMedicamentos-${cita}`;
        const table = document.getElementById(tableId);
        
        if (!table) {
            console.error(`Tabla no encontrada: ${tableId}`);
            return;
        }
        
        const tbody = table.querySelector('tbody');
        
        // Clonar el contenido del template
        const newRowContent = template.content.cloneNode(true);
        const newRow = newRowContent.querySelector('tr');
        
        // Actualizar los nombres de los inputs
        newRow.querySelectorAll('input').forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                const newName = name.replace('[X]', `[${index}]`);
                input.setAttribute('name', newName);
            }
            
            // Establecer valores
            if (input.name.includes('[medicamento]')) {
                input.value = medicamento;
            } else if (input.name.includes('[cantidad]')) {
                input.value = cantidad;
            } else if (input.name.includes('[observaciones]')) {
                input.value = observaciones;
            }
        });
        
        tbody.appendChild(newRow);
    }
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminar(cita) {
        const tableId = `tablaMedicamentos-${cita}`;
        const table = document.getElementById(tableId);
        
        if (!table) return;
        
        const rows = table.querySelectorAll('tbody tr.medicamento-row');
        rows.forEach((row, index) => {
            const deleteBtn = row.querySelector('.eliminarFila');
            if (deleteBtn) {
                if (rows.length === 1) {
                    deleteBtn.disabled = true;
                    deleteBtn.classList.add('disabled');
                } else {
                    deleteBtn.disabled = false;
                    deleteBtn.classList.remove('disabled');
                }
            }
        });
    }
    
    // Event listener para el botón de arrastrar información
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-medicamentos');
        if (button) {
            e.preventDefault();
            const citaActual = button.dataset.citaActual;
            const citaAnterior = button.dataset.citaAnterior;
            const fechaAnterior = button.dataset.fechaAnterior;
            
            if (citaActual && citaAnterior) {
                arrastrarInformacionMedicamentos(citaActual, citaAnterior, fechaAnterior);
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
    
    // Event listener para el botón de añadir medicamento
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.agregar-medicamento');
        if (button) {
            e.preventDefault();
            const cita = button.dataset.cita;
            const tableId = `tablaMedicamentos-${cita}`;
            const table = document.getElementById(tableId);
            
            if (table) {
                const tbody = table.querySelector('tbody');
                const rows = tbody.querySelectorAll('tr.medicamento-row');
                const nextIndex = rows.length;
                
                agregarFilaMedicamento(cita, nextIndex, '', '', '');
                actualizarBotonesEliminar(cita);
                
                // Hacer scroll suave a la nueva fila
                const newRow = tbody.querySelector('tr.medicamento-row:last-child');
                if (newRow) {
                    newRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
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
        
        // ACTUALIZAR el input único con la cita seleccionada
        if (inputCodCita) {
            inputCodCita.value = codCita;
            console.log('Input cod_cita actualizado a:', codCita);
        }
        
        // El botón de guardar SIEMPRE debe estar visible para todas las citas
        const btnGuardar = document.getElementById('btnGuardar');
        if (btnGuardar) {
            btnGuardar.style.display = 'inline-block';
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
    
    // Variables para el modal de sugerencias
    let inputActivo = null;
    
    // Mostrar modal con sugerencias
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.mostrar-sugerencias');
        if (button) {
            e.preventDefault();
            const targetList = button.dataset.target;
            inputActivo = button.closest('.input-group').querySelector('.medicamento-input');
            
            // Filtrar y mostrar sugerencias
            filtrarSugerencias('');
            
            // Mostrar modal
            $('#modalSugerencias').modal('show');
            
            // Enfocar el campo de búsqueda
            setTimeout(() => {
                document.getElementById('buscarMedicamentoModal').focus();
            }, 300);
        }
    });
    
    // Filtrar sugerencias en el modal
    const buscarMedicamentoModal = document.getElementById('buscarMedicamentoModal');
    if (buscarMedicamentoModal) {
        buscarMedicamentoModal.addEventListener('input', function() {
            const termino = this.value.toLowerCase();
            filtrarSugerencias(termino);
        });
    }
    
    function filtrarSugerencias(termino) {
        const sugerencias = document.querySelectorAll('.sugerencia-item');
        sugerencias.forEach(function(item) {
            const texto = item.textContent.toLowerCase();
            if (texto.includes(termino)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    // Seleccionar sugerencia del modal
    document.addEventListener('click', function(e) {
        if (e.target.closest('.sugerencia-item')) {
            const valor = e.target.closest('.sugerencia-item').dataset.valor;
            if (inputActivo) {
                inputActivo.value = valor;
                $('#modalSugerencias').modal('hide');
                inputActivo.focus();
                inputActivo = null;
            }
        }
    });
    
    // Eliminar fila de medicamento
    document.addEventListener('click', function(e) {
        if (e.target.closest('.eliminarFila')) {
            e.preventDefault();
            const button = e.target.closest('.eliminarFila');
            if (button.disabled) return;
            
            const row = button.closest('tr.medicamento-row');
            const table = row.closest('table');
            const citaActual = inputCodCita ? inputCodCita.value : ultimaSecuencia;
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr.medicamento-row');
                
                if (rows.length > 1) {
                    Swal.fire({
                        title: '¿Eliminar medicamento?',
                        text: 'Esta acción no se puede deshacer.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Sí, eliminar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            row.style.opacity = '0';
                            setTimeout(() => {
                                row.remove();
                                
                                // Renumerar las filas restantes
                                const remainingRows = table.querySelectorAll('tbody tr.medicamento-row');
                                remainingRows.forEach((remainingRow, index) => {
                                    remainingRow.querySelectorAll('input').forEach(input => {
                                        const name = input.getAttribute('name');
                                        if (name) {
                                            const newName = name.replace(/medicamentosSeg\[\d+\]\[\d+\]/, `medicamentosSeg[${citaActual}][${index}]`);
                                            input.setAttribute('name', newName);
                                        }
                                    });
                                });
                                
                                actualizarBotonesEliminar(citaActual);
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Eliminado',
                                    text: 'El medicamento ha sido eliminado.',
                                    timer: 1500,
                                    showConfirmButton: false
                                });
                            }, 300);
                        }
                    });
                }
            }
        }
    });
    
    // Envío del formulario - CORREGIDO para permitir guardar todas las citas
    const formMedicamentos = document.getElementById('formMedicamentos');
    if (formMedicamentos) {
        formMedicamentos.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const btnGuardar = document.getElementById('btnGuardar');
            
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
            
            // Asegurar que el cod_cita en el FormData sea el correcto
            formData.set('cod_cita', codCita);
            
            // DEBUG: Mostrar qué se está enviando
            console.log('=== DEBUG ENVÍO FORMULARIO ===');
            console.log('CodCita enviado:', codCita);
            console.log('FormData:', Object.fromEntries(formData));
            
            // Validar que al menos un medicamento tenga nombre
            let hasValidMedicamento = false;
            const medicamentoInputs = contenidoVisible.querySelectorAll('.medicamento-input');
            medicamentoInputs.forEach(input => {
                if (input.value.trim() !== '') {
                    hasValidMedicamento = true;
                }
            });
            
            if (!hasValidMedicamento) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validación',
                    text: 'Debe ingresar al menos un medicamento',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#1f3156'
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
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('Respuesta HTTP:', response.status, response.statusText);
                if (!response.ok) {
                    return response.json().then(err => { 
                        throw new Error(err.error || err.message || 'Error en la respuesta del servidor'); 
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Respuesta del servidor:', data);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Medicamentos';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Medicamentos guardados correctamente',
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
                    
                    // Recargar después de guardar
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.error || data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error completo:', error);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Medicamentos';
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
    
    // Inicializar botones de eliminar para todas las citas
    function inicializarBotonesEliminar() {
        document.querySelectorAll('.contenido-cita').forEach(contenido => {
            const cita = contenido.dataset.cita;
            actualizarBotonesEliminar(cita);
        });
    }
    
    // Inicializar al cargar
    inicializarBotonesEliminar();
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== DEBUG INFO MEDICAMENTOS ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Input cod_cita inicial:', inputCodCita?.value);
    console.log('Select fecha value:', selectFecha?.value);
    console.log('Total citas:', document.querySelectorAll('.contenido-cita').length);
    
    // Mostrar todas las citas disponibles
    document.querySelectorAll('.contenido-cita').forEach((contenido, index) => {
        const citaId = contenido.dataset.cita;
        const fecha = contenido.dataset.fecha;
        const fechaFormateada = formatearFecha(fecha);
        const boton = contenido.querySelector('.arrastrar-info-medicamentos');
        
        console.log(`\nCita ${index + 1}: ID=${citaId}, Fecha=${fechaFormateada}`);
        if (boton) {
            console.log(`  - Botón copia: de cita ${boton.dataset.citaAnterior} a cita ${boton.dataset.citaActual}`);
        } else {
            console.log(`  - Sin botón de copia (es la primera/más antigua?)`);
        }
        console.log(`  - Medicamentos: ${contenido.querySelectorAll('.medicamento-row').length}`);
    });
});
</script>
@endsection