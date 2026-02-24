@extends('pacientes.resultados.index')

@section('resultados_title', 'Resultados de Medicamentos')

@section('css')
    <link href="{{ asset('css/form.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <style>
        /* Estilos para la tabla con scroll horizontal */
        .horizontal-scroll {
            overflow-x: auto;
            max-height: 70vh;
            position: relative;
        }

        .sticky-header th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f8f9fa;
        }

        .sticky-column {
            position: sticky;
            left: 0;
            z-index: 5;
            background-color: white;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sticky-date-header {
            z-index: 9;
        }

        .resultado-badge {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 100px;
            display: inline-block;
        }

        .medicamento-name {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        /* Estado de resultado */
        .resultado-efectivo {
            background-color: #d4edda !important;
            color: #155724 !important;
        }

        .resultado-parcial {
            background-color: #fff3cd !important;
            color: #856404 !important;
        }

        .resultado-no-efectivo {
            background-color: #f8d7da !important;
            color: #721c24 !important;
        }

        .resultado-sin-datos {
            background-color: #e2e3e5 !important;
            color: #383d41 !important;
        }

        /* Tooltip personalizado */
        .tooltip-inner {
            max-width: 300px;
            text-align: left;
        }
    </style>
@endsection

@section('resultados_content')
<div class="card-form">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Resultados de Medicamentos</h5>
        
    </div>

    @if($fechasCitas->isEmpty())
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i> No hay citas registradas para este paciente.
        </div>
    @elseif($medicamentosUnicos->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle mr-2"></i> No se han registrado medicamentos para este paciente.
        </div>
    @else
        

        <!-- Vista de tabla con resultados -->
        <div class="table-responsive horizontal-scroll">
            <table class="table table-bordered table-hover table-sm" style="min-width: {{ count($fechasCitas) * 120 + 250 }}px;">
                <thead class="thead-light sticky-header">
                    <tr>
                        <th class="sticky-column">Medicamento</th>
                        @foreach($fechasCitas as $fechaCita)
                            <th class="text-center sticky-date-header" style="min-width: 120px;">
                                {{ \Carbon\Carbon::parse($fechaCita)->format('d/m/Y') }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody id="tablaResultados">
                    @foreach($medicamentosUnicos as $medicamento)
                        <tr class="fila-medicamento" data-medicamento="{{ $medicamento }}">
                            <td class="font-weight-bold sticky-column" style="max-width: 250px; background-color: #f8f9fa;">
                                <span class="medicamento-name" data-toggle="tooltip" title="{{ $medicamento }}">
                                    {{ Str::limit($medicamento, 35) }}
                                </span>
                            </td>
                            @foreach($fechasCitas as $fechaCita)
                                @php
                                    $resultado = $resultadosMedicamentos
                                        ->where('medicamento', $medicamento)
                                        ->where('fecha_cita', $fechaCita)
                                        ->first();
                                @endphp
                                <td class="text-center" data-fecha="{{ $fechaCita }}">
                                    @if($resultado)
                                        @php
                                            // Determinar el color según el resultado
                                            $claseBadge = 'badge-light';
                                            $icono = 'fa-pills';
                                            $resultadoTexto = $resultado['resultado'] ?? '';
                                            
                                            if ($resultadoTexto) {
                                                $resultadoLower = strtolower($resultadoTexto);
                                                if (str_contains($resultadoLower, 'efectivo')) {
                                                    $claseBadge = 'badge-success resultado-efectivo';
                                                    $icono = 'fa-check-circle';
                                                } elseif (str_contains($resultadoLower, 'parcial')) {
                                                    $claseBadge = 'badge-warning resultado-parcial';
                                                    $icono = 'fa-exclamation-circle';
                                                } elseif (str_contains($resultadoLower, 'no efectivo') || str_contains($resultadoLower, 'suspender')) {
                                                    $claseBadge = 'badge-danger resultado-no-efectivo';
                                                    $icono = 'fa-times-circle';
                                                } elseif (str_contains($resultadoLower, 'evaluación')) {
                                                    $claseBadge = 'badge-info';
                                                    $icono = 'fa-clock';
                                                }
                                            }
                                            
                                            // Texto para tooltip
                                            $tooltipContent = '<div class="text-left">';
                                            $tooltipContent .= '<strong>Resultado:</strong> ' . ($resultadoTexto ?: 'No registrado') . '<br>';
                                            if ($resultado['observaciones']) {
                                                $tooltipContent .= '<strong>Observaciones:</strong> ' . $resultado['observaciones'] . '<br>';
                                            }
                                            $tooltipContent .= '<strong>Fecha registro:</strong> ' . \Carbon\Carbon::parse($resultado['fec_registro'])->format('d/m/Y H:i');
                                            $tooltipContent .= '</div>';
                                        @endphp
                                        <span class="badge resultado-badge {{ $claseBadge }}" 
                                              data-toggle="tooltip"
                                              data-html="true"
                                              data-placement="top"
                                              title="{{ $tooltipContent }}">
                                            <i class="fas {{ $icono }} mr-1"></i> 
                                            {{ $resultadoTexto ? Str::limit($resultadoTexto, 15) : 'Recetado' }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    // Inicializar tooltips
    $('[data-toggle="tooltip"]').tooltip({
        html: true,
        boundary: 'window',
        container: 'body'
    });

});
</script>
@endsection