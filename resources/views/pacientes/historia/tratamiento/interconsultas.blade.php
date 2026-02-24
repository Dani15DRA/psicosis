@extends('pacientes.historia.index')

@section('historia_title', 'Interconsultas')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        .empty-table-message {
            text-align: center;
            padding: 2rem;
            color: var(--color-gris-oscuro);
        }
        
        .terapeuta-badge {
            background-color: rgba(31, 49, 86, 0.1);
            color: var(--color-primario);
            font-size: 0.8rem;
            padding: 2px 8px;
            border-radius: 10px;
        }
    </style>
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-user-md mr-2"></i>Interconsultas</h4>
    
    <div class="card-body">
        <form id="formInterconsultas" action="{{ route('paciente.historia.interconsultas.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-users mr-2"></i>Interconsultas Solicitadas
                </h5>
            </div>
            
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-hover" id="tablaInterconsultas">
                    <thead class="thead-light">
                        <tr>
                            <th width="30%">Especialidad</th>
                            <th width="30%">Nombre del Especialista</th>
                            <th width="30%">Motivo de Interconsulta</th>
                            <th width="10%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $interconsultasCount = $pacienteInterconsultas ? $pacienteInterconsultas->count() : 0;
                        @endphp
                        
                        @if($interconsultasCount > 0)
                            @foreach($pacienteInterconsultas as $index => $inter)
                                <tr class="interconsulta-row">
                                    <td>
                                        <div class="input-group">
                                            <input type="text" 
                                                   name="interconsultas[{{ $index }}][terapeuta]" 
                                                   class="form-control"
                                                   value="{{ $inter->terapeuta }}"
                                                   placeholder="Especialidad (ej: Cardiología)">
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" 
                                               name="interconsultas[{{ $index }}][terapeuta_externo]" 
                                               class="form-control"
                                               value="{{ $inter->terapeuta_externo }}"
                                               placeholder="Nombre del especialista">
                                    </td>
                                    <td>
                                        <textarea name="interconsultas[{{ $index }}][pregunta]" 
                                                  class="form-control" 
                                                  rows="2"
                                                  placeholder="Motivo de la interconsulta...">{{ $inter->pregunta }}</textarea>
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm eliminarFila"
                                                title="Eliminar interconsulta">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <!-- Fila inicial vacía si no hay interconsultas -->
                            <tr class="interconsulta-row">
                                <td>
                                    <div class="input-group">
                                        <input type="text" 
                                               name="interconsultas[0][terapeuta]" 
                                               class="form-control"
                                               placeholder="Especialidad (ej: Cardiología)">
                                    </div>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="interconsultas[0][terapeuta_externo]" 
                                           class="form-control"
                                           placeholder="Nombre del especialista">
                                </td>
                                <td>
                                    <textarea name="interconsultas[0][pregunta]" 
                                              class="form-control" 
                                              rows="2"
                                              placeholder="Motivo de la interconsulta..."></textarea>
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFila"
                                            title="Eliminar interconsulta"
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
                <button type="button" class="btn btn-outline-primary" id="agregarInterconsulta">
                    <i class="fas fa-plus-circle mr-2"></i> Añadir Interconsulta
                </button>
                <small class="form-text text-muted d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Agregue las interconsultas solicitadas a otros especialistas.
                </small>
            </div>

            <!-- Plantilla para nuevas filas -->
            <template id="interconsulta-template">
                <tr class="interconsulta-row">
                    <td>
                        <div class="input-group">
                            <input type="text" 
                                   name="interconsultas[X][terapeuta]" 
                                   class="form-control"
                                   placeholder="Especialidad (ej: Cardiología)">
                        </div>
                    </td>
                    <td>
                        <input type="text" 
                               name="interconsultas[X][terapeuta_externo]" 
                               class="form-control"
                               placeholder="Nombre del especialista">
                    </td>
                    <td>
                        <textarea name="interconsultas[X][pregunta]" 
                                  class="form-control" 
                                  rows="2"
                                  placeholder="Motivo de la interconsulta..."></textarea>
                    </td>
                    <td class="text-center">
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm eliminarFila"
                                title="Eliminar interconsulta">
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
                        <i class="fas fa-save mr-2"></i> Guardar Interconsultas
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
    
    // Contador de interconsultas
    let interconsultaCounter = {{ $interconsultasCount > 0 ? $interconsultasCount : 1 }};
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminar() {
        const rows = $('#tablaInterconsultas tbody tr');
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
    
    // Agregar nueva fila de interconsulta
    $('#agregarInterconsulta').click(function() {
        const template = document.getElementById('interconsulta-template').content.cloneNode(true);
        const newRow = $(template);
        
        // Actualizar el índice X
        newRow.find('input, textarea').each(function() {
            const $el = $(this);
            if ($el.attr('name')) {
                $el.attr('name', $el.attr('name').replace('X', interconsultaCounter));
            }
        });
        
        // Añadir la fila a la tabla
        const tbody = $('#tablaInterconsultas tbody');
        tbody.append(newRow);
        interconsultaCounter++;
        
        // Actualizar botones de eliminar
        actualizarBotonesEliminar();
    });
    
    // Eliminar fila de interconsulta
    $(document).on('click', '.eliminarFila', function() {
        const row = $(this).closest('tr');
        if ($('#tablaInterconsultas tbody tr').length > 1) {
            Swal.fire({
                title: '¿Eliminar interconsulta?',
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
                        $('#tablaInterconsultas tbody tr').each(function(index) {
                            $(this).find('input, textarea').each(function() {
                                const $el = $(this);
                                if ($el.attr('name')) {
                                    const name = $el.attr('name');
                                    const newName = name.replace(/interconsultas\[\d+\]/, `interconsultas[${index}]`);
                                    $el.attr('name', newName);
                                }
                            });
                        });
                        
                        // Actualizar contador
                        interconsultaCounter = $('#tablaInterconsultas tbody tr').length;
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Eliminado',
                            text: 'Interconsulta eliminada de la lista',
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
                text: 'Debe mantener al menos una interconsulta',
                confirmButtonText: 'Entendido'
            });
        }
    });
    
    // Envío del formulario
    $('#formInterconsultas').submit(function(e) {
        e.preventDefault();
        
        // Validar que al menos una interconsulta tenga especialidad
        let hasValidInterconsulta = false;
        
        $('input[name$="[terapeuta]"]').each(function(index) {
            if ($(this).val().trim() !== '') {
                hasValidInterconsulta = true;
            }
        });
        
        if (!hasValidInterconsulta) {
            Swal.fire({
                icon: 'warning',
                title: 'Validación',
                text: 'Debe ingresar al menos una especialidad',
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Interconsultas');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Interconsultas guardadas correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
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
});
</script>
@endsection