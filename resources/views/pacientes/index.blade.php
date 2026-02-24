@extends('adminlte::page')

@section('title', 'Lista de Pacientes')

@section('css')
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
<link href="{{ asset('css/paciente.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
<style>
    /* ESTILOS MEJORADOS PARA LA TABLA */
    .card {
        border: none;
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.08);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .card-header {
        background: linear-gradient(135deg, #1f3156 0%, #334a81 100%);
        color: white;
        border-bottom: none;
        padding: 1.2rem 1.5rem;
    }
    
    .card-header h3 {
        margin: 0;
        font-weight: 600;
        font-size: 1.25rem;
    }
    
    /* MEJORAR LA BARRA DE BÚSQUEDA */
    .input-group {
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .input-group input {
        border: 1px solid #e0e0e0;
        border-right: none;
        padding: 0.5rem 1rem;
        font-size: 0.9rem;
    }
    
    .input-group input:focus {
        box-shadow: none;
        border-color: #667eea;
    }
    
    .input-group-append .btn {
        background-color: white;
        border: 1px solid #e0e0e0;
        border-left: none;
        color: #667eea;
        padding: 0.5rem 0.8rem;
    }
    
    .input-group-append .btn:hover {
        background-color: #f8f9fa;
    }
    
    .btn-default:hover {
        background-color: #f8f9fa !important;
    }
    
    /* ESTILOS PARA LA TABLA */
    .table-responsive {
        border-radius: 8px;
        overflow: hidden;
    }
    
    .table {
        margin-bottom: 0;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .table thead th {
        background: linear-gradient(135deg, #1f3156 0%, #334a81 100%);
        color: #2d3748;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
        padding: 1rem 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .table tbody td {
        padding: 1rem 0.75rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        font-size: 0.9rem;
        color: #4a5568;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table-hover tbody tr:hover {
        background-color: #f7fafc;
        transform: translateY(-1px);
        box-shadow: 0 3px 5px rgba(0, 0, 0, 0.03);
    }
    
    /* ESTILOS PARA LAS CELDAS ESPECÍFICAS */
    .table tbody td strong {
        color: #2d3748;
        font-weight: 600;
    }
    
    .table tbody td.text-center {
        text-align: center;
    }
    
    /* BOTONES DE ACCIÓN MEJORADOS */
    .btn-group-sm > .btn {
        padding: 0.4rem 0.7rem;
        font-size: 0.85rem;
        border-radius: 6px;
        transition: all 0.2s ease;
        border: none;
        margin: 0 2px;
    }
    
    .btn-info {
        background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
        color: white;
        border: none;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
        color: white;
        border: none;
    }
    
    .btn-info:hover {
        background: linear-gradient(135deg, #3182ce 0%, #2c5282 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(66, 153, 225, 0.25);
    }
    
    .btn-success:hover {
        background: linear-gradient(135deg, #38a169 0%, #276749 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(72, 187, 120, 0.25);
    }
    
    .btn-outline-secondary {
        border: 1px solid #dee2e6;
        background: white;
        color: #6c757d;
        transition: all 0.2s;
    }
    
    .btn-outline-secondary:hover {
        background: #6c757d;
        color: white;
        border-color: #6c757d;
    }
    
    /* PAGINACIÓN MEJORADA */
    .pagination-container {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 8px;
        margin-top: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .pagination-stats {
        color: #718096;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .pagination-stats i {
        color: #667eea;
    }
    
    .pagination-custom .pagination {
        margin: 0;
    }
    
    .page-item .page-link {
        border: none;
        border-radius: 6px;
        margin: 0 3px;
        color: #4a5568;
        font-weight: 500;
        min-width: 38px;
        text-align: center;
        transition: all 0.2s ease;
        background-color: white;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }
    
    .page-item .page-link:hover {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.25);
    }
    
    .page-item.active .page-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 8px rgba(102, 126, 234, 0.25);
    }
    
    .page-item.disabled .page-link {
        color: #a0aec0;
        background-color: #f7fafc;
        box-shadow: none;
    }
    
    /* FOOTER DE LA TABLA */
    .card-footer {
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
        color: #718096;
        font-size: 0.85rem;
        padding: 0.75rem 1.5rem;
    }
    
    .card-footer i {
        color: #667eea;
    }
    
    /* RESPONSIVE */
    @media (max-width: 768px) {
        .card-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .card-tools {
            width: 100%;
            margin-top: 1rem;
        }
        
        .input-group {
            width: 100% !important;
        }
        
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        .table {
            min-width: 600px;
        }
        
        .pagination-container {
            flex-direction: column;
            text-align: center;
        }
        
        .pagination-stats {
            margin-bottom: 1rem;
        }
        
        .pagination-custom {
            width: 100%;
            overflow-x: auto;
        }
        
        .pagination-custom .pagination {
            flex-wrap: nowrap;
        }
    }
    
    /* ANIMACIÓN SUAVE AL CARGAR */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .table tbody tr {
        animation: fadeIn 0.3s ease forwards;
        animation-delay: calc(var(--row-index) * 0.05s);
        opacity: 0;
    }
    
    /* VARIABLES PARA EL EFECTO DE FILA */
    .table tbody tr:nth-child(1) { --row-index: 1; }
    .table tbody tr:nth-child(2) { --row-index: 2; }
    .table tbody tr:nth-child(3) { --row-index: 3; }
    .table tbody tr:nth-child(4) { --row-index: 4; }
    .table tbody tr:nth-child(5) { --row-index: 5; }
    .table tbody tr:nth-child(6) { --row-index: 6; }
    .table tbody tr:nth-child(7) { --row-index: 7; }
    .table tbody tr:nth-child(8) { --row-index: 8; }
    .table tbody tr:nth-child(9) { --row-index: 9; }
    .table tbody tr:nth-child(10) { --row-index: 10; }
    
    /* MEJORAS PARA EL TÍTULO PRINCIPAL */
    h1 {
        color: #2d3748;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }
    
    h1 i {
        color: #667eea;
    }
    
    /* ESTILO PARA EL CONTENEDOR PRINCIPAL */
    .container-fluid {
        padding: 0 1rem;
    }
</style>
@stop

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>
        <i class="fas fa-users mr-2"></i>Pacientes
    </h1>
</div>
@stop

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title">Listado de Pacientes</h3>
                <div class="card-tools">
                    <form method="GET" action="{{ route('pacientes.index') }}" class="form-inline">
                        <div class="input-group input-group-sm" style="width: 250px;">
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Buscar..." 
                                   value="{{ $search }}"
                                   aria-label="Buscar pacientes">
                            <div class="input-group-append">
                                <button class="btn btn-default" type="submit" title="Buscar">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if($search)
                                <a href="{{ route('pacientes.index') }}" class="btn btn-default" title="Limpiar búsqueda">
                                    <i class="fas fa-times"></i>
                                </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>Paciente</th>
                            <th>Tipo Doc.</th>
                            <th>Nro. Doc.</th>
                            <th>Domicilio</th>
                            <th>Distrito</th>
                            <th>Fecha Nacimiento</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacientes as $paciente)
                        <tr>
                            <td data-label="Paciente">
                                <strong>{{ $paciente->paterno }} {{ $paciente->materno }}, {{ $paciente->nombres }}</strong>                                
                            </td>
                            <td data-label="Tipo Doc.">
                                {{ $paciente->tipo_documento }}
                            </td>
                            <td data-label="Nro. Doc.">
                                {{ $paciente->nro_documento }}
                            </td>
                            <td data-label="Domicilio" class="text-center">
                                {{ $paciente->domicilio }}
                            </td>
                            <td data-label="Distrito">
                                {{ $paciente->distrito }}
                            </td>
                            <td data-label="Fecha Nacimiento">
                                {{ $paciente->fec_registro }}
                            </td>
                            <td data-label="Acciones" class="text-center">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('pacientes.show', $paciente->codigo) }}" 
                                       class="btn btn-info" 
                                       title="Ver detalle del paciente">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                   
                                    <button type="button" 
                                            class="btn btn-success" 
                                            title="Agendar nueva cita" 
                                            onclick="nuevaCita('{{ $paciente->codigo }}')">
                                        <i class="fas fa-calendar-plus"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        
                        @if($pacientes->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-user-slash fa-2x text-muted mb-3"></i>
                                <p>No se encontraron pacientes</p>
                                @if($search)
                                    <a href="{{ route('pacientes.index') }}" class="btn btn-sm btn-outline-secondary mt-2">
                                        <i class="fas fa-times mr-1"></i>Limpiar búsqueda
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            
            <!-- Paginación Mejorada -->
            @if($pacientes->hasPages())
            <div class="pagination-container mt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="pagination-stats">
                        <i class="fas fa-info-circle mr-1"></i>
                        Mostrando {{ $pacientes->firstItem() }} a {{ $pacientes->lastItem() }} 
                        de {{ $pacientes->total() }} registros
                    </div>
                    <div class="pagination-custom">
                        {{ $pacientes->appends(['search' => $search])->links('pacientes.partials.bootstrap-4-custom') }}
                    </div>
                </div>
            </div>
            @endif
        </div>
        <div class="card-footer text-muted">
            <small><i class="fas fa-database mr-1"></i> Total de registros: {{ $pacientes->total() }}</small>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Click en fila para ver detalle
    $('tbody tr').click(function(e) {
        // Evitar redirección si se hace click en los botones
        if (!$(e.target).closest('.btn').length && !$(e.target).closest('i').length) {
            const pacienteId = $(this).find('.btn-group').data('id');
            if (pacienteId) {
                window.location.href = "{{ route('pacientes.show', ':id') }}".replace(':id', pacienteId);
            }
        }
    });
    
    // Asignar data-id a cada fila
    $('.btn-group').each(function() {
        const href = $(this).find('a.btn-info').attr('href');
        const id = href.split('/').pop();
        $(this).data('id', id);
    });
    
    // Función para nueva cita
    window.nuevaCita = function(pacienteId) {
        if (confirm('¿Desea crear una nueva cita para este paciente?')) {
            window.location.href = "/citas?paciente=" + pacienteId;
        }
    };
    
    // Búsqueda con enter
    $('input[name="search"]').keypress(function(e) {
        if (e.which == 13) {
            $(this).closest('form').submit();
        }
    });
    
    // Efecto hover mejorado para las filas
    $('tbody tr').hover(
        function() {
            $(this).css('cursor', 'pointer');
        },
        function() {
            $(this).css('cursor', 'default');
        }
    );
    
    // Mejorar la paginación para pantallas pequeñas
    function adjustPagination() {
        if ($(window).width() < 768) {
            $('.pagination').addClass('flex-wrap justify-content-center');
            $('.page-link').css({
                'padding': '0.3rem 0.6rem',
                'font-size': '0.85rem',
                'margin': '2px'
            });
        } else {
            $('.pagination').removeClass('flex-wrap justify-content-center');
            $('.page-link').css({
                'padding': '0.5rem 0.8rem',
                'font-size': '0.9rem',
                'margin': '0 3px'
            });
        }
    }
    
    // Ajustar al cargar y al redimensionar
    adjustPagination();
    $(window).resize(adjustPagination);
    
    // Agregar tooltips a los botones
    $('[title]').tooltip({
        placement: 'top',
        trigger: 'hover'
    });
});
</script>
@stop