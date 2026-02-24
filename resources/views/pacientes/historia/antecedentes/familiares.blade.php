@extends('pacientes.historia.index')

@section('historia_title', 'Antecedentes Familiares')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-file-medical-alt mr-2"></i>Antecedentes Familiares</h4>
    <div class="card-body">
        <form id="formFamiliares" action="{{ route('paciente.historia.familiares.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <!-- Contenedor principal para vínculos -->
            <div id="vinculos-container">
                @php
                    // Contar cuántos vínculos ya están registrados CON DESCRIPCIÓN
                    $vinculosRegistrados = 0;
                    $vinculosData = [];
                    for ($i = 1; $i <= 10; $i++) {
                        $vinculo = $paciente->antecedentesFamiliares->{'vinculo'.$i} ?? null;
                        $texto = $paciente->antecedentesFamiliares->{'vinculo'.$i.'_texto'} ?? null;
                        // Solo considerar si tiene texto/descripción
                        if (!empty(trim($texto))) {
                            $vinculosRegistrados++;
                            $vinculosData[$vinculosRegistrados] = [
                                'vinculo' => $vinculo,
                                'texto' => $texto,
                                'original_index' => $i // Guardar el índice original para el name del input
                            ];
                        }
                    }
                    $totalVinculos = max(1, $vinculosRegistrados);
                @endphp
                
                @for($i = 1; $i <= $totalVinculos; $i++)
                @php
                    $currentVinculo = $vinculosData[$i]['vinculo'] ?? '';
                    $currentTexto = $vinculosData[$i]['texto'] ?? '';
                    $originalIndex = $vinculosData[$i]['original_index'] ?? $i;
                @endphp
                <div class="vinculo-group mb-4 border p-3 rounded" data-index="{{ $i }}" data-original-index="{{ $originalIndex }}">
                    <div class="form-group">
                        <label class="font-weight-bold">Vínculo Familiar {{ $i }}:</label>
                        <select class="form-control" name="vinculo{{ $originalIndex }}">
                            <option value="">Seleccione un vínculo</option>
                            <option value="PADRE" {{ trim($currentVinculo) == 'PADRE' ? 'selected' : '' }}>Padre</option>
                            <option value="MADRE" {{ trim($currentVinculo) == 'MADRE' ? 'selected' : '' }}>Madre</option>
                            <option value="HERMANO" {{ trim($currentVinculo) == 'HERMANO' ? 'selected' : '' }}>Hermano</option>
                            <option value="ABUELA MATERNO" {{ trim($currentVinculo) == 'ABUELA MATERNO' ? 'selected' : '' }}>Abuela materno</option>
                            <option value="ABUELA PATERNO" {{ trim($currentVinculo) == 'ABUELA PATERNO' ? 'selected' : '' }}>Abuela paterno</option>
                            <option value="ABUELO MATERNO" {{ trim($currentVinculo) == 'ABUELO MATERNO' ? 'selected' : '' }}>Abuelo materno</option>
                            <option value="ABUELO PATERNO" {{ trim($currentVinculo) == 'ABUELO PATERNO' ? 'selected' : '' }}>Abuelo paterno</option>
                            <option value="HIJO" {{ trim($currentVinculo) == 'HIJO' ? 'selected' : '' }}>Hijo</option>
                            <option value="PRIMO" {{ trim($currentVinculo) == 'PRIMO' ? 'selected' : '' }}>Primo</option>
                            <option value="TIO" {{ trim($currentVinculo) == 'TIO' ? 'selected' : '' }}>Tío</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Trastornos/Enfermedades:</label>
                        <textarea class="form-control" name="vinculo{{ $originalIndex }}_texto" rows="3">{{ $currentTexto }}</textarea>
                    </div>
                    @if($i > 1)
                        <button type="button" class="btn btn-sm btn-outline-danger remove-vinculo">
                            <i class="fas fa-trash"></i> Eliminar
                        </button>
                    @endif
                </div>
                @endfor
            </div>
            <!-- FIN Contenedor de vínculos -->

            <!-- Contenedor separado para botones -->
            <div id="vinculos-buttons-container">
                @if($totalVinculos < 10)
                <div class="text-center mt-3">
                    <button type="button" id="add-vinculo" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Agregar Vínculo Familiar
                    </button>
                    <small class="text-muted ml-2">Máximo 10 vínculos</small>
                </div>
                @endif
            </div>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Antecedentes Familiares
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
$(document).ready(function() {

    const maxVinculos = 10;
    let vinculoCount = {{ $totalVinculos }};
    let nextOriginalIndex = 11; // Comenzar desde 11 para no sobreescribir existentes sin descripción
    
    // Buscar el próximo índice disponible
    @for($i = 1; $i <= 10; $i++)
        @if(empty(trim($paciente->antecedentesFamiliares->{'vinculo'.$i.'_texto'} ?? '')))
            nextOriginalIndex = {{ $i }};
            @break
        @endif
    @endfor
    
    // Agregar nuevo vínculo
    $('#add-vinculo').on('click', function() {
        if (vinculoCount < maxVinculos) {
            vinculoCount++;
            const newIndex = vinculoCount;
            const originalIndex = nextOriginalIndex;
            nextOriginalIndex++;
            
            // Buscar el siguiente índice disponible si hemos pasado 10
            if (originalIndex > 10) {
                // Buscar huecos disponibles del 1 al 10
                for (let i = 1; i <= 10; i++) {
                    let exists = false;
                    $('.vinculo-group').each(function() {
                        if ($(this).data('original-index') == i) {
                            exists = true;
                            return false;
                        }
                    });
                    if (!exists) {
                        nextOriginalIndex = i;
                        break;
                    }
                }
            }
            
            const newVinculo = `
            <div class="vinculo-group mb-4 border p-3 rounded" data-index="${newIndex}" data-original-index="${originalIndex}">
                <div class="form-group">
                    <label class="font-weight-bold">Vínculo Familiar ${newIndex}:</label>
                    <select class="form-control" name="vinculo${originalIndex}">
                        <option value="">Seleccione un vínculo</option>
                        <option value="PADRE">Padre</option>
                        <option value="MADRE">Madre</option>
                        <option value="HERMANO">Hermano</option>
                        <option value="ABUELA MATERNO">Abuela materno</option>
                        <option value="ABUELA PATERNO">Abuela paterno</option>
                        <option value="ABUELO MATERNO">Abuelo materno</option>
                        <option value="ABUELO PATERNO">Abuelo paterno</option>
                        <option value="HIJO">Hijo</option>
                        <option value="PRIMO">Primo</option>
                        <option value="TIO">Tío</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="font-weight-bold">Trastornos/Enfermedades:</label>
                    <textarea class="form-control" name="vinculo${originalIndex}_texto" rows="3"></textarea>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger remove-vinculo">
                    <i class="fas fa-trash"></i> Eliminar
                </button>
            </div>
            `;
            
            // Agregar al contenedor de vínculos
            $('#vinculos-container').append(newVinculo);
            
            if (vinculoCount >= maxVinculos) {
                $(this).hide();
            }
        }
    });
    
    // Eliminar vínculo (usando delegación de eventos)
    $(document).on('click', '.remove-vinculo', function() {
        const $group = $(this).closest('.vinculo-group');
        const originalIndex = $group.data('original-index');
        
        // Enviar campo vacío para eliminar este registro
        $group.find('select').val('');
        $group.find('textarea').val('');
        
        $group.remove();
        
        vinculoCount--;
        
        // Reindexar los grupos restantes
        reindexarVinculos();
        
        $('#add-vinculo').show();
    });
    
    function reindexarVinculos() {
        let visibleIndex = 1;
        $('#vinculos-container .vinculo-group').each(function() {
            const newIndex = visibleIndex++;
            $(this).attr('data-index', newIndex);
            $(this).find('label:first').text(`Vínculo Familiar ${newIndex}:`);
        });
    }
    
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Envío del formulario
    $('#formFamiliares').submit(function(e) {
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Antecedentes Familiares');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Antecedentes familiares guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Antecedentes Familiares');
                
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