@extends('pacientes.historia.index')

@section('historia_title', 'Pendientes')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        .pendiente-row {
            transition: all 0.3s ease;
        }
        
        .pendiente-row:hover {
            background-color: rgba(31, 49, 86, 0.02);
        }
        
        .empty-table-message {
            text-align: center;
            padding: 2rem;
            color: var(--color-gris-oscuro);
            font-style: italic;
        }
    </style>
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-tasks mr-2"></i>Pendientes</h4>
    
    <div class="card-body">
        <form id="formPendientes" action="{{ route('paciente.historia.pendientes.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-clipboard-list mr-2"></i>Lista de Pendientes
                </h5>
            </div>
            
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle mr-2"></i>
                Registre aquí los pendientes, seguimientos o tareas médicas pendientes para este paciente.
            </div>
            
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-hover" id="tablaPendientes">
                    <thead class="thead-light">
                        <tr>
                            <th width="80%">Descripción del Pendiente</th>
                            <th width="20%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $pendientesCount = $pacientePendientes ? $pacientePendientes->count() : 0;
                        @endphp
                        
                        @if($pendientesCount > 0)
                            @foreach($pacientePendientes as $index => $pend)
                                <tr class="pendiente-row">
                                    <td>
                                        <input type="text" 
                                               name="pendientes[{{ $index }}][laboratorio]" 
                                               class="form-control"
                                               value="{{ $pend->laboratorio }}"
                                               placeholder="Ej: Solicitar exámenes, Programar cita, Seguimiento">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm eliminarFila"
                                                title="Eliminar pendiente">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <!-- Fila inicial vacía si no hay pendientes -->
                            <tr class="pendiente-row">
                                <td>
                                    <input type="text" 
                                           name="pendientes[0][laboratorio]" 
                                           class="form-control"
                                           placeholder="Ej: Solicitar exámenes, Programar cita, Seguimiento">
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFila"
                                            title="Eliminar pendiente"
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
                <button type="button" class="btn btn-outline-primary" id="agregarPendiente">
                    <i class="fas fa-plus-circle mr-2"></i> Añadir Pendiente
                </button>
                <small class="form-text text-muted d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Presione el botón para agregar más pendientes al listado.
                </small>
            </div>

            <!-- Plantilla para nuevas filas -->
            <template id="pendiente-template">
                <tr class="pendiente-row">
                    <td>
                        <input type="text" 
                               name="pendientes[X][laboratorio]" 
                               class="form-control"
                               placeholder="Ej: Solicitar exámenes, Programar cita, Seguimiento">
                    </td>
                    <td class="text-center">
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm eliminarFila"
                                title="Eliminar pendiente">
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
                        <i class="fas fa-save mr-2"></i> Guardar Pendientes
                    </button>
                </div>
            </div>
        </form>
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
    
    // Contador de pendientes
    let pendienteCounter = {{ $pendientesCount > 0 ? $pendientesCount : 1 }};
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminar() {
        const rows = $('#tablaPendientes tbody tr');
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
    
    // Agregar nueva fila de pendiente
    $('#agregarPendiente').click(function() {
        const template = document.getElementById('pendiente-template').content.cloneNode(true);
        const newRow = $(template);
        
        // Actualizar el índice X
        newRow.find('input').each(function() {
            const $el = $(this);
            if ($el.attr('name')) {
                $el.attr('name', $el.attr('name').replace('X', pendienteCounter));
            }
        });
        
        // Añadir la fila a la tabla
        const tbody = $('#tablaPendientes tbody');
        tbody.append(newRow);
        pendienteCounter++;
        
        // Actualizar botones de eliminar
        actualizarBotonesEliminar();
        
        // Enfocar el nuevo input
        newRow.find('input').focus();
    });
    
    // Eliminar fila de pendiente
    $(document).on('click', '.eliminarFila', function() {
        const row = $(this).closest('tr');
        if ($('#tablaPendientes tbody tr').length > 1) {
            Swal.fire({
                title: '¿Eliminar pendiente?',
                text: 'Esta acción no se puede deshacer',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    row.fadeOut(300, function() {
                        $(this).remove();
                        actualizarBotonesEliminar();
                        
                        // Renumerar los índices restantes
                        $('#tablaPendientes tbody tr').each(function(index) {
                            $(this).find('input').each(function() {
                                const $el = $(this);
                                if ($el.attr('name')) {
                                    const name = $el.attr('name');
                                    const newName = name.replace(/pendientes\[\d+\]/, `pendientes[${index}]`);
                                    $el.attr('name', newName);
                                }
                            });
                        });
                        
                        // Actualizar contador
                        pendienteCounter = $('#tablaPendientes tbody tr').length;
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Eliminado',
                            text: 'Pendiente eliminado de la lista',
                            timer: 1000,
                            showConfirmButton: false
                        });
                    });
                }
            });
        } else {
            Swal.fire({
                icon: 'warning',
                title: 'No se puede eliminar',
                text: 'Debe mantener al menos un pendiente',
                confirmButtonText: 'Entendido'
            });
        }
    });
    
    // Envío del formulario
    $('#formPendientes').submit(function(e) {
        e.preventDefault();
        
        // Validar que al menos un pendiente tenga descripción
        let hasValidPendiente = false;
        
        $('input[name$="[laboratorio]"]').each(function(index) {
            if ($(this).val().trim() !== '') {
                hasValidPendiente = true;
            }
        });
        
        if (!hasValidPendiente) {
            Swal.fire({
                icon: 'warning',
                title: 'Validación',
                text: 'Debe ingresar al menos un pendiente',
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Pendientes');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Pendientes guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Pendientes');
                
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