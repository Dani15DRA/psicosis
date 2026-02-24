@extends('pacientes.historia.index')

@section('historia_title', 'Antecedentes Médicos')

@section('css')
<link href="{{ asset('css/form.css') }}" rel="stylesheet">
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
@endsection

@section('historia_content')
<div class="card-form">
    <h4 class="mb-0 tab-titulo"><i class="fas fa-stethoscope mr-2"></i>Antecedentes Médicos</h4>

    <div class="card-body">
        <form id="formMedicos" action="{{ route('paciente.historia.medicos.store', $paciente->codigo) }}" method="POST">
            @csrf

            <!-- SECCIÓN: ENFERMEDADES BIOMÉDICAS -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-virus mr-2"></i>Enfermedades Biomédicas</h5>
                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Enfermedades:</label>
                    <div class="col-md-9">
                        <div id="enfermedades-container" class="mb-2">
                            @php
                                $enfermedadValues = [
                                    $paciente->antecedentesMedicos->enfermedades1 ?? '',
                                    $paciente->antecedentesMedicos->enfermedades2 ?? '',
                                    $paciente->antecedentesMedicos->enfermedades3 ?? '',
                                    $paciente->antecedentesMedicos->enfermedades4 ?? '',
                                    $paciente->antecedentesMedicos->enfermedades5 ?? ''
                                ];
                                $filledEnfermedades = array_filter($enfermedadValues, function($value) {
                                    return !empty(trim($value));
                                });
                                $totalEnfermedades = max(1, count($filledEnfermedades));
                            @endphp

                            @for($i = 1; $i <= $totalEnfermedades; $i++)
                                <div class="input-group mt-2 enfermedades-group" data-index="{{ $i }}">
                                    <input type="text" class="form-control" 
                                        name="enfermedades{{ $i }}" 
                                        id="enfermedades{{ $i }}" 
                                        value="{{ $enfermedadValues[$i-1] }}"
                                        placeholder="Enfermedad {{ $i }}">
                                    @if($i > 1)
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="removeField('enfermedades', {{ $i }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('enfermedades')">
                                <i class="fas fa-plus"></i> Agregar enfermedad
                            </button>
                            <small class="text-muted ml-2">Máximo 5 enfermedades</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: MEDICACIÓN -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-pills mr-2"></i>Medicación</h5>
                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Medicamentos:</label>
                    <div class="col-md-9">
                        <div id="medicacion-container" class="mb-2">
                            @php
                                $medicacionValues = [
                                    $paciente->antecedentesMedicos->medicacion1 ?? '',
                                    $paciente->antecedentesMedicos->medicacion2 ?? '',
                                    $paciente->antecedentesMedicos->medicacion3 ?? '',
                                    $paciente->antecedentesMedicos->medicacion4 ?? '',
                                    $paciente->antecedentesMedicos->medicacion5 ?? ''
                                ];
                                $filledMedicacion = array_filter($medicacionValues, function($value) {
                                    return !empty(trim($value));
                                });
                                $totalMedicacion = max(1, count($filledMedicacion));
                            @endphp

                            @for($i = 1; $i <= $totalMedicacion; $i++)
                                <div class="input-group mt-2 medicacion-group" data-index="{{ $i }}">
                                    <input type="text" class="form-control" 
                                        name="medicacion{{ $i }}" 
                                        id="medicacion{{ $i }}" 
                                        value="{{ $medicacionValues[$i-1] }}"
                                        placeholder="Medicación {{ $i }}">
                                    @if($i > 1)
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="removeField('medicacion', {{ $i }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                        
                        <div class="mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('medicacion')">
                                <i class="fas fa-plus"></i> Agregar medicación
                            </button>
                            <small class="text-muted ml-2">Máximo 5 medicaciones</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: ANTECEDENTES QUIRÚRGICOS Y HOSPITALARIOS -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-hospital-alt mr-2"></i>Antecedentes Quirúrgicos y Hospitalarios</h5>
                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Accidentes:</label>
                    <div class="col-md-9">
                        <input type="text" maxlength="500" class="form-control" name="accidentes" id="accidentes" 
                            value="{{ $paciente->antecedentesMedicos->accidentes  ?? '' }}"
                            placeholder="Describa accidentes relevantes">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Cirugías:</label>
                    <div class="col-md-9">
                        <input type="text" maxlength="500" class="form-control" name="cirugias" id="cirugias" 
                            value="{{ $paciente->antecedentesMedicos->cirugias  ?? '' }}"
                            placeholder="Describa cirugías previas">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Hospitalizaciones:</label>
                    <div class="col-md-9">
                        <input type="text" maxlength="500" class="form-control" name="hospitalizaciones" id="hospitalizaciones" 
                            value="{{ $paciente->antecedentesMedicos->hospitalizaciones  ?? '' }}"
                            placeholder="Describa hospitalizaciones previas">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: ALERGIAS -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-allergies mr-2"></i>Alergias</h5>
                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">¿Tiene alergias?:</label>
                    <div class="col-md-9">
                        <div class="mb-3">
                            <div class="btn-group-toggle-simple">
                                <input type="radio" 
                                       name="tiene_alergia" 
                                       id="tiene_alergia_si" 
                                       value="1" 
                                       autocomplete="off"
                                       {{ $paciente->antecedentesMedicos->tiene_alergia == 1 ? 'checked' : '' }}
                                       onchange="toggleAlergiaFields(true)">
                                <label for="tiene_alergia_si" class="btn-radio-simple">
                                    <i class="fas fa-check mr-1"></i> Sí
                                </label>
                                
                                <input type="radio" 
                                       name="tiene_alergia" 
                                       id="tiene_alergia_no" 
                                       value="2" 
                                       autocomplete="off"
                                       {{ $paciente->antecedentesMedicos->tiene_alergia == 2 ? 'checked' : '' }}
                                       onchange="toggleAlergiaFields(false)">
                                <label for="tiene_alergia_no" class="btn-radio-simple">
                                    <i class="fas fa-times mr-1"></i> No
                                </label>
                            </div>
                        </div>
                        
                        <div id="alergia-fields" style="display: {{ $paciente->antecedentesMedicos->tiene_alergia == 1 ? 'block' : 'none' }};">
                            <div id="alergia-container">
                                @php
                                    $alergiaBreveValues = [
                                        $paciente->antecedentesMedicos->alergia_breve1 ?? '',
                                        $paciente->antecedentesMedicos->alergia_breve2 ?? '',
                                        $paciente->antecedentesMedicos->alergia_breve3 ?? '',
                                        $paciente->antecedentesMedicos->alergia_breve4 ?? '',
                                        $paciente->antecedentesMedicos->alergia_breve5 ?? ''
                                    ];
                                    $alergiaTextoValues = [
                                        $paciente->antecedentesMedicos->alergia_texto1 ?? '',
                                        $paciente->antecedentesMedicos->alergia_texto2 ?? '',
                                        $paciente->antecedentesMedicos->alergia_texto3 ?? '',
                                        $paciente->antecedentesMedicos->alergia_texto4 ?? '',
                                        $paciente->antecedentesMedicos->alergia_texto5 ?? ''
                                    ];
                                    
                                    $filledAlergias = 0;
                                    for($j = 0; $j < 5; $j++) {
                                        if (!empty(trim($alergiaBreveValues[$j])) || !empty(trim($alergiaTextoValues[$j]))) {
                                            $filledAlergias = $j + 1;
                                        }
                                    }
                                    $totalAlergias = max(1, $filledAlergias);
                                @endphp

                                @for($i = 1; $i <= $totalAlergias; $i++)
                                    <div class="alergia-group mt-2" data-index="{{ $i }}">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <input type="text" class="form-control" 
                                                    name="alergia_breve{{ $i }}" 
                                                    id="alergia_breve{{ $i }}" 
                                                    value="{{ $alergiaBreveValues[$i-1] }}"
                                                    placeholder="Alergia {{ $i }} (breve)">
                                            </div>
                                            <div class="col-md-6">
                                                <input type="text" class="form-control" 
                                                    name="alergia_texto{{ $i }}" 
                                                    id="alergia_texto{{ $i }}" 
                                                    value="{{ $alergiaTextoValues[$i-1] }}"
                                                    placeholder="Descripción detallada">
                                            </div>
                                            @if($i > 1)
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                                            onclick="removeField('alergia', {{ $i }})">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endfor
                            </div>
                            
                            <div class="mt-2">
                                <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('alergia')">
                                    <i class="fas fa-plus"></i> Agregar alergia
                                </button>
                                <small class="text-muted ml-2">Máximo 5 alergias</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: SUSTANCIAS DE ABUSO -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-exclamation-triangle mr-2"></i>Sustancias de Abuso</h5>
                
                <div class="form-group">
                    <!-- Tabaco -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Tabaco:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="tabaco" 
                                               id="tabaco_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->tabaco == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('tabaco', true)">
                                        <label for="tabaco_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="tabaco" 
                                               id="tabaco_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->tabaco == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('tabaco', false)">
                                        <label for="tabaco_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="tabaco_texto" id="tabaco_texto" 
                                        value="{{ $paciente->antecedentesMedicos->tabaco_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->tabaco == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Alcohol -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Alcohol:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="alcohol" 
                                               id="alcohol_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->alcohol == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('alcohol', true)">
                                        <label for="alcohol_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="alcohol" 
                                               id="alcohol_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->alcohol == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('alcohol', false)">
                                        <label for="alcohol_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="alcohol_texto" id="alcohol_texto" 
                                        value="{{ $paciente->antecedentesMedicos->alcohol_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->alcohol == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- THC -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>THC:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="thc" 
                                               id="thc_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->thc == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('thc', true)">
                                        <label for="thc_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="thc" 
                                               id="thc_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->thc == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('thc', false)">
                                        <label for="thc_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="thc_texto" id="thc_texto" 
                                        value="{{ $paciente->antecedentesMedicos->thc_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->thc == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Derivados de la Cocaína -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Cocaína:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="cocacina" 
                                               id="cocacina_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->cocacina == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('cocacina', true)">
                                        <label for="cocacina_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="cocacina" 
                                               id="cocacina_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->cocacina == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('cocacina', false)">
                                        <label for="cocacina_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="cocacina_texto" id="cocacina_texto" 
                                        value="{{ $paciente->antecedentesMedicos->cocacina_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->cocacina == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Anfetaminas -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Anfetaminas:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="anfetaminas" 
                                               id="anfetaminas_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->anfetaminas == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('anfetaminas', true)">
                                        <label for="anfetaminas_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="anfetaminas" 
                                               id="anfetaminas_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->anfetaminas == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('anfetaminas', false)">
                                        <label for="anfetaminas_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="anfetaminas_texto" id="anfetaminas_texto" 
                                        value="{{ $paciente->antecedentesMedicos->anfetaminas_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->anfetaminas == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Opioides -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Opioides:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="opioides" 
                                               id="opioides_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->opioides == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('opioides', true)">
                                        <label for="opioides_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="opioides" 
                                               id="opioides_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->opioides == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('opioides', false)">
                                        <label for="opioides_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="opioides_texto" id="opioides_texto" 
                                        value="{{ $paciente->antecedentesMedicos->opioides_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->opioides == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Alucinógenos -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Alucinógenos:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="alucinogenos" 
                                               id="alucinogenos_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->alucinogenos == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('alucinogenos', true)">
                                        <label for="alucinogenos_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="alucinogenos" 
                                               id="alucinogenos_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->alucinogenos == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('alucinogenos', false)">
                                        <label for="alucinogenos_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="alucinogenos_texto" id="alucinogenos_texto" 
                                        value="{{ $paciente->antecedentesMedicos->alucinogenos_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->alucinogenos == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sedantes -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Sedantes:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="sedantes" 
                                               id="sedantes_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->sedantes == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('sedantes', true)">
                                        <label for="sedantes_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="sedantes" 
                                               id="sedantes_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->sedantes == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('sedantes', false)">
                                        <label for="sedantes_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="sedantes_texto" id="sedantes_texto" 
                                        value="{{ $paciente->antecedentesMedicos->sedantes_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->sedantes == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Inhalantes -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Inhalantes:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="inhalantes" 
                                               id="inhalantes_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->inhalantes == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('inhalantes', true)">
                                        <label for="inhalantes_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="inhalantes" 
                                               id="inhalantes_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->inhalantes == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('inhalantes', false)">
                                        <label for="inhalantes_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="inhalantes_texto" id="inhalantes_texto" 
                                        value="{{ $paciente->antecedentesMedicos->inhalantes_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->inhalantes == 1 ? 'block' : 'none' }};"
                                        placeholder="Frecuencia, cantidad, años de consumo">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Otros -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Otros:</strong>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" name="otros_sustancias" id="otros_sustancias" 
                                        value="{{ $paciente->antecedentesMedicos->otros_sustancias ?? '' }}"
                                        placeholder="Especifique otras sustancias no mencionadas">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: TRASTORNOS -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-brain mr-2"></i>Trastornos</h5>
                
                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Trastornos:</label>
                    <div class="col-md-9">
                        <div id="trastornos-container" class="mb-2">
                            @php
                                $trastornosValues = [
                                    $paciente->antecedentesMedicos->trastornos1 ?? '',
                                    $paciente->antecedentesMedicos->trastornos2 ?? '',
                                    $paciente->antecedentesMedicos->trastornos3 ?? '',
                                    $paciente->antecedentesMedicos->trastornos4 ?? '',
                                    $paciente->antecedentesMedicos->trastornos5 ?? ''
                                ];
                                $filledTrastornos = array_filter($trastornosValues, function($value) {
                                    return !empty(trim($value));
                                });
                                $totalTrastornos = max(1, count($filledTrastornos));
                            @endphp

                            @for($i = 1; $i <= $totalTrastornos; $i++)
                                <div class="input-group mt-2 trastornos-group" data-index="{{ $i }}">
                                    <input type="text" class="form-control" 
                                        name="trastornos{{ $i }}" 
                                        id="trastornos{{ $i }}" 
                                        value="{{ $trastornosValues[$i-1] }}"
                                        placeholder="Trastorno {{ $i }}">
                                    @if($i > 1)
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-danger btn-sm" 
                                                    onclick="removeField('trastornos', {{ $i }})">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            @endfor
                        </div>
                        
                        <div class="mt-2">
                            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('trastornos')">
                                <i class="fas fa-plus"></i> Agregar trastorno
                            </button>
                            <small class="text-muted ml-2">Máximo 5 trastornos</small>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Personalidad Previa:</label>
                    <div class="col-md-9">
                        <input type="text" maxlength="500" class="form-control" name="personalidad" id="personalidad" 
                            value="{{ $paciente->antecedentesMedicos->personalidad ?? '' }}"
                            placeholder="Describa características de personalidad previas">
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-md-3 col-form-label form-label">Problemas Legales:</label>
                    <div class="col-md-9">
                        <input type="text" maxlength="500" class="form-control" name="legales" id="legales" 
                            value="{{ $paciente->antecedentesMedicos->legales ?? '' }}"
                            placeholder="Describa problemas legales relevantes">
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: ASPECTOS POSITIVOS -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-thumbs-up mr-2"></i>Aspectos Positivos</h5>
                
                <div class="form-group">
                    <!-- talentos -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Talentos:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="talentos" 
                                               id="talentos_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->talentos == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('talentos', true)">
                                        <label for="talentos_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="talentos" 
                                               id="talentos_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->talentos == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('talentos', false)">
                                        <label for="talentos_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="talentos_texto" id="talentos_texto" 
                                        value="{{ $paciente->antecedentesMedicos->talentos_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->talentos == 1 ? 'block' : 'none' }};"
                                        placeholder="Describa talentos o habilidades especiales">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- cumplimiento -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Cumplimiento de acuerdos:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="cumplimiento" 
                                               id="cumplimiento_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->cumplimiento == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('cumplimiento', true)">
                                        <label for="cumplimiento_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="cumplimiento" 
                                               id="cumplimiento_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->cumplimiento == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('cumplimiento', false)">
                                        <label for="cumplimiento_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="cumplimiento_texto" id="cumplimiento_texto" 
                                        value="{{ $paciente->antecedentesMedicos->cumplimiento_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->cumplimiento == 1 ? 'block' : 'none' }};"
                                        placeholder="Describa capacidad de cumplimiento">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- soportefamiliar -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Soporte Familiar y Social:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="soportefamiliar" 
                                               id="soportefamiliar_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->soportefamiliar == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('soportefamiliar', true)">
                                        <label for="soportefamiliar_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="soportefamiliar" 
                                               id="soportefamiliar_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->soportefamiliar == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('soportefamiliar', false)">
                                        <label for="soportefamiliar_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="soportefamiliar_texto" id="soportefamiliar_texto" 
                                        value="{{ $paciente->antecedentesMedicos->soportefamiliar_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->soportefamiliar == 1 ? 'block' : 'none' }};"
                                        placeholder="Describa soporte familiar disponible">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- segurosalud -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Seguro de Salud:</strong>
                                </div>
                                <div class="col-md-3">
                                    <div class="btn-group-toggle-simple">
                                        <input type="radio" 
                                               name="segurosalud" 
                                               id="segurosalud_si" 
                                               value="1" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->segurosalud == 1 ? 'checked' : '' }}
                                               onchange="toggleTextField('segurosalud', true)">
                                        <label for="segurosalud_si" class="btn-radio-simple">
                                            <i class="fas fa-check mr-1"></i> Sí
                                        </label>
                                        
                                        <input type="radio" 
                                               name="segurosalud" 
                                               id="segurosalud_no" 
                                               value="2" 
                                               autocomplete="off"
                                               {{ $paciente->antecedentesMedicos->segurosalud == 2 ? 'checked' : '' }}
                                               onchange="toggleTextField('segurosalud', false)">
                                        <label for="segurosalud_no" class="btn-radio-simple">
                                            <i class="fas fa-times mr-1"></i> No
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" class="form-control" name="segurosalud_texto" id="segurosalud_texto" 
                                        value="{{ $paciente->antecedentesMedicos->segurosalud_texto ?? '' }}"
                                        style="display: {{ $paciente->antecedentesMedicos->segurosalud == 1 ? 'block' : 'none' }};"
                                        placeholder="Describa tipo de seguro de salud">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Otros -->
                    <div class="card mb-3">
                        <div class="card-body py-2">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <strong>Otros:</strong>
                                </div>
                                <div class="col-md-9">
                                    <input type="text" class="form-control" name="otros" id="otros" 
                                        value="{{ $paciente->antecedentesMedicos->otros ?? '' }}"
                                        placeholder="Otros aspectos positivos relevantes">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SECCIÓN: INFORMACIÓN ADICIONAL -->
            <div class="mb-4">
                <h5 class="text-primary mb-3"><i class="fas fa-clipboard-list mr-2"></i>Información Adicional</h5>
                
                <div class="form-group">
                    <label for="informacion_adicional_medico" class="form-label mb-2">
                        <i class="fas fa-sticky-note mr-2"></i>Observaciones Adicionales
                    </label>
                    <textarea class="form-control" id="informacion_adicional_medico" 
                              name="informacion_adicional_medico" rows="4"
                              placeholder="Agregue cualquier información médica adicional relevante...">{{ $paciente->antecedentesMedicos->informacion_adicional }}</textarea>
                </div>
            </div>

            <!-- BOTONES DE ACCIÓN -->
            <div class="border-top pt-4 mt-4">
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-outline-secondary" id="btnCancelar">
                        <i class="fas fa-arrow-left mr-2"></i> Volver al Historial
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnGuardar">
                        <i class="fas fa-save mr-2"></i> Guardar Antecedentes Médicos
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Contadores para cada tipo de campo
let fieldCounts = {
    enfermedades: {{ $totalEnfermedades }},
    medicacion: {{ $totalMedicacion }},
    alergia: {{ $totalAlergias }},
    trastornos: {{ $totalTrastornos }}
};

