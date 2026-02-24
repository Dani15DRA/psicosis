@extends('adminlte::page')

@section('title', 'Historia Clínica - ' . $paciente->nombre_completo)
@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
@stop

@section('content_header')
    @include('pacientes.partials.header', ['paciente' => $paciente])
@stop

@section('content')
<div class="container-fluid" >
    <!-- Pestañas principales para todas las secciones del paciente -->
     <div style="background-color: white;border-radius: 8px;    border: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class=" p-0">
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
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Sidebar con menú específico de Historia Clínica -->
        <div class="col-md-2">
            @include('pacientes.historia.partials.sidebar')
        </div>
        
        <!-- Contenido principal -->
        <div class="col-md-10">
            @yield('historia_content')
        </div>
    </div>
</div>
</div>
@stop

@section('js')
<script>
$(document).ready(function() {
    // Efecto hover para las pestañas
    $('.nav-pills2 .nav-link2').hover(
        function() {
            $(this).css('transform', 'translateY(-1px)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
        }
    );
});
</script>
@stop