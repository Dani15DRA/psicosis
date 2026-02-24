@extends('pacientes.historia.index')

@section('historia_title', 'Laboratorios')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        .select2-container--bootstrap-5 .select2-selection {
            height: 38px;
            min-height: 38px;
            display: flex;
            align-items: center;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .select2-container--bootstrap-5 .select2-selection--single {
            padding: 0.375rem 0.75rem;
            background-color: #fff;
        }
        
        .select2-container--bootstrap-5 .select2-selection:focus {
            border-color: var(--color-primario);
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(31, 49, 86, 0.25);
        }
        
        .select2-container--bootstrap-5 .select2-selection__arrow {
            height: 36px;
            right: 8px;
        }
        
        .select2-container--bootstrap-5 .select2-dropdown {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: var(--color-primario);
            color: white;
        }
        
        .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.375rem 0.75rem;
        }
        
        .select2-container--bootstrap-5 .select2-selection__clear {
            color: #6c757d;
            margin-right: 25px;
        }
        
        .select2-container--bootstrap-5 .select2-selection__clear:hover {
            color: #dc3545;
        }
        
        .card .card {
            border: 1px solid rgba(0, 0, 0, 0.125);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        
        .table th {
            background-color: var(--color-gris-claro);
            color: var(--color-secundario);
            font-weight: 600;
            border-bottom: 1px solid var(--color-gris-medio);
        }
        
        .card-title {
            color: var(--color-primario);
            font-weight: 600;
        }
        
        .categoria-text {
            font-size: 0.9rem;
            color: var(--color-gris-oscuro);
        }
    </style> 
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-flask mr-2"></i>Laboratorios</h4>
    
    <div class="card-body">
        <form id="formLaboratorio" action="{{ route('paciente.historia.laboratorio.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 text-primary">
                    <i class="fas fa-vial mr-2"></i>Pruebas de Laboratorio
                </h5>
                <a href="{{ route('paciente.imprimirLab', ['id' => $paciente->codigo, 'cita' => $primeraCita]) }}" 
                    class="btn btn-primary btn-sm" 
                    target="_blank"
                    title="Imprimir laboratorios de esta cita">
                    <i class="fas fa-print mr-1"></i> Imprimir
                </a>
            </div>
            
            <!-- Selección de categoría -->
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title text-primary">
                                <i class="fas fa-layer-group mr-2"></i>Agregar por Categoría
                            </h6>
                            <div class="form-group mb-3">
                                <label class="form-label">Seleccione una categoría:</label>
                                <select id="categoriaSelect" class="js-example-basic-single form-control">
                                    <option value="">Seleccione una categoría</option>
                                    @foreach($categoria as $cat)
                                        <option value="{{ $cat->cat_cod }}">{{ $cat->cat_descripcion }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" class="btn btn-outline-primary w-100" id="agregarPorCategoria">
                                <i class="fas fa-layer-group mr-2"></i> Agregar laboratorios de categoría
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-title text-primary">
                                <i class="fas fa-plus-circle mr-2"></i>Agregar Individualmente
                            </h6>
                            <div class="form-group mb-3">
                                <label class="form-label">Buscar laboratorio:</label>
                                <select id="laboratorioSelect" class="js-example-basic-single form-control">
                                    <option value="">Seleccione un laboratorio</option>
                                    @foreach($laboratorio as $lab)
                                        @php
                                            $categoriaLab = $lab->categoria ? $lab->categoria->cat_descripcion : 'Sin categoría';
                                        @endphp
                                        <option value="{{ $lab->lab_cod }}" 
                                                data-descripcion="{{ $lab->lab_descripcion }}"
                                                data-categoria="{{ $categoriaLab }}">
                                            {{ $lab->lab_descripcion }} 
                                            @if($lab->categoria)
                                                ({{ $lab->categoria->cat_descripcion }})
                                            @else
                                                (Sin categoría)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="button" class="btn btn-primary w-100" id="agregarLaboratorioIndividual">
                                <i class="fas fa-plus-circle mr-2"></i> Agregar laboratorio individual
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de laboratorios -->
            <div class="card">
                <div class="card-header bg-light">
                    <h6 class="mb-0">
                        <i class="fas fa-list-alt mr-2"></i>Pruebas de Laboratorio Seleccionadas
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="tablaLaboratorios">
                            <thead class="thead-light">
                                <tr>
                                    <th>Prueba Laboratorio</th>
                                    <th>Categoría</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pacienteLaboratorio as $index => $lab)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="laboratorios[{{ $index }}][lab_cod]" value="{{ $lab->lab_cod }}">
                                            <input type="hidden" name="laboratorios[{{ $index }}][laboratorio]" value="{{ $lab->laboratorio }}">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-vial mr-2 text-primary"></i>
                                                <span>{{ $lab->laboratorio }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <input type="hidden" name="laboratorios[{{ $index }}][categoria]" value="{{ $lab->cat_descripcion }}">
                                            <span class="categoria-text">{{ $lab->cat_descripcion }}</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-outline-danger btn-sm eliminarFila">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Laboratorios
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
    // Inicializar Select2 con configuración adecuada
    function initSelect2() {
        $('.js-example-basic-single').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Seleccionar',
            allowClear: true,
            minimumInputLength: 0
        });
    }

    initSelect2();

    // Variables globales
    let index = {{ $pacienteLaboratorio->count() }};

    // Agregar laboratorios por categoría
    $('#agregarPorCategoria').click(function() {
        const selectCategoria = $('#categoriaSelect');
        const catCod = selectCategoria.val();
        const catDescripcion = selectCategoria.find('option:selected').text();

        if (!catCod) {
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione categoría',
                text: 'Por favor, seleccione una categoría primero',
                confirmButtonText: 'Entendido'
            });
            return;
        }

        fetch(`/laboratorios/categoria/${catCod}`)
            .then(res => res.json())
            .then(labs => {
                const tbody = $('#tablaLaboratorios tbody');
                let agregados = 0;

                labs.forEach(lab => {
                    // Evitar duplicados
                    const yaExiste = $(`input[name$="[lab_cod]"][value="${lab.lab_cod}"]`).length > 0;
                    if (yaExiste) return;

                    const fila = `
                        <tr>
                            <td>
                                <input type="hidden" name="laboratorios[${index}][lab_cod]" value="${lab.lab_cod}">
                                <input type="hidden" name="laboratorios[${index}][laboratorio]" value="${lab.lab_descripcion}">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-vial mr-2 text-primary"></i>
                                    <span>${lab.lab_descripcion}</span>
                                </div>
                            </td>
                            <td>
                                <input type="hidden" name="laboratorios[${index}][categoria]" value="${catDescripcion}">
                                <span class="categoria-text">${catDescripcion}</span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-outline-danger btn-sm eliminarFila">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </td>
                        </tr>
                    `;
                    
                    tbody.append(fila);
                    index++;
                    agregados++;
                });

                if (agregados > 0) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Agregados',
                        text: `Se agregaron ${agregados} pruebas de laboratorio`,
                        timer: 1500,
                        showConfirmButton: false
                    });
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Sin cambios',
                        text: 'Todos los laboratorios de esta categoría ya están en la lista',
                        confirmButtonText: 'Entendido'
                    });
                }
            })
            .catch(error => {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudieron cargar los laboratorios',
                    confirmButtonText: 'Entendido'
                });
            });
    });

    // Agregar laboratorio individual
    $('#agregarLaboratorioIndividual').click(function() {
        const selectLaboratorio = $('#laboratorioSelect');
        const labCod = selectLaboratorio.val();
        
        if (!labCod) {
            Swal.fire({
                icon: 'warning',
                title: 'Seleccione laboratorio',
                text: 'Por favor, seleccione un laboratorio primero',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        const labDescripcion = selectLaboratorio.find('option:selected').data('descripcion');
        const categoria = selectLaboratorio.find('option:selected').data('categoria');
        
        // Evitar duplicados
        const yaExiste = $(`input[name$="[lab_cod]"][value="${labCod}"]`).length > 0;
        if (yaExiste) {
            Swal.fire({
                icon: 'warning',
                title: 'Ya existe',
                text: 'Este laboratorio ya ha sido agregado',
                confirmButtonText: 'Entendido'
            });
            return;
        }
        
        // Crear nueva fila
        const tbody = $('#tablaLaboratorios tbody');
        const fila = `
            <tr>
                <td>
                    <input type="hidden" name="laboratorios[${index}][lab_cod]" value="${labCod}">
                    <input type="hidden" name="laboratorios[${index}][laboratorio]" value="${labDescripcion}">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-vial mr-2 text-primary"></i>
                        <span>${labDescripcion}</span>
                    </div>
                </td>
                <td>
                    <input type="hidden" name="laboratorios[${index}][categoria]" value="${categoria}">
                    <span class="categoria-text">${categoria}</span>
                </td>
                <td>
                    <button type="button" class="btn btn-outline-danger btn-sm eliminarFila">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
        `;
        
        tbody.append(fila);
        index++;
        
        // Limpiar selección
        selectLaboratorio.val(null).trigger('change');
        
        Swal.fire({
            icon: 'success',
            title: 'Agregado',
            text: 'Laboratorio agregado a la lista',
            timer: 1000,
            showConfirmButton: false
        });
    });

    // Eliminar fila
    $(document).on('click', '.eliminarFila', function() {
        const fila = $(this).closest('tr');
        
        Swal.fire({
            title: '¿Eliminar prueba?',
            text: 'Esta acción no se puede deshacer',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fila.fadeOut(300, function() {
                    $(this).remove();
                    
                    // Renumerar los índices
                    $('#tablaLaboratorios tbody tr').each(function(newIndex) {
                        $(this).find('input[name$="[lab_cod]"]').attr('name', `laboratorios[${newIndex}][lab_cod]`);
                        $(this).find('input[name$="[laboratorio]"]').attr('name', `laboratorios[${newIndex}][laboratorio]`);
                        $(this).find('input[name$="[categoria]"]').attr('name', `laboratorios[${newIndex}][categoria]`);
                    });
                    
                    index = $('#tablaLaboratorios tbody tr').length;
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Eliminado',
                        text: 'Prueba eliminada de la lista',
                        timer: 1000,
                        showConfirmButton: false
                    });
                });
            }
        });
    });

    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Envío del formulario
    $('#formLaboratorio').submit(function(e) {
        e.preventDefault();
        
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Laboratorio');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Laboratorio guardado correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Laboratorio');
                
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