@extends('adminlte::page')

@section('title', 'Paciente: ' . $paciente->paterno . ' ' . $paciente->materno . ', ' . $paciente->nombres)
@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/header.css') }}" rel="stylesheet">
    <style>
    .is-valid {
        border-color: #28a745 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='8' height='8' viewBox='0 0 8 8'%3e%3cpath fill='%2328a745' d='M2.3 6.73L.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(.375em + .1875rem) center;
        background-size: calc(.75em + .375rem) calc(.75em + .375rem);
    }

    .is-invalid {
        border-color: #dc3545 !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='none' stroke='%23dc3545' viewBox='0 0 12 12'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(.375em + .1875rem) center;
        background-size: calc(.75em + .375rem) calc(.75em + .375rem);
    }
    </style>
@stop

@section('content_header')
    @include('pacientes.partials.header', ['paciente' => $paciente])
@stop

@section('content')
<div class="container-fluid">
    <!-- Alertas -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i>
            <strong>¡Éxito!</strong> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Pestañas principales - SIEMPRE VISIBLES -->
    <div class="row">
        <div class="col-md-12">
            <div class=" card-outline card-tabs">
                <div class="card-body p-0">
                    <div class="card-header p-0 pt-1 border-bottom-0">
                        <ul class="nav nav-pills2">
                            <li class="nav-item">
                                <a class="nav-link2 {{ request()->is('pacientes/' . $paciente->codigo) ? 'active' : '' }}" 
                                   href="{{ route('pacientes.show', $paciente->codigo) }}">
                                    <i class="fas fa-user mr-2"></i>Información Básica
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link2 {{ request()->is('pacientes/' . $paciente->codigo . '/historia*') ? 'active' : '' }}" 
                                   href="{{ route('paciente.historia', $paciente->codigo) }}">
                                    <i class="fas fa-clipboard-list mr-2"></i>Historia Clínica
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link2 {{ request()->is('pacientes/' . $paciente->codigo . '/seguimiento*') ? 'active' : '' }}" 
                                   href="{{ route('paciente.seguimiento', $paciente->codigo) }}">
                                    <i class="fas fa-clipboard-list mr-2"></i>Seguimiento
                                </a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link2 {{ request()->is('pacientes/' . $paciente->codigo . '/resultados*') ? 'active' : '' }}" 
                                   href="{{ route('paciente.resultados', $paciente->codigo) }}">
                                    <i class="fas fa-vials mr-2"></i>Resultados
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Contenido dinámico basado en la ruta -->
                    <div class="p-4">
                        @if(request()->is('pacientes/' . $paciente->codigo))
                            <!-- Información Básica -->
                            @include('pacientes.partials.basic-info', ['paciente' => $paciente])
                        @elseif(request()->is('pacientes/' . $paciente->codigo . '/historia*'))
                            <!-- Historia Clínica -->
                            @yield('historia_content')
                        @elseif(request()->is('pacientes/' . $paciente->codigo . '/seguimiento*'))
                            <!-- Seguimiento -->
                            @yield('seguimiento_content')
                        @elseif(request()->is('pacientes/' . $paciente->codigo . '/resultados*'))
                            <!-- Resultados -->
                            @yield('resultados_content')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop


