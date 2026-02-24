@extends('pacientes.historia.index')

@section('historia_title', 'Anamnesis')

@section('css')
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-file-medical-alt mr-2"></i>Anamnesis</h4>
    <div class="card-body">
        <form id="formAnamnesis" action="{{ route('paciente.historia.anamnesis.store', $paciente->codigo) }}" method="POST">
            @csrf
            
            <div class="mb-4">                
                <div class="form-group">
                    <label for="motivo" class="form-label">Motivo de Consulta:</label>
                    <textarea class="form-control" id="motivo" name="motivo" rows="4" 
                              placeholder="Describa el motivo principal de consulta...">{{ trim($paciente->anamnesis->motivo) }}</textarea>
                </div>
            </div>

            <div class="mb-4">                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="tiempo1" class="form-label">Duración de los síntomas:</label>
                            <div class="row">
                                <div class="col-6">
                                    <input type="number" class="form-control" id="tiempo1" name="tiempo1" 
                                           value="{{ $paciente->anamnesis->tiempo1 }}" min="0" placeholder="Número">
                                </div>
                                <div class="col-6">
                                    <select class="form-control" id="tiempo2" name="tiempo2">
                                        <option value="">Unidad</option>
                                        <option value="DIA" {{ $paciente->anamnesis->tiempo2 == 'DIA' ? 'selected' : '' }}>Días</option>
                                        <option value="MESES" {{ $paciente->anamnesis->tiempo2 == 'MESES' ? 'selected' : '' }}>Meses</option>
                                        <option value="AÑOS" {{ $paciente->anamnesis->tiempo2 == 'AÑOS' ? 'selected' : '' }}>Años</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="curso" class="form-label">Curso de la enfermedad:</label>
                            <select class="form-control" id="curso" name="curso">
                                <option value="">Seleccionar curso</option>
                                <option value="AGUDO" {{ $paciente->anamnesis->curso == 'AGUDO' ? 'selected' : '' }}>Agudo</option>
                                <option value="SUBAGUDO" {{ $paciente->anamnesis->curso == 'SUBAGUDO' ? 'selected' : '' }}>Subagudo</option>
                                <option value="CRONICO" {{ $paciente->anamnesis->curso == 'CRONICO' ? 'selected' : '' }}>Crónico</option>
                                <option value="CRONICO-RECURRENTE" {{ $paciente->anamnesis->curso == 'CRONICO-RECURRENTE' ? 'selected' : '' }}>Crónico Recurrente</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">                
                <div class="form-group">
                    <div id="editor-container" style="height: 250px;">{!! $paciente->anamnesis->sintomas !!}</div>
                    <textarea id="sintomas" name="sintomas" style="display:none;"></textarea>
                </div>
            </div>

            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Anamnesis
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
    // Editor Quill
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'header': [1, 2, 3, false] }],
                ['clean']
            ]
        }
    });
    
    // Sincronizar contenido con textarea oculto
    quill.on('text-change', function() {
        document.getElementById('sintomas').value = quill.root.innerHTML;
    });
    
    // Inicializar con contenido existente
    var initialContent = document.getElementById('editor-container').innerHTML;
    if (initialContent.trim()) {
        quill.clipboard.dangerouslyPasteHTML(initialContent);
    }
    
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Envío del formulario
    $('#formAnamnesis').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardar');
        
        // Actualizar textarea con contenido del editor antes de enviar
        $('#sintomas').val(quill.root.innerHTML);
        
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Anamnesis');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Anamnesis guardada correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Anamnesis');
                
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