@extends('pacientes.seguimientos.index')

@section('seguimiento_title', 'Apreciación')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para el formulario de apreciación */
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
        
        /* Editor Quill */
        .quill-editor {
            background: white;
            border-radius: 4px;
            border: 1px solid #ccc;
            margin-bottom: 1.5rem;
        }
        
        .ql-toolbar {
            border-top-left-radius: 4px;
            border-top-right-radius: 4px;
            border-bottom: 1px solid #ccc !important;
        }
        
        .ql-container {
            border-bottom-left-radius: 4px;
            border-bottom-right-radius: 4px;
            min-height: 150px;
        }
        
        .ql-editor {
            min-height: 150px;
        }
        
        .ql-toolbar.ql-snow {
            border: 1px solid #ccc !important;
            border-bottom: none !important;
        }
        
        .ql-container.ql-snow {
            border: 1px solid #ccc !important;
            border-top: none !important;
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
        #formApreciacion .form-group label.col-form-label {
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
        
        /* Estilo para el preview en el modal */
        .preview-content {
            max-height: 200px;
            overflow-y: auto;
            text-align: left;
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            padding: 1rem;
            font-size: 0.9rem;
            line-height: 1.5;
            white-space: pre-wrap;
        }
        
        /* Responsive para el label y textarea */
        @media (max-width: 768px) {
            .contenido-cita h5 {
                font-size: 1.1rem;
            }
            
            #formApreciacion .form-group label.col-form-label {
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
        }
    </style>
@endsection

@section('seguimiento_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo">
        <i class="fas fa-file-medical-alt mr-2"></i>Apreciación
        @if($citasSeguimiento->isNotEmpty())
            <small class="text-muted" style="font-size: 0.9rem; font-weight: 400;">
                | {{ $citasSeguimiento->count() }} seguimiento(s) registrado(s)
            </small>
        @endif
    </h4>
    
    <div class="card-body">
        @if($diagnosticos->isEmpty() && $citasSeguimiento->isEmpty())
            <div class="no-seguimientos">
                <i class="fas fa-clipboard-list"></i>
                <h5 class="mt-3">No hay seguimientos registrados</h5>
                <p class="text-muted">No se encontraron registros de apreciación para este paciente.</p>
                <a href="{{ route('paciente.seguimiento', $paciente->codigo) }}" class="btn btn-primary mt-2">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al Seguimiento
                </a>
            </div>
        @else
            <form id="formApreciacion" action="{{ route('paciente.seguimiento.apreciacion.store', $paciente->codigo) }}" method="POST">
                @csrf
                
                @foreach($citasSeguimiento as $index => $cita)
                    @php
                        $diag = $diagnosticos->firstWhere('cod_cita', $cita->cod_secuencia);
                        $esUltima = ($cita->cod_secuencia == $ultimaSecuencia);
                        
                        // Determinar la cita anterior (la que está en el índice + 1 porque están ordenadas descendente)
                        $citaAnterior = null;
                        if ($index < count($citasSeguimiento) - 1) {
                            $citaAnterior = $citasSeguimiento[$index + 1];
                        }
                        
                        $fechaFormateada = \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y');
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
                                    Apreciación - Cita #{{ $cita->cod_secuencia }}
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
                                    <button type="button" class="btn btn-arrastrar-info btn-sm mr-2 arrastrar-info-apreciacion" 
                                            data-cita-actual="{{ $cita->cod_secuencia }}"
                                            data-cita-anterior="{{ $citaAnterior->cod_secuencia }}"
                                            data-fecha-anterior="{{ $fechaAnteriorFormateada }}"
                                            data-tooltip="Copiar información de la apreciación anterior ({{ $fechaAnteriorFormateada }})"
                                            title="Copiar información de la apreciación anterior">
                                        <i class="fas fa-copy mr-1"></i> Copiar info. anterior
                                    </button>
                                @endif
                                
                                <span class="badge cita-badge {{ $esUltima ? 'badge-actual' : 'badge-anterior' }}">
                                    <i class="fas {{ $esUltima ? 'fa-star' : 'fa-history' }} mr-1"></i>
                                    {{ $esUltima ? 'Cita Actual' : 'Cita Anterior' }}
                                </span>
                            </div>
                        </div>
                        
                        <input type="hidden" name="cod_cita" value="{{ $cita->cod_secuencia }}">
                        
                        <!-- Editor Quill para la apreciación general -->
                        <div id="editor-container-{{ $cita->cod_secuencia }}" 
                             class="quill-editor" 
                             style="height: 200px;">
                            {!! $diag->diagnostico_anterior ?? '' !!}
                        </div>
                        <textarea id="diagnostico_anterior_{{ $cita->cod_secuencia }}" 
                                  name="diagnostico_anterior[{{ $cita->cod_secuencia }}]" 
                                  style="display: none;">{{ $diag->diagnostico_anterior ?? '' }}</textarea>
                        
                        <!-- Sección de Diagnóstico Biomédico -->
                        <h5 class="mt-4 mb-3 text-primary"><i class="fas fa-medkit mr-2"></i>Diagnóstico Biomédico</h5>
                        <div id="diagnosticos-container-{{ $cita->cod_secuencia }}">
                            @for($i = 1; $i <= 5; $i++)
                                @php
                                    $tieneDiagnostico = $diag && isset($diag->{'b_diagnostico'.$i}) && !empty($diag->{'b_diagnostico'.$i});
                                @endphp
                                @if($tieneDiagnostico)
                                    <div class="form-group row diagnostico-item mb-3 border-bottom pb-3">
                                        <label class="col-md-2 col-form-label font-weight-bold">Diagnóstico Biomédico {{$i}}:</label>
                                        <div class="col-md-10">
                                            <div class="input-group">
                                                <input type="text" class="form-control diagnostico2-input" 
                                                    name="b2_diagnostico{{$i}}_{{ $cita->cod_secuencia }}" 
                                                    value="{{ $diag->{'b_diagnostico'.$i} }}" 
                                                    placeholder="Diagnóstico biomédico"
                                                    data-tipo="b2" data-numero="{{$i}}" data-cita="{{ $cita->cod_secuencia }}">
                                                @if($i > 1)
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-outline-danger remove-diagnostico" title="Eliminar diagnóstico">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" 
                                                        name="b2_op{{$i}}_{{ $cita->cod_secuencia }}" 
                                                        id="b2_op{{$i}}_{{ $cita->cod_secuencia }}_presuntivo" 
                                                        value="1" 
                                                        {{ $diag && $diag->{'b_op'.$i} == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="b2_op{{$i}}_{{ $cita->cod_secuencia }}_presuntivo">Presuntivo</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" 
                                                        name="b2_op{{$i}}_{{ $cita->cod_secuencia }}" 
                                                        id="b2_op{{$i}}_{{ $cita->cod_secuencia }}_definitivo" 
                                                        value="2" 
                                                        {{ $diag && $diag->{'b_op'.$i} == 2 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="b2_op{{$i}}_{{ $cita->cod_secuencia }}_definitivo">Definitivo</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endfor
                        </div>
                        
                        <!-- Botón Agregar diagnóstico biomédico - AHORA VISIBLE EN TODAS LAS CITAS -->
                        <div class="form-group row">
                            <div class="col-md-10 offset-md-2">
                                <button type="button" class="btn btn-outline-primary add-diagnostico" data-tipo="b" data-cita="{{ $cita->cod_secuencia }}">
                                    <i class="fas fa-plus-circle mr-2"></i>Agregar diagnóstico biomédico
                                </button>
                                <small class="form-text text-muted ml-2">Máximo 5 diagnósticos</small>
                            </div>
                        </div>
                        
                        <!-- Sección de Diagnóstico de Salud Mental -->
                        <h5 class="mt-5 mb-3 text-primary"><i class="fas fa-brain mr-2"></i>Diagnóstico de Salud Mental</h5>
                        <div id="salud-mental-container-{{ $cita->cod_secuencia }}">
                            @for($i = 1; $i <= 5; $i++)
                                @php
                                    $tieneDiagnostico = $diag && isset($diag->{'s_diagnostico'.$i}) && !empty($diag->{'s_diagnostico'.$i});
                                @endphp
                                @if($tieneDiagnostico)
                                    <div class="form-group row salud-mental-item mb-3 border-bottom pb-3">
                                        <label class="col-md-2 col-form-label font-weight-bold">Diagnóstico Salud Mental {{$i}}:</label>
                                        <div class="col-md-10">
                                            <div class="input-group">
                                                <input type="text" class="form-control diagnostico2-input" 
                                                    name="s2_diagnostico{{$i}}_{{ $cita->cod_secuencia }}" 
                                                    value="{{ $diag->{'s_diagnostico'.$i} }}" 
                                                    placeholder="Diagnóstico salud mental"
                                                    data-tipo="s2" data-numero="{{$i}}" data-cita="{{ $cita->cod_secuencia }}">
                                                @if($i > 1)
                                                    <div class="input-group-append">
                                                        <button type="button" class="btn btn-outline-danger remove-salud-mental" title="Eliminar diagnóstico">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" 
                                                        name="s2_op{{$i}}_{{ $cita->cod_secuencia }}" 
                                                        id="s2_op{{$i}}_{{ $cita->cod_secuencia }}_presuntivo" 
                                                        value="1" 
                                                        {{ $diag && $diag->{'s_op'.$i} == 1 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="s2_op{{$i}}_{{ $cita->cod_secuencia }}_presuntivo">Presuntivo</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" 
                                                        name="s2_op{{$i}}_{{ $cita->cod_secuencia }}" 
                                                        id="s2_op{{$i}}_{{ $cita->cod_secuencia }}_definitivo" 
                                                        value="2" 
                                                        {{ $diag && $diag->{'s_op'.$i} == 2 ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="s2_op{{$i}}_{{ $cita->cod_secuencia }}_definitivo">Definitivo</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endfor
                        </div>
                        
                        <!-- Botón Agregar diagnóstico salud mental - AHORA VISIBLE EN TODAS LAS CITAS -->
                        <div class="form-group row">
                            <div class="col-md-10 offset-md-2">
                                <button type="button" class="btn btn-outline-primary add-salud-mental" data-tipo="s" data-cita="{{ $cita->cod_secuencia }}">
                                    <i class="fas fa-plus-circle mr-2"></i>Agregar diagnóstico salud mental
                                </button>
                                <small class="form-text text-muted ml-2">Máximo 5 diagnósticos</small>
                            </div>
                        </div>
                        
                        <small class="form-text text-muted mt-2 d-block mb-3">
                            <i class="fas fa-info-circle mr-1"></i>
                            Última modificación: {{ $diag && $diag->fec_modifica ? \Carbon\Carbon::parse($diag->fec_modifica)->format('d/m/Y H:i') : 'No registrada' }}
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
                                <i class="fas fa-save mr-2"></i> Guardar Apreciación
                            </button>
                        </div>
                    </div>
                @endif
            </form>
        @endif
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ultimaSecuencia = "{{ $ultimaSecuencia }}";
    const editores = {};
    
    // Función para formatear fecha de Y-m-d a d/m/Y
    function formatearFecha(fecha) {
        if (!fecha || fecha === 'undefined') return 'desconocida';
        const partes = fecha.split('-');
        if (partes.length === 3) {
            return `${partes[2]}/${partes[1]}/${partes[0]}`;
        }
        return fecha;
    }
    
    // Inicializar editores Quill - TODOS editables
    document.querySelectorAll('.quill-editor').forEach(function(editorDiv) {
        const cita = editorDiv.id.split('editor-container-')[1];
        const textarea = document.getElementById(`diagnostico_anterior_${cita}`);
        
        const quill = new Quill(editorDiv, {
            theme: 'snow',
            modules: {
                toolbar: [
                    ['bold', 'italic', 'underline'],
                    ['blockquote', 'code-block'],
                    [{ 'header': 1 }, { 'header': 2 }],
                    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                    ['clean']
                ]
            },
            readOnly: false
        });
        
        editores[cita] = quill;
        
        // Si hay contenido en el textarea, actualizar el editor
        if (textarea && textarea.value) {
            quill.root.innerHTML = textarea.value;
        }
        
        // Actualizar textarea cuando cambia el editor
        quill.on('text-change', function() {
            if (textarea) {
                textarea.value = quill.root.innerHTML;
            }
        });
    });
    
    // Función para obtener la información de una cita específica
    function obtenerInfoCita(codCita) {
        const contenedor = document.querySelector(`.contenido-cita[data-cita="${codCita}"]`);
        if (!contenedor) return null;
        
        return {
            contenedor,
            editores: editores[codCita]
        };
    }
    
    // Función para arrastrar información de apreciación
    function arrastrarInformacionApreciacion(citaActual, citaAnterior, fechaAnterior) {
        console.log('Copiando información de cita:', citaAnterior, 'a cita:', citaActual);
        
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
        
        // Verificar si hay información para copiar
        let tieneInfo = false;
        
        // Verificar editor Quill
        if (infoAnterior.editores && infoAnterior.editores.root.innerHTML.trim() !== '' && 
            infoAnterior.editores.root.innerHTML.trim() !== '<p><br></p>') {
            tieneInfo = true;
        }
        
        // Verificar diagnósticos biomédicos
        for (let i = 1; i <= 5; i++) {
            const diagnosticoOrigen = document.querySelector(`input[name="b2_diagnostico${i}_${citaAnterior}"]`);
            if (diagnosticoOrigen && diagnosticoOrigen.value.trim() !== '') {
                tieneInfo = true;
                break;
            }
        }
        
        // Verificar diagnósticos de salud mental
        for (let i = 1; i <= 5; i++) {
            const diagnosticoOrigen = document.querySelector(`input[name="s2_diagnostico${i}_${citaAnterior}"]`);
            if (diagnosticoOrigen && diagnosticoOrigen.value.trim() !== '') {
                tieneInfo = true;
                break;
            }
        }
        
        if (!tieneInfo) {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: 'La cita anterior no tiene información para copiar.',
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#1f3156'
            });
            return;
        }
        
        // Mostrar confirmación
        Swal.fire({
            title: '¿Copiar información?',
            html: `
                <div class="text-left">
                    <p class="mb-3">Se copiará toda la información de la apreciación de la cita anterior <strong>(${fechaAnterior})</strong>:</p>
                    <ul class="text-left pl-3">
                        <li>Apreciación general (editor)</li>
                        <li>Diagnósticos biomédicos</li>
                        <li>Diagnósticos de salud mental</li>
                    </ul>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1f3156',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, copiar todo',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // 1. Copiar contenido del editor Quill
                const quillOrigen = infoAnterior.editores;
                const quillDestino = infoActual.editores;
                const textareaDestino = document.getElementById(`diagnostico_anterior_${citaActual}`);
                
                if (quillOrigen && quillDestino) {
                    const contenido = quillOrigen.root.innerHTML;
                    quillDestino.root.innerHTML = contenido;
                    
                    // Actualizar textarea hidden
                    if (textareaDestino) {
                        textareaDestino.value = contenido;
                    }
                }
                
                // 2. Copiar diagnósticos biomédicos
                for (let i = 1; i <= 5; i++) {
                    const diagnosticoOrigen = document.querySelector(`input[name="b2_diagnostico${i}_${citaAnterior}"]`);
                    const opcionOrigen = document.querySelector(`input[name="b2_op${i}_${citaAnterior}"]:checked`);
                    
                    if (diagnosticoOrigen && diagnosticoOrigen.value.trim() !== '') {
                        const diagnosticoDestino = document.querySelector(`input[name="b2_diagnostico${i}_${citaActual}"]`);
                        if (diagnosticoDestino) {
                            diagnosticoDestino.value = diagnosticoOrigen.value;
                        }
                        
                        if (opcionOrigen) {
                            const opcionDestino = document.querySelector(`input[name="b2_op${i}_${citaActual}"][value="${opcionOrigen.value}"]`);
                            if (opcionDestino) {
                                opcionDestino.checked = true;
                            }
                        }
                    }
                }
                
                // 3. Copiar diagnósticos de salud mental
                for (let i = 1; i <= 5; i++) {
                    const diagnosticoOrigen = document.querySelector(`input[name="s2_diagnostico${i}_${citaAnterior}"]`);
                    const opcionOrigen = document.querySelector(`input[name="s2_op${i}_${citaAnterior}"]:checked`);
                    
                    if (diagnosticoOrigen && diagnosticoOrigen.value.trim() !== '') {
                        const diagnosticoDestino = document.querySelector(`input[name="s2_diagnostico${i}_${citaActual}"]`);
                        if (diagnosticoDestino) {
                            diagnosticoDestino.value = diagnosticoOrigen.value;
                        }
                        
                        if (opcionOrigen) {
                            const opcionDestino = document.querySelector(`input[name="s2_op${i}_${citaActual}"][value="${opcionOrigen.value}"]`);
                            if (opcionDestino) {
                                opcionDestino.checked = true;
                            }
                        }
                    }
                }
                
                Swal.fire({
                    icon: 'success',
                    title: 'Información copiada',
                    text: `Se ha copiado la información de la apreciación de la cita del ${fechaAnterior}.`,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
    
    // Event listener para el botón de arrastrar información
    document.addEventListener('click', function(e) {
        const button = e.target.closest('.arrastrar-info-apreciacion');
        if (button) {
            e.preventDefault();
            const citaActual = button.dataset.citaActual;
            const citaAnterior = button.dataset.citaAnterior;
            const fechaAnterior = button.dataset.fechaAnterior;
            
            if (citaActual && citaAnterior) {
                arrastrarInformacionApreciacion(citaActual, citaAnterior, fechaAnterior);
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
        
        // El botón de guardar SIEMPRE debe estar visible para todas las citas
        const btnGuardar = document.getElementById('btnGuardar');
        if (btnGuardar) {
            btnGuardar.style.display = 'inline-block';
        }
        
        // Actualizar el input hidden con la cita seleccionada
        const inputCita = document.querySelector('input[name="cod_cita"]');
        if (inputCita) {
            inputCita.value = codCita;
        }
        
        console.log('Mostrando cita:', codCita);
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
    
    // Función para agregar diagnóstico con número específico
    window.agregarDiagnostico = function(tipo, cita, numeroEspecifico = null) {
        const containerId = tipo === 'b' ? `diagnosticos-container-${cita}` : `salud-mental-container-${cita}`;
        const container = document.getElementById(containerId);
        if (!container) return null;
        
        const items = container.querySelectorAll(tipo === 'b' ? '.diagnostico-item' : '.salud-mental-item');
        const totalActual = items.length;
        
        // Si se especifica un número, usarlo; si no, usar el siguiente disponible
        let nextNum = numeroEspecifico || (totalActual + 1);
        
        // Verificar que no exceda el límite de 5
        if (nextNum > 5) {
            if (!numeroEspecifico) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Límite alcanzado',
                    text: 'Máximo 5 diagnósticos permitidos',
                    confirmButtonColor: '#1f3156'
                });
            }
            return null;
        }
        
        // Verificar si ya existe un diagnóstico con ese número
        const existe = Array.from(items).some(item => {
            const input = item.querySelector('input[type="text"]');
            return input && input.name.includes(`_diagnostico${nextNum}_`);
        });
        
        if (existe && numeroEspecifico) {
            // Si ya existe y se especificó un número, actualizar el existente
            const itemExistente = Array.from(items).find(item => {
                const input = item.querySelector('input[type="text"]');
                return input && input.name.includes(`_diagnostico${nextNum}_`);
            });
            return itemExistente;
        }
        
        const tipoNombre = tipo === 'b' ? 'Biomédico' : 'Salud Mental';
        const tipoClase = tipo === 'b' ? 'diagnostico-item' : 'salud-mental-item';
        const btnClase = tipo === 'b' ? 'remove-diagnostico' : 'remove-salud-mental';
        const tipoPrefijo = tipo === 'b' ? 'b2' : 's2';
        
        const newItem = document.createElement('div');
        newItem.className = `form-group row ${tipoClase} mb-3 border-bottom pb-3`;
        newItem.innerHTML = `
            <label class="col-md-2 col-form-label font-weight-bold">Diagnóstico ${tipoNombre} ${nextNum}:</label>
            <div class="col-md-10">
                <div class="input-group">
                    <input type="text" class="form-control diagnostico2-input" 
                        name="${tipoPrefijo}_diagnostico${nextNum}_${cita}" 
                        value=""
                        placeholder="Diagnóstico ${tipoNombre}"
                        data-tipo="${tipoPrefijo}" data-numero="${nextNum}" data-cita="${cita}">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger ${btnClase}" title="Eliminar diagnóstico">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" 
                            name="${tipoPrefijo}_op${nextNum}_${cita}" 
                            id="${tipoPrefijo}_op${nextNum}_${cita}_presuntivo" 
                            value="1" checked>
                        <label class="form-check-label" for="${tipoPrefijo}_op${nextNum}_${cita}_presuntivo">Presuntivo</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" 
                            name="${tipoPrefijo}_op${nextNum}_${cita}" 
                            id="${tipoPrefijo}_op${nextNum}_${cita}_definitivo" 
                            value="2">
                        <label class="form-check-label" for="${tipoPrefijo}_op${nextNum}_${cita}_definitivo">Definitivo</label>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(newItem);
        return newItem;
    };
    
    // Agregar diagnóstico biomédico
    document.addEventListener('click', function(e) {
        if (e.target.closest('.add-diagnostico')) {
            e.preventDefault();
            const button = e.target.closest('.add-diagnostico');
            const tipo = button.dataset.tipo;
            const cita = button.dataset.cita;
            agregarDiagnostico(tipo, cita);
        }
        
        if (e.target.closest('.add-salud-mental')) {
            e.preventDefault();
            const button = e.target.closest('.add-salud-mental');
            const tipo = button.dataset.tipo;
            const cita = button.dataset.cita;
            agregarDiagnostico(tipo, cita);
        }
        
        // Eliminar diagnóstico
        if (e.target.closest('.remove-diagnostico') || e.target.closest('.remove-salud-mental')) {
            e.preventDefault();
            const button = e.target.closest('.remove-diagnostico, .remove-salud-mental');
            const item = button.closest('.diagnostico-item, .salud-mental-item');
            if (item) {
                item.remove();
            }
        }
    });
    
    // Función para abrir ventana de búsqueda
    function abrirBusquedaDiagnostico2(inputElement) {
        const tipoOriginal = inputElement.dataset.tipo;
        const numero = inputElement.dataset.numero;
        const cita = inputElement.dataset.cita;
        const termino = inputElement.value.trim();
        
        const url = "{{ route('diagnosticos.buscar') }}?tipo=" + tipoOriginal + 
                "&numero=" + numero + 
                "&cita=" + cita + 
                "&q=" + encodeURIComponent(termino);
        window.open(url, '_blank', 'width=800,height=600');
    }
    
    // Manejar Enter en los inputs de diagnóstico
    document.addEventListener('keypress', function(e) {
        if (e.target.classList.contains('diagnostico2-input') && e.which === 13) {
            e.preventDefault();
            abrirBusquedaDiagnostico2(e.target);
        }
    });
    
    // Función para actualizar diagnóstico (llamada desde la ventana de búsqueda)
    window.actualizarDiagnostico2 = function(tipo, numero, cita, codigo, nombre) {
        console.log('actualizarDiagnostico2 llamado con:', {tipo, numero, cita, codigo, nombre});
        
        // El tipo que viene puede ser 'b' o 's', necesitamos convertirlo a 'b2' o 's2'
        const tipoConPrefijo = tipo === 'b' ? 'b2' : (tipo === 's' ? 's2' : tipo);
        
        // Buscar usando el name completo
        const inputSelector = `input[name="${tipoConPrefijo}_diagnostico${numero}_${cita}"]`;
        console.log('Buscando input con selector:', inputSelector);
        
        const input = document.querySelector(inputSelector);
        
        if (input) {
            console.log('✅ Input encontrado:', input);
            input.value = `${codigo} - ${nombre}`;
            console.log('✅ Valor asignado:', input.value);
            
            // Cerrar la ventana emergente después de seleccionar
            if (window.opener && !window.opener.closed) {
                window.close();
            }
            return true;
        }
        
        // Si no se encuentra, mostrar error
        console.error('❌ Input no encontrado');
        alert(`No se pudo encontrar el campo para actualizar.\n\nTipo: ${tipoConPrefijo}, Número: ${numero}, Cita: ${cita}`);
        return false;
    };
    
    // Envío del formulario
    const formApreciacion = document.getElementById('formApreciacion');
    if (formApreciacion) {
        formApreciacion.addEventListener('submit', function(e) {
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
                    return response.json().then(err => { throw new Error(err.message || 'Error en la respuesta del servidor'); });
                }
                return response.json();
            })
            .then(data => {
                console.log('Respuesta del servidor:', data);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Apreciación';
                }
                
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Guardado',
                        text: data.message || 'Apreciación guardada correctamente',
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
                    
                    // Opcional: recargar después de guardar
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    throw new Error(data.message || 'Error al guardar');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                if (btnGuardar) {
                    btnGuardar.disabled = false;
                    btnGuardar.innerHTML = '<i class="fas fa-save mr-2"></i> Guardar Apreciación';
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
    
    // DEBUG: Mostrar información útil en consola
    console.log('=== DEBUG INFO - APRECIACIÓN ===');
    console.log('Última secuencia:', ultimaSecuencia);
    console.log('Select fecha value:', selectFecha?.value);
    console.log('Editores inicializados:', Object.keys(editores));
    console.log('Total citas:', document.querySelectorAll('.contenido-cita').length);
    
    // Mostrar todas las citas disponibles
    document.querySelectorAll('.contenido-cita').forEach((contenido, index) => {
        const citaId = contenido.dataset.cita;
        const fecha = contenido.dataset.fecha;
        const fechaFormateada = formatearFecha(fecha);
        const boton = contenido.querySelector('.arrastrar-info-apreciacion');
        
        console.log(`\nCita ${index + 1}: ID=${citaId}, Fecha=${fechaFormateada}`);
        if (boton) {
            console.log(`  - Botón copia: de cita ${boton.dataset.citaAnterior} a cita ${boton.dataset.citaActual}`);
        } else {
            console.log(`  - Sin botón de copia (es la primera/más antigua?)`);
        }
    });
});
</script>
@endsection