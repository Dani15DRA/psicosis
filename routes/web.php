<?php


use App\Http\Controllers\DashboardController;
use App\Http\Controllers\mantenimientoAdmin\aController;
use App\Http\Controllers\mantenimientoAdmin\PacienteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DiagnosticoController;
use App\Http\Controllers\mantenimientoAdmin\CitaController;
use App\Http\Controllers\mantenimientoAdmin\paciente\HistoriaController;
use App\Http\Controllers\mantenimientoAdmin\paciente\SeguimientoController;
use App\Http\Controllers\mantenimientoAdmin\paciente\ResultadosController;

Route::get('/', function () {
    return view('home');
})->middleware('auth');

Route::get('storage-link',function(){
    if (file_exists(public_path('storage'))){
        return ('the "public/storage" directory already exists');
    }

    app('files')->link(
        storage_path('app/public'), public_path('storage')
    );

    return 'the [public/storage] directory has been linked';
});

Route::get('/login', [LoginController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('login.index');
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/pacientes/validarDoc', [PacienteController::class, 'validarNroDoc'])->name('validarNroDoc');    

Route::group(['middleware' => ['auth']], function() {
    Route::get('/diagnosticos/buscar', [DiagnosticoController::class, 'buscar'])->name('diagnosticos.buscar');

    Route::get('/citas', [CitaController::class, 'index'])->name('citas.index');
    Route::get('/citas/events', [CitaController::class, 'getEvents'])->name('citas.events');
    Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
    Route::put('/citas/{id}', [CitaController::class, 'update']);
    Route::delete('/citas/{id}', [CitaController::class, 'destroy']);

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/filter-citas', [DashboardController::class, 'filterCitas'])->name('dashboard.filter-citas');

    // NUEVAS RUTAS PARA LISTADO MODERNO
    Route::get('/pacientes', [PacienteController::class, 'index'])->name('pacientes.index');
    Route::get('/pacientes/{codigo}', [PacienteController::class, 'show'])->name('pacientes.show');
    Route::put('/pacientes/{codigo}', [PacienteController::class, 'update'])->name('pacientes.update');
    
    // RUTAS PARA HISTORIA CLÍNICA
    Route::get('/pacientes/{codigo}/historia', [HistoriaController::class, 'index'])->name('paciente.historia');
    Route::get('/pacientes/{codigo}/historia/anamnesis', [HistoriaController::class, 'anamnesis'])->name('paciente.historia.anamnesis');
    
    // Antecedentes Personales
    Route::get('/pacientes/{codigo}/historia/antecedentes-personales/prenatales', [HistoriaController::class, 'antecedentesPrenatales'])->name('paciente.historia.antecedentes.prenatales');
    Route::get('/pacientes/{codigo}/historia/antecedentes-personales/infancia', [HistoriaController::class, 'antecedentesInfancia'])->name('paciente.historia.antecedentes.infancia');
    Route::get('/pacientes/{codigo}/historia/antecedentes-personales/adolescencia', [HistoriaController::class, 'antecedentesAdolescencia'])->name('paciente.historia.antecedentes.adolescencia');
    Route::get('/pacientes/{codigo}/historia/antecedentes-personales/medicos', [HistoriaController::class, 'antecedentesMedicos'])->name('paciente.historia.antecedentes.medicos');
    
    // Antecedentes Familiares
    Route::get('/pacientes/{codigo}/historia/antecedentes-familiares', [HistoriaController::class, 'antecedentesFamiliares'])->name('paciente.historia.antecedentes.familiares');
    // Exámenes
    Route::get('/pacientes/{codigo}/historia/examen-fisico', [HistoriaController::class, 'examenFisico'])->name('paciente.historia.examen.fisico');
    Route::get('/pacientes/{codigo}/historia/examen-mental', [HistoriaController::class, 'examenMental'])->name('paciente.historia.examen.mental');
    // Diagnóstico
    Route::get('/pacientes/{codigo}/historia/diagnostico', [HistoriaController::class, 'diagnostico'])->name('paciente.historia.diagnostico');
    // Plan de Tratamiento
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento', [HistoriaController::class, 'planTratamiento'])->name('paciente.historia.plan');
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento/medicamentos', [HistoriaController::class, 'planMedicamentos'])->name('paciente.historia.plan.medicamentos');
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento/laboratorios', [HistoriaController::class, 'planLaboratorios'])->name('paciente.historia.plan.laboratorios');
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento/estudios', [HistoriaController::class, 'planEstudios'])->name('paciente.historia.plan.estudios');
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento/interconsultas', [HistoriaController::class, 'planInterconsultas'])->name('paciente.historia.plan.interconsultas');
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento/nofarmacologicos', [HistoriaController::class, 'PlanNoFarmacologicos'])->name('paciente.historia.plan.nofarmacologicas');
    Route::get('/pacientes/{codigo}/historia/plan-tratamiento/pendientes', [HistoriaController::class, 'planPendientes'])->name('paciente.historia.plan.pendientes');

    // En web.php, dentro del grupo de historia clínica:
    Route::post('/pacientes/{codigo}/historia/anamnesis', [HistoriaController::class, 'storeAnamnesis'])->name('paciente.historia.anamnesis.store');
    Route::post('/pacientes/{codigo}/historia/antecedentes-prenatales', [HistoriaController::class, 'storePrenatales'])->name('paciente.historia.prenatales.store');
    Route::post('/pacientes/{codigo}/historia/antecedentes-infancia', [HistoriaController::class, 'storeInfancia'])->name('paciente.historia.infancia.store');
    Route::post('/pacientes/{codigo}/historia/antecedentes-adolescencia', [HistoriaController::class, 'storeAdolescencia'])->name('paciente.historia.adolescencia.store');
    Route::post('/pacientes/{codigo}/historia/antecedentes-medicos', action: [HistoriaController::class, 'storeMedicos'])->name('paciente.historia.medicos.store');
    Route::post('/pacientes/{codigo}/historia/antecedentes-familiares', action: [HistoriaController::class, 'storeFamiliares'])->name('paciente.historia.familiares.store');
    Route::post('/pacientes/{codigo}/historia/examen-fisico', [HistoriaController::class, 'storeExamenFisico'])->name('paciente.historia.examen.fisico.store');    
    Route::post('/pacientes/{codigo}/historia/examen-mental', [HistoriaController::class, 'storeExamenMental'])->name('paciente.historia.examen.mental.store');    
    Route::post('/pacientes/{codigo}/historia/diagnostico', [HistoriaController::class, 'storeDiagnostico'])->name('paciente.historia.diagnostico.store');    
    Route::post('/pacientes/{codigo}/historia/plan-tratamiento/medicamentos', [HistoriaController::class, 'storePlanMedicamentos'])->name('paciente.historia.medicamentos.store');
    Route::post('/pacientes/{codigo}/historia/plan-tratamiento/laboratorios', [HistoriaController::class, 'storePlanLaboratorios'])->name('paciente.historia.laboratorio.store');
    Route::post('/pacientes/{codigo}/historia/plan-tratamiento/estudios', [HistoriaController::class, 'storePlanEstudios'])->name('paciente.historia.estudios.store');
    Route::post('/pacientes/{codigo}/historia/plan-tratamiento/interconsultas', [HistoriaController::class, 'storePlanInterconsultas'])->name('paciente.historia.interconsultas.store');
    Route::post('/pacientes/{codigo}/historia/plan-tratamiento/nofarmacologicos', [HistoriaController::class, 'storePlanNoFarmacologicas'])->name('paciente.historia.nofarmacologicas.store');
    Route::post('/pacientes/{codigo}/historia/plan-tratamiento/pendientes', [HistoriaController::class, 'storePlanPendientes'])->name('paciente.historia.pendientes.store');


    // RUTAS PARA SEGUIMIENTO
    Route::get('/pacientes/{codigo}/seguimiento', [SeguimientoController::class, 'index'])->name('paciente.seguimiento');
    Route::get('/pacientes/{codigo}/seguimiento/subjetivo', [SeguimientoController::class, 'subjetivo'])->name('paciente.seguimiento.subjetivo');
    Route::get('/pacientes/{codigo}/seguimiento/examen-fisico', [SeguimientoController::class, 'SegExamenFisico'])->name('paciente.seguimiento.objetivo.examenFisico');
    Route::get('/pacientes/{codigo}/seguimiento/examen-mental', [SeguimientoController::class, 'SegExamenMental'])->name('paciente.seguimiento.objetivo.examenMental');
    Route::get('/pacientes/{codigo}/seguimiento/apreciacion', [SeguimientoController::class, 'SegApreciacion'])->name('paciente.seguimiento.apreciacion');
    Route::get('/pacientes/{codigo}/seguimiento/medicamentos', [SeguimientoController::class, 'SegMedicamentos'])->name('paciente.seguimiento.plan.medicamentos');
    Route::get('/pacientes/{codigo}/seguimiento/laboratorio', [SeguimientoController::class, 'SegLaboratorio'])->name('paciente.seguimiento.plan.laboratorios');
    Route::get('/pacientes/{codigo}/seguimiento/estudios', [SeguimientoController::class, 'SegEstudios'])->name('paciente.seguimiento.plan.estudios');
    Route::get('/pacientes/{codigo}/seguimiento/interconsultas', [SeguimientoController::class, 'SegInterconsultas'])->name('paciente.seguimiento.plan.interconsultas');
    Route::get('/pacientes/{codigo}/seguimiento/nofarmacologicos', [SeguimientoController::class, 'SegNoFarmacologicos'])->name('paciente.seguimiento.plan.nofarmacologicas');
    Route::get('/pacientes/{codigo}/seguimiento/pendientes', [SeguimientoController::class, 'SegPendientes'])->name('paciente.seguimiento.plan.pendientes');
    Route::get('/pacientes/{codigo}/seguimiento/proxima-cita', [SeguimientoController::class, 'proximaCita'])->name('paciente.seguimiento.proximaCita');
    Route::get('/citas/horas-disponibles/{fecha}', [SeguimientoController::class, 'horasDisponibles'])->name('citas.horas-disponibles');

    Route::post('/pacientes/{codigo}/seguimiento/subjetivo', [SeguimientoController::class, 'storeSubjetivo'])->name('paciente.seguimiento.subjetivo.store');
    Route::post('/pacientes/{codigo}/seguimiento/examen-fisico', [SeguimientoController::class, 'storeExamenFisico'])->name('paciente.seguimiento.examenFisico.store');
    Route::post('/pacientes/{codigo}/seguimiento/examen-mental', [SeguimientoController::class, 'storeExamenMental'])->name('paciente.seguimiento.examenMental.store');
    Route::post('/pacientes/{codigo}/seguimiento/apreciacion', [SeguimientoController::class, 'storeApreciacion'])->name('paciente.seguimiento.apreciacion.store');
    Route::post('/pacientes/{codigo}/seguimiento/medicamentos', [SeguimientoController::class, 'storeMedicamentos'])->name('paciente.seguimiento.medicamentos.store');
    Route::post('/pacientes/{codigo}/seguimiento/laboratorio', [SeguimientoController::class, 'storeLaboratorio'])->name('paciente.seguimiento.laboratorio.store');
    Route::post('/pacientes/{codigo}/seguimiento/estudios', [SeguimientoController::class, 'storeEstudios'])->name('paciente.seguimiento.estudios.store');
    Route::post('/pacientes/{codigo}/seguimiento/interconsultas', [SeguimientoController::class, 'storeInterconsultas'])->name('paciente.seguimiento.interconsultas.store');
    Route::post('/pacientes/{codigo}/seguimiento/nofarmacologicos', [SeguimientoController::class, 'storeNoFarmacologicos'])->name('paciente.seguimiento.nofarmacologicos.store');
    Route::post('/pacientes/{codigo}/seguimiento/pendientes', [SeguimientoController::class, 'storePendientes'])->name('paciente.seguimiento.pendientes.store');
    Route::post('/pacientes/{codigo}/seguimiento/proxima-cita', [SeguimientoController::class, 'storeProximaCita'])->name('paciente.seguimiento.proximaCita.store');

    //RUTAS PARA RESULTADOS
    Route::get('/pacientes/{codigo}/resultados', [ResultadosController::class, 'index'])->name('paciente.resultados');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento', [ResultadosController::class, 'planTratamiento'])->name('paciente.resultados.plan');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento/medicamentos', [ResultadosController::class, 'planMedicamentos'])->name('paciente.resultados.plan.medicamentos');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento/laboratorios', [ResultadosController::class, 'planLaboratorio'])->name('paciente.resultados.plan.laboratorios');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento/estudios', [ResultadosController::class, 'planEstudios'])->name('paciente.resultados.plan.estudios');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento/interconsultas', [ResultadosController::class, 'planInterconsultas'])->name('paciente.resultados.plan.interconsultas');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento/nofarmacologicos', [ResultadosController::class, 'planNoFarmacologicos'])->name('paciente.resultados.plan.nofarmacologicas');
    Route::get('/pacientes/{codigo}/resultados/plan-tratamiento/pendientes', [ResultadosController::class, 'planPendientes'])->name('paciente.resultados.plan.pendientes');
    Route::get('/pacientes/{id}/laboratorios-por-fecha', [ResultadosController::class, 'laboratoriosPorFecha']);
    Route::get('/pacientes/{id}/estudios-por-fecha', [ResultadosController::class, 'estudiosPorFecha']);
    Route::get('/pacientes/{id}/interconsultas-por-fecha', [ResultadosController::class, 'getInterconsultasByFecha']);
    Route::get('/pacientes/{id}/nofarmacologicos-por-fecha', [ResultadosController::class, 'getNoFarmacologicosByFecha']);
    

    Route::post('/pacientes/{codigo}/resultados/plan-tratamiento/laboratorios', [ResultadosController::class, 'storeLaboratorio'])->name('paciente.resultados.laboratorio.store');
    Route::post('/pacientes/{codigo}/resultados/plan-tratamiento/estudios', [ResultadosController::class, 'storeEstudios'])->name('paciente.resultados.estudios.store');
    Route::post('/pacientes/{codigo}/resultados/plan-tratamiento/interconsultas', [ResultadosController::class, 'storeInterconsultas'])->name('paciente.resultados.interconsultas.store');
    Route::post('/pacientes/{codigo}/resultados/plan-tratamiento/nofarmacologicos', [ResultadosController::class, 'storeNoFarmacologicos'])->name('paciente.resultados.nofarmacologicos.store');
    Route::post('/pacientes/{codigo}/resultados/plan-tratamiento/pendientes', [ResultadosController::class, 'storePendientes'])->name('paciente.resultados.pendientes.store');
    Route::get('/pacientes/{codigo}/laboratorios/fecha/{fecha}', [ResultadosController::class, 'getLaboratoriosPorFecha'])->name('paciente.laboratorios.porfecha');
    Route::put('/pacientes/{codigo}/laboratorios/fecha/{fecha}', [ResultadosController::class, 'updateLaboratoriosPorFecha'])->name('paciente.laboratorios.updatefecha');
    Route::get('/pacientes/{codigo}/estudios/fecha/{fecha}', [ResultadosController::class, 'getEstudiosPorFecha'])->name('paciente.estudios.porfecha');
    Route::put('/pacientes/{codigo}/estudios/fecha/{fecha}', [ResultadosController::class, 'updateEstudiosPorFecha'])->name('paciente.estudios.updatefecha');

    // Rutas para pendientes
    Route::post('/pacientes/{codigo}/resultados/pendientes/toggle', [ResultadosController::class, 'togglePendiente'])->name('paciente.resultados.pendientes.toggle');
    
    // IMPRIMIR
    Route::get('/pacientes/{id}/imprimir-historia', [PacienteController::class, 'imprimirHistoria'])->name('paciente.imprimir');
    Route::get('/pacientes/{id}/imprimir-seguimiento', [PacienteController::class, 'imprimirSeguimiento'])->name('paciente.imprimirSeg');
    // Rutas de impresión para seguimiento
    Route::get('/pacientes/{id}/imprimir-laboratorio', [PacienteController::class, 'imprimirLaboratorio'])->name('paciente.imprimirLab');
    Route::get('/pacientes/{id}/imprimir-medicamentos', [PacienteController::class, 'imprimirMedicamentos'])->name('paciente.imprimirMedicamentos');
    Route::get('/pacientes/{id}/imprimir-estudios', [PacienteController::class, 'imprimirEstudios'])->name('paciente.imprimirEstudios');

    });