const maxFields = 5;

// Función para mostrar/ocultar campos de alergia
function toggleAlergiaFields(show) {
    const alergiaFields = document.getElementById('alergia-fields');
    if (show) {
        alergiaFields.style.display = 'block';
    } else {
        alergiaFields.style.display = 'none';
        // Limpiar los campos cuando se selecciona "No"
        clearAlergiaFields();
    }
}

// Función para limpiar los campos de alergia
function clearAlergiaFields() {
    const alergiaInputs = document.querySelectorAll('#alergia-container input');
    alergiaInputs.forEach(input => {
        input.value = '';
    });
}

// Función para mostrar/ocultar campos de texto
function toggleTextField(fieldName, show) {
    const textField = document.getElementById(fieldName + '_texto');
    console.log('toggleTextField:', fieldName, show, textField);
    
    if (textField) {
        if (show) {
            textField.style.display = 'block';
        } else {
            textField.style.display = 'none';
            textField.value = ''; // Limpiar el campo cuando se selecciona "No"
        }
    }
}

// Inicializar la visibilidad al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOMContentLoaded - Inicializando campos');
    
    // Inicializar alergias
    const tieneAlergiaSi = document.getElementById('tiene_alergia_si');
    const tieneAlergiaNo = document.getElementById('tiene_alergia_no');
    
    if (tieneAlergiaSi && tieneAlergiaSi.checked) {
        console.log('Alergias: Sí está seleccionado');
        toggleAlergiaFields(true);
    } else if (tieneAlergiaNo && tieneAlergiaNo.checked) {
        console.log('Alergias: No está seleccionado');
        toggleAlergiaFields(false);
    }
    
    // Inicializar sustancias y aspectos positivos
    const substances = ['tabaco', 'alcohol', 'thc', 'cocacina', 'anfetaminas', 'opioides', 
                        'alucinogenos', 'sedantes', 'inhalantes', 'talentos',
                        'cumplimiento','soportefamiliar','segurosalud'];
    
    substances.forEach(function(substance) {
        const radioSi = document.getElementById(substance + '_si');
        const radioNo = document.getElementById(substance + '_no');
        const textField = document.getElementById(substance + '_texto');
        
        console.log('Verificando:', substance, 'radioSi:', radioSi, 'radioNo:', radioNo, 'textField:', textField);
        
        if (radioSi && radioSi.checked) {
            console.log(substance + ': Sí está seleccionado');
            if (textField) {
                textField.style.display = 'block';
            }
        } else if (radioNo && radioNo.checked) {
            console.log(substance + ': No está seleccionado');
            if (textField) {
                textField.style.display = 'none';
            }
        }
    });
});

