{{-- recursos/views/pacientes/seguimiento/partials/sidebar.blade.php --}}
<div class="card border-0 shadow-sm" >
    <div style="width: 100%;">
        <div class="list-group list-group-flush">
            <!-- Selector de fecha -->
            <div class="list-group-item border-0 py-3 px-3">
                <label for="fechaSeguimiento" class="font-weight-bold mb-2">
                    <i class="fas fa-calendar-alt mr-2 text-primary"></i>Seleccionar Fecha
                </label>
                <select class="form-control" id="fechaSeguimiento" 
                        onchange="mostrarSeguimientoPorFecha(this.value)">
                    <option value="">-- Selecciona una fecha --</option>
                    @foreach($citasSeguimiento as $cita)
                        <option value="{{ $cita->cod_secuencia }}" 
                                {{ ($citaSeleccionada && $cita->cod_secuencia == $citaSeleccionada) ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} - 
                            {{ $cita->hora ?? 'Sin hora' }}
                        </option>
                    @endforeach
                </select>
                @if($citasSeguimiento->isEmpty())
                    <small class="text-muted mt-2 d-block">
                        <i class="fas fa-info-circle mr-1"></i>No hay citas de seguimiento registradas
                    </small>
                @endif
            </div>
            
            <!-- Subjetivo -->
            <a href="{{ route('paciente.seguimiento.subjetivo', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.seguimiento.subjetivo') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-file-medical-alt mr-2 {{ request()->routeIs('paciente.seguimiento.subjetivo') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.seguimiento.subjetivo') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Subjetivo</span>
            </a>
            
            <!-- Objetivo con submenú -->
            <div class="list-group-item border-0 py-3 px-3">
                <div class="d-flex justify-content-between align-items-center cursor-pointer" 
                     data-toggle="collapse" data-target="#submenu-objetivo">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-clipboard-check mr-2 {{ request()->routeIs('paciente.seguimiento.objetivo.*') ? 'text-primary-dark' : 'text-muted' }}"></i>
                        <span class="font-weight-bold {{ request()->routeIs('paciente.seguimiento.objetivo.*') ? 'text-primary-dark' : 'text-dark' }}">Objetivo</span>
                    </div>
                    <i class="fas fa-chevron-down text-muted transition-rotate {{ request()->routeIs('paciente.seguimiento.objetivo.*') ? 'rotate-180' : '' }}"></i>
                </div>
                <div class="collapse {{ request()->routeIs('paciente.seguimiento.objetivo.*') ? 'show' : '' }}" 
                     id="submenu-objetivo">
                    <div class="list-group list-group-flush ml-3 mt-2">
                        <a href="{{ route('paciente.seguimiento.objetivo.examenFisico', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.objetivo.examenFisico') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-stethoscope mr-2 {{ request()->routeIs('paciente.seguimiento.objetivo.examenFisico') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Examen Físico
                        </a>
                        <a href="{{ route('paciente.seguimiento.objetivo.examenMental', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.objetivo.examenMental') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-brain mr-2 {{ request()->routeIs('paciente.seguimiento.objetivo.examenMental') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Examen Mental
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Apreciación -->
            <a href="{{ route('paciente.seguimiento.apreciacion', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.seguimiento.apreciacion') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-lightbulb mr-2 {{ request()->routeIs('paciente.seguimiento.apreciacion') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.seguimiento.apreciacion') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Apreciación</span>
            </a>
            
            <!-- Plan de plan -->
            <div class="list-group-item border-0 py-3 px-3">
                <div class="d-flex justify-content-between align-items-center cursor-pointer" 
                     data-toggle="collapse" data-target="#submenu-plan">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-file-medical mr-2 {{ request()->routeIs('paciente.seguimiento.plan.*') ? 'text-primary-dark' : 'text-muted' }}"></i>
                        <span class="font-weight-bold {{ request()->routeIs('paciente.seguimiento.plan.*') ? 'text-primary-dark' : 'text-dark' }}">Plan de Tratamiento</span>
                    </div>
                    <i class="fas fa-chevron-down text-muted transition-rotate {{ request()->routeIs('paciente.seguimiento.plan.*') ? 'rotate-180' : '' }}"></i>
                </div>
                <div class="collapse {{ request()->routeIs('paciente.seguimiento.plan.*') ? 'show' : '' }}" 
                     id="submenu-plan">
                    <div class="list-group list-group-flush ml-3 mt-2">
                        <a href="{{ route('paciente.seguimiento.plan.medicamentos', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.plan.medicamentos') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-pills mr-2 {{ request()->routeIs('paciente.seguimiento.plan.medicamentos') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Medicamentos
                        </a>
                        <a href="{{ route('paciente.seguimiento.plan.laboratorios', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.plan.laboratorios') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-flask mr-2 {{ request()->routeIs('paciente.seguimiento.plan.laboratorios') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Laboratorios
                        </a>
                        <a href="{{ route('paciente.seguimiento.plan.estudios', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.plan.estudios') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-file-medical-alt mr-2 {{ request()->routeIs('paciente.seguimiento.plan.estudios') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Estudios
                        </a>
                        <a href="{{ route('paciente.seguimiento.plan.interconsultas', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.plan.interconsultas') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-user-md mr-2 {{ request()->routeIs('paciente.seguimiento.plan.interconsultas') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Interconsultas
                        </a>
                        <a href="{{ route('paciente.seguimiento.plan.nofarmacologicas', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.plan.nofarmacologicas') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-heartbeat mr-2 {{ request()->routeIs('paciente.seguimiento.plan.nofarmacologicas') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            No Farmacológicos
                        </a>
                        <a href="{{ route('paciente.seguimiento.plan.pendientes', $paciente->codigo) }}" 
                           class="list-group-item list-group-item-action border-0 py-2 px-2 {{ request()->routeIs('paciente.seguimiento.plan.pendientes') ? 'bg-light-primary active-item' : '' }}">
                            <i class="fas fa-tasks mr-2 {{ request()->routeIs('paciente.seguimiento.plan.pendientes') ? 'text-primary-dark' : 'text-muted' }}"></i>
                            Pendientes
                        </a>
                    </div>
                </div>
            </div>

            <!-- Proxima Cita -->
            <a href="{{ route('paciente.seguimiento.proximaCita', $paciente->codigo) }}" 
               class="list-group-item list-group-item-action border-0 py-3 px-3 {{ request()->routeIs('paciente.seguimiento.proximaCita') ? 'bg-light-primary active-item' : '' }}">
                <i class="fas fa-file-medical-alt mr-2 {{ request()->routeIs('paciente.seguimiento.proximaCita') ? 'text-primary-dark' : 'text-muted' }}"></i>
                <span class="{{ request()->routeIs('paciente.seguimiento.proximaCita') ? 'font-weight-bold text-primary-dark' : 'text-dark' }}">Próxima Cita</span>
            </a>

            <a href="{{ route('paciente.imprimirSeg', $paciente->codigo) }}" 
                target="_blank" 
                class="btn btn-primary mt-4"
                style="width: 100%;">
                    <i class="fas fa-print mr-2"></i>IMPRIMIR SEGUIMIENTO
                </a>
        </div>
    </div>
</div>

<script>
// Función global para manejar cambios de fecha
function mostrarSeguimientoPorFecha(codCita) {
    if (codCita) {
        // Obtener la ruta actual sin parámetros
        const currentPath = window.location.pathname;
        
        // Construir nueva URL con el parámetro cita
        const newUrl = currentPath + '?cita=' + codCita;
        
        // Redirigir a la nueva URL
        window.location.href = newUrl;
    }
}
</script>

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