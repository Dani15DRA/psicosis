@extends('adminlte::page')
@section('title', 'Elecciones Estudiantiles')

@section('content')
<div class="container py-4">
    <h1 class="text-center mb-4">Elecciones Estudiantiles</h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($yaVoto)
        <!-- Mensaje personalizado cuando ya votó -->
        <div class="d-flex justify-content-center align-items-center my-5">
            <div class="card text-center" style="max-width: 600px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                <div class="card-header bg-info text-white">
                    <h4>¡Voto registrado!</h4>
                </div>
                <div class="card-body">
                    <p class="card-text">
                        Ya has emitido tu voto. ¡Gracias por participar en las elecciones estudiantiles!
                    </p>
                    <i class="fas fa-check-circle fa-3x text-success"></i>
                    <div id="logout-countdown" class="mt-3 text-muted"></div>
                </div>
            </div>
        </div>
    @else
        <div class="row">
        @foreach($agrupaciones as $agrupacion)
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">{{ $agrupacion->first()->nombre }}</h5>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12 text-center mb-3">
                        @if($agrupacion->first()->logo)
                            <img src="{{ asset('storage/logos/' . $agrupacion->first()->logo) }}" 
                                 class="img-fluid rounded" 
                                 alt="Logo">
                        @else
                            <div class="bg-light p-4 rounded">
                                <i class="fas fa-users fa-4x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4">
                        @if($agrupacion->first()->nombres)
                            <h6 class="font-weight-bold">Candidatos:</h6>
                            <ul class="list-unstyled">
                                @foreach($agrupacion as $candidato)
                                    <li class="mb-2">
                                        <strong>{{ $candidato->cargo_nombre }}:</strong><br>
                                        {{ $candidato->nombres }} {{ $candidato->paterno }} {{ $candidato->materno }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted text-center"></p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <form id="votar-form-{{ $agrupacion->first()->agrupacion_id }}" action="{{ route('alumno.votar') }}" method="POST">
                    @csrf
                    <input type="hidden" name="agrupacion_id" value="{{ $agrupacion->first()->agrupacion_id }}">
                    <button type="button" 
                            class="btn btn-primary btn-block votar-btn" 
                            data-id="{{ $agrupacion->first()->agrupacion_id }}">
                        <i class="fas fa-vote-yea mr-2"></i>
                        Votar por esta agrupación
                    </button>
                </form>
            </div>
        </div>
    </div>
@endforeach
        </div>
    @endif
</div>

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Auto-cerrar las alertas después de 5 segundos
    setTimeout(function() {
        $('.alert').alert('close');
    }, 5000);

    // Manejar la confirmación de votos con SweetAlert2
    $('.votar-btn').click(function() {
        const formId = $(this).data('id'); // Obtener el ID del formulario
        Swal.fire({
            title: '¿Estás seguro?',
            text: "Esta acción no se puede deshacer.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, votar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Enviar el formulario correspondiente
                $('#votar-form-' + formId).submit();
            }
        });
    });

    // Iniciar cuenta regresiva para cerrar sesión si ya votó
    @if($yaVoto)
function startLogoutCountdown() {
    let seconds = 30;
    const countdownEl = $('#logout-countdown');
    
    const countdownInterval = setInterval(function() {
        countdownEl.text(`Cerrando sesión en ${seconds} segundos`);
        
        if (seconds <= 0) {
            clearInterval(countdownInterval);
            
            // Create a form to submit POST logout
            $('<form>', {
                'action': '{{ route("logout") }}',
                'method': 'POST'
            }).append(
                $('<input>', {
                    'name': '_token',
                    'value': '{{ csrf_token() }}',
                    'type': 'hidden'
                })
            ).appendTo('body').submit();
        }
        
        seconds--;
    }, 1000);
}

startLogoutCountdown();
@endif
});
</script>
@endpush
@endsection