// Añadir event listeners para los botones radio personalizados
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-radio-simple')) {
        const radioId = e.target.getAttribute('for');
        if (radioId) {
            const radio = document.getElementById(radioId);
            if (radio) {
                // Marcar el radio button como seleccionado
                radio.checked = true;
                
                // Remover la clase 'selected' de todos los botones en este grupo
                const group = e.target.closest('.btn-group-toggle-simple');
                group.querySelectorAll('.btn-radio-simple').forEach(btn => {
                    btn.classList.remove('selected');
                });
                
                // Añadir clase 'selected' al botón clickeado
                e.target.classList.add('selected');
                
                // Disparar el evento onchange
                if (radio.onchange) {
                    radio.onchange();
                } else if (radio.hasAttribute('onchange')) {
                    eval(radio.getAttribute('onchange'));
                }
            }
        }
    }
});

function addField(type) {
    if (fieldCounts[type] >= maxFields) {
        return;
    }
    
    fieldCounts[type]++;
    const container = document.getElementById(`${type}-container`);
    const newGroup = document.createElement('div');
    
    if (type === 'alergia') {
        newGroup.className = 'alergia-group mt-2';
        newGroup.setAttribute('data-index', fieldCounts[type]);
        newGroup.innerHTML = `
            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" 
                        name="alergia_breve${fieldCounts[type]}" 
                        id="alergia_breve${fieldCounts[type]}" 
                        placeholder="Alergia ${fieldCounts[type]} (breve)">
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" 
                        name="alergia_texto${fieldCounts[type]}" 
                        id="alergia_texto${fieldCounts[type]}" 
                        placeholder="Descripción detallada">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-outline-danger btn-sm" 
                            onclick="removeField('alergia', ${fieldCounts[type]})">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        `;
    } else {
        newGroup.className = `input-group mt-2 ${type}-group`;
        newGroup.setAttribute('data-index', fieldCounts[type]);
        newGroup.innerHTML = `
            <input type="text" class="form-control" 
                name="${type}${fieldCounts[type]}" 
                id="${type}${fieldCounts[type]}" 
                placeholder="${capitalizeFirst(type)} ${fieldCounts[type]}">
            <div class="input-group-append">
                <button type="button" class="btn btn-outline-danger btn-sm" 
                        onclick="removeField('${type}', ${fieldCounts[type]})">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
    }
    
    container.appendChild(newGroup);
}

function removeField(type, index) {
    const group = document.querySelector(`#${type}-container [data-index="${index}"]`);
    if (group) {
        group.remove();
        fieldCounts[type]--;
        reindexFields(type);
    }
}

function reindexFields(type) {
    const groups = document.querySelectorAll(`#${type}-container .${type}-group`);
    fieldCounts[type] = groups.length;
    
    groups.forEach((group, index) => {
        const newIndex = index + 1;
        group.setAttribute('data-index', newIndex);
        
        if (type === 'alergia') {
            const breveInput = group.querySelector(`input[name^="alergia_breve"]`);
            const textoInput = group.querySelector(`input[name^="alergia_texto"]`);
            
            if (breveInput) {
                breveInput.name = `alergia_breve${newIndex}`;
                breveInput.id = `alergia_breve${newIndex}`;
                breveInput.placeholder = `Alergia ${newIndex} (breve)`;
            }
            
            if (textoInput) {
                textoInput.name = `alergia_texto${newIndex}`;
                textoInput.id = `alergia_texto${newIndex}`;
            }
        } else {
            const input = group.querySelector('input');
            if (input) {
                input.name = `${type}${newIndex}`;
                input.id = `${type}${newIndex}`;
                input.placeholder = `${capitalizeFirst(type)} ${newIndex}`;
            }
        }
        
        const removeBtn = group.querySelector('.btn-outline-danger');
        if (removeBtn) {
            removeBtn.setAttribute('onclick', `removeField('${type}', ${newIndex})`);
        }
    });
}

function capitalizeFirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Inicializar estado de botones radio al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    // Marcar como seleccionados los botones que tienen el radio checked
    document.querySelectorAll('input[type="radio"]:checked').forEach(function(radio) {
        var labelFor = document.querySelector('label[for="' + radio.id + '"]');
        if (labelFor) {
            labelFor.classList.add('selected');
        }
    });
});
</script>