@section('js')
<script>
$(document).ready(function() {
    // ==================== VARIABLES GLOBALES ====================
    let documentoActual = '{{ $paciente->nro_documento ?? "" }}';
    let validando = false;
    
    // ==================== FUNCIÓN PARA VERIFICAR SI LA RUTA EXISTE ====================
    function verificarRuta() {
        console.log('Verificando ruta: {{ route("validarNroDoc") }}');
        
        // Prueba simple para ver si la ruta responde
        $.ajax({
            url: '{{ route("validarNroDoc") }}',
            method: 'GET',
            data: { test: 1 },
            success: function() {
                console.log('✅ Ruta funciona correctamente');
                return true;
            },
            error: function() {
                console.error('❌ Error: La ruta no funciona. Verifica web.php');
                console.log('Ruta esperada: {{ route("validarNroDoc") }}');
                return false;
            }
        });
    }
    
    // Verificar al cargar la página
    verificarRuta();
    
    // ==================== VALIDACIÓN SIMPLIFICADA ====================
    $('#nro_documento').on('blur', function() {
        const valor = $(this).val().trim();
        
        // Si está vacío o es el mismo documento, no validar
        if (valor === '' || valor === documentoActual) {
            return;
        }
        
        if (validando) return;
        validando = true;
        
        // Limpiar estados anteriores
        $(this).removeClass('is-invalid is-valid');
        $('.doc-error').remove();
        
        $.ajax({
            url: '{{ route("validarNroDoc") }}',
            method: 'GET',
            data: {
                nro_documento: valor,
                codigo: '{{ $paciente->codigo ?? "" }}'
            },
            success: function(response) {
                validando = false;
                if (response.existe) {
                    // DOCUMENTO DUPLICADO - mostrar en ROJO
                    $('#nro_documento').addClass('is-invalid');
                    $('#nro_documento').after(
                        '<div class="doc-error invalid-feedback d-block">' +
                        '<i class="fas fa-times-circle mr-1"></i>' +
                        'Este documento ya está registrado' +
                        '</div>'
                    );
                } else {
                    // DOCUMENTO VÁLIDO - mostrar en VERDE
                    $('#nro_documento').addClass('is-valid');
                }
            },
            error: function(xhr, status, error) {
                validando = false;
                console.error('Error en validación:', error);
                
                // Si hay error, mostrar mensaje informativo
                if (xhr.status === 404) {
                    $('#nro_documento').after(
                        '<div class="text-warning small mt-1">' +
                        '<i class="fas fa-exclamation-triangle mr-1"></i>' +
                        'No se pudo verificar el documento (error 404)' +
                        '</div>'
                    );
                }
            }
        });
    });
    
    // ==================== GUARDADO CON VALIDACIÓN SEGURA ====================
    $('#btnGuardarBasico').click(function(e) {
        e.preventDefault();
        
        const nroDocumento = $('#nro_documento').val().trim();
        
        // 1. Validar que no esté vacío
        if (nroDocumento === '') {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'El número de documento es obligatorio.',
                confirmButtonText: 'Entendido'
            });
            $('#nro_documento').focus();
            return false;
        }
        
        // 2. Si es el mismo documento, permitir guardar directamente
        if (nroDocumento === documentoActual) {
            guardarDatos();
            return;
        }
        
        // 3. Si hay clase is-invalid (ya sabemos que es duplicado), bloquear
        if ($('#nro_documento').hasClass('is-invalid')) {
            Swal.fire({
                icon: 'error',
                title: 'Documento duplicado',
                text: 'No puede guardar con un documento que ya existe en el sistema.',
                confirmButtonText: 'Entendido'
            });
            $('#nro_documento').focus();
            return false;
        }
        
        // 4. Hacer validación final sincrónica (por seguridad)
        let esDuplicado = false;
        $.ajax({
            url: '{{ route("validarNroDoc") }}',
            method: 'GET',
            async: false, // IMPORTANTE: Sincrónico para validar antes de guardar
            data: {
                nro_documento: nroDocumento,
                codigo: '{{ $paciente->codigo ?? "" }}'
            },
            success: function(response) {
                esDuplicado = response.existe;
            },
            error: function() {
                // Si hay error en la validación, preguntar al usuario
                Swal.fire({
                    icon: 'question',
                    title: '¿Continuar?',
                    text: 'No se pudo verificar el documento. ¿Desea guardar de todos modos?',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, guardar',
                    cancelButtonText: 'No, verificar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        guardarDatos();
                    }
                });
                return false;
            }
        });
        
        if (esDuplicado) {
            $('#nro_documento').addClass('is-invalid');
            $('#nro_documento').after(
                '<div class="doc-error invalid-feedback d-block">' +
                '<i class="fas fa-times-circle mr-1"></i>' +
                'Este documento ya está registrado' +
                '</div>'
            );
            
            Swal.fire({
                icon: 'error',
                title: 'Documento duplicado',
                text: 'No puede guardar con un documento que ya existe en el sistema.',
                confirmButtonText: 'Entendido'
            });
            $('#nro_documento').focus();
            return false;
        }
        
        // 5. Si pasa todas las validaciones, guardar
        guardarDatos();
    });
    
    // ==================== FUNCIÓN PARA GUARDAR DATOS ====================
    function guardarDatos() {
        const form = $('#formBasico');
        const formData = form.serialize();
        const $btn = $('#btnGuardarBasico');
        
        $btn.html('<i class="fas fa-spinner fa-spin"></i> Guardando...').prop('disabled', true);
        
        $.ajax({
            url: form.attr('action'),
            type: 'PUT',
            data: formData,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                $btn.html('<i class="fas fa-save mr-1"></i>Guardar Cambios').prop('disabled', false);
                
                // Actualizar documento actual
                documentoActual = $('#nro_documento').val().trim();
                
                // Limpiar validaciones
                $('#nro_documento').removeClass('is-invalid is-valid');
                $('.doc-error').remove();
                
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function(xhr) {
                $btn.html('<i class="fas fa-save mr-1"></i>Guardar Cambios').prop('disabled', false);
                
                let errorMsg = 'Error al guardar los datos';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: errorMsg,
                    confirmButtonText: 'Entendido'
                });
            }
        });
    }
    
    // ==================== FORMATEAR FECHA ====================
    $('#fec_nacimiento').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        language: 'es'
    });
});
</script>
@stop