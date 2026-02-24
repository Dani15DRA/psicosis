@extends('adminlte::page')

@section('title', 'Control de Citas')

@section('content_header')
    <h1>Control de Citas</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <div id="calendar"></div>
        </div>
    </div>

    <!-- Modal para AGREGAR citas -->
    <div class="modal fade" id="addEventModal" tabindex="-1" role="dialog" aria-labelledby="addEventModalLabel">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addEventModalLabel">Agregar Nueva Cita</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="addEventForm">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="add_tipo_cita">Tipo de Cita</label>
                                    <select class="form-control" id="add_tipo_cita" required>
                                        <option value="">Seleccione un tipo</option>
                                        <option value="NUEV">Nuevo</option>
                                        <option value="SEGU">Seguimiento</option>
                                        <option value="GRUP">Grupo</option>
                                        <option value="TLAB">Test Laboratorio</option>
                                        <option value="TPSI">Test Psicológico</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div id="add_seleccion-paciente">
                                    <div class="form-group">
                                        <label for="add_cod_paciente">Paciente Existente</label>
                                        <select class="js-example-basic-single form-control" id="add_cod_paciente" style="width: 100%;">
                                            <option value=""></option> <!-- Opción vacía para placeholder -->
                                            @foreach($pacientes as $paciente)
                                                <option value="{{ $paciente->codigo }}">
                                                    {{ $paciente->nro_documento }} | {{ $paciente->nombres }} {{ $paciente->paterno }} {{ $paciente->materno }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                
                                <div id="add_nuevo-paciente" style="display: none;">
                                    <div class="card card-info">
                                        <div class="card-header">
                                            <h5>Datos del Nuevo Paciente</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group">
                                                <label for="add_nombres">Nombres</label>
                                                <input type="text" class="form-control" id="add_nombres">
                                            </div>
                                            <div class="form-group">
                                                <label for="add_paterno">Apellido Paterno</label>
                                                <input type="text" class="form-control" id="add_paterno">
                                            </div>
                                            <div class="form-group">
                                                <label for="add_materno">Apellido Materno</label>
                                                <input type="text" class="form-control" id="add_materno">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="add_fecha">Fecha</label>
                                    <input type="date" class="form-control" id="add_fecha" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="add_hora">Hora</label>
                                    <input type="time" class="form-control" id="add_hora" required>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" id="addSaveEvent">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para EDITAR citas -->
    <div class="modal fade" id="editEventModal" tabindex="-1" role="dialog" aria-labelledby="editEventModalLabel">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editEventModalLabel">Editar Cita</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editEventForm">
                        @csrf
                        <input type="hidden" id="edit_eventId">
                        
                        <div class="form-group">
                            <label>Paciente</label>
                            <input type="text" class="form-control" id="edit_nombre_paciente" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label for="edit_tipo_cita">Tipo de Cita</label>
                            <select class="form-control" id="edit_tipo_cita" required disabled>
                                <option value="NUEV">Nuevo</option>
                                <option value="SEGU">Seguimiento</option>
                                <option value="GRUP">Grupo</option>
                                <option value="TLAB">Test Laboratorio</option>
                                <option value="TPSI">Test Psicológico</option>
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_fecha">Fecha</label>
                                    <input type="date" class="form-control" id="edit_fecha" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_hora">Hora</label>
                                    <input type="time" class="form-control" id="edit_hora" required>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-danger" id="editDeleteEvent">Eliminar</button>
                    <button type="button" class="btn btn-primary" id="editSaveEvent">Guardar</button>
                    <button type="button" class="btn btn-success" id="abrirSeguimiento">Abrir Seguimiento</button>
                </div>
            </div>
        </div>
    </div>
@stop
@section('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.1.0/main.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@4.1.0/main.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@4.1.0/main.min.css">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="{{ asset('vendor/select2-bootstrap-5-theme/select2-bootstrap-5-theme.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        .modal-lg {
            max-width: 800px;
        }
        .card-info {
            border-top: 3px solid #17a2b8;
        }
        .select2-container--bootstrap-5 .select2-selection {
            height: 38px;
            min-height: 38px;
            display: flex;
            align-items: center;
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        
        .select2-container--bootstrap-5 .select2-selection--single {
            padding: 0.375rem 0.75rem;
            background-color: #fff;
        }
        
        .select2-container--bootstrap-5 .select2-selection:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        
        .select2-container--bootstrap-5 .select2-selection__arrow {
            height: 36px;
            right: 8px;
        }
        
        .select2-container--bootstrap-5 .select2-dropdown {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: #007bff;
            color: white;
        }
        
        .select2-container--bootstrap-5 .select2-search--dropdown .select2-search__field {
            border: 1px solid #ced4da;
            border-radius: 0.25rem;
            padding: 0.375rem 0.75rem;
        }
        
        .select2-container--bootstrap-5 .select2-selection__clear {
            color: #6c757d;
            margin-right: 25px;
        }
        
        .select2-container--bootstrap-5 .select2-selection__clear:hover {
            color: #dc3545;
        }
        
        /* ESTILOS MEJORADOS - COMO LA IMAGEN QUE ME MOSTRASTE */
        #calendar {
            font-size: 0.95em;
        }
        
        /* ESPACIO ENTRE HORAS - MÁS GRANDE */
        .fc-time-grid .fc-slats td {
            height: 50px !important; /* Tamaño ideal para 30 minutos */
        }
        
        /* EVENTOS EN UNA SOLA LÍNEA - COMO LA IMAGEN */
        .fc-event {
            font-size: 0.9em !important; /* Tamaño legible */
            padding: 8px 5px !important; /* Buen padding */
            margin: 2px 1px !important;
            border-radius: 4px !important;
            border: none !important;
            min-height: 36px !important; /* Altura suficiente */
            max-height: 40px !important;
            overflow: hidden !important;
            line-height: 1.2 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        
       /* ESTILOS PARA TRES LÍNEAS */
.fc-event .fc-content {
    display: flex !important;
    flex-direction: column !important;
    justify-content: center !important;
    align-items: center !important;
    height: 100% !important;
    width: 100% !important;
    padding: 3px 5px !important;
    white-space: normal !important; /* Permite múltiples líneas */
    line-height: 1 !important;
}

/* HORA - Línea 1 */
.fc-event .fc-hora {
    font-weight: 700 !important;
    font-size: 0.8em !important;
    line-height: 1.1 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    width: 100% !important;
    text-align: center !important;
    margin-bottom: 1px !important;
    color: #fff !important;
    text-shadow: 0 1px 1px rgba(0,0,0,0.3) !important;
    letter-spacing: 0.5px !important;
}

/* NOMBRE - Línea 2 */
.fc-event .fc-nombre {
    font-weight: 600 !important;
    font-size: 0.85em !important;
    line-height: 1.2 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    width: 100% !important;
    text-align: center !important;
    margin-bottom: 1px !important;
}

/* TIPO - Línea 3 */
.fc-event .fc-tipo {
    font-weight: 500 !important;
    font-size: 0.75em !important;
    line-height: 1.1 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    width: 100% !important;
    text-align: center !important;
    font-style: italic !important;
}

/* Ajustar altura del evento para TRES líneas */
.fc-event {
    min-height: 48px !important; /* Más alto para tres líneas */
    max-height: 52px !important;
    padding: 3px 5px !important;
}

/* Ajustar altura de las celdas para más espacio */
.fc-time-grid .fc-slats td {
    height: 60px !important; /* Más alto para tres líneas */
}

.fc-time-grid .fc-slats .fc-widget-content {
    height: 60px !important;
}

/* Para eventos muy cortos */
.fc-short .fc-hora,
.fc-short .fc-nombre,
.fc-short .fc-tipo {
    font-size: 0.75em !important;
}

/* Mejorar la separación entre líneas */
.fc-event .fc-content > div {
    margin-bottom: 1px !important;
}

.fc-event .fc-content > div:last-child {
    margin-bottom: 0 !important;
}

/* Hacer la hora más destacada */
.fc-event .fc-hora {
    background-color: rgba(0, 0, 0, 0.2) !important;
    padding: 1px 3px !important;
    border-radius: 2px !important;
    margin-bottom: 2px !important;
}

/* Ajustar el tamaño de fuente para que quepan tres líneas */
@media (max-width: 1400px) {
    .fc-event .fc-hora {
        font-size: 0.75em !important;
    }
    
    .fc-event .fc-nombre {
        font-size: 0.8em !important;
    }
    
    .fc-event .fc-tipo {
        font-size: 0.7em !important;
    }
}
        
        /* TEXTO DEL EVENTO - TODO EN UNA LÍNEA */
        .fc-event .fc-title {
            display: inline !important;
            font-size: 0.9em !important;
            font-weight: 600 !important;
            white-space: nowrap !important;
            overflow: hidden !important;
            text-overflow: ellipsis !important;
            max-width: 100% !important;
        }
        
        /* OCULTAR LA HORA POR DEFECTO */
        .fc-event .fc-time {
            display: none !important;
        }
        
        /* COLORES MÁS SUAVES - COMO EN LA IMAGEN */
        .fc-event-nuev { 
            background-color: #4CAF50 !important; /* Verde más suave */
            color: white !important;
        }
        .fc-event-segu { 
            background-color: #2196F3 !important; /* Azul más suave */
            color: white !important;
        }
        .fc-event-grup { 
            background-color: #9C27B0 !important; /* Púrpura */
            color: white !important;
        }
        .fc-event-tlab { 
            background-color: #FF9800 !important; /* Naranja */
            color: white !important;
        }
        .fc-event-tpsi { 
            background-color: #F44336 !important; /* Rojo */
            color: white !important;
        }
        
        /* HOVER EFFECT SUAVE */
        .fc-event:hover {
            opacity: 0.9 !important;
            transform: scale(1.01) !important;
            transition: all 0.2s ease !important;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2) !important;
        }
        
        /* AJUSTAR ALTURA DE LAS CELDAS */
        .fc-time-grid .fc-slats .fc-widget-content {
            height: 50px !important;
        }
        
        /* MOSTRAR HORAS INTERMEDIAS (9:30, 10:30) */
        .fc-time-grid .fc-slats .fc-minor .fc-widget-content {
            border-top-style: solid !important;
            border-top-width: 1px !important;
            border-top-color: #e0e0e0 !important;
        }
        
        /* MEJORAR LAS ETIQUETAS DE HORA */
        .fc-axis {
            font-size: 0.9em !important;
            font-weight: 600 !important;
            width: 70px !important; /* Más ancho para horas */
        }
        
        /* AJUSTAR EL TEXTO DE LAS HORAS */
        .fc-time-grid .fc-axis .fc-time {
            padding-right: 10px !important;
        }
        
        /* MÁS ESPACIO ENTRE COLUMNAS */
        .fc-time-grid .fc-bg table {
            border-spacing: 1px !important;
        }
        
        /* MEJORAR LA CABECERA DE LOS DÍAS */
        .fc-day-header {
            font-weight: bold !important;
            font-size: 0.95em !important;
            padding: 8px 0 !important;
            background-color: #f8f9fa !important;
        }
        
        /* ALTURA MÍNIMA DEL CALENDARIO */
        .fc-view-container {
            min-height: 600px;
        }
        
        /* QUITAR BORDES INNECESARIOS */
        .fc-time-grid .fc-event-container {
            border: none !important;
        }
        
        /* MEJORAR LA VISIBILIDAD DE LAS HORAS */
        .fc-time {
            color: #333 !important;
            font-weight: bold !important;
        }
    </style>
@stop
@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.1.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@4.1.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@4.1.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/timegrid@4.1.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/list@4.1.0/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@4.1.0/locales/es.js"></script>
    <script src="{{ asset('vendor/select2/js/select2.min.js') }}"></script>
 <script>
   $(document).ready(function() {
    // Inicializar Select2 con configuración adecuada
    function initSelect2() {
        $('.js-example-basic-single').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Seleccionar Paciente',
            allowClear: true,
            dropdownParent: $('#addEventModal'), // Importante para modales
            minimumInputLength: 0 // Permite búsqueda sin mínimo de caracteres
        });
    }

    // Inicializar por primera vez
    initSelect2(); $('#addEventModal').on('shown.bs.modal', function() {
        initSelect2();
        
        // Forzar el foco en el campo de búsqueda
        setTimeout(function() {
            $('.select2-search__field').focus();
        }, 100);
    });

    // Resto de tu código del calendario...
});
document.addEventListener('DOMContentLoaded', function() {
    var currentEventInfo = null;

    var calendarEl = document.getElementById('calendar');
    
    var calendar = new FullCalendar.Calendar(calendarEl, {
    plugins: [ 'interaction', 'dayGrid', 'timeGrid', 'list' ],
    header: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },
    locale: 'es',
    defaultView: 'timeGridWeek',
    editable: true,
    selectable: true,
    eventLimit: true,
events: {
    url: "{{ route('citas.events') }}",
    success: function(response) {
        return response.map(function(event) {
            var color, className;
            switch(event.extendedProps.tipo_cita) {
                case 'NUEV': 
                    color = '#4CAF50'; 
                    className = 'fc-event-nuev';
                    break;
                case 'SEGU': 
                    color = '#2196F3'; 
                    className = 'fc-event-segu';
                    break;
                case 'GRUP': 
                    color = '#9C27B0'; 
                    className = 'fc-event-grup';
                    break;
                case 'TLAB': 
                    color = '#FF9800'; 
                    className = 'fc-event-tlab';
                    break;
                case 'TPSI': 
                    color = '#F44336'; 
                    className = 'fc-event-tpsi';
                    break;
                default: 
                    color = '#757575';
                    className = '';
            }
            
            return {
                ...event,
                title: event.title, // Solo "APELLIDOS INICIAL"
                color: color,
                className: className,
                textColor: '#ffffff',
                display: 'block',
                duration: '00:30:00',
                extendedProps: {
                    ...event.extendedProps,
                    tooltip: event.extendedProps.nombre_completo + 
                            '\nHora: ' + event.extendedProps.hora +
                            '\nTipo: ' + event.extendedProps.tipo_cita_texto
                }
            };
        });
    }
},
    eventRender: function(info) {
    // Agregar tooltip con información completa
    if (info.event.extendedProps.tooltip) {
        $(info.el).tooltip({
            title: info.event.extendedProps.tooltip,
            placement: 'top',
            trigger: 'hover',
            container: 'body'
        });
    }
    
    // Crear contenido con TRES líneas
    var tipoCitaTexto = info.event.extendedProps.tipo_cita_texto || 
                       (info.event.extendedProps.tipo_cita === 'NUEV' ? 'NUEVO' :
                        info.event.extendedProps.tipo_cita === 'SEGU' ? 'SEGUIMIENTO' :
                        info.event.extendedProps.tipo_cita === 'GRUP' ? 'GRUPO' :
                        info.event.extendedProps.tipo_cita === 'TLAB' ? 'TEST LABORATORIO' :
                        info.event.extendedProps.tipo_cita === 'TPSI' ? 'TEST PSICOLÓGICO' : '');
    
    // Obtener hora formateada
    var horaFormateada = info.event.extendedProps.hora || '';
    
    // Limpiar contenido existente
    var contenido = $(info.el).find('.fc-content');
    contenido.empty();
    
    // Línea 1: HORA (arriba)
    var lineaHora = $('<div class="fc-hora"></div>')
        .text(horaFormateada)
        .css({
            'font-weight': '700',
            'font-size': '0.8em',
            'line-height': '1.1',
            'white-space': 'nowrap',
            'overflow': 'hidden',
            'text-overflow': 'ellipsis',
            'width': '100%',
            'text-align': 'center',
            'margin-bottom': '1px',
            'color': '#fff',
            'text-shadow': '0 1px 1px rgba(0,0,0,0.3)'
        });
    
    // Línea 2: Apellidos e inicial
    var lineaNombre = $('<div class="fc-nombre"></div>')
        .text(info.event.title)
        .css({
            'font-weight': '600',
            'font-size': '0.85em',
            'line-height': '1.2',
            'white-space': 'nowrap',
            'overflow': 'hidden',
            'text-overflow': 'ellipsis',
            'width': '100%',
            'text-align': 'center',
            'margin-bottom': '1px'
        });
    
    // Línea 3: Tipo de cita
    var lineaTipo = $('<div class="fc-tipo"></div>')
        .text('(' + tipoCitaTexto + ')')
        .css({
            'font-weight': '500',
            'font-size': '0.75em',
            'line-height': '1.1',
            'white-space': 'nowrap',
            'overflow': 'hidden',
            'text-overflow': 'ellipsis',
            'width': '100%',
            'text-align': 'center',
            'font-style': 'italic'
        });
    
    // Agregar las tres líneas al contenido
    contenido.append(lineaHora).append(lineaNombre).append(lineaTipo);
},
    defaultTimedEventDuration: '00:30:00',
    forceEventDuration: true,
    minTime: "08:00:00",
    maxTime: "21:00:00",
    slotDuration: "00:30:00",
    slotLabelInterval: "00:30:00", // IMPORTANTE: Esto muestra 9:00, 9:30, 10:00, 10:30
    slotLabelFormat: {
        hour: '2-digit',
        minute: '2-digit',
        omitZeroMinute: false, // Muestra 9:00, 9:30, 10:00, etc.
        meridiem: 'short'
    },
    allDaySlot: false,
    slotEventOverlap: false,
    slotHeight: 50, // Altura para 30 minutos
    contentHeight: 'auto',
    expandRows: true,
        dateClick: function(info) {
            // Validar que no sea fecha pasada
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (info.date < today ) {
                toastr.error('No se pueden agendar citas en fechas pasadas');
                return;
            }
            
            // Limpiar formulario de agregar
            $('#addEventForm')[0].reset();
            
            // Obtener fecha en formato YYYY-MM-DD
            var fechaStr = info.dateStr.split('T')[0];
            
            // Obtener hora en formato HH:MM
            var horaStr = '';
            if (info.dateStr.includes('T')) {
                var horaDate = new Date(info.dateStr);
                var horas = horaDate.getHours().toString().padStart(2, '0');
                var minutos = horaDate.getMinutes().toString().padStart(2, '0');
                horaStr = horas + ':' + minutos;
            } else {
                // Si no hay hora específica, usar hora por defecto (09:00)
                horaStr = '09:00';
            }
            
            // Establecer valores en el formulario
            $('#add_fecha').val(fechaStr);
            $('#add_hora').val(horaStr);
            
            // Mostrar/ocultar campos según tipo de cita
            $('#add_seleccion-paciente').show();
            $('#add_nuevo-paciente').hide();
            $('#add_tipo_cita').val('');
            
            $('#addEventModal').modal('show');
        },
        eventClick: function(info) {
            var now = new Date();
            var eventDate = new Date(info.event.start);
            currentEventInfo = info;

            // Si la cita ya pasó, redirigir según el tipo
            if (eventDate < now) {
                var pacienteId = String(info.event.extendedProps.cod_paciente); // aseguramos string
                var citaId = info.event.id;
                var tipoCita = info.event.extendedProps.tipo_cita;

                // Si es cita NUEVA, redirigir a historia clínica
                if (tipoCita === 'NUEV') {
                    // Redirigir a la ruta de edición del paciente (historia clínica)
                    window.location.href = '/pacientes/' + pacienteId ;
                } 
                // Si es cualquier otro tipo (SEGU, GRUP, TLAB, TPSI), redirigir al seguimiento
                else {
                    // Construir URL para seguimiento con la fecha de la cita como parámetro
                    // Formato de fecha: YYYY-MM-DD
                    var fechaCita = info.event.start.toISOString().split('T')[0];
                    
                    // Redirigir a la ruta específica de seguimiento
                    window.location.href = '/pacientes/' + pacienteId + '/seguimiento?cita=' + citaId + '&fecha=' + fechaCita;
                }
                return;
            }

            // Cargar datos en formulario de edición (solo para citas futuras)
            $('#edit_eventId').val(info.event.id);
            $('#edit_nombre_paciente').val(info.event.extendedProps.nombre_completo);
            $('#edit_tipo_cita').val(info.event.extendedProps.tipo_cita);

            var start = info.event.start;
            $('#edit_fecha').val(start.toISOString().split('T')[0]);
            $('#edit_hora').val(start.toTimeString().substring(0, 5));

            $('#editEventModal').modal('show');
        },

        eventDrop: function(info) {
            var start = info.event.start;
            var today = new Date();
            today.setHours(0, 0, 0, 0);
            
            // Validar que no se mueva a fecha pasada
            if (start < today) {
                toastr.error('No se puede mover la cita a una fecha pasada');
                info.revert();
                return;
            }
            
            var fecha = start.toISOString().split('T')[0];
            var hora = start.toTimeString().substring(0, 5);
            
            $.ajax({
                url: "{{ url('citas') }}/" + info.event.id,
                type: 'PUT',
                data: {
                    _token: "{{ csrf_token() }}",
                    fecha: fecha,
                    hora: hora
                },
                success: function(response) {
                    toastr.success('Cita actualizada');
                },
                error: function() {
                    toastr.error('Error al actualizar');
                    info.revert();
                }
            });
        }
    });
    
    calendar.render();
    
    // Establecer fecha mínima en el formulario de agregar
    $('#add_fecha').attr('min', new Date().toISOString().split('T')[0]);
    
            
            // Mostrar/ocultar campos para nuevo paciente
            $('#add_tipo_cita').change(function() {
                if ($(this).val() === 'NUEV') {
                    $('#add_seleccion-paciente').hide();
                    $('#add_nuevo-paciente').show();
                } else {
                    $('#add_seleccion-paciente').show();
                    $('#add_nuevo-paciente').hide();
                }
            });
            
            // Guardar nueva cita
                $('#addSaveEvent').click(function() {
                    var fechaStr = $('#add_fecha').val(); // "2026-02-08"
                    var parts = fechaStr.split('-');

                    var selectedDate = new Date(
                        parts[0],        // año
                        parts[1] - 1,    // mes (0-based)
                        parts[2]         // día
                    );

                    var today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (selectedDate < today) {
                        toastr.error('No se pueden agendar citas en fechas pasadas');
                        return;
                    }
                    var data = {
                    _token: "{{ csrf_token() }}",
                    tipo_cita: $('#add_tipo_cita').val(),
                    fecha: $('#add_fecha').val(),
                    hora: $('#add_hora').val()
                };
                
                if ($('#add_tipo_cita').val() === 'NUEV') {
                    data.nuevo_paciente = {
                        nombres: $('#add_nombres').val(),
                        paterno: $('#add_paterno').val(),
                        materno: $('#add_materno').val()
                    };
                } else {
                    data.cod_paciente = $('#add_cod_paciente').val();
                }
                
                $.ajax({
                    url: "{{ route('citas.store') }}",
                    type: 'POST',
                    data: data,
                    success: function(response) {
                        calendar.refetchEvents();
                        $('#addEventModal').modal('hide');
                        toastr.success('Cita creada exitosamente');
                    },
                    error: function(xhr) {
                        toastr.error(xhr.responseJSON.message || 'Error al crear cita');
                    }
                });
            });
            
            // Guardar edición de cita
            $('#editSaveEvent').click(function() {
                var eventId = $('#edit_eventId').val();
                var fechaStr = $('#add_fecha').val(); // "2026-02-08"
                    var parts = fechaStr.split('-');

                    var selectedDate = new Date(
                        parts[0],        // año
                        parts[1] - 1,    // mes (0-based)
                        parts[2]         // día
                    );

                    var today = new Date();
                    today.setHours(0, 0, 0, 0);

                    if (selectedDate < today) {
                        toastr.error('No se pueden agendar citas en fechas pasadas');
                        return;
                    }
                $.ajax({
                    url: "{{ url('citas') }}/" + eventId,
                    type: 'PUT',
                    data: {
                        _token: "{{ csrf_token() }}",
                        fecha: $('#edit_fecha').val(),
                        hora: $('#edit_hora').val()
                    },
                    success: function(response) {
                        calendar.refetchEvents();
                        $('#editEventModal').modal('hide');
                        toastr.success('Cita actualizada');
                    },
                    error: function() {
                        toastr.error('Error al actualizar');
                    }
                });
            });
            
            // Eliminar cita
            $('#editDeleteEvent').click(function() {
                var eventId = $('#edit_eventId').val();
                
                if (confirm('¿Estás seguro de eliminar esta cita?')) {
                    $.ajax({
                        url: "{{ url('citas') }}/" + eventId,
                        type: 'DELETE',
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            calendar.refetchEvents();
                            $('#editEventModal').modal('hide');
                            toastr.success('Cita eliminada');
                        },
                        error: function() {
                            toastr.error('Error al eliminar');
                        }
                    });
                }
            });

            // Abrir seguimiento desde modal de edición
            $('#abrirSeguimiento').click(function() {
                if (!currentEventInfo) {
                    toastr.error('No hay información de la cita disponible');
                    return;
                }
                
                var pacienteId = String(currentEventInfo.event.extendedProps.cod_paciente);
                var citaId = currentEventInfo.event.id;
                var tipoCita = currentEventInfo.event.extendedProps.tipo_cita;
                
                // Cerrar el modal primero
                $('#editEventModal').modal('hide');
                
                // Pequeño delay para asegurar que el modal se cierre
                setTimeout(function() {
                    // Si es cita NUEVA, redirigir a historia clínica
                    if (tipoCita === 'NUEV') {
                        window.location.href = '/pacientes/' + pacienteId;
                    } 
                    // Si es cualquier otro tipo (SEGU, GRUP, TLAB, TPSI), redirigir al seguimiento
                    else {
                        var fechaCita = currentEventInfo.event.start.toISOString().split('T')[0];
                        window.location.href = '/pacientes/' + pacienteId + '/seguimiento?cita=' + citaId + '&fecha=' + fechaCita;
                    }
                }, 300);
            });
        });
    </script>
@stop