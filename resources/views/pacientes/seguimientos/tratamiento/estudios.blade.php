@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Estudios')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de estudios */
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
        .form-group label.col-form-label {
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
        
        /* Tabla de estudios */
        .tabla-estudios {
            margin-bottom: 1.5rem;
        }
        
        .tabla-estudios thead th {
            background-color: rgba(31, 49, 86, 0.05);
            border-bottom: 2px solid rgba(31, 49, 86, 0.1);
        }
        
        .tabla-estudios tbody tr:hover {
            background-color: rgba(31, 49, 86, 0.02);
        }
        
        .estudio-input {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            .form-group label.col-form-label {
                padding-top: 0;
                margin-bottom: 0.75rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            .tabla-estudios {
                font-size: 0.9rem;
            }
            
            .tabla-estudios th,
            .tabla-estudios td {
                padding: 0.5rem;
            }
        }
        
        /* Botón de imprimir */
        .btn-imprimir-estudios {
            background: linear-gradient(135deg, #28a745, #20c997);
            border-color: #28a745;
            color: white;
        }
        
        .btn-imprimir-estudios:hover {
            background: linear-gradient(135deg, #218838, #1e9e8a);
            border-color: #1e7e34;
            color: white;
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-file-medical-alt mr-2"></i>Estudios Externos
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $citasSeguimiento->count() }} seguimiento(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        @if($estudio2->isEmpty() && $estudiosDisponibles->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-file-medical-alt"></i>
                <h5 class="mt-3">No hay estudios registrados</h5>
                <p class="text-muted">No se encontraron registros de estudios para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            <form id="formEstudios" action="{{ route('paciente.seguimiento.estudios.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                <!-- Input único para cod_cita que se actualizará dinámicamente -->
                <input type="hidden" name="cod_cita" id="inputCodCita" value="{{ $citaSeleccionada ?: $ultimaSecuencia }}">
                
                @foreach($estudio2 as $est2)
                    <div class="contenido-cita" data-cita="{{ $est2->cod_cita }}" 
                         style="display: {{ $est2->cod_cita == ($citaSeleccionada ?: $ultimaSecuencia) ? 'block' : 'none' }};">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Estudios
                            </h5>
                            
                            <div>
                                @if($est2->cod_cita == $ultimaSecuencia)
                                    <button type="button" class="btn btn-arrastrar-info btn-sm arrastrar-info-estudios mr-2" 
                                            data-cita="{{ $est2->cod_cita }}"
                                            title="Copiar estudios del seguimiento anterior">
                                        <i class="fas fa-copy mr-1"></i> Arrastrar Información
                                    </button>
                                @endif
                                
                                <!-- Botón de imprimir -->
                                <a href="{{ route('paciente.imprimirEstudios', ['id' => $paciente->codigo, 'cita' => $est2->cod_cita]) }}" 
                                   class="btn btn-imprimir-estudios btn-sm" 
                                   target="_blank"
                                   title="Imprimir estudios de esta cita">
                                    <i class="fas fa-print mr-1"></i> Imprimir
                                </a>
                            </div>
                        </div>
                        
                        <!-- Datalist de estudios disponibles (para sugerencias) -->
                        <datalist id="estudios-lista-{{ $est2->cod_cita }}">
                            @foreach($estudiosDisponibles as $estudio)
                                <option value="{{ $estudio->estudio }}">
                            @endforeach
                        </datalist>
                        
                        <!-- Tabla de estudios -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered tabla-estudios" id="tablaEstudios-{{ $est2->cod_cita }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="45%">Estudio</th>
                                        <th width="45%">Observaciones</th>
                                        @if($est2->cod_cita == $ultimaSecuencia)
                                            <th width="10%" class="text-center">Acciones</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $estudiosCita = $pacienteEstudios2->where('cod_cita', $est2->cod_cita);
                                    @endphp
                                    
                                    @if($estudiosCita->count() > 0)
                                        @foreach($estudiosCita as $index => $est)
                                            <tr class="estudio-row">
                                                <td>
                                                    <div class="input-group">
                                                        <input type="text" 
                                                               name="estudiosSeg[{{ $est2->cod_cita }}][{{ $index }}][estudio]" 
                                                               class="form-control estudio-input {{ $est2->cod_cita != $ultimaSecuencia ? 'readonly-field' : '' }}" 
                                                               value="{{ $est->estudio }}"
                                                               list="estudios-lista-{{ $est2->cod_cita }}"
                                                               placeholder="Escriba o seleccione un estudio"
                                                               autocomplete="off"
                                                               data-lista="estudios-lista-{{ $est2->cod_cita }}"
                                                               {{ $est2->cod_cita != $ultimaSecuencia ? 'readonly' : '' }}>
                                                        @if($est2->cod_cita == $ultimaSecuencia)
                                                            <div class="input-group-append">
                                                                <button type="button" 
                                                                        class="btn btn-outline-secondary btn-sm mostrar-sugerencias-estudios"
                                                                        title="Ver sugerencias de estudios"
                                                                        data-target="estudios-lista-{{ $est2->cod_cita }}">
                                                                    <i class="fas fa-list"></i>
                                                                </button>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text" 
                                                           name="estudiosSeg[{{ $est2->cod_cita }}][{{ $index }}][observaciones]" 
                                                           class="form-control {{ $est2->cod_cita != $ultimaSecuencia ? 'readonly-field' : '' }}"
                                                           value="{{ $est->observaciones }}"
                                                           placeholder="Detalles, resultados, indicaciones..."
                                                           {{ $est2->cod_cita != $ultimaSecuencia ? 'readonly' : '' }}>
                                                </td>
                                                @if($est2->cod_cita == $ultimaSecuencia)
                                                    <td class="text-center">
                                                        <button type="button" 
                                                                class="btn btn-outline-danger btn-sm eliminarFilaEstudio"
                                                                title="Eliminar estudio">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                    @else
                                        <!-- Fila inicial vacía si no hay estudios -->
                                        @if($est2->cod_cita == $ultimaSecuencia)
                                            <tr class="estudio-row">
                                                <td>
                                                    <div class="input-group">
                                                        <input type="text" 
                                                               name="estudiosSeg[{{ $est2->cod_cita }}][0][estudio]" 
                                                               class="form-control estudio-input"
                                                               list="estudios-lista-{{ $est2->cod_cita }}"
                                                               placeholder="Escriba o seleccione un estudio"
                                                               autocomplete="off"
                                                               data-lista="estudios-lista-{{ $est2->cod_cita }}">
                                                        <div class="input-group-append">
                                                            <button type="button" 
                                                                    class="btn btn-outline-secondary btn-sm mostrar-sugerencias-estudios"
                                                                    title="Ver sugerencias de estudios"
                                                                    data-target="estudios-lista-{{ $est2->cod_cita }}">
                                                                <i class="fas fa-list"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <input type="text" 
                                                           name="estudiosSeg[{{ $est2->cod_cita }}][0][observaciones]" 
                                                           class="form-control"
                                                           placeholder="Detalles, resultados, indicaciones...">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm eliminarFilaEstudio"
                                                            title="Eliminar estudio"
                                                            disabled>
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @else
                                            <tr>
                                                <td colspan="{{ $est2->cod_cita == $ultimaSecuencia ? '3' : '2' }}" class="text-center">
                                                    No hay estudios registrados para esta cita
                                                </td>
                                            </tr>
                                        @endif
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        @if($est2->cod_cita == $ultimaSecuencia)
                            <div class="form-group text-center mb-4">
                                <button type="button" class="btn btn-outline-primary agregar-estudio" data-cita="{{ $est2->cod_cita }}">
                                    <i class="fas fa-plus-circle mr-2"></i> Añadir Estudio
                                </button>
                                <small class="form-text text-muted d-block mt-2">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Escriba libremente o seleccione de las sugerencias. Los estudios se guardarán para esta cita.
                                </small>
                            </div>
                        @endif
                        
                        <!-- Plantilla para nuevas filas (solo para última cita) -->
                        @if($est2->cod_cita == $ultimaSecuencia)
                            <template id="estudio-template-{{ $est2->cod_cita }}">
                                <tr class="estudio-row">
                                    <td>
                                        <div class="input-group">
                                            <input type="text" 
                                                   name="estudiosSeg[{{ $est2->cod_cita }}][X][estudio]" 
                                                   class="form-control estudio-input"
                                                   list="estudios-lista-{{ $est2->cod_cita }}"
                                                   placeholder="Escriba o seleccione un estudio"
                                                   autocomplete="off"
                                                   data-lista="estudios-lista-{{ $est2->cod_cita }}">
                                            <div class="input-group-append">
                                                <button type="button" 
                                                        class="btn btn-outline-secondary btn-sm mostrar-sugerencias-estudios"
                                                        title="Ver sugerencias de estudios"
                                                        data-target="estudios-lista-{{ $est2->cod_cita }}">
                                                    <i class="fas fa-list"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" 
                                               name="estudiosSeg[{{ $est2->cod_cita }}][X][observaciones]" 
                                               class="form-control"
                                               placeholder="Detalles, resultados, indicaciones...">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm eliminarFilaEstudio"
                                                title="Eliminar estudio">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        @endif
                    </div>
                @endforeach

                <!-- Asegurar contenedor para última cita si no existe -->
                @if($estudio2->count() === 0 || !$estudio2->contains('cod_cita', $ultimaSecuencia))
                    <div class="contenido-cita" data-cita="{{ $ultimaSecuencia }}" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="mb-0">
                                <i class="fas fa-calendar-check mr-2"></i>
                                Estudios
                            </h5>
                            
                            <div>
                                <button type="button" class="btn btn-arrastrar-info btn-sm arrastrar-info-estudios mr-2" 
                                        data-cita="{{ $ultimaSecuencia }}"
                                        title="Copiar estudios del seguimiento anterior">
                                    <i class="fas fa-copy mr-1"></i> Arrastrar Información
                                </button>
                                
                                <!-- Botón de imprimir -->
                                <a href="{{ route('paciente.imprimirEstudios', ['id' => $paciente->codigo, 'cita' => $ultimaSecuencia]) }}" 
                                   class="btn btn-imprimir-estudios btn-sm" 
                                   target="_blank"
                                   title="Imprimir estudios de esta cita">
                                    <i class="fas fa-print mr-1"></i> Imprimir
                                </a>
                            </div>
                        </div>
                        
                        <!-- Datalist de estudios disponibles (para sugerencias) -->
                        <datalist id="estudios-lista-{{ $ultimaSecuencia }}">
                            @foreach($estudiosDisponibles as $estudio)
                                <option value="{{ $estudio->estudio }}">
                            @endforeach
                        </datalist>
                        
                        <!-- Tabla de estudios -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered tabla-estudios" id="tablaEstudios-{{ $ultimaSecuencia }}">
                                <thead class="thead-light">
                                    <tr>
                                        <th width="45%">Estudio</th>
                                        <th width="45%">Observaciones</th>
                                        <th width="10%" class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="estudio-row">
                                        <td>
                                            <div class="input-group">
                                                <input type="text" 
                                                       name="estudiosSeg[{{ $ultimaSecuencia }}][0][estudio]" 
                                                       class="form-control estudio-input"
                                                       list="estudios-lista-{{ $ultimaSecuencia }}"
                                                       placeholder="Escriba o seleccione un estudio"
                                                       autocomplete="off"
                                                       data-lista="estudios-lista-{{ $ultimaSecuencia }}">
                                                <div class="input-group-append">
                                                    <button type="button" 
                                                            class="btn btn-outline-secondary btn-sm mostrar-sugerencias-estudios"
                                                            title="Ver sugerencias de estudios"
                                                            data-target="estudios-lista-{{ $ultimaSecuencia }}">
                                                        <i class="fas fa-list"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="text" 
                                                   name="estudiosSeg[{{ $ultimaSecuencia }}][0][observaciones]" 
                                                   class="form-control"
                                                   placeholder="Detalles, resultados, indicaciones...">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm eliminarFilaEstudio"
                                                    title="Eliminar estudio"
                                                    disabled>
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="form-group text-center mb-4">
                            <button type="button" class="btn btn-outline-primary agregar-estudio" data-cita="{{ $ultimaSecuencia }}">
                                <i class="fas fa-plus-circle mr-2"></i> Añadir Estudio
                            </button>
                            <small class="form-text text-muted d-block mt-2">
                                <i class="fas fa-info-circle mr-1"></i>
                                Escriba libremente o seleccione de las sugerencias. Los estudios se guardarán para esta cita.
                            </small>
                        </div>
                        
                        <!-- Plantilla para nuevas filas -->
                        <template id="estudio-template-{{ $ultimaSecuencia }}">
                            <tr class="estudio-row">
                                <td>
                                    <div class="input-group">
                                        <input type="text" 
                                               name="estudiosSeg[{{ $ultimaSecuencia }}][X][estudio]" 
                                               class="form-control estudio-input"
                                               list="estudios-lista-{{ $ultimaSecuencia }}"
                                               placeholder="Escriba o seleccione un estudio"
                                               autocomplete="off"
                                               data-lista="estudios-lista-{{ $ultimaSecuencia }}">
                                        <div class="input-group-append">
                                            <button type="button" 
                                                    class="btn btn-outline-secondary btn-sm mostrar-sugerencias-estudios"
                                                    title="Ver sugerencias de estudios"
                                                    data-target="estudios-lista-{{ $ultimaSecuencia }}">
                                                <i class="fas fa-list"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="estudiosSeg[{{ $ultimaSecuencia }}][X][observaciones]" 
                                           class="form-control"
                                           placeholder="Detalles, resultados, indicaciones...">
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFilaEstudio"
                                            title="Eliminar estudio">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </div>
                @endif

                @if($estudio2->isNotEmpty() || $estudiosDisponibles->isNotEmpty())
                    <div class="border-top pt-4 mt-4">
                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                                <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="fas fa-save mr-2"></i> Guardar Estudios
                            </button>
                        </div>
                    </div>
                @endif
            </form>
        @endif
    </div>
</div>

<!-- Modal para mostrar sugerencias de estudios -->
<div class="modal fade" id="modalSugerenciasEstudios" tabindex="-1" role="dialog" aria-labelledby="modalSugerenciasEstudiosLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSugerenciasEstudiosLabel">
                    <i class="fas fa-file-medical-alt mr-2"></i>Estudios Disponibles
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <input type="text" id="buscarEstudioModal" class="form-control" placeholder="Buscar estudio...">
                </div>
                <div class="list-group" id="lista-sugerencias-estudios" style="max-height: 400px; overflow-y: auto;">
                    @foreach($estudiosDisponibles as $estudio)
                        <a href="javascript:void(0)" 
                           class="list-group-item list-group-item-action sugerencia-estudio-item"
                           data-valor="{{ $estudio->estudio }}">
                            {{ $estudio->estudio }}
                        </a>
                    @endforeach
                </div>
                @if($estudiosDisponibles->isEmpty())
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle mr-2"></i>
                        No hay estudios registrados en el sistema. Puede escribir libremente los estudios.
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
    
    // Función para obtener el penúltimo seguimiento
    function obtenerPenultimoSeguimiento() {
        const fechas = Array.from(document.querySelectorAll('#fechaSeguimiento option'))
            .map(option => option.value)
            .filter(value => value !== '')
            .sort((a, b) => parseInt(b) - parseInt(a));
        
        console.log('Fechas ordenadas:', fechas);
        console.log('Última secuencia:', ultimaSecuencia);
        
        return fechas.length > 1 ? fechas[1] : null;
    }
    
    // Función para arrastrar información de estudios
    function arrastrarInformacionEstudios(citaActual) {
        console.log('Cita actual:', citaActual);
        
        const penultimaCita = obtenerPenultimoSeguimiento();
        console.log('Penúltima cita:', penultimaCita);
        
        if (!penultimaCita) {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: 'No se encontró información de seguimiento anterior.',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        // Buscar los estudios del penúltimo seguimiento
        const contenedorAnterior = document.querySelector(`.contenido-cita[data-cita="${penultimaCita}"]`);
        const contenedorActual = document.querySelector(`.contenido-cita[data-cita="${citaActual}"]`);
        
        if (!contenedorActual) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo encontrar el formulario actual.',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        // Limpiar tabla actual si existe
        const tablaActual = contenedorActual.querySelector('table.tabla-estudios tbody');
        if (tablaActual) {
            // Eliminar todas las filas excepto la primera si existe
            const filas = tablaActual.querySelectorAll('tr.estudio-row');
            filas.forEach((fila, index) => {
                if (index > 0) {
                    fila.remove();
                }
            });
            
            // Si hay filas, limpiar la primera
            const primeraFila = tablaActual.querySelector('tr.estudio-row');
            if (primeraFila) {
                primeraFila.querySelector('.estudio-input').value = '';
                primeraFila.querySelector('input[name*="observaciones"]').value = '';
            }
        }
        
        // Copiar estudios del penúltimo seguimiento
        if (contenedorAnterior) {
            const estudiosAnteriores = contenedorAnterior.querySelectorAll('tr.estudio-row');
            
            if (estudiosAnteriores.length === 0 || 
                (estudiosAnteriores.length === 1 && 
                 estudiosAnteriores[0].querySelector('.estudio-input').value.trim() === '')) {
                
                Swal.fire({
                    icon: 'info',
                    title: 'Sin estudios anteriores',
                    text: 'La cita anterior no tiene estudios registrados.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            let filaIndex = 0;
            estudiosAnteriores.forEach((filaAnterior, index) => {
                const estudio = filaAnterior.querySelector('.estudio-input').value.trim();
                const observaciones = filaAnterior.querySelector('input[name*="observaciones"]').value.trim();
                
                if (estudio) {
                    // Si es el primer estudio, usar la fila existente
                    if (filaIndex === 0) {
                        const primeraFilaActual = tablaActual.querySelector('tr.estudio-row');
                        if (primeraFilaActual) {
                            primeraFilaActual.querySelector('.estudio-input').value = estudio;
                            primeraFilaActual.querySelector('input[name*="observaciones"]').value = observaciones;
                        }
                    } else {
                        // Para estudios adicionales, agregar nuevas filas
                        agregarFilaEstudio(citaActual, filaIndex, estudio, observaciones);
                    }
                    filaIndex++;
                }
            });
            
            // Actualizar botones de eliminar
            actualizarBotonesEliminarEstudio(citaActual);
            
            Swal.fire({
                icon: 'success',
                title: 'Información copiada',
                text: 'Se han copiado los estudios del seguimiento anterior.',
                timer: 1500,
                showConfirmButton: false
            });
        }
    }
    
    // Función para agregar fila de estudio
    function agregarFilaEstudio(cita, index, estudio = '', observaciones = '') {
        const templateId = `estudio-template-${cita}`;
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
        if (estudio) {
            newRow.querySelector('.estudio-input').value = estudio;
        }
        if (observaciones) {
            newRow.querySelector('input[name*="observaciones"]').value = observaciones;
        }
        
        // Agregar a la tabla
        const tableId = `tablaEstudios-${cita}`;
        const table = document.getElementById(tableId);
        if (table) {
            table.querySelector('tbody').appendChild(newRow);
        }
    }
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminarEstudio(cita) {
        const tableId = `tablaEstudios-${cita}`;
        const table = document.getElementById(tableId);
        
        if (!table) return;
        
        const rows = table.querySelectorAll('tbody tr.estudio-row');
        rows.forEach((row, index) => {
            const deleteBtn = row.querySelector('.eliminarFilaEstudio');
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
                        const newName = name.replace(/estudiosSeg\[\d+\]\[\d+\]/, `estudiosSeg[${cita}][${index}]`);
                        input.setAttribute('name', newName);
                    }
                });
            }
        });
    }
    
    // Event listener para el botón de arrastrar información de estudios
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-estudios');
        if (button) {
            const citaActual = button.dataset.cita;
            
            Swal.fire({
                title: '¿Copiar estudios?',
                text: '¿Desea copiar los estudios del seguimiento anterior al actual?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1f3156',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, copiar',
                cancelButtonText: 'Cancelar',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return new Promise((resolve) => {
                        setTimeout(() => {
                            arrastrarInformacionEstudios(citaActual);
                            resolve();
                        }, 300);
                    });
                }
            });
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
    
    // Variables para el modal de sugerencias de estudios
    let inputEstudioActivo = null;
    
    // Mostrar modal con sugerencias de estudios
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.mostrar-sugerencias-estudios');
        if (button) {
            const targetList = button.dataset.target;
            inputEstudioActivo = button.closest('.input-group').querySelector('.estudio-input');
            
            // Filtrar y mostrar sugerencias
            filtrarSugerenciasEstudios('');
            
            // Mostrar modal
            $('#modalSugerenciasEstudios').modal('show');
            
            // Enfocar el campo de búsqueda
            setTimeout(() => {
                document.getElementById('buscarEstudioModal').focus();
            }, 300);
        }
    });
    
    // Filtrar sugerencias en el modal de estudios
    const buscarEstudioModal = document.getElementById('buscarEstudioModal');
    if (buscarEstudioModal) {
        buscarEstudioModal.addEventListener('input', function() {
            const termino = this.value.toLowerCase();
            filtrarSugerenciasEstudios(termino);
        });
    }
    
    function filtrarSugerenciasEstudios(termino) {
        const sugerencias = document.querySelectorAll('.sugerencia-estudio-item');
        sugerencias.forEach(function(item) {
            const texto = item.textContent.toLowerCase();
            if (texto.includes(termino)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    }
    
    // Seleccionar sugerencia del modal de estudios
    document.addEventListener('click', function(e) {
        if (e.target.closest('.sugerencia-estudio-item')) {
            const valor = e.target.closest('.sugerencia-estudio-item').dataset.valor;
            if (inputEstudioActivo) {
                inputEstudioActivo.value = valor;
                $('#modalSugerenciasEstudios').modal('hide');
                inputEstudioActivo.focus();
                inputEstudioActivo = null;
            }
        }
    });
    
    // Agregar nueva fila de estudio
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.agregar-estudio');
        if (button) {
            const cita = button.dataset.cita;
            const tableId = `tablaEstudios-${cita}`;
            const table = document.getElementById(tableId);
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr.estudio-row');
                const nextIndex = rows.length;
                
                agregarFilaEstudio(cita, nextIndex);
                actualizarBotonesEliminarEstudio(cita);
                
                // Hacer scroll suave a la nueva fila
                const newRow = table.querySelector('tbody tr.estudio-row:last-child');
                if (newRow) {
                    newRow.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }
        }
    });
    
    // Eliminar fila de estudio
    document.addEventListener('click', function(e) {
        if (e.target.closest('.eliminarFilaEstudio')) {
            const button = e.target.closest('.eliminarFilaEstudio');
            if (button.disabled) return;
            
            const row = button.closest('tr.estudio-row');
            const table = row.closest('table');
            const citaActual = inputCodCita.value;
            
            if (table) {
                const rows = table.querySelectorAll('tbody tr.estudio-row');
                
                if (rows.length > 1) {
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.remove();
                        
                        // Renumerar las filas restantes
                        const remainingRows = table.querySelectorAll('tbody tr.estudio-row');
                        remainingRows.forEach((remainingRow, index) => {
                            remainingRow.querySelectorAll('input').forEach(input => {
                                const name = input.getAttribute('name');
                                if (name) {
                                    const newName = name.replace(/estudiosSeg\[\d+\]\[\d+\]/, `estudiosSeg[${citaActual}][${index}]`);
                                    input.setAttribute('name', newName);
                                }
                            });
                        });
                        
                        actualizarBotonesEliminarEstudio(citaActual);
                    }, 300);
                }
            }
        }
    });
    
    // Envío del formulario
    const formEstudios = document.getElementById('formEstudios');
    if (formEstudios) {
        formEstudios.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const btnGuardar = document.getElementById('btnGuardar');
            const codCita = inputCodCita.value;
            
            // DEBUG: Mostrar qué se está enviando
            console.log('=== DEBUG ENVÍO FORMULARIO ESTUDIOS ===');
            console.log('CodCita enviado:', codCita);
            console.log('UltimaSecuencia:', ultimaSecuencia);
            console.log('FormData completo:', Object.fromEntries(formData));
            
            // Validar que la cita sea la última
            if (codCita !== ultimaSecuencia) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Solo se pueden modificar los estudios de la última cita.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            // Validar que al menos un estudio tenga nombre
            let hasValidEstudio = false;
            const contenidoActual = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
            if (contenidoActual) {
                const estudioInputs = contenidoActual.querySelectorAll('.estudio-input');
                estudioInputs.forEach(input => {
                    if (input.value.trim() !== '') {
                        hasValidEstudio = true;
                    }
                });
            }
            
            if (!hasValidEstudio) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validación',
                    text: 'Debe ingresar al menos un estudio',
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
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Estudios';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Estudios guardados correctamente',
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
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Estudios';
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
    function inicializarBotonesEliminarEstudio() {
        document.querySelectorAll('.contenido-cita').forEach(contenido => {
            const cita = contenido.dataset.cita;
            actualizarBotonesEliminarEstudio(cita);
        });
    }
    
    // Inicializar al cargar
    inicializarBotonesEliminarEstudio();
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== DEBUG INFO ESTUDIOS ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Input cod_cita inicial:', inputCodCita?.value);
    console.log('Select fecha value:', selectFecha?.value);
});
</script>
@endsection