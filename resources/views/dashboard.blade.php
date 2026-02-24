@extends('adminlte::page')
@section('title', 'Dashboard')
@section('css')
<link href="{{ asset('css/main.css') }}" rel="stylesheet">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap">
<link rel="icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">
<style>
    :root {
        --primary: #2c4975ff;
        --primary-dark: #11233fff;
        --primary-light: #152e52ff;
        --secondary: #6D9878;
        --accent: #9C89B8;
        --neutral: #F8F9FA;
        --text: #2D3748;
        --text-light: #718096;
        --white: #FFFFFF;
        --border: #E2E8F0;
        --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        --hover-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }

    
    /* Header Styles */
    .header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        border-radius: 16px;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: var(--card-shadow);
        position: relative;
        overflow: hidden;
    }

    .header::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -10%;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    .header h1 {
        color: var(--white);
        font-size: 2.2rem;
        font-weight: 700;
        margin-bottom: 0.1rem;
    }

    .header-subtitle {
        color: rgba(255, 255, 255, 0.85);
        font-size: 1rem;
        font-weight: 400;
    }

    .header-date {
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    /* Cards */
    .dashboard-card {
        background: var(--white);
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        border: none;
        overflow: hidden;
        height: 100%;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }
    
    .card-header {
        background: linear-gradient(to right, var(--primary-light), var(--primary));
        color: var(--white);
        border-bottom: none;
        padding: 16px 20px;
        font-weight: 500;
        border-radius: 12px 12px 0 0 !important;
    }
    
    .card-header h6 {
        margin: 0;
        font-weight: 500;
        display: flex;
        align-items: center;
        font-size: 1.05rem;
    }
    
    .card-header h6 i {
        margin-right: 10px;
        font-size: 1.1rem;
    }
    
    .card-body {
        padding: 20px;
    }
    
    /* Stats Cards */
    .stat-card {
        padding: 24px 20px;
        text-align: center;
        border-radius: 12px;
        background: var(--white);
        box-shadow: var(--card-shadow);
        transition: all 0.3s ease;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: var(--secondary);
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--hover-shadow);
    }
    
    .stat-icon {
        font-size: 2.2rem;
        margin-bottom: 12px;
        color: var(--primary);
    }
    
    .stat-number {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-dark);
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: var(--text-light);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 500;
    }
    
    /* Charts */
    .chart-container {
        position: relative;
        height: 320px;
        padding: 10px;
    }
    
    /* Tables */
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }
    
    .modern-table thead th {
        background-color: var(--primary-light);
        color: var(--white);
        padding: 14px 16px;
        font-weight: 500;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border: none;
    }
    
    .modern-table tbody td {
        padding: 14px 16px;
        border-bottom: 1px solid var(--border);
        color: var(--text);
    }
    
    .modern-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .modern-table tbody tr {
        transition: background-color 0.2s;
    }
    
    .modern-table tbody tr:hover {
        background-color: rgba(74, 111, 165, 0.03);
    }
    
    /* Badges */
    .status-badge {
        padding: 6px 12px;
        border-radius: 16px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .status-pending {
        background-color: rgba(255, 167, 38, 0.15);
        color: #ED8936;
    }
    
    .status-completed {
        background-color: rgba(72, 187, 120, 0.15);
        color: #48BB78;
    }
    
    .status-cancelled {
        background-color: rgba(245, 101, 101, 0.15);
        color: #F56565;
    }
    
    /* Filters */
    .filter-section {
        background-color: rgba(74, 111, 165, 0.03);
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
    }
    
    .filter-title {
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 12px;
        font-size: 0.95rem;
    }
    
    .filter-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .filter-btn {
        padding: 8px 16px;
        border-radius: 20px;
        background: var(--white);
        border: 1px solid var(--border);
        color: var(--text);
        font-size: 0.85rem;
        transition: all 0.2s;
        cursor: pointer;
        font-weight: 500;
    }
    
    .filter-btn:hover, .filter-btn.active {
        background: var(--primary);
        color: var(--white);
        border-color: var(--primary);
    }
    
    /* Form Controls */
    .form-control {
        border-radius: 8px;
        border: 1px solid var(--border);
        padding: 8px 12px;
        font-size: 0.9rem;
        color: var(--text);
    }
    
    .form-control:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(74, 111, 165, 0.1);
    }
    
    /* Empty states */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: var(--text-light);
    }
    
    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 12px;
        opacity: 0.5;
        color: var(--primary);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }
        
        .stat-number {
            font-size: 1.7rem;
        }
        
        .stat-icon {
            font-size: 1.8rem;
        }
        
        .chart-container {
            height: 280px;
        }
        
        .filter-buttons {
            flex-direction: column;
        }
        
        .header h1 {
            font-size: 1.8rem;
        }
    }
