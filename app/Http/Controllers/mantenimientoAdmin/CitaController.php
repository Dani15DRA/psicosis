<?php
namespace App\Http\Controllers\mantenimientoAdmin;

use App\Http\Controllers\Controller;
use App\Models\Anamnesis;
use App\Models\AntAdolescente;
use App\Models\AntFamiliar;
use App\Models\AntInfancia;
use App\Models\AntMedicos;
use App\Models\AntPrenatales;
use App\Models\Citas;
use App\Models\Diagnostico;
use App\Models\ExamenFisico;
use App\Models\ExamenMental;
use App\Models\Laboratorio;
use App\Models\MantLaboratorio;
use App\Models\Paciente;
use App\Models\RecetaMedica;
use App\Models\Subjetivo;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        // Si es administrador, obtener todas las citas
        if ($user->hasRole('ADMINISTRADOR')) {
            $pacientes = Paciente::whereIn('codigo', function($query) {
                $query->select('cod_paciente')
                    ->from('man_citas')
                    ->groupBy('cod_paciente');
            })->get();
        } else {
            // Si no es administrador, filtrar por user_registro
            $pacientes = Paciente::where('user_registro', $user->name)->get();
        }

        return view('citas.index', compact('pacientes'));
    }
    public function getEvents()
    {
        $user = auth()->user();
        
        // Si es administrador, obtener todas las citas con información del paciente
        if ($user->hasRole('ADMINISTRADOR')) {
            $citas = Citas::with('paciente')->get();
        } else {
            // Si no es administrador, filtrar por user_registro con información del paciente
            $citas = Citas::with('paciente')->where('user_registro', $user->name)->get();
        }
        
        $events = [];
        foreach ($citas as $cita) {
            // Formato: APELLIDOS INICIAL (línea 1) y TIPO (línea 2)
            $nombrePaciente = '';
            $nombreCompletoParaTooltip = '';
            
            if ($cita->paciente) {
                $primerNombre = $cita->paciente->nombres;
                $primerLetraNombre = !empty($primerNombre) ? substr($primerNombre, 0, 1) . '.' : '';
                $apellidoPaterno = $cita->paciente->paterno ?? '';
                $apellidoMaterno = $cita->paciente->materno ?? '';
                
                // Formato: "APELLIDOS INICIAL" (línea 1)
                $apellidos = trim($apellidoPaterno . ' ' . $apellidoMaterno);
                $nombrePaciente = $apellidos . ' ' . $primerLetraNombre;
                
                // Para tooltip
                $nombreCompletoParaTooltip = $cita->paciente->nombres . ' ' . $apellidos;
            } else {
                $nombrePaciente = 'Paciente no encontrado';
                $nombreCompletoParaTooltip = 'Paciente no encontrado';
            }
            
            // Mapear tipo de cita a texto completo
            $tiposCitaTexto = [
                'NUEV' => 'NUEVO',
                'SEGU' => 'SEGUIMIENTO',
                'GRUP' => 'GRUPO',
                'TLAB' => 'TEST LABORATORIO',
                'TPSI' => 'TEST PSICOLÓGICO'
            ];
            
            $tipoCitaTexto = $tiposCitaTexto[$cita->tipo_cita] ?? $cita->tipo_cita;
            
            // Obtener hora formateada
            $horaFormateada = date('g:i A', strtotime($cita->hora));
            
            $events[] = [
                'id' => $cita->cod_secuencia,
                'title' => $nombrePaciente, // Solo "APELLIDOS INICIAL" - primera línea
                'start' => $cita->fecha . 'T' . $cita->hora,
                'allDay' => false,
                'extendedProps' => [
                    'tipo_cita' => $cita->tipo_cita,
                    'tipo_cita_texto' => $tipoCitaTexto, // Texto completo para segunda línea
                    'estado' => $cita->estado,
                    'cod_paciente' => $cita->cod_paciente,
                    'user_registro' => $cita->user_registro,
                    'nombre_completo' => $nombreCompletoParaTooltip,
                    'hora' => $horaFormateada,
                    // NO incluir el tipo de cita en el título principal
                ]
            ];
        }
        
        return response()->json($events);
    }
    public function store(Request $request)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required',
            'tipo_cita' => 'required|in:NUEV,SEGU,GRUP,TLAB,TPSI'
        ]);

        if ($request->tipo_cita === 'NUEV') {
            // Crear nuevo paciente
            $lastIdP = Paciente::max('codigo');
            $newIdP = $lastIdP ? $lastIdP + 1 : 1;

            // Obtener todos los campos fillable del modelo Paciente y llenarlos con valores vacíos
            $pacienteFields = $this->getDefaultFields('Paciente');
            
            $paciente = Paciente::create(array_merge($pacienteFields, [
                'codigo' => $newIdP,
                'nombres' => $request->nuevo_paciente['nombres'],
                'paterno' => $request->nuevo_paciente['paterno'],
                'materno' => $request->nuevo_paciente['materno'] ?? '',
                'fec_nacimiento' => null, // Asignar null si no se proporciona
                'user_registro' => auth()->user()->name,
                'fec_registro' => now(),
                'fec_modifica' => now(),
                'user_modifica' => auth()->user()->name
            ]));

            $cod_paciente = $paciente->codigo;
        } else {
            $cod_paciente = $request->cod_paciente;
        }

        $user = auth()->user();
        $now = now();
        $lastId = Citas::max('cod_secuencia');
        $newId = $lastId ? $lastId + 1 : 1;

        $citaData = [
            'cod_secuencia' => $newId,
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'cod_paciente' => $cod_paciente, 
            'tipo_cita' => $request->tipo_cita,
            'estado' => 0,
            'user_registro' => $user->name,
            'fec_registro' => $now,
            'user_modifica' => $user->name,
            'fec_modifica' => $now,
            'fec_cierre' => $now,
            'user_cierre' => ''
        ];

        // Lógica específica por tipo de cita
        switch ($request->tipo_cita) {
            case 'NUEV':
                $this->createRecordsForNuevaCita($newIdP,$newId);
                break;
                
            case 'SEGU':
            case 'GRUP':
            case 'TPSI':
            case 'TLAB':
                $this->createRecordsForOtherCitas($cod_paciente,$newId); // Usar cod_paciente para citas existentes
                break;
        }

        $cita = Citas::create($citaData);

        return response()->json([
            'success' => true,
            'cita' => $cita,
            'message' => $this->getMensajeExito($request->tipo_cita)
        ]);
    }

    /**
     * Método helper para obtener campos por defecto de un modelo
     */
    private function getDefaultFields($modelName)
    {
        $fieldsToExclude = ['codigo', 'nombres', 'paterno', 'materno', 'user_registro', 'fec_registro', 'id', 'created_at', 'updated_at'];
        
        // Definir campos que requieren valores null en lugar de string vacío
        $nullFields = [
            'fec_nacimiento',
            'fecha_inicio', 'fecha_fin', 'fecha_evaluacion','cod_secuencia' // Agregar cod_secuencia para modelos que lo requieran
        ];
        
        // Definir campos numéricos que requieren 0 en lugar de string vacío
        $numericFields = [
            'edad', 'peso', 'altura', 'presion_sistolica', 'presion_diastolica',
            'frecuencia_cardiaca', 'temperatura', 'estado', 'activo','tiempo1','embarazo',
            'planificacion','prenatal','parto','obstetricias','conductas_disociales',
            'servicio_militar','iniciosexo','matrimonios','hijos','aborto','metodo','enfermedad',
            'vacunas','lactancia', 'dp_levantarcabeza1', 'dp_gatear1','dp_ponersepie1','dp_caminarapoyo1','dp_caminarsolo1','dp_primeraspalabras1','rendimiento_academico',
            'tiene_alergia','tabaco','alcohol', 'thc','cocacina','anfetaminas','opioides','alucinogenos', 'sedantes','inhalantes','talentos', 'cumplimiento','soportefamiliar','segurosalud',
            'vinculo7','general','piel','cabeza','cardiovascular','torax','gastrointestinal','extremidades','neurologico',
            'aspecto','lenguaje','animo','afecto','percepcion','pensamiento','sensorio','conciencia',
            'b_op1','b_op2','b_op3','b_op4','b_op5','s_op1','s_op2','s_op3','s_op4','s_op5' 
        ];
        
        $modelClass = "App\\Models\\{$modelName}";
        
        if (class_exists($modelClass)) {
            $model = new $modelClass;
            $fillable = $model->getFillable();
            
            $defaultFields = [];
            foreach ($fillable as $field) {
                if (!in_array($field, $fieldsToExclude)) {
                    if (in_array($field, $nullFields)) {
                        $defaultFields[$field] = null;
                    } elseif (in_array($field, $numericFields)) {
                        $defaultFields[$field] = 0;
                    } else {
                        $defaultFields[$field] = '';
                    }
                }
            }
            
            return $defaultFields;
        }
        
        return [];
    }

    /**
     * Crear registros para nueva cita (NUEV)
     */
    private function createRecordsForNuevaCita($codigo, $cod_cita)
    {
        $baseData = [
            'codigo' => $codigo,
            'user_registro' => auth()->user()->name,
            'fec_registro' => now(),
            'fec_modifica' => now(),
            'cod_cita' => $cod_cita 
        ];

        // Crear Anamnesis
        $anamnesisFields = $this->getDefaultFields('Anamnesis');
        Anamnesis::create(array_merge($anamnesisFields, $baseData));
        // Crear AntPrenatales
        $antPrenatalesFields = $this->getDefaultFields('AntPrenatales');
        AntPrenatales::create(array_merge($antPrenatalesFields, $baseData));
        // Crear AntAdolescente
        $antAdolescenteFields = $this->getDefaultFields('AntAdolescente');
        AntAdolescente::create(array_merge($antAdolescenteFields, $baseData));
        // Crear AntInfancia
        $antInfanciaFields = $this->getDefaultFields('AntInfancia');
        AntInfancia::create(array_merge($antInfanciaFields, $baseData));
        // Crear AntMedicos
        $antMedicosFields = $this->getDefaultFields('AntMedicos');
        AntMedicos::create(array_merge($antMedicosFields, $baseData));    
        // Crear AntFamiliar
        $antFamiliarFields = $this->getDefaultFields('AntFamiliar');
        AntFamiliar::create(array_merge($antFamiliarFields, $baseData));
        // Crear ExamenFisico
        $examenFisicoFields = $this->getDefaultFields('ExamenFisico');
        ExamenFisico::create(array_merge($examenFisicoFields, $baseData));
        // Crear ExamenMental
        $examenMentalFields = $this->getDefaultFields('ExamenMental');
        ExamenMental::create(array_merge($examenMentalFields, $baseData));
        // Crear Diagnostico
        $diagnosticoFields = $this->getDefaultFields('Diagnostico');
        Diagnostico::create(array_merge($diagnosticoFields, $baseData));
    }

    /**
     * Crear registros para otros tipos de cita
     */
    private function createRecordsForOtherCitas($codigo,$cod_cita)
    {
        $baseData = [
            'codigo' => $codigo,
            'user_registro' => auth()->user()->name,
            'fec_registro' => now(),
            'fec_modifica' => now(),
            'cod_cita' => $cod_cita // Agregar cod_cita para relacionar con la cita
        ];

        // Crear Subjetivo
        $subjetivoFields = $this->getDefaultFields('Subjetivo');
        Subjetivo::create(array_merge($subjetivoFields, $baseData));
        // Crear ExamenFisico
        $examenFisicoFields = $this->getDefaultFields('ExamenFisico');
        ExamenFisico::create(array_merge($examenFisicoFields, $baseData));
        // Crear ExamenMental
        $examenMentalFields = $this->getDefaultFields('ExamenMental');
        ExamenMental::create(array_merge($examenMentalFields, $baseData));
        // Crear Diagnostico
        $diagnosticoFields = $this->getDefaultFields('Diagnostico');
        Diagnostico::create(array_merge($diagnosticoFields, $baseData));
    }


    protected function getMensajeExito($tipoCita)
    {
        $mensajes = [
            'NUEV' => 'Cita nueva creada exitosamente',
            'SEGU' => 'Cita de seguimiento creada exitosamente',
            'GRUP' => 'Cita grupal creada exitosamente',
            'TLAB' => 'Cita para test de laboratorio creada exitosamente',
            'TPSI' => 'Cita para test psicológico creada exitosamente'
        ];
        
        return $mensajes[$tipoCita] ?? 'Cita creada exitosamente';
    }

    public function update(Request $request, $cod_secuencia)
    {
        $request->validate([
            'fecha' => 'required|date',
            'hora' => 'required'
        ]);

        $cita = Citas::findOrFail($cod_secuencia);
        $cita->update([
            'fecha' => $request->fecha,
            'hora' => $request->hora,
            'user_modifica' => auth()->user()->name,
            'fec_modifica' => now()
        ]);

        return response()->json($cita);
    }

    public function destroy($cod_secuencia)
    {
        $cita = Citas::findOrFail($cod_secuencia);
        $cod_paciente = $cita->cod_paciente;
        $tipo_cita = $cita->tipo_cita;
        
        // Eliminar registros relacionados según el tipo de cita
        switch ($tipo_cita) {
            case 'NUEV':
                // Para citas nuevas, eliminamos todos los registros relacionados
                $this->deleteRelatedRecordsForNuevaCita($cod_paciente, $cod_secuencia);
                // También eliminamos al paciente si fue creado para esta cita
                Paciente::where('codigo', $cod_paciente)->delete();
                break;
                
            case 'SEGU':
            case 'GRUP':
            case 'TPSI':
            case 'TLAB':
                // Para otros tipos de cita, eliminamos solo los registros específicos
                $this->deleteRelatedRecordsForOtherCitas($cod_paciente, $cod_secuencia);
                break;
        }
        
        // Finalmente eliminamos la cita
        $cita->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cita y registros relacionados eliminados correctamente'
        ]);
    }

    /**
     * Elimina registros relacionados para citas nuevas (NUEV)
     */
    private function deleteRelatedRecordsForNuevaCita($cod_paciente, $cod_cita)
    {
        // Eliminar todos los registros relacionados con esta cita y paciente
        Paciente::where('codigo', $cod_paciente)->delete();
        Anamnesis::where('codigo', $cod_paciente)->delete();
        AntPrenatales::where('codigo', $cod_paciente)->delete();
        AntAdolescente::where('codigo', $cod_paciente)->delete();
        AntInfancia::where('codigo', $cod_paciente)->delete();
        AntMedicos::where('codigo', $cod_paciente)->delete();
        AntFamiliar::where('codigo', $cod_paciente)->delete();
        ExamenFisico::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        ExamenMental::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        Diagnostico::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();

        // También eliminamos recetas médicas y laboratorios si existen
        RecetaMedica::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        Laboratorio::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
    }

    /**
     * Elimina registros relacionados para otros tipos de cita
     */
    private function deleteRelatedRecordsForOtherCitas($cod_paciente, $cod_cita)
    {
        // Eliminar solo los registros específicos para estos tipos de cita
        Subjetivo::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        ExamenFisico::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        ExamenMental::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        Diagnostico::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        
        // También eliminamos recetas médicas y laboratorios si existen
        RecetaMedica::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
        Laboratorio::where('codigo', $cod_paciente)->where('cod_cita', $cod_cita)->delete();
    }
}