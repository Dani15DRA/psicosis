<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            
            <!-- Anamnesis -->
            <a href="{{ route('paciente.historia.anamnesis', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.historia.anamnesis') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-file-medical-alt mr-2 {{ request()->routeIs('paciente.historia.anamnesis') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.historia.anamnesis') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Anamnesis</span>
            </a>
            
            <!-- Antecedentes Personales -->
            <div class="list-group-item border-0 py-3 px-3">
                <div class="d-flex justify-content-between align-items-center cursor-pointer" 
                     data-toggle="collapse" data-target="#submenu-personales">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-user-clock mr-2 text-muted"></i>
                        <span class="font-weight-bold text-dark">Ant. Personales</span>
                    </div>
                    <i class="fas fa-chevron-down text-muted transition-rotate {{ request()->routeIs('paciente.historia.antecedentes.*') ? 'rotate-180' : '' }}"></i>
                </div>
                <div class="collapse {{ request()->routeIs('paciente.historia.antecedentes.*') ? 'show' : '' }}" 
                     id="submenu-personales">
                    <div class="list-group list-group-flush ml-3 mt-2">
                        <a href="{{ route('paciente.historia.antecedentes.prenatales', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.antecedentes.prenatales') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-baby mr-2 {{ request()->routeIs('paciente.historia.antecedentes.prenatales') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Prenatales
                        </a>
                        <a href="{{ route('paciente.historia.antecedentes.infancia', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.antecedentes.infancia') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-child mr-2 {{ request()->routeIs('paciente.historia.antecedentes.infancia') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Infancia
                        </a>
                        <a href="{{ route('paciente.historia.antecedentes.adolescencia', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.antecedentes.adolescencia') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-user-graduate mr-2 {{ request()->routeIs('paciente.historia.antecedentes.adolescencia') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Adolescencia
                        </a>
                        <a href="{{ route('paciente.historia.antecedentes.medicos', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.antecedentes.medicos') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-user mr-2 {{ request()->routeIs('paciente.historia.antecedentes.medicos') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Médicos
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Antecedentes Familiares -->
            <a href="{{ route('paciente.historia.antecedentes.familiares', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.historia.antecedentes.familiares') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-users mr-2 {{ request()->routeIs('paciente.historia.antecedentes.familiares') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.historia.antecedentes.familiares') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Ant. Familiares</span>
            </a>
            
            <!-- Examen Físico -->
            <a href="{{ route('paciente.historia.examen.fisico', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.historia.examen.fisico') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-stethoscope mr-2 {{ request()->routeIs('paciente.historia.examen.fisico') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.historia.examen.fisico') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Examen Físico</span>
            </a>
            
            <!-- Examen Mental -->
            <a href="{{ route('paciente.historia.examen.mental', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.historia.examen.mental') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-brain mr-2 {{ request()->routeIs('paciente.historia.examen.mental') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.historia.examen.mental') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Examen Mental</span>
            </a>
            
            <!-- Diagnóstico -->
            <a href="{{ route('paciente.historia.diagnostico', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.historia.diagnostico') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-diagnoses mr-2 {{ request()->routeIs('paciente.historia.diagnostico') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.historia.diagnostico') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Diagnóstico</span>
            </a>
            
            <!-- Plan de Tratamiento -->
            <div class="list-group-item border-0 py-3 px-3">
                <div class="d-flex justify-content-between align-items-center cursor-pointer" 
                     data-toggle="collapse" data-target="#submenu-plan">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-medical mr-2 text-muted"></i>
                        <span class="font-weight-bold text-dark">Plan de Tratamiento</span>
                    </div>
                    <i class="fas fa-chevron-down text-muted transition-rotate {{ request()->routeIs('paciente.historia.plan.*') ? 'rotate-180' : '' }}"></i>
                </div>
                <div class="collapse {{ request()->routeIs('paciente.historia.plan.*') ? 'show' : '' }}" 
                     id="submenu-plan">
                    <div class="list-group list-group-flush ml-3 mt-2">
                        <a href="{{ route('paciente.historia.plan.medicamentos', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.plan.medicamentos') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-pills mr-2 {{ request()->routeIs('paciente.historia.plan.medicamentos') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Medicamentos
                        </a>
                        <a href="{{ route('paciente.historia.plan.laboratorios', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.plan.laboratorios') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-flask mr-2 {{ request()->routeIs('paciente.historia.plan.laboratorios') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Laboratorios
                        </a>
                        <a href="{{ route('paciente.historia.plan.estudios', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.plan.estudios') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-x-ray mr-2 {{ request()->routeIs('paciente.historia.plan.estudios') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Estudios
                        </a>
                        <a href="{{ route('paciente.historia.plan.interconsultas', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.plan.interconsultas') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-user-md mr-2 {{ request()->routeIs('paciente.historia.plan.interconsultas') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Interconsultas
                        </a>
                        <a href="{{ route('paciente.historia.plan.nofarmacologicas', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.plan.nofarmacologicas') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-spa mr-2 {{ request()->routeIs('paciente.historia.plan.nofarmacologicas') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            No Farmacológicos
                        </a>
                        <a href="{{ route('paciente.historia.plan.pendientes', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.historia.plan.pendientes') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-clock mr-2 {{ request()->routeIs('paciente.historia.plan.pendientes') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Pendientes
                        </a>

                        
                    </div>
                    
                </div>
                 <a href="{{ route('paciente.imprimir', $paciente->codigo) }}" 
                                        target="_blank" 
                                        class="btn btn-primary mt-4"
                                        style="width: 100%;">
                                            <i class="fas fa-print mr-2"></i>IMPRIMIR Historia Clínica
                                    </a>
            </div>
        </div>
    </div>
</div>

<style>
.bg-light-primary {
    background-color: rgba(31, 49, 86, 0.08) !important;
}

.active-item {
    border-left: 3px solid #1f3156 !important;
}

.text-primary-dark {
    color: #1f3156 !important;
}

.cursor-pointer {
    cursor: pointer;
}

.transition-rotate {
    transition: transform 0.3s ease;
}

.rotate-180 {
    transform: rotate(180deg);
}

.list-group-item-action {
    transition: all 0.2s ease;
    border-left: 3px solid transparent;
}

.list-group-item-action:hover {
    background-color: rgba(31, 49, 86, 0.04);
    border-left-color: rgba(31, 49, 86, 0.3);
}

.list-group-item-action:hover .text-dark,
.list-group-item-action:hover .text-muted {
    color: #1f3156 !important;
}

.list-group-item {
    border-radius: 0 !important;
}

/* Ajuste para íconos */
.list-group-item-action i {
    width: 20px;
    text-align: center;
}

/* Para elementos que no son links */
.list-group-item:not(.list-group-item-action) {
    background-color: transparent;
}

/* Para mantener consistencia en items expandibles */
.list-group-item .font-weight-bold {
    font-weight: 600 !important;
}

/* Ajuste responsive */
@media (max-width: 768px) {
    .list-group-item {
        padding: 0.75rem 1rem !important;
    }
    
    .list-group.list-group-flush.ml-3 {
        margin-left: 0.5rem !important;
    }
}
</style>