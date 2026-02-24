@extends('pacientes.historia.index')

@section('historia_title', 'Estudios')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        .empty-table-message {
            text-align: center;
            padding: 2rem;
            color: var(--color-gris-oscuro);
        }
    </style>
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-file-medical-alt mr-2"></i>Estudios Externos</h4>
    
    <div class="card-body">
        <form id="formEstudios" action="{{ route('paciente.historia.estudios.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-file-medical mr-2"></i>Estudios Externos Solicitados
                </h5>
                <a href="{{ route('paciente.imprimirEstudios', ['id' => $paciente->codigo, 'cita' => $primeraCita]) }}" 
                    class="btn btn-primary btn-sm" 
                    target="_blank"
                    title="Imprimir estudios externos de esta cita">
                    <i class="fas fa-print mr-1"></i> Imprimir
                </a>
            </div>
            
            <!-- Datalist de estudios disponibles -->
            <datalist id="estudios-lista">
                @foreach($estudiosDisponibles as $estudio)
                    <option value="{{ $estudio->estudio }}">
                @endforeach
            </datalist>
            
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-hover" id="tablaEstudios">
                    <thead class="thead-light">
                        <tr>
                            <th width="45%">Estudio</th>
                            <th width="45%">Observaciones</th>
                            <th width="10%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $estudiosCount = $pacienteEstudios ? $pacienteEstudios->count() : 0;
                        @endphp
                        
                        @if($estudiosCount > 0)
                            @foreach($pacienteEstudios as $index => $est)
                                <tr class="estudio-row">
                                    <td>
                                        <div class="input-group">
                                            <input type="text" 
                                                   name="estudios[{{ $index }}][estudio]" 
                                                   class="form-control estudio-input"
                                                   value="{{ $est->estudio }}"
                                                   list="estudios-lista"
                                                   placeholder="Escriba o seleccione un estudio"
                                                   autocomplete="off"
                                                   data-lista="estudios-lista">
                                            <div class="input-group-append">
                                                <button type="button" 
                                                        class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                        title="Ver sugerencias de estudios"
                                                        data-target="estudios-lista">
                                                    <i class="fas fa-list"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" 
                                               name="estudios[{{ $index }}][observaciones]" 
                                               class="form-control"
                                               value="{{ $est->observaciones }}"
                                               placeholder="Indicaciones, lugar, etc...">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm eliminarFila"
                                                title="Eliminar estudio">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <!-- Fila inicial vacía si no hay estudios -->
                            <tr class="estudio-row">
                                <td>
                                    <div class="input-group">
                                        <input type="text" 
                                               name="estudios[0][estudio]" 
                                               class="form-control estudio-input"
                                               list="estudios-lista"
                                               placeholder="Escriba o seleccione un estudio"
                                               autocomplete="off"
                                               data-lista="estudios-lista">
                                        <div class="input-group-append">
                                            <button type="button" 
                                                    class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                    title="Ver sugerencias de estudios"
                                                    data-target="estudios-lista">
                                                <i class="fas fa-list"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="estudios[0][observaciones]" 
                                           class="form-control"
                                           placeholder="Indicaciones, lugar, etc...">
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFila"
                                            title="Eliminar estudio"
                                            disabled>
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="form-group text-center mb-4">
                <button type="button" class="btn btn-outline-primary" id="agregarEstudio">
                    <i class="fas fa-plus-circle mr-2"></i> Añadir Estudio
                </button>
                <small class="form-text text-muted d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Escriba libremente o seleccione de las sugerencias.
                </small>
            </div>

            <!-- Plantilla para nuevas filas -->
            <template id="estudio-template">
                <tr class="estudio-row">
                    <td>
                        <div class="input-group">
                            <input type="text" 
                                   name="estudios[X][estudio]" 
                                   class="form-control estudio-input"
                                   list="estudios-lista"
                                   placeholder="Escriba o seleccione un estudio"
                                   autocomplete="off"
                                   data-lista="estudios-lista">
                            <div class="input-group-append">
                                <button type="button" 
                                        class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                        title="Ver sugerencias de estudios"
                                        data-target="estudios-lista">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </td>
                    <td>
                        <input type="text" 
                               name="estudios[X][observaciones]" 
                               class="form-control"
                               placeholder="Indicaciones, lugar, etc...">
                    </td>
                    <td class="text-center">
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm eliminarFila"
                                title="Eliminar estudio">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            </template>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Estudios
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal para mostrar sugerencias -->
<div class="modal fade" id="modalSugerencias" tabindex="-1" role="dialog" aria-labelledby="modalSugerenciasLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalSugerenciasLabel">
                    <i class="fas fa-file-medical mr-2"></i>Estudios Disponibles
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <input type="text" id="buscarEstudioModal" class="form-control" placeholder="Buscar estudio...">
                </div>
                <div class="list-group" id="lista-sugerencias" style="max-height: 400px; overflow-y: auto;">
                    @foreach($estudiosDisponibles as $estudio)
                        <a href="javascript:void(0)" 
                           class="list-group-item list-group-item-action sugerencia-item"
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
$(document).ready(function() {
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Contador de estudios
    let estudioCounter = {{ $estudiosCount > 0 ? $estudiosCount : 1 }};
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminar() {
        const rows = $('#tablaEstudios tbody tr');
        rows.each(function(index) {
            const deleteBtn = $(this).find('.eliminarFila');
            if (rows.length === 1) {
                deleteBtn.prop('disabled', true).addClass('disabled');
            } else {
                deleteBtn.prop('disabled', false).removeClass('disabled');
            }
        });
    }
    
    // Inicializar botones de eliminar
    actualizarBotonesEliminar();
    
    // Agregar nueva fila de estudio
    $('#agregarEstudio').click(function() {
        const template = document.getElementById('estudio-template').content.cloneNode(true);
        const newRow = $(template);
        
        // Actualizar el índice X
        newRow.find('input, textarea').each(function() {
            const $el = $(this);
            if ($el.attr('name')) {
                $el.attr('name', $el.attr('name').replace('X', estudioCounter));
            }
        });
        
        // Añadir la fila a la tabla
        const tbody = $('#tablaEstudios tbody');
        tbody.append(newRow);
        estudioCounter++;
        
        // Actualizar botones de eliminar
        actualizarBotonesEliminar();
    });
    
    // Eliminar fila de estudio
    $(document).on('click', '.eliminarFila', function() {
        const row = $(this).closest('tr');
        if ($('#tablaEstudios tbody tr').length > 1) {
            row.fadeOut(300, function() {
                $(this).remove();
                actualizarBotonesEliminar();
                
                // Renumerar los índices restantes
                $('#tablaEstudios tbody tr').each(function(index) {
                    $(this).find('input, textarea').each(function() {
                        const $el = $(this);
                        if ($el.attr('name')) {
                            const name = $el.attr('name');
                            const newName = name.replace(/estudios\[\d+\]/, `estudios[${index}]`);
                            $el.attr('name', newName);
                        }
                    });
                });
                
                // Actualizar contador
                estudioCounter = $('#tablaEstudios tbody tr').length;
            });
        }
    });
    
    // Variables para el modal de sugerencias
    let inputActivo = null;
    
    // Mostrar modal con sugerencias
    $(document).on('click', '.mostrar-sugerencias', function() {
        const targetList = $(this).data('target');
        inputActivo = $(this).closest('.input-group').find('.estudio-input');
        
        // Filtrar y mostrar sugerencias
        filtrarSugerencias('');
        
        // Mostrar modal
        $('#modalSugerencias').modal('show');
        
        // Enfocar el campo de búsqueda
        setTimeout(() => {
            $('#buscarEstudioModal').focus();
        }, 300);
    });
    
    // Filtrar sugerencias en el modal
    $('#buscarEstudioModal').on('input', function() {
        const termino = $(this).val().toLowerCase();
        filtrarSugerencias(termino);
    });
    
    function filtrarSugerencias(termino) {
        $('.sugerencia-item').each(function() {
            const texto = $(this).text().toLowerCase();
            if (texto.includes(termino)) {
                $(this).show();
            } else {
                $(this).hide();
            }
        });
    }
    
    // Seleccionar sugerencia del modal
    $(document).on('click', '.sugerencia-item', function() {
        const valor = $(this).data('valor');
        if (inputActivo) {
            inputActivo.val(valor);
            $('#modalSugerencias').modal('hide');
            inputActivo.focus();
            inputActivo = null;
        }
    });
    
    // Limpiar input activo al cerrar modal
    $('#modalSugerencias').on('hidden.bs.modal', function() {
        inputActivo = null;
        $('#buscarEstudioModal').val('');
        filtrarSugerencias('');
    });
    
    // Envío del formulario
    $('#formEstudios').submit(function(e) {
        e.preventDefault();
        
        // Validar que al menos un estudio tenga nombre
        let hasValidEstudio = false;
        
        $('.estudio-input').each(function(index) {
            if ($(this).val().trim() !== '') {
                hasValidEstudio = true;
            }
        });
        
        if (!hasValidEstudio) {
            Swal.fire({
                icon: 'warning',
                title: 'Validación',
                text: 'Debe ingresar al menos un estudio',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardar');
        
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
                    text: response.message || 'Estudios guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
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
});
</script>
@endsection