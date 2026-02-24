<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historia Clínica - {{ $paciente->nombres }} {{ $paciente->paterno }} {{ $paciente->materno }}</title>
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
    <div class="container">
        <!-- Botones de impresión (solo visible en navegador) -->
        <div class="no-print">
            <button onclick="window.print()" class="btn-print">
                🖨️ Imprimir Historia Clínica
            </button>
            <button onclick="window.history.back()" class="btn-print btn-back">
                ← Volver
            </button>
        </div>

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
        <div class="header-info-container">
            <div class="contact-info left"></div>
                <div class="contact-info right">Fecha: {{ $fecha_cita }}
            </div>                    
        </div>
        <!-- TÍTULO FILIACIÓN -->
                 <div class="section-title">FILIACIÓN DEL PACIENTE</div>     

                     
        <!-- DATOS DEL PACIENTE - CORREGIDO PARA ALINEACIÓN -->
        <table class="data-table">
            <tr>
                <td class="label">N° Documento</td>
                <td class="value">{{ $paciente->tipo_documento }}: {{ $paciente->nro_documento }}</td>
                <td class="label">Paciente</td>
                <td class="value">{{ strtoupper($paciente->nombres) }} {{ strtoupper($paciente->paterno) }} {{ strtoupper($paciente->materno) }}</td>
            </tr>
            <tr>
                <td class="label">Lugar de Nacimiento</td>
                <td class="value">{{ $paciente->lug_nacimiento ?? 'No registrado' }}</td>
                <td class="label">Estado Civil</td>
                <td class="value">{{ $paciente->est_civil ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Fec. Nacimiento</td>
                <td class="value">{{ \Carbon\Carbon::parse($paciente->fec_nacimiento)->format('d/m/Y') }}</td>
                <td class="label">Edad</td>
                <td class="value">{{ \Carbon\Carbon::parse($paciente->fec_nacimiento)->age }} años</td>
            </tr>
            <tr>
                <td class="label">Grado de Instrucción</td>
                <td class="value">{{ $paciente->grado_instruccion ?? 'No registrado' }}</td>
                <td class="label">Sexo</td>
                <td class="value">{{ $paciente->sexo == 'M' ? 'Masculino' : 'Femenino' }}</td>
            </tr>
            <tr>
                <td class="label">Centro Laboral</td>
                <td class="value">{{ $paciente->centro_laboral ?? 'No registrado' }}</td>
                <td class="label">Ocupación</td>
                <td class="value">{{ $paciente->ocupacion ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Domicilio</td>
                <td class="value" colspan="3">{{ $paciente->domicilio ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Distrito</td>
                <td class="value">{{ $paciente->distrito ?? 'No registrado' }}</td>
                <td class="label">Raza</td>
                <td class="value">{{ $paciente->raza ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Religión</td>
                <td class="value">{{ $paciente->religion ?? 'No registrado' }}</td>
                <td class="label">Telf. Fijo</td>
                <td class="value">{{ $paciente->telefono ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Telf. Móvil</td>
                <td class="value">{{ $paciente->celular ?? 'No registrado' }}</td>
                <td class="label">Correo</td>
                <td class="value">{{ $paciente->correo ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Persona Responsable</td>
                <td class="value" colspan="3">{{ $paciente->responsable ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Informante</td>
                <td class="value">{{ $paciente->informante ?? 'No registrado' }}</td>
                <td class="label">Fuente</td>
                <td class="value">{{ $paciente->fuente ?? 'No registrado' }}</td>
            </tr>
            <tr>
                <td class="label">Fuente de Referencia Nº 2</td>
                <td class="value">{{ $paciente->fuente2 ?? 'No registrado' }}</td>
                <td class="label">Terapeuta</td>
                <td class="value">{{ $paciente->terapeuta ?? 'No registrado' }}</td>
            </tr>
        </table>

        <!-- ANAMNESIS -->
        @if($paciente->anamnesis)
        <div class="page-break"></div>
        <div class="section-title">ANAMNESIS</div>
        <div class="content-section">
            <div class="field-group">
                <div class="field-label">Motivo de Consulta:</div>
                <div class="field-value">{{ $paciente->anamnesis->motivo ?? 'No especificado' }}</div>
            </div>
            <div class="medical-data">
                <div class="medical-item">
                    <div class="label">Tiempo de Enfermedad:</div>
                    <div class="value">{{ $paciente->anamnesis->tiempo1 ?? 'No especificado' }}</div>
                </div>
                <div class="medical-item">
                    <div class="label">Curso:</div>
                    <div class="value">{{ $paciente->anamnesis->curso ?? 'No especificado' }}</div>
                </div>
            </div>
            
            <div class="field-group">
                <div class="field-label">Cronología de los Síntomas:</div>
                <div class="field-value">
                {{ $paciente->anamnesis->sintomas_limpio  ?? 'No especificado' }}</div>
            </div>
            
            
        </div>
        @endif

        <!-- ANTECEDENTES PERSONALES -->
        <div class="content-section">
            <div class="section-title">ANTECEDENTES PERSONALES</div>
            
            <!-- PRENATAL -->
            @if($paciente->prenatal)
            <div class="section-subtitle">Antecedentes Prenatales</div>
            <table class="data-table">
                <tr>
                    <td class="label">Embarazo:</td>
                    <td class="value" colspan="3">
                        {{ isset($paciente->prenatal->embarazo) ? ($paciente->prenatal->embarazo == 1 ? 'Deseado' : ($paciente->prenatal->embarazo == 2 ? 'No deseado' : '-')) : 'No especificado' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Planificación:</td>
                    <td class="value" colspan="1">
                        {{ isset($paciente->prenatal->planificacion) ? ($paciente->prenatal->planificacion == 1 ? 'Sí' : ($paciente->prenatal->planificacion == 2 ? 'No' : '-')) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->prenatal->planificacion_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Control Pre-Natal:</td>
                    <td class="value" colspan="1">
                        {{ isset($paciente->prenatal->prenatal) ? ($paciente->prenatal->prenatal == 1 ? 'Completo' : ($paciente->prenatal->prenatal == 2 ? 'Incompleto' : '-')) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->prenatal->prenatal_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Complicaciones obstetricas:</td>
                    <td class="value" colspan="1">
                        {{ isset($paciente->prenatal->obstetricias) ? ($paciente->prenatal->obstetricias == 1 ? 'Sí' : ($paciente->prenatal->obstetricias == 2 ? 'No' : '-')) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->prenatal->obstericias_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Parto:</td>
                    <td class="value" colspan="1">
                        {{ isset($paciente->prenatal->parto) ? ($paciente->prenatal->parto == 1 ? 'A Término' : ($paciente->prenatal->parto == 2 ? 'Pretermino' : ($paciente->prenatal->parto == 3 ? 'Post-termino' :'-'))) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->prenatal->parto_texto ?? ' ' }}</td>
                </tr>

            </table>
            @endif
            
            <!-- INFANCIA -->
            @if($paciente->antecedentesInfancia)
            <div class="section-subtitle">Antecedentes en Infancia-Niñez</div>
             <table class="data-table">
                <tr>
                    <td class="label">Vacunas:</td>
                    <td class="value" colspan="4">
                        {{ isset($paciente->antecedentesInfancia->vacunas) ? ($paciente->antecedentesInfancia->vacunas == 1 ? 'Completas' : ($paciente->antecedentesInfancia->vacunas == 2 ? 'Incompletas' : '-')) : 'No especificado' }}
                    </td>
                </tr>
                <tr>
                    <td class="label">Planificación:</td>
                    <td class="value" colspan="4"> {{ isset($paciente->antecedentesInfancia->lactancia) ? ($paciente->antecedentesInfancia->lactancia == 0 ? '-' : $paciente->antecedentesInfancia->lactancia) : ' ' }} </td>           
                </tr>
                <tr>
                    <td class="label">Desarrollo Psicomotor:</td>
                    <td class="value" colspan="1">Levantar la cabeza:</td>
                    <td class="value" colspan="1">
                    {{ isset($paciente->antecedentesInfancia->dp_levantarcabeza1) ? ($paciente->antecedentesInfancia->dp_levantarcabeza1 == 0 ? '-'  : $paciente->antecedentesInfancia->dp_levantarcabeza1) : 'No especificado' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_levantarcabeza2 ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_levantarcabeza3 ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Gatear:</td>
                    <td class="value" colspan="1">
                    {{ isset($paciente->antecedentesInfancia->dp_gatear1) ? ($paciente->antecedentesInfancia->dp_gatear1 == 0 ? '-'  : $paciente->antecedentesInfancia->dp_gatear1) : 'No especificado' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_gatear2 ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_gatear3 ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Ponerse de Pie:</td>
                    <td class="value" colspan="1">
                    {{ isset($paciente->antecedentesInfancia->dp_ponersepie1) ? ($paciente->antecedentesInfancia->dp_ponersepie1 == 0 ? '-'  : $paciente->antecedentesInfancia->dp_ponersepie1) : 'No especificado' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_ponersepie2 ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_ponersepie3 ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Caminar con Apoyo:</td>
                    <td class="value" colspan="1">
                    {{ isset($paciente->antecedentesInfancia->dp_caminarapoyo1) ? ($paciente->antecedentesInfancia->dp_caminarapoyo1 == 0 ? '-'  : $paciente->antecedentesInfancia->dp_caminarapoyo1) : 'No especificado' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_caminarapoyo2 ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_caminarapoyo3 ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Caminar Solo:</td>
                    <td class="value" colspan="1">
                    {{ isset($paciente->antecedentesInfancia->dp_caminarsolo1) ? ($paciente->antecedentesInfancia->dp_caminarsolo1 == 0 ? '-'  : $paciente->antecedentesInfancia->dp_caminarsolo1) : 'No especificado' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_caminarsolo2 ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_caminarsolo3 ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Primeras Palabras:</td>
                    <td class="value" colspan="1">
                    {{ isset($paciente->antecedentesInfancia->dp_primeraspalabras1) ? ($paciente->antecedentesInfancia->dp_primeraspalabras1 == 0 ? '-'  : $paciente->antecedentesInfancia->dp_primeraspalabras1) : 'No especificado' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_primeraspalabras2 ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesInfancia->dp_primeraspalabras3 ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Niñez:</td>
                    <td class="value" colspan="1">Socialización:</td>
                    <td class="value" colspan="3">{{ $paciente->antecedentesInfancia->ni_socializacion ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Timidez:</td>
                    <td class="value" colspan="3">{{ $paciente->antecedentesInfancia->ni_timidez ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Aislamiento:</td>
                    <td class="value" colspan="3">{{ $paciente->antecedentesInfancia->ni_aislamiento ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Enuresis:</td>
                    <td class="value" colspan="3">{{ $paciente->antecedentesInfancia->ni_enuresis ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Encopresis:</td>
                    <td class="value" colspan="3">{{ $paciente->antecedentesInfancia->ni_encopresis ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Rendimiento Académico:</td>
                    <td class="value" colspan="2">
                        {{ isset($paciente->antecedentesInfancia->rendimiento_academico) ? ($paciente->antecedentesInfancia->rendimiento_academico == 1 ? 'Bajo' : 
                        ($paciente->antecedentesInfancia->rendimiento_academico == 2 ? 'Normal' : ($paciente->antecedentesInfancia->rendimiento_academico == 3 ? 'Sobresaliente' :  '-'))) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->antecedentesInfancia->rendimiento_academico_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Información Adicional:</td>
                    <td class="value" colspan="4" style="word-wrap: break-word; overflow-wrap: break-word; white-space: normal;">
                        {{ $paciente->antecedentesInfancia->informacion_adicional ?? ' ' }}
                    </td>
                </tr>
            </table>
            @endif
            
            <!-- ADOLESCENCIA -->
            @if($paciente->antecedentesAdolescente)
            <div class="section-subtitle">Antecedentes en Adolescencia</div>
            <table class="data-table">
                <tr>
                    <td class="label">Conductas Disociales:</td>
                    <td class="value" colspan="1">
                        {{ isset($paciente->antecedentesAdolescente->conductas_disociales) ? ($paciente->antecedentesAdolescente->conductas_disociales == 1 ? 'Sí' : ($paciente->antecedentesAdolescente->conductas_disociales == 2 ? 'No' : '-')) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->antecedentesAdolescente->conductas_disociales_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Servicio Militar:</td>
                    <td class="value" colspan="1">
                        {{ isset($paciente->antecedentesAdolescente->servicio_militar) ? ($paciente->antecedentesAdolescente->servicio_militar == 1 ? 'Sí' : ($paciente->antecedentesAdolescente->servicio_militar == 2 ? 'No' : '-')) : 'No especificado' }}
                    </td>
                    <td class="value" colspan="2">{{ $paciente->antecedentesAdolescente->servicio_militar_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Historia Sexual y Marital:</td>
                    <td class="value" colspan="1">Edad de inicio de relaciones sexuales:</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->iniciosexo ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->iniciosexo_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Número de matrimonio:</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->matrimonios ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->matrimonios_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Número de Hijo:</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->hijos ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->hijos_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Aborto:</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->aborto ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->aborto_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Uso de métodos Anticonceptivos:</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->metodo ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->metodo_texto ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label"></td>
                    <td class="value" colspan="1">Enfermedades de transmisión sexual:</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->enfermedad ?? ' ' }}</td>
                    <td class="value" colspan="1">{{ $paciente->antecedentesAdolescente->enfermedad_texto ?? ' ' }}</td>
                </tr>
            </table>
            @endif

                
            <!-- ANTECEDENTES MÉDICOS -->
            @if($paciente->antecedentesMedicos)
            <div class="section-subtitle">Antecedentes Médicos</div>
            <table class="data-table">
                <!-- Enfermedades Biomédicas -->
                <tr>
                    <td class="label" colspan="3">Enfermedades Biomédicas:</td>
                </tr>
                @php
                    $enfermedades = [];
                    for($i = 1; $i <= 5; $i++) {
                        $campo = 'enfermedades' . $i;
                        $valor = $paciente->antecedentesMedicos->$campo ?? null;
                        if(!empty(trim($valor))) {
                            $enfermedades[$i] = $valor;
                        }
                    }
                @endphp
                @forelse($enfermedades as $numero => $enfermedad)
                    <tr>
                        <td class="label" style="width: 150px; padding-left: 20px;">Enfermedad {{ $numero }}:</td>
                        <td class="value" colspan="2">{{ $enfermedad }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="value" colspan="3">-</td>
                    </tr>
                @endforelse
                
                <!-- Medicación -->
                <tr>
                    <td class="label" colspan="3" style="padding-top: 10px;">Medicación Previa:</td>
                </tr>
                @php
                    $medicaciones = [];
                    for($i = 1; $i <= 5; $i++) {
                        $campo = 'medicacion' . $i;
                        $valor = $paciente->antecedentesMedicos->$campo ?? null;
                        if(!empty(trim($valor))) {
                            $medicaciones[$i] = $valor;
                        }
                    }
                @endphp
                @forelse($medicaciones as $numero => $medicacion)
                    <tr>
                        <td class="label" style="width: 150px; padding-left: 20px;">Medicación {{ $numero }}:</td>
                        <td class="value" colspan="2">{{ $medicacion }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="value" colspan="3">-</td>
                    </tr>
                @endforelse
                
                <!-- Otros campos médicos -->
                <tr>
                    <td class="label" style="width: 200px;">Accidentes:</td>
                    <td class="value" colspan="2">{{ $paciente->antecedentesMedicos->accidentes ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Cirugías:</td>
                    <td class="value" colspan="2">{{ $paciente->antecedentesMedicos->cirugias ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Hospitalizaciones:</td>
                    <td class="value" colspan="2">{{ $paciente->antecedentesMedicos->hospitalizaciones ?? ' ' }}</td>
                </tr>
                
                <!-- Alergia Medicamentos -->
                <tr>
                    <td class="label">Alergia Medicamentos:</td>
                    <td class="value" colspan="2">
                        @if(isset($paciente->antecedentesMedicos->tiene_alergia))
                            @if($paciente->antecedentesMedicos->tiene_alergia == 1)
                                Sí
                                @php
                                    $hayAlergias = false;
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @php
                                        $alergiaBreve = 'alergia_breve' . $i;
                                        $alergiaTexto = 'alergia_texto' . $i;
                                        $valorBreve = $paciente->antecedentesMedicos->$alergiaBreve ?? null;
                                        $valorTexto = $paciente->antecedentesMedicos->$alergiaTexto ?? null;
                                    @endphp
                                    @if(!empty(trim($valorBreve)) || !empty(trim($valorTexto)))
                                        @php $hayAlergias = true; @endphp
                                        <div style="margin-top: 5px;">
                                            @if(!empty(trim($valorBreve)))
                                                <strong>Alergia {{ $i }} (breve):</strong> {{ $valorBreve }}
                                            @endif
                                            @if(!empty(trim($valorTexto)))
                                                @if(!empty(trim($valorBreve)))<br>@endif
                                                <strong>Alergia {{ $i }} (detalle):</strong> {{ $valorTexto }}
                                            @endif
                                        </div>
                                    @endif
                                @endfor
                                @if(!$hayAlergias)
                                    <span class="text-muted">(No se especificaron alergias)</span>
                                @endif
                            @elseif($paciente->antecedentesMedicos->tiene_alergia == 2)
                                No
                            @else
                                -
                            @endif
                        @else
                            No especificado
                        @endif
                    </td>
                </tr>
                
                <!-- Sustancias de abuso -->
                <tr>
                    <td class="label" rowspan="10" style="vertical-align: top;">Sustancias de abuso:</td>
                    <td class="label" style="width: 100px;">Tabaco:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->tabaco) ? ($paciente->antecedentesMedicos->tabaco == 1 ? 'Sí' : ($paciente->antecedentesMedicos->tabaco == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->tabaco) && $paciente->antecedentesMedicos->tabaco == 1 && !empty(trim($paciente->antecedentesMedicos->tabaco_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->tabaco_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Alcohol:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->alcohol) ? ($paciente->antecedentesMedicos->alcohol == 1 ? 'Sí' : ($paciente->antecedentesMedicos->alcohol == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->alcohol) && $paciente->antecedentesMedicos->alcohol == 1 && !empty(trim($paciente->antecedentesMedicos->alcohol_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->alcohol_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">THC:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->thc) ? ($paciente->antecedentesMedicos->thc == 1 ? 'Sí' : ($paciente->antecedentesMedicos->thc == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->thc) && $paciente->antecedentesMedicos->thc == 1 && !empty(trim($paciente->antecedentesMedicos->thc_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->thc_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Derivados de la Cocaína:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->cocacina) ? ($paciente->antecedentesMedicos->cocacina == 1 ? 'Sí' : ($paciente->antecedentesMedicos->cocacina == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->cocacina) && $paciente->antecedentesMedicos->cocacina == 1 && !empty(trim($paciente->antecedentesMedicos->cocacina_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->cocacina_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Anfetaminas:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->anfetaminas) ? ($paciente->antecedentesMedicos->anfetaminas == 1 ? 'Sí' : ($paciente->antecedentesMedicos->anfetaminas == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->anfetaminas) && $paciente->antecedentesMedicos->anfetaminas == 1 && !empty(trim($paciente->antecedentesMedicos->anfetaminas_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->anfetaminas_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Opioides:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->opioides) ? ($paciente->antecedentesMedicos->opioides == 1 ? 'Sí' : ($paciente->antecedentesMedicos->opioides == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->opioides) && $paciente->antecedentesMedicos->opioides == 1 && !empty(trim($paciente->antecedentesMedicos->opioides_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->opioides_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Alucinogenos:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->alucinogenos) ? ($paciente->antecedentesMedicos->alucinogenos == 1 ? 'Sí' : ($paciente->antecedentesMedicos->alucinogenos == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->alucinogenos) && $paciente->antecedentesMedicos->alucinogenos == 1 && !empty(trim($paciente->antecedentesMedicos->alucinogenos_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->alucinogenos_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Sedantes:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->sedantes) ? ($paciente->antecedentesMedicos->sedantes == 1 ? 'Sí' : ($paciente->antecedentesMedicos->sedantes == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->sedantes) && $paciente->antecedentesMedicos->sedantes == 1 && !empty(trim($paciente->antecedentesMedicos->sedantes_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->sedantes_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Inhalantes:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->inhalantes) ? ($paciente->antecedentesMedicos->inhalantes == 1 ? 'Sí' : ($paciente->antecedentesMedicos->inhalantes == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->inhalantes) && $paciente->antecedentesMedicos->inhalantes == 1 && !empty(trim($paciente->antecedentesMedicos->inhalantes_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->inhalantes_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Otros:</td>
                    <td class="value" >{{ $paciente->antecedentesMedicos->otros_sustancias ?? ' ' }}</td>
                </tr>

                <!-- Trastornos -->
                <tr>
                    <td class="label" colspan="3" style="padding-top: 10px;">Trastornos:</td>
                </tr>
                @php
                    $trastornos = [];
                    for($i = 1; $i <= 5; $i++) {
                        $campo = 'trastornos' . $i;
                        $valor = $paciente->antecedentesMedicos->$campo ?? null;
                        if(!empty(trim($valor))) {
                            $trastornos[$i] = $valor;
                        }
                    }
                @endphp
                @forelse($trastornos as $numero => $trastorno)
                    <tr>
                        <td class="label" style="width: 150px; padding-left: 20px;">Trastorno {{ $numero }}:</td>
                        <td class="value" colspan="2">{{ $trastorno }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="value" colspan="3">-</td>
                    </tr>
                @endforelse
                <tr>
                    <td class="label">Personalidad Previa:</td>
                    <td class="value"  colspan="2">{{ $paciente->antecedentesMedicos->personalidad ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Problemas Legales:</td>
                    <td class="value"  colspan="2">{{ $paciente->antecedentesMedicos->legales ?? ' ' }}</td>
                </tr>

                <!-- Aspectos Positivos-->
                <tr>
                    <td class="label" rowspan="5" style="vertical-align: top;">Aspectos Positivos:</td>
                    <td class="label" style="width: 100px;">Talentos:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->talentos) ? ($paciente->antecedentesMedicos->talentos == 1 ? 'Sí' : ($paciente->antecedentesMedicos->talentos == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->talentos) && $paciente->antecedentesMedicos->talentos == 1 && !empty(trim($paciente->antecedentesMedicos->talentos_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->talentos_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Cumplimiento de acuerdos:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->cumplimiento) ? ($paciente->antecedentesMedicos->cumplimiento == 1 ? 'Sí' : ($paciente->antecedentesMedicos->cumplimiento == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->cumplimiento) && $paciente->antecedentesMedicos->cumplimiento == 1 && !empty(trim($paciente->antecedentesMedicos->cumplimiento_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->cumplimiento_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Soporte Familiar y Social:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->soportefamiliar) ? ($paciente->antecedentesMedicos->soportefamiliar == 1 ? 'Sí' : ($paciente->antecedentesMedicos->soportefamiliar == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->soportefamiliar) && $paciente->antecedentesMedicos->soportefamiliar == 1 && !empty(trim($paciente->antecedentesMedicos->soportefamiliar_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->soportefamiliar_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Seguro de Salud:</td>
                    <td class="value">
                        {{ isset($paciente->antecedentesMedicos->segurosalud) ? ($paciente->antecedentesMedicos->segurosalud == 1 ? 'Sí' : ($paciente->antecedentesMedicos->segurosalud == 2 ? 'No' : '-')) : 'No especificado' }}
                        @if(isset($paciente->antecedentesMedicos->segurosalud) && $paciente->antecedentesMedicos->segurosalud == 1 && !empty(trim($paciente->antecedentesMedicos->segurosalud_texto ?? '')))
                            <div style="margin-top: 3px; font-style: italic;">
                                Detalle: {{ $paciente->antecedentesMedicos->segurosalud_texto }}
                            </div>
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label">Otros:</td>
                    <td class="value" >{{ $paciente->antecedentesMedicos->otros ?? ' ' }}</td>
                </tr>
                <tr>
                    <td class="label">Información Adicional:</td>
                    <td class="value"  colspan="2">{{ $paciente->antecedentesMedicos->informacion_adicional ?? ' ' }}</td>
                </tr>
            </table>
            @endif

        </div>

        <!-- ANTECEDENTES FAMILIARES -->
        <div class="content-section">
            <div class="section-title">ANTECEDENTES FAMILIARES</div>
            <!-- ANTECEDENTES FAMILIARES -->
            @if($paciente->antecedentesFamiliares)
            <table class="data-table">
                <tr>
                    <td class="label" colspan="1">Vínculo Familiar</td>
                    <td class="label" colspan="1">Trastornos / Enfermedades</td>
                </tr>
                @php
                    $vinculo = [];
                    $vinculo2 = [];
                    for($i = 1; $i <= 5; $i++) {
                        $campo = 'vinculo' . $i;
                        $campo2 = 'vinculo' . $i.'_texto';
                        $valor = $paciente->antecedentesFamiliares->$campo ?? null;
                        $valor2 = $paciente->antecedentesFamiliares->$campo2 ?? null;
                        if(!empty(trim($valor)) || !empty(trim($valor2))) {
                            $vinculo[$i] = $valor;
                            $vinculo2[$i] = $valor2;
                        }
                    }
                @endphp
                @forelse($vinculo as $numero => $vinculoItem)
                    <tr>
                        <td class="value" colspan="1">{{ $vinculoItem ?? '-' }}</td>
                        <td class="value" colspan="1">{{ $vinculo2[$numero] ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="value" colspan="2">-</td>
                    </tr>
                @endforelse        
            </table>
            @endif
        </div>

        <!-- EXAMEN FÍSICO -->
        @if($primerExamenFisico)
        <div class="content-section">
            <div class="section-title">EXAMEN FÍSICO INICIAL</div>
            
            <table class="data-table">
                <tr>
                    <td class="label">FC</td>
                    <td class="value">{{ $primerExamenFisico->fc ?? '--' }}</td>
                    <td class="label">PA</td>
                    <td class="value">{{ $primerExamenFisico->pa ?? '--' }}</td>
                </tr>
                <tr>
                    <td class="label">FR</td>
                    <td class="value">{{ $primerExamenFisico->fr ?? '--' }}</td>
                    <td class="label">Temp</td>
                    <td class="value">{{ $primerExamenFisico->temp ?? '--' }}</td>
                </tr>
                <tr>
                    <td class="label">Peso</td>
                    <td class="value">{{ $primerExamenFisico->peso ?? '--' }} kg</td>
                    <td class="label">Talla</td>
                    <td class="value">{{ $primerExamenFisico->talla ?? '--' }} cm</td>
                </tr>
                <tr>
                    <td class="label">IMC</td>
                    <td class="value">
                    {{ $primerExamenFisico && $primerExamenFisico->peso && $primerExamenFisico->talla ? number_format($primerExamenFisico->peso / pow($primerExamenFisico->talla, 2), 2) : '' }}</td>
                    <td class="label">Perímetro Abdominal</td>
                    <td class="value">{{ $primerExamenFisico->per_abd ?? '--' }} cm</td>
                </tr>
            </table>
            
            <table class="data-table">
                @php
                    // Función para verificar contenido (solo definida una vez)
                    function tieneContenidoFisico($valor) {
                        return isset($valor) && !empty(trim($valor));
                    }
                    
                    $campos = [
                        'general' => 'General',
                        'piel' => 'Piel',
                        'cabeza' => 'Cabeza y Cuello',
                        'cardiovascular' => 'Cardiovascular',
                        'torax' => 'Torax y Pulmones',
                        'gastrointestinal' => 'Gastrointestinal',
                        'extremidades' => 'Extremidades',
                        'neurologico' => 'Neurológico'
                    ];
                    
                    $filasMostradas = false;
                @endphp
                
                @foreach($campos as $campo => $etiqueta)
                    @php
                        $valor = $primerExamenFisico->$campo ?? null;
                        $campoTexto = $campo . '_texto';
                        $valorTexto = $primerExamenFisico->$campoTexto ?? null;
                        
                        // Determinar qué mostrar
                        $valorEspecifico = null;
                        if(isset($valor)) {
                            if($valor == 1) {
                                $valorEspecifico = 'Normal';
                            } elseif($valor == 2) {
                                $valorEspecifico = 'Anormal';
                            } elseif($valor == 0) {
                                $valorEspecifico = '-';
                            }
                        }
                        
                        $textoValido = tieneContenidoFisico($valorTexto);
                        
                        // Mostrar fila solo si: tiene valor específico (1, 2) O tiene texto con contenido
                        // NOTA: Si el valor es 0 y no tiene texto, NO se muestra
                        $mostrarFila = (isset($valorEspecifico) && $valor != 0) || $textoValido;
                    @endphp
                    
                    @if($mostrarFila)
                        @php $filasMostradas = true; @endphp
                        <tr>
                            <td class="label">{{ $etiqueta }}:</td>
                            <td class="value" colspan="1">
                                {{ $valorEspecifico ?? '-' }}
                            </td>
                            <td class="value" colspan="2">
                                {{ $textoValido ? $valorTexto : ' ' }}
                            </td>
                        </tr>
                    @endif
                @endforeach
                
                @if(!$filasMostradas)
                    <tr>
                        <td class="value" colspan="4">No se han registrado datos del examen físico</td>
                    </tr>
                @endif
            </table>
            
        </div>
        @endif

        <!-- EXAMEN MENTAL -->
        @if($primerExamenMental)
        <div class="content-section">
            <div class="section-title">EXAMEN MENTAL INICIAL</div>
            
            <table class="data-table">
                @php
                    // NOTA: Ya no definimos la función aquí, usamos un nombre diferente o movemos fuera
                    $campos = [
                        'aspecto' => 'Aspecto General y Conducta',
                        'lenguaje' => 'Lenguaje',
                        'animo' => 'Ánimo',
                        'afecto' => 'Afecto',
                        'percepcion' => 'Percepción',
                        'pensamiento' => 'Pensamiento',
                        'sensorio' => 'Sensorio y Orientación',
                        'conciencia' => 'Conciencia de Enfermedad'
                    ];
                    
                    $filasMostradas = false;
                @endphp
                
                @foreach($campos as $campo => $etiqueta)
                    @php
                        $valor = $primerExamenMental->$campo ?? null;
                        $campoTexto = $campo . '_texto';
                        $valorTexto = $primerExamenMental->$campoTexto ?? null;
                        
                        // Determinar qué mostrar
                        $valorEspecifico = null;
                        if(isset($valor)) {
                            if($valor == 1) {
                                $valorEspecifico = 'Normal';
                            } elseif($valor == 2) {
                                $valorEspecifico = 'Anormal';
                            } elseif($valor == 0) {
                                $valorEspecifico = '-';
                            }
                        }
                        
                        // Usamos la misma lógica pero sin definir función nueva
                        $textoValido = isset($valorTexto) && !empty(trim($valorTexto));
                        
                        // Mostrar fila solo si: tiene valor específico (1, 2) O tiene texto con contenido
                        $mostrarFila = (isset($valorEspecifico) && $valor != 0) || $textoValido;
                    @endphp
                    
                    @if($mostrarFila)
                        @php $filasMostradas = true; @endphp
                        <tr>
                            <td class="label">{{ $etiqueta }}:</td>
                            <td class="value" colspan="1">
                                {{ $valorEspecifico ?? '-' }}
                            </td>
                            <td class="value" colspan="2">
                                {{ $textoValido ? $valorTexto : ' ' }}
                            </td>
                        </tr>
                    @endif
                @endforeach
                
                @if(!$filasMostradas)
                    <tr>
                        <td class="value" colspan="4">No se han registrado datos del examen mental</td> <!-- CORREGIDO -->
                    </tr>
                @endif
            </table>
        </div>
        @endif


        <!-- DIAGNÓSTICO -->
        @if($primerDiagnostico)
        <div class="content-section">
            <div class="section-title">DIAGNÓSTICO</div>
            
            @php
                $diagnostico = $primerDiagnostico;
            @endphp
            
            <div class="field-group">
                <div class="field-label">Diagnósticos Biomédicos:</div>
                <div class="field-value">
                    @for($i = 1; $i <= 5; $i++)
                        @if(!empty($diagnostico->{'b_diagnostico'.$i}))
                            • {{ $diagnostico->{'b_diagnostico'.$i} }}<br>
                        @endif
                    @endfor
                </div>
            </div>
            
            <div class="field-group">
                <div class="field-label">Diagnósticos de Salud Mental:</div>
                <div class="field-value">
                    @for($i = 1; $i <= 5; $i++)
                        @if(!empty($diagnostico->{'s_diagnostico'.$i}))
                            • {{ $diagnostico->{'s_diagnostico'.$i} }}<br>
                        @endif
                    @endfor
                </div>
            </div>
        </div>
        @endif

        <!-- PLAN DE TRATAMIENTO -->
        <div class="content-section">
            <div class="section-title">PLAN DE TRATAMIENTO</div>
            
            <!-- Medicamentos -->
            @if($pacienteMedicamentos->count() > 0)
            <div class="field-group">
                <div class="field-label">Medicamentos:</div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Medicamento</th>
                            <th>Observaciones</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacienteMedicamentos as $medicamento)
                        <tr>
                            <td>{{ $medicamento->medicamento }}</td>
                            <td>{{ $medicamento->observaciones }}</td>
                            <td>{{ \Carbon\Carbon::parse($medicamento->fec_registro)->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Exámenes de Laboratorio -->
            @if($pacienteLaboratorio->count() > 0)
            <div class="field-group">
                <div class="field-label">Exámenes Solicitados:</div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Examen</th>
                            <th>Categoría</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacienteLaboratorio as $laboratorio)
                        <tr>
                            <td>{{ $laboratorio->laboratorio }}</td>
                            <td>{{ $laboratorio->cat_descripcion }}</td>
                            <td>{{ \Carbon\Carbon::parse($laboratorio->fec_registro)->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif

            <!-- Estudios Externos -->
            @if($pacienteEstudios->count() > 0)
            <div class="field-group">
                <div class="field-label">Estudios Externos:</div>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Estudio</th>
                            <th>Observaciones</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pacienteEstudios as $estudio)
                        <tr>
                            <td>{{ $estudio->estudio }}</td>
                            <td>{{ $estudio->observaciones }}</td>
                            <td>{{ \Carbon\Carbon::parse($estudio->fec_registro)->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>

        <!-- FIRMA -->
        <div class="signature">
            <div class="signature-container">
                <!-- Fecha a la izquierda -->
                <div class="date-section">
                    <div class="date-text">
                        Fecha impresión: {{ \Carbon\Carbon::now()->format('d/m/Y') }}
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
</body>
</html>