<style>
.btn-group-toggle-simple {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.btn-group-toggle-simple input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.btn-radio-simple {
    min-width: 100px;
    padding: 0.5rem 1rem;
    border: 1.5px solid #d1d5db;
    color: #4b5563;
    background-color: #f9fafb;
    font-weight: 500;
    transition: all 0.2s ease;
    border-radius: 6px;
    cursor: pointer;
    text-align: center;
    display: inline-block;
    position: relative;
}

.btn-radio-simple:hover {
    border-color: #9ca3af;
    background-color: #ffffff;
    color: #1f2937;
}

.btn-radio-simple.selected {
    border-color: #1f3156 !important;
    background-color: rgba(31, 49, 86, 0.1) !important;
    color: #1f3156 !important;
    font-weight: 600 !important;
    box-shadow: 0 0 0 1px #1f3156 !important;
}

.btn-radio-simple i {
    margin-right: 6px;
    font-size: 1rem;
}
</style>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Botón Cancelar
    $('#btnCancelar').click(function() {
        window.location.href = "{{ route('paciente.historia', $paciente->codigo) }}";
    });
    
    // Envío del formulario
    $('#formMedicos').submit(function(e) {
        e.preventDefault();
        
        const form = $(this);
        const formData = form.serialize();
        const btnGuardar = $('#btnGuardar');
        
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
                         .html('<i class="fas fa-save mr-2"></i> Guardar Antecedentes');
                
                Swal.fire({
                    icon: 'success',
                    title: 'Guardado',
                    text: response.message || 'Antecedentes guardados correctamente',
                    timer: 1500,
                    showConfirmButton: false
                });
                
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            },
            error: function(xhr) {
                btnGuardar.prop('disabled', false)
                         .html('<i class="fas fa-save mr-2"></i> Guardar Antecedentes');
                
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