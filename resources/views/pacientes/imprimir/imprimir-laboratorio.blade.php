<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento Médico - {{ $paciente->nombre ?? '' }}</title>
    <link href="{{ asset('css/imprimir.css') }}" rel="stylesheet">
    <style>
        /* Estilos específicos para esta vista */
        .select-cita {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        
        .select-cita select {
            padding: 8px 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 12px;
            margin-right: 10px;
        }
        
        .select-cita button {
            background: #007bff;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin: 0 5px;
        }
        
        .select-cita button:hover {
            background: #0056b3;
        }
        
        /* Estilos para la firma */
        .signature {
            margin-top: 40px;
            width: 100%;
        }
        
        .signature-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            width: 100%;
        }
        
        .date-section {
            text-align: left;
        }
        
        .date-text {
            font-size: 14px;
            line-height: 1.6;
        }
        
        .signature-section {
            text-align: right;
            max-width: 300px;
        }
        
        .signature-line {
            width: 250px;
            border-top: 2px solid #000;
            margin: 5px 0 5px auto; /* Alineado a la derecha */
        }
        
        .signature-text {
            font-size: 12px;
            color: #555;
            line-height: 1.4;
            text-align: right;
        }
        
        .firma-digital {
            max-width: 200px;
            max-height: 70px;
            margin: 0 0 5px auto; /* Alineado a la derecha */
            display: block;
            border: none;
        }
        
        .mt-2 {
            margin-top: 10px;
        }
        
        .mr-1 {
            margin-right: 5px;
        }
        
        @media print {
            .select-cita {
                display: none !important;
            }
            .firma-digital {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <!-- Controles para seleccionar cita -->
    <div class="select-cita no-print">
            <button type="button" class="btn-print" onclick="window.print()">Imprimir</button>
            <button type="button" class="btn-back" onclick="window.close()">Cerrar</button>
    </div>
    
    <div class="container">
        <!-- ENCABEZADO -->
        <div class="header">
            <h1>Dr. Joel Enrique Salinas Pielago</h1>
            <div class="subtitle">MÉDICO PSIQUIATRA - MASTER EN FARMACODEPENDENCIA</div>
            <div class="cmp">CMP: 30740 RNE 14488</div>
            
            <div class="header-info-container">
                <div class="contact-info left">
                    Calle Narciso de la Colina 421, Oficina 603 - Miraflores
                </div>
                <div class="contact-info right">
                    <div>Citas al: <strong>999 296 169</strong></div>
                    <div>Lu y Vi: 10:00 am a 8:00 pm</div>
                    <div>Mi: 10:00 am a 12:00 m</div>
                </div>
            </div>
        </div>

        <div class="separator-line"></div>

        <!-- NOMBRE DEL PACIENTE -->
        <div class="patient-name">
            <div class="patient-info-container">
                <div class="patient-name-left">
                    <span class="name-label">PACIENTE:</span>
                    <span class="name-value">
                        {{ mb_convert_case($paciente->nombres, MB_CASE_TITLE, "UTF-8") }}
                        {{ mb_convert_case($paciente->paterno, MB_CASE_TITLE, "UTF-8") }}
                        {{ mb_convert_case($paciente->materno, MB_CASE_TITLE, "UTF-8") }}
                    </span>
                    </span>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <span class="name-label">
                        @if ($paciente->tipo_documento == 'DNI')
                            DNI:
                        @elseif ($paciente->tipo_documento == 'CEXT')
                            CARNET DE EXTRANJERIA:
                        @elseif ($paciente->tipo_documento == 'PASA')
                            PASAPORTE:
                        @else
                            {{ $paciente->tipo_documento }} :
                        @endif
                    </span>
                    <span class="name-value">
                        {{ $paciente->nro_documento }}
                    </span>
                </div>
                
                <!--<div class="patient-date-right">
                    Fecha y hora actual: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
                </div>-->
            </div>
        </div>

        <!-- SECCIÓN DE LABORATORIOS -->
        <div class="content-section">
            <div class="section-title">RESULTADOS DE LABORATORIO</div>
            
            @php
                // Primero, obtener todas las categorías que tienen laboratorios
                $categoriasConDatos = [];
                foreach ($laboratorios as $catCod => $labs) {
                    if ($catCod != 0 && $labs->count() > 0) {
                        $categoria = App\Models\Categoria::find($catCod);
                        if ($categoria) {
                            $categoriasConDatos[$catCod] = [
                                'categoria' => $categoria,
                                'laboratorios' => $labs
                            ];
                        }
                    }
                }
                
                // Laboratorios sin categoría
                $sinCategoria = $laboratorios->get(0, collect());
                
                // Verificar si hay datos para mostrar
                $hayDatos = (count($categoriasConDatos) > 0 || $sinCategoria->count() > 0);
            @endphp
            
            <!-- Tabla única para todos los laboratorios -->
            @if($hayDatos)
                <table class="items-table">
                    <thead>
                        <tr>
                            <th style="width: 100%;">Examen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Mostrar categorías con datos -->
                        @foreach($categoriasConDatos as $catCod => $data)
                            <!-- Fila de categoría -->
                            <tr class="category-row">
                                <td colspan="2">
                                    {{ $data['categoria']->cat_descripcion }}
                                </td>
                            </tr>
                            
                            <!-- Laboratorios de esta categoría -->
                            @foreach($data['laboratorios'] as $lab)
                                <tr>
                                    <td>
                                        @if($lab->mantLaboratorio)
                                            {{ $lab->mantLaboratorio->lab_descripcion }}
                                        @else
                                            {{ $lab->laboratorio }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endforeach
                        
                        <!-- Mostrar laboratorios sin categoría -->
                        @if($sinCategoria->count() > 0)
                            <!-- Fila de categoría para "Sin Categoría" 
                            <tr class="category-row" >
                                <td colspan="2">
                                    Sin Categoría
                                </td>
                            </tr>-->
                            
                            @foreach($sinCategoria as $lab)
                                <tr>
                                    <td>
                                        @if($lab->mantLaboratorio)
                                            {{ $lab->mantLaboratorio->lab_descripcion }}
                                        @else
                                            {{ $lab->laboratorio }}
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                    </tbody>
                </table>
            @else
                <div class="field-value" style="text-align: center; padding: 20px;">
                    No se encontraron resultados de laboratorio para esta cita.
                </div>
            @endif
        </div>       

        <!-- FIRMA -->
        <div class="signature">
            <div class="signature-container">
                <!-- Fecha a la izquierda -->
                <div class="date-section">
                    <div class="date-text">
                        Fecha: {{ \Carbon\Carbon::now()->format('d/m/Y') }}
                    </div>
                    
                    @if(isset($cita) && $cita && $cita->proximaCitaEst == 1 && $cita->proximaCitaFecha)
                        <div class="date-text mt-2" style="color: var(--color-primario);">
                            <i class="fas fa-calendar-check mr-1"></i>
                            Próxima cita: {{ \Carbon\Carbon::parse($cita->proximaCitaFecha)->format('d/m/Y') }}
                            @if($cita->proximaCitaHora)
                                - {{ substr($cita->proximaCitaHora, 0, 5) }} hrs
                            @endif
                        </div>
                    @endif
                </div>
                
                <!-- Firma a la derecha -->
                <div class="signature-section">
                    @if(isset($cita) && $cita && $cita->firma_digital == 1 && $cita->ruta_firma)
                        <!-- Mostrar la imagen de la firma digital alineada a la derecha -->
                        <img src="{{ asset('storage/' . $cita->ruta_firma) }}" 
                             alt="Firma digital" 
                             class="firma-digital"
                             onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                        <!-- Fallback si la imagen no carga -->
                        <div class="signature-line" style="display: none;"></div>
                    @else
                        <!-- Línea para firma física -->
                        <div class="signature-line"></div>
                    @endif
                    <div class="signature-text">Dr. Joel Enrique Salinas Pielago</div>
                    <div class="signature-text">Médico Psiquiatra - CMP: 30740 RNE 14488</div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Si no hay cita seleccionada, seleccionar automáticamente la última
            const selectCita = document.getElementById('citaSelect');
            if(selectCita && !selectCita.value) {
                // Seleccionar la primera opción (última cita)
                selectCita.value = selectCita.options[1]?.value;
            }
            
            // Auto-submit cuando se selecciona una opción
            if(selectCita) {
                selectCita.addEventListener('change', function() {
                    if(this.value) {
                        this.form.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>