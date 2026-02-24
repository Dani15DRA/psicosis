@extends('pacientes.historia.index')

@section('historia_title', 'Medicamentos')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-pills mr-2"></i>Medicamentos</h4>
    
    <div class="card-body">
        <form id="formMedicamentos" action="{{ route('paciente.historia.medicamentos.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-prescription-bottle-alt mr-2"></i>Medicamentos Recetados
                </h5>
                <a href="{{ route('paciente.imprimirMedicamentos', ['id' => $paciente->codigo, 'cita' => $primeraCita]) }}" 
                                   class="btn btn-primary btn-sm" 
                                   target="_blank"
                                   title="Imprimir medicamentos de esta cita">
                                    <i class="fas fa-print mr-1"></i> Imprimir
                                </a>
            </div>
            
            <!-- Datalist de medicamentos disponibles (para sugerencias) -->
            <datalist id="medicamentos-lista">
                @foreach($medicamentosDisponibles as $med)
                    <option value="{{ $med->medicamento }}">
                @endforeach
            </datalist>
            
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-hover" id="tablaMedicamentos">
                    <thead class="thead-light">
                        <tr>
                            <th width="40%">Medicamento</th>
                            <th width="25%">Cantidad</th>
                            <th width="25%">Observaciones</th>
                            <th width="10%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($pacienteMedicamentos->count() > 0)
                            @foreach($pacienteMedicamentos as $index => $med)
                                <tr class="medicamento-row">
                                    <td>
                                        <div class="input-group">
                                            <input type="text" 
                                                   name="medicamentos[{{ $index }}][medicamento]" 
                                                   class="form-control medicamento-input"
                                                   value="{{ $med->medicamento }}"
                                                   list="medicamentos-lista"
                                                   placeholder="Escriba o seleccione un medicamento"
                                                   autocomplete="off"
                                                   data-lista="medicamentos-lista">
                                            <div class="input-group-append">
                                                <button type="button" 
                                                        class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                        title="Ver sugerencias de medicamentos"
                                                        data-target="medicamentos-lista">
                                                    <i class="fas fa-list"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" 
                                               name="medicamentos[{{ $index }}][cantidad]" 
                                               class="form-control"
                                               value="{{ $med->cantidad }}"
                                               placeholder="Cantidad">
                                    </td>
                                    <td>
                                        <input type="text" 
                                               name="medicamentos[{{ $index }}][observaciones]" 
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
                                               name="medicamentos[0][medicamento]" 
                                               class="form-control medicamento-input"
                                               list="medicamentos-lista"
                                               placeholder="Escriba o seleccione un medicamento"
                                               autocomplete="off"
                                               data-lista="medicamentos-lista">
                                        <div class="input-group-append">
                                            <button type="button" 
                                                    class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                                    title="Ver sugerencias de medicamentos"
                                                    data-target="medicamentos-lista">
                                                <i class="fas fa-list"></i>
                                            </button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" 
                                           name="medicamentos[0][cantidad]" 
                                           class="form-control"
                                           placeholder="Cantidad">
                                </td>
                                <td>
                                    <input type="text" 
                                           name="medicamentos[0][observaciones]" 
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

            <div class="form-group text-center mb-4">
                <button type="button" class="btn btn-outline-primary" id="agregarMedicamento">
                    <i class="fas fa-plus-circle mr-2"></i> Añadir Medicamento
                </button>
                <small class="form-text text-muted d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Escriba libremente o seleccione de las sugerencias. Los medicamentos se guardarán en la primera cita del paciente.
                </small>
            </div>

            <!-- Plantilla para nuevas filas -->
            <template id="medicamento-template">
                <tr class="medicamento-row">
                    <td>
                        <div class="input-group">
                            <input type="text" 
                                   name="medicamentos[X][medicamento]" 
                                   class="form-control medicamento-input"
                                   list="medicamentos-lista"
                                   placeholder="Escriba o seleccione un medicamento"
                                   autocomplete="off"
                                   data-lista="medicamentos-lista">
                            <div class="input-group-append">
                                <button type="button" 
                                        class="btn btn-outline-secondary btn-sm mostrar-sugerencias"
                                        title="Ver sugerencias de medicamentos"
                                        data-target="medicamentos-lista">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                        </div>
                    </td>
                    <td>
                        <input type="text" 
                               name="medicamentos[X][cantidad]" 
                               class="form-control"
                               placeholder="Cantidad">
                    </td>
                    <td>
                        <input type="text" 
                               name="medicamentos[X][observaciones]" 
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

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Medicamentos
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
<script>
$(document).ready(function() {
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Contador de medicamentos
    let medicamentoCounter = {{ $pacienteMedicamentos->count() > 0 ? $pacienteMedicamentos->count() : 1 }};
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminar() {
        const rows = $('#tablaMedicamentos tbody tr');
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
    
    // Agregar nueva fila de medicamento
    $('#agregarMedicamento').click(function() {
        const template = document.getElementById('medicamento-template').content.cloneNode(true);
        const newRow = $(template);
        
        // Actualizar el índice X
        newRow.find('input, textarea').each(function() {
            const $el = $(this);
            if ($el.attr('name')) {
                $el.attr('name', $el.attr('name').replace('X', medicamentoCounter));
            }
        });
        
        $('#tablaMedicamentos tbody').append(newRow);
        medicamentoCounter++;
        
        // Actualizar botones de eliminar
        actualizarBotonesEliminar();
        
        // Hacer scroll suave a la nueva fila
        $('html, body').animate({
            scrollTop: newRow.offset().top - 100
        }, 300);
    });
    
    // Eliminar fila de medicamento
    $(document).on('click', '.eliminarFila', function() {
        const row = $(this).closest('tr');
        if ($('#tablaMedicamentos tbody tr').length > 1) {
            row.fadeOut(300, function() {
                $(this).remove();
                actualizarBotonesEliminar();
                
                // Renumerar los índices restantes
                $('#tablaMedicamentos tbody tr').each(function(index) {
                    $(this).find('input, textarea').each(function() {
                        const $el = $(this);
                        if ($el.attr('name')) {
                            const name = $el.attr('name');
                            const newName = name.replace(/medicamentos\[\d+\]/, `medicamentos[${index}]`);
                            $el.attr('name', newName);
                        }
                    });
                });
                
                // Actualizar contador
                medicamentoCounter = $('#tablaMedicamentos tbody tr').length;
            });
        }
    });
    
    // Variables para el modal de sugerencias
    let inputActivo = null;
    
    // Mostrar modal con sugerencias
    $(document).on('click', '.mostrar-sugerencias', function() {
        const targetList = $(this).data('target');
        inputActivo = $(this).closest('.input-group').find('.medicamento-input');
        
        // Filtrar y mostrar sugerencias
        filtrarSugerencias('');
        
        // Mostrar modal
        $('#modalSugerencias').modal('show');
        
        // Enfocar el campo de búsqueda
        setTimeout(() => {
            $('#buscarMedicamentoModal').focus();
        }, 300);
    });
    
    // Filtrar sugerencias en el modal
    $('#buscarMedicamentoModal').on('input', function() {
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
        $('#buscarMedicamentoModal').val('');
        filtrarSugerencias('');
    });
    
    // Permitir escribir libremente - el datalist solo sugiere, no limita
    // Esto ya está funcionando por defecto con el atributo "list" en el input
    
    // Función para auto-sugerir mientras escribe (opcional, mejora UX)
    $(document).on('input', '.medicamento-input', function() {
        // Aquí puedes agregar lógica de auto-sugerencia si lo deseas
        // Pero no es necesario ya que el datalist funciona automáticamente
    });
    
    // Envío del formulario
    $('#formMedicamentos').submit(function(e) {
        e.preventDefault();
        
        // Validar que al menos un medicamento tenga nombre
        let hasValidMedicamento = false;
        let medicamentosVacios = [];
        
        $('.medicamento-input').each(function(index) {
            if ($(this).val().trim() !== '') {
                hasValidMedicamento = true;
            } else {
                medicamentosVacios.push(index + 1);
            }
        });
        
        
        
        // Advertencia si hay filas con medicamento vacío pero con observaciones
        $('.medicamento-row').each(function(index) {
            const medicamento = $(this).find('.medicamento-input').val().trim();
            const observaciones = $(this).find('input[name*="observaciones"]').val().trim();
            
            if (observaciones !== '' && medicamento === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Medicamento sin nombre',
                    text: 'La fila ' + (index + 1) + ' tiene observaciones pero no tiene nombre de medicamento. ¿Desea continuar?',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, continuar',
                    cancelButtonText: 'No, corregir'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        $(this).find('.medicamento-input').focus();
                        return;
                    }
                });
            }
        });
        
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Medicamentos');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Medicamentos guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Medicamentos');
                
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