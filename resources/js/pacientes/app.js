// resources/js/pacientes/app.js
import PacienteNavigation from './modules/navigation';
import HistoriaClinica from './modules/historia-clinica';
import Seguimientos from './modules/seguimientos';
import Resultados from './modules/resultados';

class PacienteApp {
    constructor() {
        this.init();
    }
    
    init() {
        this.navigation = new PacienteNavigation();
        this.historiaClinica = new HistoriaClinica();
        this.seguimientos = new Seguimientos();
        this.resultados = new Resultados();
        
        this.bindEvents();
    }
    
    bindEvents() {
        // Eventos globales
        $(document).on('submit', '.ajax-form', this.handleAjaxForm.bind(this));
        $(document).on('click', '.save-section', this.saveSection.bind(this));
    }
    
    handleAjaxForm(e) {
        e.preventDefault();
        const form = $(e.target);
        this.submitForm(form);
    }
    
    submitForm(form) {
        // Lógica común para todos los formularios AJAX
    }
}

new PacienteApp();