</style>
@stop

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div>
                <h1><i class="fas fa-brain mr-2"></i>PsicoSys</h1>
                <p class="header-subtitle">Panel de Control y Gestión Clínica</p>
            </div>
            <div class="header-date">
                <i class="fas fa-calendar-alt"></i>
                <span>{{ now()->format('d/m/Y H:i') }}</span>
            </div>
        </div>
    </header>
    
    <!-- Stats Row -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">{{ $totalPacientes ?? 0 }}</div>
                <div class="stat-label">Total Pacientes</div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="stat-number">{{ $citasMes ?? 0 }}</div>
                <div class="stat-label">Citas del Mes</div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="stat-number">{{ $citasHoy ?? 0 }}</div>
                <div class="stat-label">Citas Hoy</div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <div class="stat-number">{{ $nuevosPacientesMes ?? 0 }}</div>
                <div class="stat-label">Nuevos Pacientes</div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row">
        <!-- Patients Chart -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h6><i class="fas fa-chart-line mr-2"></i>Registro de Pacientes por Mes</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="pacientesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Gender Distribution -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h6><i class="fas fa-venus-mars mr-2"></i>Distribución por Género</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="generoChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Second Charts Row -->
    <div class="row">
        <!-- Appointments Chart -->
        <div class="col-xl-8 col-lg-7 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h6><i class="fas fa-calendar-check mr-2"></i>Citas por Mes</h6>
                </div>
                <div class="card-body">
                    <div class="filter-section">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="filter-title">Filtrar por tipo de cita:</div>
                                <div class="filter-buttons">
                                    <button class="filter-btn active" data-filter="all">Todas</button>
                                    @foreach($tiposCita as $tipo)
                                    <button class="filter-btn" data-filter="{{ $tipo }}">{{ $tipo }}</button>
                                    @endforeach
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="filter-title">Año:</div>
                                <select class="form-control" id="yearFilter">
                                    @for($i = date('Y'); $i >= date('Y') - 3; $i--)
                                    <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="citasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Appointments Status -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h6><i class="fas fa-chart-pie mr-2"></i>Estado de Citas</h6>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="estadoCitasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Tables Row -->
    <div class="row">
        <!-- Upcoming Appointments -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h6><i class="fas fa-clock mr-2"></i>Próximas Citas</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proximasCitas as $cita)
                                <tr>
                                    <td class="font-weight-bold">{{ $cita->paciente->nombres }} {{ $cita->paciente->paterno }}</td>
                                    <td>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ $cita->hora }}</td>
                                    <td>
                                        @if($cita->estado == 'Pendiente')
                                        <span class="status-badge status-pending">{{ $cita->estado }}</span>
                                        @elseif($cita->estado == 'Completada')
                                        <span class="status-badge status-completed">{{ $cita->estado }}</span>
                                        @else
                                        <span class="status-badge status-cancelled">{{ $cita->estado }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="fas fa-calendar-times"></i>
                                            <p>No hay citas programadas</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Patients -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="dashboard-card">
                <div class="card-header">
                    <h6><i class="fas fa-user-plus mr-2"></i>Pacientes Recientes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="modern-table">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Edad</th>
                                    <th>Registro</th>
                                    <th>Contacto</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pacientesRecientes as $paciente)
                                <tr>
                                    <td class="font-weight-bold">{{ $paciente->nombres }} {{ $paciente->paterno }}</td>
                                    <td>{{ \Carbon\Carbon::parse($paciente->fec_nacimiento)->age }} años</td>
                                    <td>{{ \Carbon\Carbon::parse($paciente->fec_registro)->format('d/m/Y') }}</td>
                                    <td>{{ $paciente->telefono ?? $paciente->celular }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4">
                                        <div class="empty-state">
                                            <i class="fas fa-user-times"></i>
                                            <p>No hay pacientes registrados</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Configuración global de Chart.js
    Chart.defaults.font.family = 'Inter, sans-serif';
    Chart.defaults.color = '#718096';
    Chart.defaults.plugins.tooltip.backgroundColor = 'rgba(74, 111, 165, 0.9)';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    
    // Paleta de colores profesional para entorno psiquiátrico
    const colors = {
        primary: {
            main: '#4A6FA5',
            dark: '#345280',
            light: '#6B8CBE'
        },
        secondary: {
            main: '#6D9878',
            dark: '#52705D',
            light: '#8CB098'
        },
        accent: {
            main: '#9C89B8',
            dark: '#7A6A96',
            light: '#B6A8CF'
        },
        gender: {
            male: '#4A6FA5',
            female: '#9C89B8'
        },
        status: {
            pending: '#ED8936',
            completed: '#48BB78',
            cancelled: '#F56565'
        }
    };
    
    // Inicializar gráficos cuando el documento esté listo
    document.addEventListener('DOMContentLoaded', function() {
        initPacientesChart();
        initGeneroChart();
        initEstadoCitasChart();
        initCitasChart();
        setupFilterHandlers();
    });
    
    // Gráfico de pacientes por mes
    function initPacientesChart() {
        const ctx = document.getElementById("pacientesChart");
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode(array_keys($pacientesPorMes ?? [])) !!},
                datasets: [{
                    label: "Pacientes Registrados",
                    data: {!! json_encode(array_values($pacientesPorMes ?? [])) !!},
                    borderColor: colors.primary.main,
                    backgroundColor: 'rgba(74, 111, 165, 0.1)',
                    pointBackgroundColor: colors.primary.main,
                    pointBorderColor: '#FFFFFF',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            color: '#2D3748'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de distribución por género
    function initGeneroChart() {
        const ctx = document.getElementById("generoChart");
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode(array_keys($distribucionPorGenero ?? [])) !!},
                datasets: [{
                    data: {!! json_encode(array_values($distribucionPorGenero ?? [])) !!},
                    backgroundColor: [colors.gender.male, colors.gender.female, colors.secondary.main],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            color: '#2D3748'
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de estado de citas
    function initEstadoCitasChart() {
        const ctx = document.getElementById("estadoCitasChart");
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: {!! json_encode(array_keys($citasPorEstado ?? [])) !!},
                datasets: [{
                    data: {!! json_encode(array_values($citasPorEstado ?? [])) !!},
                    backgroundColor: [colors.status.pending, colors.status.completed, colors.status.cancelled],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            color: '#2D3748'
                        }
                    }
                }
            }
        });
    }
    
    // Gráfico de citas por mes
    function initCitasChart() {
        const ctx = document.getElementById("citasChart");
        window.citasChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode(array_keys($citasPorMes ?? [])) !!},
                datasets: [{
                    label: "Citas Programadas",
                    data: {!! json_encode(array_values($citasPorMes ?? [])) !!},
                    backgroundColor: 'rgba(74, 111, 165, 0.7)',
                    borderColor: colors.primary.main,
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            padding: 20,
                            color: '#2D3748'
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
    
    // Configurar manejadores de filtros
    function setupFilterHandlers() {
        // Manejar botones de filtro
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remover clase active de todos los botones
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                // Agregar clase active al botón clickeado
                this.classList.add('active');
                
                const filter = this.getAttribute('data-filter');
                const year = document.getElementById('yearFilter').value;
                
                // Actualizar gráfico según el filtro
                updateCitasChart(filter, year);
            });
        });

        // Manejar cambio de año
        document.getElementById('yearFilter').addEventListener('change', function() {
            const activeFilter = document.querySelector('.filter-btn.active');
            const filter = activeFilter ? activeFilter.getAttribute('data-filter') : 'all';
            updateCitasChart(filter, this.value);
        });
    }
    
    // Función para actualizar el gráfico de citas
    function updateCitasChart(filter, year) {
        // Mostrar indicador de carga
        const chartCanvas = document.getElementById('citasChart');
        const originalOpacity = chartCanvas.style.opacity;
        chartCanvas.style.opacity = '0.6';
        
        // Realizar solicitud AJAX para obtener datos filtrados
        fetch(`/dashboard/filter-citas?tipo=${filter}&year=${year}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Error en la respuesta de net');
            return response.json();
        })
        .then(data => {
            // Actualizar el gráfico con los nuevos datos
            window.citasChart.data.labels = data.labels;
            window.citasChart.data.datasets[0].data = data.values;
            window.citasChart.data.datasets[0].label = data.label || "Citas Programadas";
            
            // Cambiar color según el tipo de filtro
            const colorMap = {
                'all': colors.primary.main,
                'Consulta': colors.secondary.main,
                'Control': colors.primary.light,
                'Terapia': colors.accent.main,
                'Emergencia': colors.status.cancelled
            };
            
            const selectedColor = colorMap[filter] || colors.primary.main;
            window.citasChart.data.datasets[0].backgroundColor = selectedColor + 'CC';
            window.citasChart.data.datasets[0].borderColor = selectedColor;
            
            window.citasChart.update();
            chartCanvas.style.opacity = originalOpacity || '1';
        })
        .catch(error => {
            console.error('Error al cargar datos filtrados:', error);
            chartCanvas.style.opacity = originalOpacity || '1';
        });
    }
</script>
@stop