Route::group(['middleware' => ['can:PANEL ADMINISTRADOR']], function () {
    Route::resource('mantenimiento/usuario','App\Http\Controllers\mantenimientoAdmin\UsuarioController');
    Route::get('getUsuario','App\Http\Controllers\mantenimientoAdmin\UsuarioController@listarUsuario');    
    
    Route::resource('mantenimiento/administrador','App\Http\Controllers\mantenimientoAdmin\AdministradorController');
    Route::get('getAdministrador','App\Http\Controllers\mantenimientoAdmin\AdministradorController@listarAdministrador');    
    
    Route::resource('mantenimiento/categoria','App\Http\Controllers\mantenimientoAdmin\CategoriaController');
    Route::get('getCategoria','App\Http\Controllers\mantenimientoAdmin\CategoriaController@listarCategoria');    
    
    Route::resource('mantenimiento/laboratorio','App\Http\Controllers\mantenimientoAdmin\LaboratorioController');
    Route::get('getLaboratorio','App\Http\Controllers\mantenimientoAdmin\LaboratorioController@listarLaboratorio');

    Route::resource('mantenimiento/roles','App\Http\Controllers\mantenimientoAdmin\RolController');
    Route::get('getRoles','App\Http\Controllers\mantenimientoAdmin\RolController@listarRoles');    
    
    Route::get('/laboratorios/categoria/{cat_cod}', function ($cat_cod) {
    return \App\Models\MantLaboratorio::where('cat_cod', $cat_cod)->get();
    });

});

use App\Http\Controllers\ProfileController;

// Agrega esta ruta
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile/update-photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');
});