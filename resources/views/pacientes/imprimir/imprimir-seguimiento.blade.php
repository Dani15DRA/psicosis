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
        <form method="GET" action="{{ route('paciente.imprimirSeg', $paciente->codigo) }}">
            <label for="citaSelect">Seleccionar Cita de Seguimiento:</label>
            <select id="citaSelect" name="cita" class="form-control">
                <option value="">-- Seleccione una fecha --</option>
                @foreach($citasSeguimiento as $citaItem)
                    <option value="{{ $citaItem->cod_secuencia }}" 
                        {{ $citaItem->cod_secuencia == $codCitaSeleccionada ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($citaItem->fecha)->format('d/m/Y') }} - {{ $citaItem->tipo_cita }}
                    </option>
                @endforeach
            </select>
            <button type="submit">Mostrar</button>
            <button type="button" class="btn-print" onclick="window.print()">Imprimir</button>
            <button type="button" class="btn-back" onclick="window.close()">Cerrar</button>
        </form>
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
                
            </div>
        </div>

        <!-- SECCIÓN: INFORMACIÓN DEL PACIENTE 
        <div class="content-section">
            <div class="section-title">DATOS DEL PACIENTE</div>
            <table class="data-table">
                <tr>
                    <td class="label">Identificación:</td>
                    <td class="value">{{ $paciente->identificacion ?? 'N/A' }}</td>
                    <td class="label">Fecha Nacimiento:</td>
                    <td class="value">{{ $paciente->fec_nacimiento ? \Carbon\Carbon::parse($paciente->fec_nacimiento)->format('d/m/Y') : 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="label">Edad:</td>
                    <td class="value">
                        @if($paciente->fec_nacimiento)
                            {{ \Carbon\Carbon::parse($paciente->fec_nacimiento)->age }} años
                        @else
                            N/A
                        @endif
                    </td>
                    <td class="label">Género:</td>
                    <td class="value">{{ $paciente->sexo == 'M' ? 'Masculino' : ($paciente->sexo == 'F' ? 'Femenino' : 'N/A') }}</td>
                </tr>
                <tr>
                    <td class="label">Teléfono:</td>
                    <td class="value">{{ $paciente->telefono ?? 'N/A' }}</td>
                    <td class="label">Dirección:</td>
                    <td class="value">{{ $paciente->direccion ?? 'N/A' }}</td>
                </tr>
            </table>
        </div> -->

        <!-- SECCIÓN: SUBJETIVO -->
        @if($subjetivo)
        <div class="content-section">
            <div class="section-title">I. SUBJETIVO</div>
            <div class="section-subtitle">Aspecto General y Conducta</div>
            <div class="field-group">
                <div class="field-value">{{ $subjetivo->observacion ?? 'No especificado' }}</div>
            </div>
        </div>
        @endif

        <!-- SECCIÓN: OBJETIVO - EXAMEN FÍSICO -->
        @if($examenFisico)
        <div class="content-section">
            <div class="section-title">OBJETIVO </div>
            <div class="section-subtitle">Examen Físico</div>

            <div class="medical-data">
                <div class="medical-item">
                    <div class="label">Frecuencia Cardíaca (FC):</div>
                    <div class="value">{{ $examenFisico->fc ?? '--' }} /min</div>
                </div>
                <div class="medical-item">
                    <div class="label">Presión Arterial (PA):</div>
                    <div class="value">{{ $examenFisico->pa ?? '--' }} mmHg</div>
                </div>
                <div class="medical-item">
                    <div class="label">Frecuencia Respiratoria (FR):</div>
                    <div class="value">{{ $examenFisico->fr ?? '--' }} /min</div>
                </div>
                <div class="medical-item">
                    <div class="label">Temperatura:</div>
                    <div class="value">{{ $examenFisico->temp ?? '--' }} °C</div>
                </div>
                <div class="medical-item">
                    <div class="label">Peso:</div>
                    <div class="value">{{ $examenFisico->peso ?? '--' }} kg</div>
                </div>
                <div class="medical-item">
                    <div class="label">Talla:</div>
                    <div class="value">{{ $examenFisico->talla ?? '--' }} </div>
                </div>
                <div class="medical-item">
                    <div class="label">IMC:</div>
                    <div class="value">
                        {{ $examenFisico && $examenFisico->peso && $examenFisico->talla ? number_format($examenFisico->peso / pow($examenFisico->talla, 2), 2) : '' }}</td>

                    </div>
                </div>
                <div class="medical-item">
                    <div class="label">Perímetro Abdominal:</div>
                    <div class="value">{{ $examenFisico->per_abd ?? '--' }} cm</div>
                </div>
            </div>
            
            <!-- Examen por Sistemas -->
            <table class="data-table">
                @php
                    $camposFisico = [
                        'general' => 'General',
                        'piel' => 'Piel',
                        'cabeza' => 'Cabeza y Cuello',
                        'cardiovascular' => 'Cardiovascular',
                        'torax' => 'Torax y Pulmones',
                        'gastrointestinal' => 'Gastrointestinal',
                        'extremidades' => 'Extremidades',
                        'neurologico' => 'Neurológico'
                    ];
                @endphp
                
                @foreach($camposFisico as $campo => $etiqueta)
                    @php
                        $valor = $examenFisico->$campo ?? null;
                        $valorTexto = $examenFisico->{$campo . '_texto'} ?? null;
                        $mostrarFila = ($valor == 1 || $valor == 2) || !empty(trim($valorTexto ?? ''));
                    @endphp
                    
                    @if($mostrarFila)
                    <tr>
                        <td class="label">{{ $etiqueta }}:</td>
                        <td class="value">
                            @if($valor == 1)
                                <span class="checkbox-group">✓ Normal</span>
                            @elseif($valor == 2)
                                <span class="checkbox-group">✓ Anormal</span>
                            @else
                                -
                            @endif
                            @if(!empty(trim($valorTexto ?? '')))
                                <div style="margin-top: 3px; font-style: italic;">{{ $valorTexto }}</div>
                            @endif
                        </td>
                    </tr>
                    @endif
                @endforeach
            </table>
        </div>
        @endif

        <!-- SECCIÓN: OBJETIVO - EXAMEN MENTAL -->
        @if($examenMental)
        <div class="content-section">
            <div class="section-subtitle">Examen Mental</div>
            <table class="data-table">
                @php
                    $camposMental = [
                        'aspecto' => 'Aspecto General y Conducta',
                        'lenguaje' => 'Lenguaje',
                        'animo' => 'Ánimo',
                        'afecto' => 'Afecto',
                        'percepcion' => 'Percepción',
                        'pensamiento' => 'Pensamiento',
                        'sensorio' => 'Sensorio y Orientación',
                        'conciencia' => 'Conciencia de Enfermedad'
                    ];
                @endphp
                
                @foreach($camposMental as $campo => $etiqueta)
                    @php
                        $valor = $examenMental->$campo ?? null;
                        $valorTexto = $examenMental->{$campo . '_texto'} ?? null;
                        $mostrarFila = ($valor == 1 || $valor == 2) || !empty(trim($valorTexto ?? ''));
                    @endphp
                    
                    @if($mostrarFila)
                    <tr>
                        <td class="label">{{ $etiqueta }}:</td>
                        <td class="value">
                            @if($valor == 1)
                                <span class="checkbox-group">✓ Normal</span>
                            @elseif($valor == 2)
                                <span class="checkbox-group">✓ Anormal</span>
                            @else
                                -
                            @endif
                            @if(!empty(trim($valorTexto ?? '')))
                                <div style="margin-top: 3px; font-style: italic;">{{ $valorTexto }}</div>
                            @endif
                        </td>
                    </tr>
                    @endif
                @endforeach
            </table>
        </div>
        @endif

        <!-- SECCIÓN: APRECIACIÓN -->
        @if($diagnostico)
        <div class="content-section">
            <div class="section-title">APRECIACIÓN</div>
            
            <!-- Apreciación General -->
            @if(!empty(trim($diagnostico->diagnostico_anterior ?? '')))
            <div class="section-subtitle">Apreciación General</div>
            <div class="field-group">
                <div class="field-value">{!! $diagnostico->diagnostico_anterior !!}</div>
            </div>
            @endif
            
            <!-- Diagnósticos Biomédicos -->
            @php
                $hayDiagnosticosBiomedicos = false;
                for($i = 1; $i <= 5; $i++) {
                    if(!empty(trim($diagnostico->{'b_diagnostico'.$i} ?? ''))) {
                        $hayDiagnosticosBiomedicos = true;
                        break;
                    }
                }
            @endphp
            
            @if($hayDiagnosticosBiomedicos)
            <div class="section-subtitle">Diagnósticos Biomédicos</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="80%">Diagnóstico</th>
                        <th width="20%">Tipo</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 1; $i <= 5; $i++)
                        @if(!empty(trim($diagnostico->{'b_diagnostico'.$i} ?? '')))
                        <tr>
                            <td>{{ $diagnostico->{'b_diagnostico'.$i} }}</td>
                            <td>
                                @if($diagnostico->{'b_op'.$i} == 1)
                                    Presuntivo
                                @elseif($diagnostico->{'b_op'.$i} == 2)
                                    Definitivo
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endfor
                </tbody>
            </table>
            @endif
            
            <!-- Diagnósticos de Salud Mental -->
            @php
                $hayDiagnosticosSaludMental = false;
                for($i = 1; $i <= 5; $i++) {
                    if(!empty(trim($diagnostico->{'s_diagnostico'.$i} ?? ''))) {
                        $hayDiagnosticosSaludMental = true;
                        break;
                    }
                }
            @endphp
            
            @if($hayDiagnosticosSaludMental)
            <div class="section-subtitle">Diagnósticos de Salud Mental</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="80%">Diagnóstico</th>
                        <th width="20%">Tipo</th>
                    </tr>
                </thead>
                <tbody>
                    @for($i = 1; $i <= 5; $i++)
                        @if(!empty(trim($diagnostico->{'s_diagnostico'.$i} ?? '')))
                        <tr>
                            <td>{{ $diagnostico->{'s_diagnostico'.$i} }}</td>
                            <td>
                                @if($diagnostico->{'s_op'.$i} == 1)
                                    Presuntivo
                                @elseif($diagnostico->{'s_op'.$i} == 2)
                                    Definitivo
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endfor
                </tbody>
            </table>
            @endif
        </div>
        @endif

        <!-- SECCIÓN: PLAN DE TRATAMIENTO -->
        <div class="content-section">
            <div class="section-title">PLAN DE TRATAMIENTO</div>
            
            <!-- Medicamentos -->
            @if($medicamentos && $medicamentos->count() > 0)
            <div class="section-subtitle">Medicamentos</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="60%">Medicamento</th>
                        <th width="40%">Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($medicamentos as $medicamento)
                    <tr>
                        <td>{{ $medicamento->medicamento }}</td>
                        <td>{{ $medicamento->observaciones }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
            
            <!-- Laboratorios -->
            @if($laboratorios && $laboratorios->count() > 0)
            <div class="section-subtitle">Laboratorios</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="60%">Prueba</th>
                        <th width="40%">Categoría</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($laboratorios as $laboratorio)
                    <tr>
                        <td>{{ $laboratorio->laboratorio }}</td>
                        <td>{{ $laboratorio->cat_descripcion ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            @endif
            
            <!-- Estudios -->
            @if($estudios && $estudios->count() > 0)
            <div class="section-subtitle">Estudios Complementarios</div>
            <table class="items-table">
                <thead>
                    <tr>
                        <th width="70%">Estudio</th>
                        <th width="30%">Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estudios as $estudio)
                    <tr>
                        <td>{{ $estudio->estudio }}</td>
                        <td>{{ $estudio->observaciones }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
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