@props(['paciente'])
<div class="card shadow-lg mb-2">
    <div class="card-header text-white border-0 py-3">
        <h3 class="card-title mb-0 d-flex align-items-center">
            <i class="fas fa-user-circle me-2"></i>
            <span>Información del Paciente</span>
        </h3>
    </div>
    <div class="card-body p-4">
        <div class="row g-3 mb-4">
            @if($paciente->antecedentesMedicos && $paciente->antecedentesMedicos->tiene_alergia == 1)
                <div class="col-lg-6">
                    <div class="alert alert-danger border-0 shadow-sm mb-0 py-3" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-triangle fa-lg text-danger me-2 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-2">
                                    <i class="fas fa-bell me-1"></i> ALERTA DE ALERGIAS
                                </h6>
                                <ul class="mb-0 ps-3 small">
                                    @for($i = 1; $i <= 5; $i++)
                                        @php
                                            $alergiaCampo = 'alergia_texto' . $i;
                                            $alergiaBreve = 'alergia_breve' . $i;
                                        @endphp
                                        @if(!empty($paciente->antecedentesMedicos->$alergiaBreve))
                                            <li class="mb-1">
                                                <strong>{{ $paciente->antecedentesMedicos->$alergiaBreve }}:</strong>
                                                {{ $paciente->antecedentesMedicos->$alergiaCampo }}
                                            </li>
                                        @endif
                                    @endfor
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($paciente->fec_nacimiento)
                @php
                    $fechaNacimiento = \Carbon\Carbon::parse($paciente->fec_nacimiento);
                    $hoy = \Carbon\Carbon::now();
                    
                    // Calcular el cumpleaños de este año
                    $cumpleaniosEsteAnio = $fechaNacimiento->copy()->year($hoy->year);
                    
                    // Calcular días desde/hasta el cumpleaños más cercano
                    $diasHastaCumpleanios = $hoy->diffInDays($cumpleaniosEsteAnio, false);
                    
                    // Si el cumpleaños ya pasó este año, calcular también el del próximo año
                    if ($diasHastaCumpleanios < 0) {
                        $cumpleaniosProximoAnio = $cumpleaniosEsteAnio->copy()->addYear();
                        $diasHastaProximo = $hoy->diffInDays($cumpleaniosProximoAnio, false);
                        
                        // Usar el que esté más cerca en el rango de ±5 días
                        if (abs($diasHastaCumpleanios) <= 5) {
                            $diasCercanos = $diasHastaCumpleanios;
                            $cumpleaniosCercano = $cumpleaniosEsteAnio;
                        } elseif ($diasHastaProximo <= 5) {
                            $diasCercanos = $diasHastaProximo;
                            $cumpleaniosCercano = $cumpleaniosProximoAnio;
                        } else {
                            $diasCercanos = null;
                            $cumpleaniosCercano = null;
                        }
                    } else {
                        if ($diasHastaCumpleanios <= 5) {
                            $diasCercanos = $diasHastaCumpleanios;
                            $cumpleaniosCercano = $cumpleaniosEsteAnio;
                        } else {
                            $diasCercanos = null;
                            $cumpleaniosCercano = null;
                        }
                    }
                @endphp
                
                @if(!is_null($diasCercanos) && !is_null($cumpleaniosCercano))
                    <div class="col-lg-6">
                        <div class="alert alert-warning border-0 shadow-sm mb-0 py-3" role="alert">
                            <div class="d-flex align-items-start">
                                <i class="fas fa-birthday-cake fa-lg text-warning me-2 mt-1"></i>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-2">
                                        <i class="fas fa-gift me-1"></i> PRÓXIMO CUMPLEAÑOS
                                    </h6>
                                    <div class="small">
                                        <div class="mb-1">
                                            <strong>Nació:</strong> {{ $fechaNacimiento->format('d/m/Y') }}
                                        </div>
                                        <div class="mb-2">
                                            <strong>Cumple:</strong> {{ $cumpleaniosCercano->format('d/m/Y') }}
                                        </div>
                                        @if($diasCercanos == 0)
                                            <span class="badge bg-success px-2 py-1">
                                                <i class="fas fa-trophy me-1"></i> ¡HOY! 🎉
                                            </span>
                                        @elseif($diasCercanos > 0)
                                            <span class="badge bg-info px-2 py-1">
                                                <i class="fas fa-clock me-1"></i> Faltan {{ $diasCercanos }} día(s)
                                            </span>
                                        @else
                                            <span class="badge bg-secondary px-2 py-1">
                                                Hace {{ abs($diasCercanos) }} día(s)
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <div class="row g-4">
            <input type="hidden" name="codigoPaciente" value="{{ $paciente->codigo }}">

            {{-- Documento --}}
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="form-group">
                    <label class="font-weight-bold text-primary d-flex align-items-center">
                        <i class="fas fa-id-card"></i>
                        <span>{{ $paciente->tipo_documento }}</span>
                    </label>
                    <div class="bg-light rounded p-3 d-flex align-items-center justify-content-between" style="min-height: 55px;">
                        <span class="font-weight-bold text-dark">
                            {{ $paciente->nro_documento }}
                        </span>
                        <i class="fas fa-check-circle text-success"></i>
                    </div>
                </div>
            </div>

            {{-- Nombre Completo --}}
            <div class="col-lg-6 col-md-6 mb-4">
                <div class="form-group">
                    <label class="font-weight-bold text-primary d-flex align-items-center">
                        <i class="fas fa-user-tag"></i>
                        <span>Nombre Completo</span>
                    </label>
                    <div class="bg-light rounded p-3 d-flex align-items-center justify-content-between" style="min-height: 55px;">
                        <span class="font-weight-bold text-dark">
                            {{ $paciente->paterno }} {{ $paciente->materno }}, {{ $paciente->nombres }}
                        </span>
                        <i class="fas fa-user-check text-info"></i>
                    </div>
                </div>
            </div>

            {{-- Edad --}}
            <div class="col-lg-3 col-md-12 mb-4">
                <div class="form-group">
                    <label class="font-weight-bold text-primary d-flex align-items-center">
                        <i class="fas fa-birthday-cake"></i>
                        <span>Edad</span>
                    </label>
                    <div class="bg-light rounded p-3 d-flex align-items-center justify-content-between" style="min-height: 55px;">
                        <span class="font-weight-bold text-dark">
                            @if($paciente->fec_nacimiento)
                                {{ $fechaNacimiento->age ?? \Carbon\Carbon::parse($paciente->fec_nacimiento)->age }} años
                            @else
                                <span class="text-muted">No registrada</span>
                            @endif
                        </span>
                        <i class="fas fa-calendar-alt text-warning"></i>
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
    <link href="{{ asset('css/header.css') }}" rel="stylesheet">
<style>

    .alert {
        border-radius: 10px;
    }
    
    .alert h6 {
        font-size: 0.9rem;
    }
    
    .badge {
        font-size: 0.75rem;
        font-weight: 600;
        border-radius: 6px;
    }
</style>