@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Laboratorio')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de laboratorio */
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
            color: #6c757d;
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
        
        /* Tabla de laboratorios */
        .tabla-laboratorios-seguimiento {
            margin-bottom: 1.5rem;
        }
        
        .tabla-laboratorios-seguimiento thead th {
            background-color: rgba(31, 49, 86, 0.05);
            border-bottom: 2px solid rgba(31, 49, 86, 0.1);
            color: var(--color-primario);
            font-weight: 600;
        }
        
        .tabla-laboratorios-seguimiento tbody tr:hover {
            background-color: rgba(31, 49, 86, 0.02);
        }
        
        /* Select2 para laboratorios */
        .select2-container--bootstrap-5 {
            width: 100% !important;
        }
        
        .select2-container--bootstrap-5 .select2-selection {
            min-height: 38px;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }
        
        /* Estilos para las tarjetas de selección */
        .card-seleccion {
            border: 1px solid rgba(31, 49, 86, 0.1);
            transition: all 0.3s ease;
        }
        
        .card-seleccion:hover {
            border-color: var(--color-primario);
            box-shadow: 0 4px 12px rgba(31, 49, 86, 0.1);
        }
        
        .card-seleccion .card-title {
            color: var(--color-primario);
            font-size: 0.95rem;
            font-weight: 600;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            .contenido-cita {
                padding: 1rem;
            }
            
            .tabla-laboratorios-seguimiento {
                font-size: 0.9rem;
            }
            
            .tabla-laboratorios-seguimiento th,
            .tabla-laboratorios-seguimiento td {
                padding: 0.5rem;
            }
            
            .card-seleccion .card-body {
                padding: 1rem;
            }
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-flask mr-2"></i>Laboratorio
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $citasSeguimiento->count() }} seguimiento(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        <!-- CAMBIO CLAVE: Solo UN formulario con UN input cod_cita -->
        <form id="formLaboratorio" action="{{ route('paciente.seguimiento.laboratorio.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <!-- Input único para cod_cita que se actualizará dinámicamente -->
            <input type="hidden" name="cod_cita" id="inputCodCita" value="{{ $citaSeleccionada ?: $ultimaSecuencia }}">
            
            @foreach($laboratorio2 as $lab2)
                <div class="contenido-cita" data-cita="{{ $lab2->cod_cita }}" 
                     style="display: {{ $lab2->cod_cita == ($citaSeleccionada ?: $ultimaSecuencia) ? 'block' : 'none' }};">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-check mr-2"></i>
                            Laboratorios
                        </h5>
                        
                        <div>
                            @if($lab2->cod_cita == $ultimaSecuencia)
                                <button type="button" class="btn btn-arrastrar-info btn-sm arrastrar-info-laboratorios mr-2" 
                                        data-cita="{{ $lab2->cod_cita }}"
                                        title="Copiar laboratorios del seguimiento anterior">
                                    <i class="fas fa-copy mr-1"></i> Arrastrar Información
                                </button>
                            @endif
                            
                            <!-- Botón de imprimir -->
                            <a href="{{ route('paciente.imprimirLab', ['id' => $paciente->codigo, 'cita' => $lab2->cod_cita]) }}" 
                               class="btn btn-primary btn-sm" 
                               target="_blank"
                               title="Imprimir laboratorios de esta cita">
                                <i class="fas fa-print mr-1"></i> Imprimir
                            </a>
                        </div>
                    </div>

                    @if($lab2->cod_cita == $ultimaSecuencia)
                        <!-- Selección de laboratorios individual y por categoría -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card card-seleccion">
                                    <div class="card-body">
                                        <h6 class="card-title">Agregar por Categoría:</h6>
                                        <div class="form-group">
                                            <select id="categoriaSelect_{{ $lab2->cod_cita }}" class="js-example-basic-single">
                                                <option value="">Seleccione una categoría</option>
                                                @foreach($categoria as $cat)
                                                    <option value="{{ $cat->cat_cod }}">{{ $cat->cat_descripcion }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-secondary btn-block agregar-por-categoria" 
                                                data-cita="{{ $lab2->cod_cita }}">
                                            <i class="fas fa-layer-group mr-1"></i> Agregar por Categoría
                                        </button>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card card-seleccion">
                                    <div class="card-body">
                                        <h6 class="card-title">Agregar Individualmente:</h6>
                                        <div class="form-group">
                                            <select id="laboratorioSelect_{{ $lab2->cod_cita }}" class="js-example-basic-single">
                                                <option value="">Seleccione un laboratorio</option>
                                                @foreach($laboratorio as $labItem)
                                                    @php
                                                        $categoriaLab = $labItem->categoria ? $labItem->categoria->cat_descripcion : 'Sin categoría';
                                                    @endphp
                                                    <option value="{{ $labItem->lab_cod }}" 
                                                            data-descripcion="{{ $labItem->lab_descripcion }}"
                                                            data-categoria="{{ $categoriaLab }}">
                                                        {{ $labItem->lab_descripcion }} 
                                                        @if($labItem->categoria)
                                                            ({{ $labItem->categoria->cat_descripcion }})
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <button type="button" class="btn btn-primary btn-block agregar-individual" 
                                                data-cita="{{ $lab2->cod_cita }}">
                                            <i class="fas fa-plus-circle mr-1"></i> Agregar Individual
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Tabla de laboratorios -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered tabla-laboratorios-seguimiento" id="tablaLaboratorios-{{ $lab2->cod_cita }}">
                            <thead class="thead-light">
                                <tr>
                                    <th width="50%">Prueba Laboratorio</th>
                                    <th width="40%">Categoría</th>
                                    @if($lab2->cod_cita == $ultimaSecuencia)
                                        <th width="10%" class="text-center">Acciones</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $laboratoriosCita = $pacienteLaboratorio->where('cod_cita', $lab2->cod_cita);
                                @endphp
                                
                                @if($laboratoriosCita->count() > 0)
                                    @foreach($laboratoriosCita as $index => $lab)
                                        <tr class="laboratorio-row" data-index="{{ $index }}">
                                            <td>
                                                <input type="hidden" 
                                                       name="laboratorios[{{ $lab2->cod_cita }}][{{ $index }}][lab_cod]" 
                                                       value="{{ $lab->lab_cod }}">
                                                <input type="text" 
                                                       class="form-control {{ $lab2->cod_cita != $ultimaSecuencia ? 'readonly-field' : '' }}" 
                                                       value="{{ $lab->laboratorio }}"
                                                       readonly>
                                            </td>
                                            <td>
                                                <input type="text" 
                                                       class="form-control {{ $lab2->cod_cita != $ultimaSecuencia ? 'readonly-field' : '' }}" 
                                                       value="{{ $lab->cat_descripcion }}"
                                                       readonly>
                                            </td>
                                            @if($lab2->cod_cita == $ultimaSecuencia)
                                                <td class="text-center">
                                                    <button type="button" 
                                                            class="btn btn-outline-danger btn-sm eliminarFilaLaboratorio"
                                                            title="Eliminar laboratorio">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                @else
                                    <!-- Fila vacía -->
                                    <tr class="no-data-row">
                                        <td colspan="{{ $lab2->cod_cita == $ultimaSecuencia ? '3' : '2' }}" class="text-center text-muted py-3">
                                            No hay laboratorios registrados
                                            @if($lab2->cod_cita == $ultimaSecuencia)
                                                . Agregue nuevos usando los controles superiores.
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach

            <!-- Asegurar contenedor para última cita si no existe -->
            @if($laboratorio2->count() === 0 || !$laboratorio2->contains('cod_cita', $ultimaSecuencia))
                <div class="contenido-cita" data-cita="{{ $ultimaSecuencia }}" style="display: {{ ($citaSeleccionada ?: $ultimaSecuencia) == $ultimaSecuencia ? 'block' : 'none' }};">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">
                            <i class="fas fa-calendar-check mr-2"></i>
                            Laboratorios
                        </h5>
                        
                        <div>
                            <button type="button" class="btn btn-arrastrar-info btn-sm arrastrar-info-laboratorios mr-2" 
                                    data-cita="{{ $ultimaSecuencia }}"
                                    title="Copiar laboratorios del seguimiento anterior">
                                <i class="fas fa-copy mr-1"></i> Arrastrar Información
                            </button>
                            
                            <!-- Botón de imprimir -->
                            <a href="{{ route('paciente.imprimirLab', ['id' => $paciente->codigo, 'cita' => $ultimaSecuencia]) }}" 
                               class="btn btn-primary btn-sm" 
                               target="_blank"
                               title="Imprimir laboratorios de esta cita">
                                <i class="fas fa-print mr-1"></i> Imprimir
                            </a>
                        </div>
                    </div>

                    <!-- Selección de laboratorios individual y por categoría -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card card-seleccion">
                                <div class="card-body">
                                    <h6 class="card-title">Agregar por Categoría:</h6>
                                    <div class="form-group">
                                        <select id="categoriaSelect_{{ $ultimaSecuencia }}" class="js-example-basic-single">
                                            <option value="">Seleccione una categoría</option>
                                            @foreach($categoria as $cat)
                                                <option value="{{ $cat->cat_cod }}">{{ $cat->cat_descripcion }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-secondary btn-block agregar-por-categoria" 
                                            data-cita="{{ $ultimaSecuencia }}">
                                        <i class="fas fa-layer-group mr-1"></i> Agregar por Categoría
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card card-seleccion">
                                <div class="card-body">
                                    <h6 class="card-title">Agregar Individualmente:</h6>
                                    <div class="form-group">
                                        <select id="laboratorioSelect_{{ $ultimaSecuencia }}" class="js-example-basic-single">
                                            <option value="">Seleccione un laboratorio</option>
                                            @foreach($laboratorio as $labItem)
                                                @php
                                                    $categoriaLab = $labItem->categoria ? $labItem->categoria->cat_descripcion : 'Sin categoría';
                                                @endphp
                                                <option value="{{ $labItem->lab_cod }}" 
                                                        data-descripcion="{{ $labItem->lab_descripcion }}"
                                                        data-categoria="{{ $categoriaLab }}">
                                                    {{ $labItem->lab_descripcion }} 
                                                    @if($labItem->categoria)
                                                        ({{ $labItem->categoria->cat_descripcion }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-primary btn-block agregar-individual" 
                                            data-cita="{{ $ultimaSecuencia }}">
                                        <i class="fas fa-plus-circle mr-1"></i> Agregar Individual
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tabla vacía -->
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered tabla-laboratorios-seguimiento" id="tablaLaboratorios-{{ $ultimaSecuencia }}">
                            <thead class="thead-light">
                                <tr>
                                    <th width="50%">Prueba Laboratorio</th>
                                    <th width="40%">Categoría</th>
                                    <th width="10%" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="no-data-row">
                                    <td colspan="3" class="text-center text-muted py-3">
                                        No hay laboratorios registrados. Agregue nuevos usando los controles superiores.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Laboratorio
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Template para nueva fila de laboratorio -->
<template id="laboratorio-template">
    <tr class="laboratorio-row">
        <td>
            <input type="hidden" name="laboratorios[COD_CITA][INDEX][lab_cod]" value="">
            <input type="text" class="form-control" value="" readonly>
        </td>
        <td>
            <input type="text" class="form-control" value="" readonly>
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-outline-danger btn-sm eliminarFilaLaboratorio" title="Eliminar laboratorio">
                <i class="fas fa-trash-alt"></i>
            </button>
        </td>
    </tr>
</template>
@endsection


@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ultimaSecuencia = "{{ $ultimaSecuencia }}";
    const inputCodCita = document.getElementById('inputCodCita');
    const laboratorioTemplate = document.getElementById('laboratorio-template');
    
    // Inicializar Select2 para todos los select
    function inicializarSelect2() {
        $('.js-example-basic-single').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Seleccionar',
            allowClear: true,
            language: {
                noResults: function() {
                    return "No se encontraron resultados";
                }
            }
        });
    }
    
    inicializarSelect2();
    
    // Función para obtener el penúltimo seguimiento
    function obtenerPenultimoSeguimiento() {
        const fechas = Array.from(document.querySelectorAll('#fechaSeguimiento option'))
            .map(option => option.value)
            .filter(value => value !== '')
            .sort((a, b) => parseInt(b) - parseInt(a));
        
        return fechas.length > 1 ? fechas[1] : null;
    }
    
    // Función para renumerar índices de las filas - CORREGIDA
    function renumerarIndices(cita) {
        const table = document.getElementById(`tablaLaboratorios-${cita}`);
        if (!table) return;
        
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr.laboratorio-row'));
        const noDataRow = tbody.querySelector('tr.no-data-row');
        
        // Actualizar índices de cada fila
        rows.forEach((row, newIndex) => {
            row.dataset.index = newIndex;
            
            // Actualizar el nombre de los inputs hidden
            const hiddenInputs = row.querySelectorAll('input[type="hidden"]');
            hiddenInputs.forEach(input => {
                const oldName = input.getAttribute('name');
                if (oldName) {
                    // Extraer el lab_cod del valor actual
                    const labCod = input.value;
                    
                    // Crear nuevo nombre con el índice correcto
                    const newName = `laboratorios[${cita}][${newIndex}][lab_cod]`;
                    input.setAttribute('name', newName);
                    
                    // Asegurar que el valor se mantiene
                    input.value = labCod;
                }
            });
            
            // Los inputs de texto no necesitan name porque son readonly
        });
        
        // Mostrar/ocultar fila de no datos
        if (rows.length === 0 && noDataRow) {
            noDataRow.style.display = '';
        } else if (noDataRow) {
            noDataRow.style.display = 'none';
        }
        
        console.log(`Filas después de renumerar para cita ${cita}:`, rows.length);
    }
    
    // Función para agregar fila de laboratorio - CORREGIDA
    function agregarFilaLaboratorio(cita, labCod, laboratorio, categoria) {
        const table = document.getElementById(`tablaLaboratorios-${cita}`);
        if (!table) {
            console.error(`Tabla no encontrada: tablaLaboratorios-${cita}`);
            return;
        }
        
        const tbody = table.querySelector('tbody');
        
        // Obtener todas las filas actuales (solo laboratorio-row)
        const existingRows = Array.from(tbody.querySelectorAll('tr.laboratorio-row'));
        const nextIndex = existingRows.length;
        
        // Clonar template
        const newRow = document.importNode(laboratorioTemplate.content, true);
        const tr = newRow.querySelector('tr');
        
        // Actualizar el hidden input
        const hiddenInput = tr.querySelector('input[type="hidden"]');
        if (hiddenInput) {
            hiddenInput.name = `laboratorios[${cita}][${nextIndex}][lab_cod]`;
            hiddenInput.value = labCod;
        }
        
        // Actualizar los inputs de texto
        const textInputs = tr.querySelectorAll('input[type="text"]');
        if (textInputs.length >= 2) {
            textInputs[0].value = laboratorio; // Laboratorio
            textInputs[1].value = categoria;    // Categoría
        }
        
        // Ocultar fila de no datos si existe
        const noDataRow = tbody.querySelector('tr.no-data-row');
        if (noDataRow) {
            noDataRow.style.display = 'none';
        }
        
        // Agregar la nueva fila
        tbody.appendChild(tr);
        
        console.log(`Fila agregada para cita ${cita}, índice ${nextIndex}, lab_cod: ${labCod}`);
        
        // Renumerar índices para asegurar consistencia
        renumerarIndices(cita);
        
        return tr;
    }
    
    // Función para arrastrar información de laboratorios
    function arrastrarInformacionLaboratorios(citaActual) {
        const penultimaCita = obtenerPenultimoSeguimiento();
        
        if (!penultimaCita) {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: 'No se encontró información de seguimiento anterior.',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        const tablaActual = document.getElementById(`tablaLaboratorios-${citaActual}`);
        const tablaAnterior = document.getElementById(`tablaLaboratorios-${penultimaCita}`);
        
        if (!tablaActual || !tablaAnterior) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudo encontrar la información de laboratorios.',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        // Obtener filas de laboratorios anteriores (excluyendo no-data-row)
        const filasAnteriores = Array.from(tablaAnterior.querySelectorAll('tbody tr.laboratorio-row'));
        
        if (filasAnteriores.length === 0) {
            Swal.fire({
                icon: 'info',
                title: 'Sin laboratorios anteriores',
                text: 'La cita anterior no tiene laboratorios registrados.',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        // Limpiar tabla actual completamente
        const tbodyActual = tablaActual.querySelector('tbody');
        
        // Eliminar todas las filas de laboratorio existentes
        const filasActuales = tbodyActual.querySelectorAll('tr.laboratorio-row');
        filasActuales.forEach(fila => fila.remove());
        
        // Copiar cada laboratorio
        filasAnteriores.forEach(filaAnterior => {
            const hiddenInput = filaAnterior.querySelector('input[type="hidden"]');
            const textInputs = filaAnterior.querySelectorAll('input[type="text"]');
            
            if (hiddenInput && textInputs.length >= 2) {
                const labCod = hiddenInput.value;
                const laboratorio = textInputs[0].value;
                const categoria = textInputs[1].value;
                
                agregarFilaLaboratorio(citaActual, labCod, laboratorio, categoria);
            }
        });
        
        Swal.fire({
            icon: 'success',
            title: 'Información copiada',
            text: `Se han copiado ${filasAnteriores.length} laboratorios del seguimiento anterior.`,
            timer: 1500,
            showConfirmButton: false
        });
    }
    
    // Función para mostrar/ocultar contenido según la fecha seleccionada
    function mostrarSeguimientoPorFecha(codCita) {
        document.querySelectorAll('.contenido-cita').forEach(div => {
            div.style.display = 'none';
        });
        
        const contenidoSeleccionado = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
        if (contenidoSeleccionado) {
            contenidoSeleccionado.style.display = 'block';
        }
        
        if (inputCodCita) {
            inputCodCita.value = codCita;
        }
        
        const btnGuardar = document.getElementById('btnGuardar');
        if (btnGuardar) {
            btnGuardar.style.display = codCita === ultimaSecuencia ? 'inline-block' : 'none';
        }
    }
    
    // Inicializar al cargar la página
    const selectFecha = document.getElementById('fechaSeguimiento');
    if (selectFecha) {
        const urlParams = new URLSearchParams(window.location.search);
        const citaSeleccionada = urlParams.get('cita');
        
        if (citaSeleccionada) {
            selectFecha.value = citaSeleccionada;
            mostrarSeguimientoPorFecha(citaSeleccionada);
        } else if (selectFecha.value) {
            mostrarSeguimientoPorFecha(selectFecha.value);
        } else if (ultimaSecuencia) {
            selectFecha.value = ultimaSecuencia;
            mostrarSeguimientoPorFecha(ultimaSecuencia);
        }
        
        selectFecha.addEventListener('change', function() {
            const codCita = this.value;
            if (codCita) {
                mostrarSeguimientoPorFecha(codCita);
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
    
    // Event listener para el botón de arrastrar información
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-laboratorios');
        if (button) {
            const citaActual = button.dataset.cita;
            
            Swal.fire({
                title: '¿Copiar laboratorios?',
                text: '¿Desea copiar los laboratorios del seguimiento anterior al actual?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1f3156',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, copiar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    arrastrarInformacionLaboratorios(citaActual);
                }
            });
        }
    });
    
    // Agregar laboratorio individual
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.agregar-individual');
        if (button) {
            const cita = button.dataset.cita;
            const select = document.getElementById(`laboratorioSelect_${cita}`);
            
            if (!select || !select.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Seleccione laboratorio',
                    text: 'Por favor, seleccione un laboratorio de la lista.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            const selectedOption = select.options[select.selectedIndex];
            const labCod = select.value;
            const laboratorio = selectedOption.dataset.descripcion;
            const categoria = selectedOption.dataset.categoria;
            
            const table = document.getElementById(`tablaLaboratorios-${cita}`);
            
            // Verificar duplicados
            const existingLabs = Array.from(table.querySelectorAll('tbody tr.laboratorio-row input[type="hidden"]'))
                .map(input => input.value);
            
            if (existingLabs.includes(labCod)) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Laboratorio duplicado',
                    text: 'Este laboratorio ya ha sido agregado a la lista.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            agregarFilaLaboratorio(cita, labCod, laboratorio, categoria);
            
            // Resetear select
            $(select).val(null).trigger('change');
            
            Swal.fire({
                icon: 'success',
                title: 'Laboratorio agregado',
                text: `Se ha agregado: ${laboratorio}`,
                timer: 1000,
                showConfirmButton: false
            });
        }
    });
    
    // Agregar por categoría
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.agregar-por-categoria');
        if (button) {
            const cita = button.dataset.cita;
            const select = document.getElementById(`categoriaSelect_${cita}`);
            
            if (!select || !select.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Seleccione categoría',
                    text: 'Por favor, seleccione una categoría de la lista.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            const catCod = select.value;
            const catDescripcion = select.options[select.selectedIndex].text;
            
            fetch(`/laboratorios/categoria/${catCod}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al cargar laboratorios');
                    }
                    return response.json();
                })
                .then(laboratorios => {
                    if (laboratorios.length === 0) {
                        Swal.fire({
                            icon: 'info',
                            title: 'Categoría vacía',
                            text: 'No hay laboratorios en esta categoría.',
                            confirmButtonText: 'Entendido'
                        });
                        return;
                    }
                    
                    const table = document.getElementById(`tablaLaboratorios-${cita}`);
                    
                    // Obtener laboratorios existentes
                    const existingLabs = Array.from(table.querySelectorAll('tbody tr.laboratorio-row input[type="hidden"]'))
                        .map(input => input.value);
                    
                    let agregados = 0;
                    let agregadosLista = [];
                    
                    laboratorios.forEach(lab => {
                        if (!existingLabs.includes(lab.lab_cod.toString())) {
                            agregarFilaLaboratorio(cita, lab.lab_cod, lab.lab_descripcion, catDescripcion);
                            agregados++;
                            agregadosLista.push(lab.lab_descripcion);
                        }
                    });
                    
                    if (agregados > 0) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Laboratorios agregados',
                            html: `Se agregaron ${agregados} laboratorios:<br><small>${agregadosLista.join(', ')}</small>`,
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'info',
                            title: 'Sin cambios',
                            text: 'Todos los laboratorios de esta categoría ya están en la lista.',
                            confirmButtonText: 'Entendido'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No se pudieron cargar los laboratorios de la categoría.',
                        confirmButtonText: 'Entendido'
                    });
                });
        }
    });
    
    // Eliminar fila de laboratorio - CORREGIDO
    document.addEventListener('click', function(e) {
        if (e.target.closest('.eliminarFilaLaboratorio')) {
            const button = e.target.closest('.eliminarFilaLaboratorio');
            const row = button.closest('tr');
            const table = row.closest('table');
            const tbody = table.querySelector('tbody');
            const citaActual = inputCodCita.value;
            
            // Obtener todas las filas antes de eliminar
            const allRows = Array.from(tbody.querySelectorAll('tr.laboratorio-row'));
            const rowIndex = allRows.indexOf(row);
            
            console.log(`Eliminando fila con índice ${rowIndex}`);
            
            // Efecto visual
            row.style.transition = 'opacity 0.3s';
            row.style.opacity = '0';
            
            setTimeout(() => {
                // Eliminar la fila
                row.remove();
                
                // Renumerar todas las filas restantes
                renumerarIndices(citaActual);
                
                // Verificar si quedan filas
                const remainingRows = tbody.querySelectorAll('tr.laboratorio-row');
                if (remainingRows.length === 0) {
                    const noDataRow = tbody.querySelector('tr.no-data-row');
                    if (noDataRow) {
                        noDataRow.style.display = '';
                    }
                }
                
                console.log(`Fila eliminada. Quedan ${remainingRows.length} filas`);
            }, 300);
        }
    });
    
    // Envío del formulario - CORREGIDO para debug
    const formLaboratorio = document.getElementById('formLaboratorio');
    if (formLaboratorio) {
        formLaboratorio.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const formData = new FormData(form);
            const btnGuardar = document.getElementById('btnGuardar');
            const codCita = inputCodCita.value;
            
            // Validar que la cita sea la última
            if (codCita !== ultimaSecuencia) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Solo se pueden modificar los laboratorios de la última cita.',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            // Validar que al menos un laboratorio esté agregado
            const tabla = document.getElementById(`tablaLaboratorios-${codCita}`);
            const filas = tabla.querySelectorAll('tbody tr.laboratorio-row');
            
            if (filas.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Validación',
                    text: 'Debe agregar al menos un laboratorio',
                    confirmButtonText: 'Entendido'
                });
                return;
            }
            
            // DEBUG: Mostrar datos antes de enviar
            console.log('=== DATOS A ENVIAR ===');
            console.log('cod_cita:', codCita);
            
            // Extraer y mostrar los laboratorios del FormData
            const laboratoriosEnviados = [];
            for (let [key, value] of formData.entries()) {
                if (key.startsWith('laboratorios')) {
                    console.log(key, ':', value);
                    
                    // Extraer información para mostrar resumen
                    if (key.includes('[lab_cod]')) {
                        const match = key.match(/laboratorios\[(\d+)\]\[(\d+)\]/);
                        if (match) {
                            laboratoriosEnviados.push({
                                cita: match[1],
                                index: match[2],
                                lab_cod: value
                            });
                        }
                    }
                }
            }
            
            console.log('Resumen de laboratorios a enviar:', laboratoriosEnviados);
            console.log('Total laboratorios:', laboratoriosEnviados.length);
            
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
                if (!response.ok) {
                    return response.text().then(text => {
                        console.error('Error response:', text);
                        throw new Error(`Error ${response.status}: ${response.statusText}`);
                    });
                }
                return response.json();
            })
            .then(data => {
                console.log('Respuesta del servidor:', data);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Laboratorio';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Laboratorios guardados correctamente',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || data.error || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Laboratorio';
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: error.message || 'Error al guardar los datos. Por favor, intente nuevamente.',
                    confirmButtonText: 'Entendido'
                });
            });
        });
    }
    
    // Inicializar renumeración para todas las citas existentes
    function inicializarIndices() {
        document.querySelectorAll('.contenido-cita').forEach(contenido => {
            const cita = contenido.dataset.cita;
            renumerarIndices(cita);
        });
    }
    
    inicializarIndices();
    
    console.log('=== SISTEMA DE LABORATORIOS INICIALIZADO ===');
    console.log('Última secuencia:', ultimaSecuencia);
});
</script>
@endsection