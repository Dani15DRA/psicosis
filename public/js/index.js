// Módulo para gestión de listado de pacientes
class PacientesIndex {
    constructor() {
        this.init();
    }
    
    init() {
        this.currentPage = 1;
        this.filters = {};
        this.initSelect2();
        this.bindEvents();
    }
    
    initSelect2() {
        $('.select2').select2({
            theme: 'bootstrap4',
            placeholder: 'Seleccionar...'
        });
    }
    
    bindEvents() {
        // Filtros
        $('#btnAplicarFiltros').click(() => this.applyFilters());
        $('#btnLimpiarFiltros').click(() => this.clearFilters());
        
        // Fecha range picker
        $('#filtroFecha').daterangepicker({
            locale: {
                format: 'DD/MM/YYYY',
                separator: ' - ',
                applyLabel: 'Aplicar',
                cancelLabel: 'Cancelar',
                daysOfWeek: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
                monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                            'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre']
            }
        });
        
        // Exportar
        $('.btn-export').click((e) => this.exportData(e));
    }
    
    applyFilters() {
        this.filters = {
            tipoDocumento: $('#filtroTipoDocumento').val(),
            fecha: $('#filtroFecha').val(),
            estado: $('#filtroEstado').val(),
            terapeuta: $('#filtroTerapeuta').val()
        };
        
        this.loadPacientes();
    }
    
    clearFilters() {
        $('#filtroTipoDocumento').val('').trigger('change');
        $('#filtroFecha').val('');
        $('#filtroEstado').val('').trigger('change');
        $('#filtroTerapeuta').val('').trigger('change');
        
        this.filters = {};
        this.loadPacientes();
    }
    
    loadPacientes(page = 1) {
        this.currentPage = page;
        
        $.ajax({
            url: '/getPaciente',
            method: 'GET',
            data: {
                ...this.filters,
                page: page
            },
            beforeSend: () => this.showLoading(),
            success: (response) => this.updateTable(response),
            error: () => this.showError()
        });
    }
    
    showLoading() {
        $('#pacientesTableBody').html(`
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="sr-only">Cargando...</span>
                    </div>
                    <p class="mt-2 text-muted">Cargando pacientes...</p>
                </td>
            </tr>
        `);
    }
    
    updateTable(response) {
        if (response.data && response.data.length > 0) {
            let html = '';
            
            response.data.forEach(paciente => {
                html += this.buildTableRow(paciente);
            });
            
            $('#pacientesTableBody').html(html);
            this.updatePagination(response);
            this.bindRowEvents();
        } else {
            $('#pacientesTableBody').html(`
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-user-slash fa-2x text-muted mb-3"></i>
                        <p>No se encontraron pacientes</p>
                    </td>
                </tr>
            `);
        }
    }
    
    buildTableRow(paciente) {
        return `
            <tr class="paciente-row" data-id="${paciente.codigo}">
                <td><span class="badge badge-light">#${paciente.codigo}</span></td>
                <td>
                    <strong>${paciente.paterno} ${paciente.materno}, ${paciente.nombres}</strong><br>
                    <small class="text-muted">${paciente.sexo} | ${paciente.edad} años</small>
                </td>
                <td>${paciente.tipo_documento}: ${paciente.nro_documento}</td>
                <td>
                    <i class="fas fa-phone mr-1"></i>${paciente.telefono || 'N/A'}<br>
                    <i class="fas fa-mobile-alt mr-1"></i>${paciente.celular || 'N/A'}
                </td>
                <td>${paciente.ultima_cita || 'Sin citas'}</td>
                <td>
                    <span class="badge badge-${this.getEstadoColor(paciente.estado)}">
                        ${this.getEstadoTexto(paciente.estado)}
                    </span>
                </td>
                <td class="text-center acciones-rapidas">
                    <div class="btn-group btn-group-sm">
                        <a href="/mantenimiento/paciente/${paciente.codigo}/edit" 
                           class="btn btn-info" 
                           title="Ver detalle">
                            <i class="fas fa-eye"></i>
                        </a>
                        <button type="button" class="btn btn-success btn-accion" 
                                data-accion="cita" data-id="${paciente.codigo}"
                                title="Nueva cita">
                            <i class="fas fa-calendar-plus"></i>
                        </button>
                        <button type="button" class="btn btn-secondary dropdown-toggle dropdown-toggle-split" 
                                data-toggle="dropdown">
                            <span class="sr-only">Más opciones</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="/pacientes/${paciente.codigo}/historia">
                                <i class="fas fa-clipboard-list mr-2"></i>Historia Clínica
                            </a>
                            <a class="dropdown-item" href="/pacientes/${paciente.codigo}/seguimientos">
                                <i class="fas fa-calendar-check mr-2"></i>Seguimientos
                            </a>
                            <a class="dropdown-item" href="/pacientes/${paciente.codigo}/resultados">
                                <i class="fas fa-file-medical mr-2"></i>Resultados
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="#" 
                               data-confirm="¿Eliminar paciente?" 
                               data-url="/mantenimiento/paciente/${paciente.codigo}">
                                <i class="fas fa-trash mr-2"></i>Eliminar
                            </a>
                        </div>
                    </div>
                </td>
            </tr>
        `;
    }
    
    getEstadoColor(estado) {
        const estados = {
            'activo': 'success',
            'inactivo': 'secondary',
            'alta': 'info',
            'pendiente': 'warning',
            'urgente': 'danger'
        };
        return estados[estado] || 'light';
    }
    
    getEstadoTexto(estado) {
        const textos = {
            'activo': 'Activo',
            'inactivo': 'Inactivo',
            'alta': 'Alta',
            'pendiente': 'Pendiente',
            'urgente': 'Urgente'
        };
        return textos[estado] || estado;
    }
    
    updatePagination(response) {
        if (response.links) {
            $('#paginationContainer').html(response.links);
        }
    }
    
    bindRowEvents() {
        // Click en fila
        $('.paciente-row').click(function() {
            const id = $(this).data('id');
            window.location.href = `/mantenimiento/paciente/${id}/edit`;
        });
        
        // Confirmación de eliminación
        $('a[data-confirm]').click(function(e) {
            e.stopPropagation();
            const message = $(this).data('confirm');
            const url = $(this).data('url');
            
            if (confirm(message)) {
                $.ajax({
                    url: url,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: () => {
                        toastr.success('Paciente eliminado correctamente');
                        window.location.reload();
                    },
                    error: () => toastr.error('Error al eliminar paciente')
                });
            }
        });
    }
    
    exportData(e) {
        const format = $(e.target).data('format');
        const filters = encodeURIComponent(JSON.stringify(this.filters));
        
        window.open(`/pacientes/export/${format}?filters=${filters}`, '_blank');
    }
    
    showError() {
        $('#pacientesTableBody').html(`
            <tr>
                <td colspan="7" class="text-center py-4 text-danger">
                    <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                    <p>Error al cargar los datos. Intente nuevamente.</p>
                </td>
            </tr>
        `);
    }
}

// Inicializar cuando el DOM esté listo
$(document).ready(function() {
    window.pacientesIndex = new PacientesIndex();
});