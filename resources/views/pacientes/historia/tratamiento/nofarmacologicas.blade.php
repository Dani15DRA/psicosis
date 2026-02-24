@extends('pacientes.historia.index')

@section('historia_title', 'No Farmacológicas')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        .no-farmacologico-row {
            transition: all 0.3s ease;
        }
        
        .no-farmacologico-row:hover {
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
    <h4 class="mb-0 tab-titulo"><i class="fas fa-pills mr-2"></i>Tratamientos No Farmacológicos</h4>
    
    <div class="card-body">
        <form id="formNoFarmacologicas" action="{{ route('paciente.historia.nofarmacologicas.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-procedures mr-2"></i>Tratamientos y Terapias No Farmacológicas
                </h5>
            </div>
            
            <div class="alert alert-info mb-4">
                <i class="fas fa-info-circle mr-2"></i>
                Ingrese aquí los tratamientos, terapias o intervenciones que no involucren medicamentos (ej: fisioterapia, terapia ocupacional, psicoterapia, etc.)
            </div>
            
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-hover" id="tablaNoFarmacologicos">
                    <thead class="thead-light">
                        <tr>
                            <th width="80%">Tratamiento/Terapia No Farmacológica</th>
                            <th width="20%" class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $noFarmacologicosCount = $pacienteNoFarmacologicos ? $pacienteNoFarmacologicos->count() : 0;
                        @endphp
                        
                        @if($noFarmacologicosCount > 0)
                            @foreach($pacienteNoFarmacologicos as $index => $noFarm)
                                <tr class="no-farmacologico-row">
                                    <td>
                                        <input type="text" 
                                               name="nofarmacologicos[{{ $index }}][laboratorio]" 
                                               class="form-control"
                                               value="{{ $noFarm->laboratorio }}"
                                               placeholder="Ej: Fisioterapia respiratoria, Terapia ocupacional, Psicoterapia cognitivo-conductual">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-sm eliminarFila"
                                                title="Eliminar tratamiento">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <!-- Fila inicial vacía si no hay tratamientos -->
                            <tr class="no-farmacologico-row">
                                <td>
                                    <input type="text" 
                                           name="nofarmacologicos[0][laboratorio]" 
                                           class="form-control"
                                           placeholder="Ej: Fisioterapia respiratoria, Terapia ocupacional, Psicoterapia cognitivo-conductual">
                                </td>
                                <td class="text-center">
                                    <button type="button" 
                                            class="btn btn-outline-danger btn-sm eliminarFila"
                                            title="Eliminar tratamiento"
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
                <button type="button" class="btn btn-outline-primary" id="agregarNoFarmacologico">
                    <i class="fas fa-plus-circle mr-2"></i> Añadir Tratamiento No Farmacológico
                </button>
                <small class="form-text text-muted d-block mt-2">
                    <i class="fas fa-info-circle mr-1"></i>
                    Presione el botón para agregar más tratamientos no farmacológicos al listado.
                </small>
            </div>

            <!-- Plantilla para nuevas filas -->
            <template id="noFarmacologico-template">
                <tr class="no-farmacologico-row">
                    <td>
                        <input type="text" 
                               name="nofarmacologicos[X][laboratorio]" 
                               class="form-control"
                               placeholder="Ej: Fisioterapia respiratoria, Terapia ocupacional, Psicoterapia cognitivo-conductual">
                    </td>
                    <td class="text-center">
                        <button type="button" 
                                class="btn btn-outline-danger btn-sm eliminarFila"
                                title="Eliminar tratamiento">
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
                        <i class="fas fa-save mr-2"></i> Guardar No Farmacológicos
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
    
    // Contador de tratamientos
    let noFarmacologicoCounter = {{ $noFarmacologicosCount > 0 ? $noFarmacologicosCount : 1 }};
    
    // Función para actualizar botones de eliminar
    function actualizarBotonesEliminar() {
        const rows = $('#tablaNoFarmacologicos tbody tr');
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
    
    // Agregar nueva fila de tratamiento
    $('#agregarNoFarmacologico').click(function() {
        const template = document.getElementById('noFarmacologico-template').content.cloneNode(true);
        const newRow = $(template);
        
        // Actualizar el índice X
        newRow.find('input').each(function() {
            const $el = $(this);
            if ($el.attr('name')) {
                $el.attr('name', $el.attr('name').replace('X', noFarmacologicoCounter));
            }
        });
        
        // Añadir la fila a la tabla
        const tbody = $('#tablaNoFarmacologicos tbody');
        tbody.append(newRow);
        noFarmacologicoCounter++;
        
        // Actualizar botones de eliminar
        actualizarBotonesEliminar();
        
        // Enfocar el nuevo input
        newRow.find('input').focus();
    });
    
    // Eliminar fila de tratamiento
    $(document).on('click', '.eliminarFila', function() {
        const row = $(this).closest('tr');
        if ($('#tablaNoFarmacologicos tbody tr').length > 1) {
            Swal.fire({
                title: '¿Eliminar tratamiento?',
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
                        $('#tablaNoFarmacologicos tbody tr').each(function(index) {
                            $(this).find('input').each(function() {
                                const $el = $(this);
                                if ($el.attr('name')) {
                                    const name = $el.attr('name');
                                    const newName = name.replace(/nofarmacologicos\[\d+\]/, `nofarmacologicos[${index}]`);
                                    $el.attr('name', newName);
                                }
                            });
                        });
                        
                        // Actualizar contador
                        noFarmacologicoCounter = $('#tablaNoFarmacologicos tbody tr').length;
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Eliminado',
                            text: 'Tratamiento eliminado de la lista',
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
                text: 'Debe mantener al menos un tratamiento',
                confirmButtonText: 'Entendido'
            });
        }
    });
    
    // Envío del formulario
    $('#formNoFarmacologicas').submit(function(e) {
        e.preventDefault();
        
        // Validar que al menos un tratamiento tenga contenido
        let hasValidTratamiento = false;
        
        $('input[name$="[laboratorio]"]').each(function(index) {
            if ($(this).val().trim() !== '') {
                hasValidTratamiento = true;
            }
        });
        
        if (!hasValidTratamiento) {
            Swal.fire({
                icon: 'warning',
                title: 'Validación',
                text: 'Debe ingresar al menos un tratamiento no farmacológico',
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar No Farmacológicos');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Tratamientos no farmacológicos guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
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
});
</script>
@endsection