<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            <a href="{{ route('paciente.resultados.plan.medicamentos', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.resultados.plan.medicamentos') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-pills mr-2 {{ request()->routeIs('paciente.resultados.plan.medicamentos') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.resultados.plan.medicamentos') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Medicamentos</span>
            </a>
            <a href="{{ route('paciente.resultados.plan.laboratorios', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.resultados.plan.laboratorios') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-flask mr-2 {{ request()->routeIs('paciente.resultados.plan.laboratorios') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.resultados.plan.laboratorios') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Laboratorios</span>
            </a>
            <a href="{{ route('paciente.resultados.plan.estudios', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.resultados.plan.estudios') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-x-ray mr-2 {{ request()->routeIs('paciente.resultados.plan.estudios') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.resultados.plan.estudios') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Estudios</span>
            </a>
            <a href="{{ route('paciente.resultados.plan.interconsultas', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.resultados.plan.interconsultas') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-user-md mr-2 {{ request()->routeIs('paciente.resultados.plan.interconsultas') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.resultados.plan.interconsultas') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Interconsultas</span>
            </a>
            <a href="{{ route('paciente.resultados.plan.nofarmacologicas', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.resultados.plan.nofarmacologicas') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-spa mr-2 {{ request()->routeIs('paciente.resultados.plan.nofarmacologicas') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.resultados.plan.nofarmacologicas') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">No Farmacológicos</span>
            </a>
            <a href="{{ route('paciente.resultados.plan.pendientes', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.resultados.plan.pendientes') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-clock mr-2 {{ request()->routeIs('paciente.resultados.plan.pendientes') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.resultados.plan.pendientes') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Pendientes</span>
            </a>
        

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