$(document).ready(function() {
    // Inicializa Toast de SweetAlert2
    const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });

    $('.save-section').click(function() {
        var section = $(this).data('section');
        var form = $('#editPacienteForm');
        var formData = form.serializeArray();
        
        // Agregar el identificador de sección
        formData.push({name: 'section', value: section});
        
        // Mostrar indicador de carga
        var button = $(this);
        button.html('<i class="fas fa-spinner fa-spin"></i> Guardando...').prop('disabled', true);
        
        $.ajax({
            url: form.attr('action'),
            type: 'PUT',
            data: $.param(formData), // Usamos $.param para serializar correctamente
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                // Restaurar botón
                button.html('<i class="fas fa-save"></i> Guardar ' + section.charAt(0).toUpperCase() + section.slice(1))
                      .prop('disabled', false);
                
                // Mostrar notificación
                Toast.fire({
                    icon: 'success',
                    title: response.message || 'Sección guardada correctamente'
                });
            },
            error: function(xhr) {
                // Restaurar botón
                button.html('<i class="fas fa-save"></i> Guardar ' + section.charAt(0).toUpperCase() + section.slice(1))
                      .prop('disabled', false);
                
                var errorMsg = xhr.responseJSON?.message || 'Error al guardar la sección';
                Toast.fire({
                    icon: 'error',
                    title: errorMsg
                });
            }
        });
    });
    
    // Configuración para el editor Quill
    var quill = new Quill('#editor-container', {
        theme: 'snow',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                ['clean']
            ]
        }
    });
    
    // Inicializar con contenido existente
    var initialContent = $('#sintomas').val();
    if(initialContent) {
        quill.clipboard.dangerouslyPasteHTML(initialContent);
    }
    
    // Actualizar textarea oculto cuando el contenido cambie
    quill.on('text-change', function() {
        $('#sintomas').val(quill.root.innerHTML);
    });

    
});


