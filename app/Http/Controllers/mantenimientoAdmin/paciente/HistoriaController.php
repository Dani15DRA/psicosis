<?php

namespace App\Http\Controllers\mantenimientoAdmin\paciente;

use App\Http\Controllers\Controller;
use App\Models\AntAdolescente;
use App\Models\AntFamiliar;
use App\Models\AntInfancia;
use App\Models\AntMedicos;
use App\Models\Categoria;
use App\Models\Citas;
use App\Models\MantLaboratorio;
use App\Models\NoFarmacologicos;
use App\Models\Pendientes;
use App\Models\RecetaMedica;
use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Anamnesis;
use App\Models\AntecedenteFamiliar;
use App\Models\ExamenFisico;
use App\Models\ExamenMental;
use App\Models\Diagnostico;
use App\Models\PlanTratamiento;
use App\Models\AntPrenatales;
use DB;
class HistoriaController extends Controller

{
    public function index($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $section = 'resumen'; 

        return view('pacientes.historia.anamnesis', compact('paciente', 'section'));
    }

    // Anamnesis
    public function anamnesis($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $anamnesis = Anamnesis::where('codigo', $codigo)->first();

        return view('pacientes.historia.anamnesis', compact('paciente', 'anamnesis'));
    }

    // Antecedentes Prenatales
    public function antecedentesPrenatales($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $prenatal = AntPrenatales::where('codigo', $codigo)->get();
        
        return view('pacientes.historia.antecedentes.prenatales', compact('paciente', 'prenatal'));
    }
    
    // Antecedentes Infancia
    public function antecedentesInfancia($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $infancia = AntInfancia::where('codigo', $codigo)->get();
        
        return view('pacientes.historia.antecedentes.infancia', compact('paciente', 'infancia'));
    }
    
    // Antecedentes Adolescencia
    public function antecedentesAdolescencia($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);        
        return view('pacientes.historia.antecedentes.adolescencia', compact('paciente'));
    }
    
    // Antecedentes Adulto
    public function antecedentesMedicos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        return view('pacientes.historia.antecedentes.medicos', compact('paciente'));
    }
    
    // Antecedentes Familiares
    public function antecedentesFamiliares($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        
        return view('pacientes.historia.antecedentes.familiares', compact('paciente'));
    }
    
    // Examen Físico
    public function examenFisico($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $primerExamenFisico = ExamenFisico::where('codigo', $codigo)
        ->orderBy('fec_registro', 'asc') // Orden ascendente para obtener el más antiguo
        ->first();        
        return view('pacientes.historia.examen-fisico', compact('paciente', 'primerExamenFisico'));
    }
    
    // Examen Mental
    public function examenMental($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $primerExamenMental = ExamenMental::where('codigo', $codigo)
        ->orderBy('fec_registro', 'asc')
        ->first();        
        return view('pacientes.historia.examen-mental', compact('paciente', 'primerExamenMental'));
    }
    
    // Diagnóstico
    public function diagnostico($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $diagnosticos = Diagnostico::where('codigo', $codigo)->get();
        
        return view('pacientes.historia.diagnostico', compact('paciente', 'diagnosticos'));
    }
    
    // Plan de Tratamiento
    public function PlanMedicamentos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        // O usando tu consulta original pero ejecutándola
        $primeraCita = Citas::select(DB::raw('MIN(cod_secuencia) as min_secuencia'))
            ->where('cod_paciente', $codigo)
            ->first();

        // Obtener la primera cita del paciente
        $primeraCita = Citas::where('cod_paciente', $codigo)
            ->orderBy('cod_secuencia', 'asc')
            ->first(['cod_secuencia', 'fecha']); // Agregar más campos si los necesitas

        if ($primeraCita) {
            $codCita = $primeraCita->cod_secuencia;
            $fechaCita = $primeraCita->fecha ?? null;
            
            // Medicamentos de la primera cita
            $pacienteMedicamentos = collect(DB::select("
                SELECT * 
                FROM man_recetamedica 
                WHERE cod_cita = ? 
                AND codigo = ?
            ", [$codCita, $codigo]));
        } else {
            $pacienteMedicamentos = collect(); 
        }
        $medicamentosDisponibles = DB::table('man_recetamedica')
            ->select('medicamento')
            ->distinct()
            ->orderBy('medicamento')
            ->get();

        return view('pacientes.historia.tratamiento.medicamentos', compact('paciente',  'primeraCita','pacienteMedicamentos', 'medicamentosDisponibles'));
    }

    public function PlanLaboratorios($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        // Obtener la primera cita del paciente
        $primeraCita = Citas::where('cod_paciente', $codigo)
            ->orderBy('cod_secuencia', 'asc')
            ->first(['cod_secuencia', 'fecha']); // Agregar más campos si los necesitas

        if ($primeraCita) {
            $codCita = $primeraCita->cod_secuencia;
            $fechaCita = $primeraCita->fecha ?? null;
            
            $pacienteLaboratorio = collect(DB::select("
                SELECT a.*, l.cat_cod, c.cat_descripcion
                FROM man_analisislaboratorio a
                LEFT JOIN man_laboratorio l ON a.lab_cod = l.lab_cod
                LEFT JOIN man_categoria_lab c ON c.cat_cod = l.cat_cod
                WHERE a.cod_cita = ?
                AND a.codigo = ?
            ", [$codCita, $codigo]));
        } else {
        }
        $categoria = Categoria::all();
        $laboratorio = MantLaboratorio::all();

        return view('pacientes.historia.tratamiento.laboratorio', compact('paciente','primeraCita',  'pacienteLaboratorio', 'categoria', 'laboratorio'));
    }
    
    public function PlanEstudios($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        // Obtener la primera cita del paciente
        $primeraCita = Citas::where('cod_paciente', $codigo)
            ->orderBy('cod_secuencia', 'asc')
            ->first(['cod_secuencia', 'fecha']); // Agregar más campos si los necesitas

        if ($primeraCita) {
            $codCita = $primeraCita->cod_secuencia;
            $fechaCita = $primeraCita->fecha ?? null;
            
            $pacienteEstudios = collect(DB::select("
                SELECT * 
                FROM man_estudiosexternos a 
                WHERE a.cod_cita = ?
                AND a.codigo = ?
            ", [$codCita, $codigo]));
        } else {
        }
        $estudiosDisponibles = DB::table('man_estudiosexternos') // Ajusta según tu tabla de estudios
            ->select('estudio') // Ajusta según el nombre del campo
            ->distinct()
            ->orderBy('estudio')
            ->get();

        return view('pacientes.historia.tratamiento.estudios', compact('paciente',  'primeraCita', 'pacienteEstudios', 'estudiosDisponibles'));
    }

    public function PlanInterconsultas($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        // Obtener la primera cita del paciente
        $primeraCita = Citas::where('cod_paciente', $codigo)
            ->orderBy('cod_secuencia', 'asc')
            ->first(['cod_secuencia', 'fecha']); // Agregar más campos si los necesitas

        if ($primeraCita) {
            $codCita = $primeraCita->cod_secuencia;
            $fechaCita = $primeraCita->fecha ?? null;
            
            $pacienteInterconsultas = collect(DB::select("
                SELECT * 
                FROM man_interconsultas a
                WHERE a.cod_cita = ?
                AND a.codigo = ?
            ", [$codCita, $codigo]));
        } else {
        }
        
        return view('pacientes.historia.tratamiento.interconsultas', compact('paciente',  'pacienteInterconsultas'));
    }

    public function PlanNoFarmacologicos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        // Obtener la primera cita del paciente
        $primeraCita = Citas::where('cod_paciente', $codigo)
            ->orderBy('cod_secuencia', 'asc')
            ->first(['cod_secuencia', 'fecha']); // Agregar más campos si los necesitas

        if ($primeraCita) {
            $codCita = $primeraCita->cod_secuencia;
            $fechaCita = $primeraCita->fecha ?? null;
            
            $pacienteNoFarmacologicos = collect(DB::select("
                SELECT * 
                FROM man_nofarmacologicas a
                WHERE a.cod_cita = ?
                AND a.codigo = ?
            ", [$codCita, $codigo]));
        } else {
        }
        
        return view('pacientes.historia.tratamiento.nofarmacologicas', compact('paciente',  'pacienteNoFarmacologicos'));
    }
    
    public function PlanPendientes($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        // Obtener la primera cita del paciente
        $primeraCita = Citas::where('cod_paciente', $codigo)
            ->orderBy('cod_secuencia', 'asc')
            ->first(['cod_secuencia', 'fecha']); // Agregar más campos si los necesitas

        if ($primeraCita) {
            $codCita = $primeraCita->cod_secuencia;
            $fechaCita = $primeraCita->fecha ?? null;
            
            $pacientePendientes = collect(DB::select("
                SELECT * 
                FROM man_pendientes a
                WHERE a.cod_cita = ?
                AND a.codigo = ?
            ", [$codCita, $codigo]));
        } else {
        }
        
        return view('pacientes.historia.tratamiento.pendientes', compact('paciente',  'pacientePendientes'));
    }
        
    public function storeAnamnesis(Request $request, $codigo)
    {
        try {
            $anamnesisData = $request->only([
                'motivo', 'sintomas', 'tiempo1', 
                'tiempo2', 'curso']);
            $anamnesisData['fec_modifica'] = now();
            $anamnesisData['user_modifica'] = $anamnesisData['user_registro'] ?? auth()->user()->name;
            $anamnesisData = $this->convertNullToEmptyString($anamnesisData);
            
            // Buscar si ya existe una anamnesis
            $anamnesis = Anamnesis::where('codigo', $codigo)->first();
            
            if ($anamnesis) {
                $anamnesis->update($anamnesisData);
                $anamnesis->save();
            } else {
                Anamnesis::create($anamnesisData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Anamnesis guardada correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    
    public function storePrenatales(Request $request, $codigo)
    {
        try {
            $prenatalData = $request->only([
                'embarazo','planificacion', 'planificacion_texto','prenatal', 'prenatal_texto', 'obstetricias',
                'obstericias_texto','parto', 'parto_texto', 'informacion_adicional_prenatal'
            ]);
            $prenatalData['informacion_adicional'] = $prenatalData['informacion_adicional_prenatal'] ?? null;
            unset($prenatalData['informacion_adicional_prenatal']);
            $prenatalData['fec_modifica'] = now();
            $prenatalData['user_modifica'] = $prenatalData['user_registro'] ?? auth()->user()->name;
            $prenatalData = $this->convertNullToEmptyString($prenatalData);
            
            // Buscar si ya existe una prenatales
            $prenatales = AntPrenatales::where('codigo', $codigo)->first();
            
            if ($prenatales) {
                $prenatales->update($prenatalData);
                $prenatales->save();
            } else {
                AntPrenatales::create($prenatalData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Prenatales guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}

        public function storeInfancia(Request $request, $codigo)
    {
        try {
            $infanciaData = $request->only([
                'vacunas','lactancia', 'dp_levantarcabeza1', 'dp_levantarcabeza2',
                'dp_levantarcabeza3','dp_gatear1', 'dp_gatear2', 'dp_gatear3',
                'dp_ponersepie1', 'dp_ponersepie2','dp_ponersepie3', 'dp_caminarapoyo1',
                'dp_caminarapoyo2',  'dp_caminarapoyo3','dp_caminarsolo1', 'dp_caminarsolo2',
                'dp_caminarsolo3','dp_primeraspalabras1','dp_primeraspalabras2','dp_primeraspalabras3',
                'ni_socializacion','ni_timidez',  'ni_aislamiento','ni_enuresis',
                'ni_encopresis','rendimiento_academico','rendimiento_academico_texto','informacion_adicional_infancia'
            ]);
            $infanciaData['informacion_adicional'] = $infanciaData['informacion_adicional_infancia'] ?? null;
            unset($infanciaData['informacion_adicional_infancia']);
            $infanciaData['fec_modifica'] = now();
            $infanciaData['user_modifica'] = $infanciaData['user_registro'] ?? auth()->user()->name;
            $infanciaData = $this->convertNullToEmptyString($infanciaData);
            
            
            // Buscar si ya existe una infancia
            $infancia = AntInfancia::where('codigo', $codigo)->first();
            
            if ($infancia) {
                $infancia->update($infanciaData);
                $infancia->save();
            } else {
                AntInfancia::create($infanciaData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Infancia guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}

    public function storeAdolescencia(Request $request, $codigo)
    {
        try {
             $adolescenteData = $request->only([
                'conductas_disociales', 'conductas_disociales_texto',
                'servicio_militar', 'servicio_militar_texto','iniciosexo', 'iniciosexo_texto', 'matrimonios',
                'matrimonios_texto', 'hijos', 'hijos_texto','aborto', 'aborto_texto', 'metodo', 'metodo_texto',
                'enfermedad', 'enfermedad_texto', 'informacion_adicional_adolescencia'
            ]);
            $adolescenteData['informacion_adicional'] = $adolescenteData['informacion_adicional_adolescencia'] ?? null;
            unset($adolescenteData['informacion_adicional_adolescencia']);
            $adolescenteData['fec_modifica'] = now();
            $adolescenteData['user_modifica'] = $adolescenteData['user_registro'] ?? auth()->user()->name;
            $adolescenteData = $this->convertNullToEmptyString($adolescenteData);

            // Buscar si ya existe una adolescencia
            $adolescencia = AntAdolescente::where('codigo', $codigo)->first();
            
            if ($adolescencia) {
                $adolescencia->update($adolescenteData);
                $adolescencia->save();
            } else {
                AntAdolescente::create($adolescenteData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Adolescencia guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storeMedicos(Request $request, $codigo)
    {
        try {
            $medicoData = $request->only([
                'enfermedades1','enfermedades2','enfermedades3','enfermedades4','enfermedades5',
                'medicacion1','medicacion2','medicacion3','medicacion4','medicacion5','accidentes',
                'cirugias','hospitalizaciones','tiene_alergia','alergia_breve1','alergia_texto1',
                'alergia_breve2','alergia_texto2','alergia_breve3','alergia_texto3','alergia_breve4',
                'alergia_texto4','alergia_breve5','alergia_texto5','tabaco','tabaco_texto','alcohol',
                'alcohol_texto','thc','thc_texto','cocacina','cocacina_texto','anfetaminas','anfetaminas_texto',
                'opioides','opioides_texto','alucinogenos','alucinogenos_texto','sedantes','sedantes_texto',
                'inhalantes','inhalantes_texto','otros_sustancias','trastornos1','trastornos2','trastornos3',
                'trastornos4','trastornos5','personalidad','legales','talentos','talentos_texto','cumplimiento',
                'cumplimiento_texto','soportefamiliar','soportefamiliar_texto','segurosalud','segurosalud_texto','otros','informacion_adicional_medico'
            ]);
            $medicoData['informacion_adicional'] = $medicoData['informacion_adicional_medico'] ?? null;
            unset($medicoData['informacion_adicional_medico']);
            $medicoData['fec_modifica'] = now();
            $medicoData['user_modifica'] = $medicoData['user_registro'] ?? auth()->user()->name;  
            $medicoData = $this->convertNullToEmptyString(data: $medicoData);


            // Buscar si ya existe una medicos
            $medicos = AntMedicos::where('codigo', $codigo)->first();
            
            if ($medicos) {
                $medicos->update($medicoData);
                $medicos->save();
            } else {
                AntMedicos::create($medicoData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Médicos guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storeFamiliares(Request $request, $codigo)
    {
        try {
            $familiaresData = [];
            for ($i = 1; $i <= 10; $i++) {
                $vinculoKey = 'vinculo'.$i;
                $textoKey = 'vinculo'.$i.'_texto';
                
                if ($request->has('deleted_vinculo'.$i)) {
                    $familiaresData[$vinculoKey] = null;
                    $familiaresData[$textoKey] = null;
                } else {
                    $familiaresData[$vinculoKey] = $request->$vinculoKey ?? null;
                    $familiaresData[$textoKey] = $request->$textoKey ?? null;
                }
            }
            $familiaresData['user_modifica'] = auth()->user()->name;
            $familiaresData['fec_modifica'] = now();
            $familiaresData = $this->convertNullToEmptyString($familiaresData);
            

            // Buscar si ya existe una familiares
            $familiares = AntFamiliar::where('codigo', $codigo)->first();
            
            if ($familiares) {
                $familiares->update($familiaresData);
                $familiares->save();
            } else {
                AntFamiliar::create($familiaresData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Familiares guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storeExamenFisico(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $examenData = $request->only([
                'fc', 'pa', 'fr', 'temp', 'peso', 'talla','per_abd', 'general', 'general_texto', 'piel',
                'piel_texto', 'cabeza', 'cabeza_texto', 'cardiovascular','cardiovascular_texto', 'torax', 'torax_texto',
                'gastrointestinal', 'gastrointestinal_texto', 'extremidades','extremidades_texto', 'neurologico', 'neurologico_texto'
            ]);
            $examenData = $this->convertNullToEmptyString(data: $examenData);
            $examenData['user_modifica'] = auth()->user()->name;
            $examenData['fec_modifica'] = now();

            $registroMasAntiguoId = $paciente->examenFisico()
                ->where('codigo', $paciente->codigo)
                ->orderBy('fec_registro', 'asc')
                ->value('cod_secuencia');
            
            if ($registroMasAntiguoId) {
                $paciente->examenFisico()
                    ->where('cod_secuencia', $registroMasAntiguoId)
                    ->update($examenData);
            } else {
                $paciente->examenFisico()->create($examenData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Examen Físico guardado correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storeExamenMental(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $examenMentalData = $request->only([
                'aspecto', 'aspecto_texto', 'lenguaje', 'lenguaje_texto',
                'animo', 'animo_texto', 'afecto', 'afecto_texto',
                'percepcion', 'percepcion_texto', 'pensamiento', 'pensamiento_texto',
                'sensorio', 'sensorio_texto', 'conciencia', 'conciencia_texto'
            ]);
            $examenMentalData = $this->convertNullToEmptyString(data: $examenMentalData);
            $examenMentalData['user_modifica'] = auth()->user()->name;
            $examenMentalData['fec_modifica'] = now();
            
            $registroMasAntiguoId = $paciente->examenMental()
                ->where('codigo', $paciente->codigo)
                ->orderBy('fec_registro', 'asc')
                ->value('cod_secuencia');
            
            if ($registroMasAntiguoId) {
                $paciente->examenMental()
                    ->where('cod_secuencia', $registroMasAntiguoId)
                    ->update($examenMentalData);
            } else {
                $paciente->examenMental()->create($examenMentalData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Examen Mental guardado correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storeDiagnostico(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            // Obtener todos los datos del request
            $diagnosticoData = $request->all();
            
            // Preparar array para los datos
            $allData = [];
            
            // Procesar diagnósticos biomédicos (1-5)
            for ($i = 1; $i <= 5; $i++) {
                $bDiagKey = 'b_diagnostico' . $i;
                $bOpKey = 'b_op' . $i;
                
                // Si el diagnóstico está vacío, establecer ambos campos como cadena vacía
                if (empty($diagnosticoData[$bDiagKey] ?? '')) {
                    $allData[$bDiagKey] = '';
                    $allData[$bOpKey] = 0; // Valor por defecto para campo entero
                } else {
                    $allData[$bDiagKey] = $diagnosticoData[$bDiagKey];
                    // Asegurar que el campo op sea entero (1 o 2) o 0 si está vacío
                    $allData[$bOpKey] = !empty($diagnosticoData[$bOpKey] ?? null) ? 
                                    (int)$diagnosticoData[$bOpKey] : 0;
                }
            }
            
            // Procesar diagnósticos de salud mental (1-5)
            for ($i = 1; $i <= 5; $i++) {
                $sDiagKey = 's_diagnostico' . $i;
                $sOpKey = 's_op' . $i;
                
                // Si el diagnóstico está vacío, establecer ambos campos como cadena vacía
                if (empty($diagnosticoData[$sDiagKey] ?? '')) {
                    $allData[$sDiagKey] = '';
                    $allData[$sOpKey] = 0; // Valor por defecto para campo entero
                } else {
                    $allData[$sDiagKey] = $diagnosticoData[$sDiagKey];
                    // Asegurar que el campo op sea entero (1 o 2) o 0 si está vacío
                    $allData[$sOpKey] = !empty($diagnosticoData[$sOpKey] ?? null) ? 
                                    (int)$diagnosticoData[$sOpKey] : 0;
                }
            }
            
            // Aplicar convertNullToEmptyString si es necesario
            $allData = $this->convertNullToEmptyString(data: $allData);
            $allData['user_modifica'] = auth()->user()->name;
            $allData['fec_modifica'] = now();
            
            // Buscar el registro más antiguo
            $registroMasAntiguoId = $paciente->diagnostico()
                ->where('codigo', $paciente->codigo)
                ->orderBy('fec_registro', 'asc')
                ->value('cod_secuencia');
                
            if ($registroMasAntiguoId) {
                $paciente->diagnostico()
                    ->where('cod_secuencia', $registroMasAntiguoId)
                    ->update($allData);
            } else {
                $paciente->diagnostico()->create($allData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Diagnóstico guardado correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }
    public function storePlanMedicamentos(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $medicamentos = $request->input('medicamentos', []);
            $primeraCita = Citas::where('cod_paciente', $paciente->codigo)
                ->orderBy('cod_secuencia', 'asc')
                ->first(['cod_secuencia', 'fecha']); // Asegúrate de incluir fecha si existe
            // 2. Si hay primera cita, buscar medicamentos de esa cita
            $userRegistroAntiguo = null;
            $codCitaAntiguo = null;
            $fechaAntigua = null;
            if ($primeraCita) {
                // Buscar medicamentos específicos de la primera cita
                $datosAntiguos = DB::table('man_recetamedica')
                    ->where('codigo', $paciente->codigo)
                    ->where('cod_cita', $primeraCita->cod_secuencia)
                    ->first();
                
                if ($datosAntiguos) {
                    // Si hay medicamentos en la primera cita, usar esos datos
                    $userRegistroAntiguo = $datosAntiguos->user_registro ?? auth()->user()->name;
                    $codCitaAntiguo = $datosAntiguos->cod_cita ?? $primeraCita->cod_secuencia;
                    $fechaAntigua = $datosAntiguos->fec_registro ?? now()->toDateString();
                    
                    // Eliminar solo medicamentos de esa cita específica
                    DB::table('man_recetamedica')
                        ->where('codigo', $paciente->codigo)
                        ->where('cod_cita', $primeraCita->cod_secuencia)
                        ->delete();
                } else {
                    // Si NO hay medicamentos en la primera cita, crear nuevos con datos de la cita
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = $primeraCita->cod_secuencia;
                    $fechaAntigua = $primeraCita->fecha ?? now()->toDateString();
                }
            } else {
                // Si no hay primera cita, buscar la fecha más antigua de medicamentos (tu lógica original)
                $fechaAntigua = DB::table('man_recetamedica')
                    ->where('codigo', $paciente->codigo)
                    ->min(DB::raw('DATE(fec_registro)'));
                
                if ($fechaAntigua) {
                    $datosAntiguos = DB::table('man_recetamedica')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->first();
                    
                    $userRegistroAntiguo = $datosAntiguos->user_registro ?? auth()->user()->name;
                    $codCitaAntiguo = $datosAntiguos->cod_cita ?? null;
                    
                    DB::table('man_recetamedica')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->delete();
                } else {
                    $fechaAntigua = now()->toDateString();
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = null;
                }
            }
            // 3. Insertar nuevos medicamentos
            foreach ($medicamentos as $med) {
                if (!empty($med['medicamento'])) {
                    RecetaMedica::create([
                        'codigo' => $paciente->codigo,
                        'medicamento' => $med['medicamento'],
                        'observaciones' => $med['observaciones'] ?? '',
                        'cantidad' => $med['cantidad'] ?? '',
                        'fec_medicamento' => now(),
                        'fec_registro' => $fechaAntigua,
                        'fec_modifica' => now(),
                        'user_registro' => $userRegistroAntiguo,
                        'user_modifica' => auth()->user()->name, // Usar usuario actual para modificación
                        'cod_cita' => $codCitaAntiguo,
                        'resultado' => '',
                        'user_registromed' => $userRegistroAntiguo,
                        'fec_registromed' => $fechaAntigua
                    ]);
                }}
            
            return response()->json([
                'success' => true,
                'message' => 'Médicos guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storePlanLaboratorios(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $laboratorios = $request->input('laboratorios', []);
                    
            // 1. Buscar la primera cita del paciente
            $primeraCita = Citas::where('cod_paciente', $paciente->codigo)
                ->orderBy('cod_secuencia', 'asc')
                ->first(['cod_secuencia', 'fecha']);
            
            // 2. Variables para mantener valores antiguos
            $userRegistroAntiguo = null;
            $codCitaAntiguo = null;
            $fechaAntigua = null;
            $resultadosAnteriores = [];
            $fechasLaboratorioAnteriores = []; // Nuevo array para fec_laboratorio
            
            if ($primeraCita) {
                // Buscar laboratorios específicos de la primera cita
                $datosAntiguos = DB::table('man_analisislaboratorio')
                    ->where('codigo', $paciente->codigo)
                    ->where('cod_cita', $primeraCita->cod_secuencia)
                    ->get();
                
                if ($datosAntiguos->isNotEmpty()) {
                    // Si hay laboratorios en la primera cita, usar esos datos
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->laboratorio] = $dato->resultado ?? '';
                        $fechasLaboratorioAnteriores[$dato->laboratorio] = $dato->fec_laboratorio ?? $fechaAntigua; // Guardar fec_laboratorio
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? $primeraCita->cod_secuencia;
                        $fechaAntigua = $dato->fec_registro ?? $primeraCita->fecha ?? now()->toDateString();
                    }
                    
                    // Eliminar solo laboratorios de esa cita específica
                    DB::table('man_analisislaboratorio')
                        ->where('codigo', $paciente->codigo)
                        ->where('cod_cita', $primeraCita->cod_secuencia)
                        ->delete();
                } else {
                    // Si NO hay laboratorios en la primera cita, crear nuevos con datos de la cita
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = $primeraCita->cod_secuencia;
                    $fechaAntigua = $primeraCita->fecha ?? now()->toDateString();
                }
            } else {
                // Si no hay primera cita, buscar la fecha más antigua de laboratorios
                $fechaAntigua = DB::table('man_analisislaboratorio')
                    ->where('codigo', $paciente->codigo)
                    ->min(DB::raw('DATE(fec_registro)'));
                
                if ($fechaAntigua) {
                    $datosAntiguos = DB::table('man_analisislaboratorio')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->get();
                    
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->laboratorio] = $dato->resultado ?? '';
                        $fechasLaboratorioAnteriores[$dato->laboratorio] = $dato->fec_laboratorio ?? $fechaAntigua; // Guardar fec_laboratorio
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? null;
                    }
                    
                    DB::table('man_analisislaboratorio')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->delete();
                } else {
                    $fechaAntigua = now()->toDateString();
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = null;
                }
            }
            
            // 3. Insertar nuevos laboratorios
            foreach ($laboratorios as $lab) {
                if (!empty($lab['laboratorio'])) {
                    $nombreLab = $lab['laboratorio'];
                    $labCod = $lab['lab_cod'];
                    $resultadoAnterior = $resultadosAnteriores[$nombreLab] ?? '';
                    $fecLaboratorioAnterior = $fechasLaboratorioAnteriores[$nombreLab] ?? null; // Obtener fec_laboratorio anterior
                    
                    // Si no hay cod_cita, generamos uno
                    if ($codCitaAntiguo === null) {
                        $maxCodCita = DB::table('man_analisislaboratorio')->max('cod_cita');
                        $codCitaAntiguo = $maxCodCita ? $maxCodCita + 1 : 1;
                    }
                    
                    DB::table('man_analisislaboratorio')->insert([
                        'codigo' => $paciente->codigo,
                        'laboratorio' => $nombreLab,
                        'lab_cod' => $labCod,
                        'fec_registro' => $fechaAntigua,
                        'fec_modifica' => now(),
                        'user_registro' => $userRegistroAntiguo,
                        'user_modifica' => auth()->user()->name,
                        'cod_cita' => $codCitaAntiguo,
                        'resultado' => $resultadoAnterior,
                        'user_registrolab' => $userRegistroAntiguo,
                        'fec_registrolab' => $fechaAntigua,
                        'fec_laboratorio' => $fecLaboratorioAnterior // Incluir fec_laboratorio
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Laboratorios guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storePlanEstudios(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $estudios = $request->input('estudios', []);
            // 1. Buscar la primera cita del paciente
            $primeraCita = Citas::where('cod_paciente', $paciente->codigo)
                ->orderBy('cod_secuencia', 'asc')
                ->first(['cod_secuencia', 'fecha']);
            
            // 2. Variables para mantener valores antiguos
            $userRegistroAntiguo = null;
            $codCitaAntiguo = null;
            $fechaAntigua = null;
            $resultadosAnteriores = []; // Para resultados anteriores
            $fechasEstudioAnteriores = []; // Para fec_estudio anteriores
            
            if ($primeraCita) {
                // Buscar estudios específicos de la primera cita
                $datosAntiguos = DB::table('man_estudiosexternos')
                    ->where('codigo', $paciente->codigo)
                    ->where('cod_cita', $primeraCita->cod_secuencia)
                    ->get();
                
                if ($datosAntiguos->isNotEmpty()) {
                    // Guardar resultados y fechas de estudio anteriores
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->estudio] = $dato->resultado ?? '';
                        $fechasEstudioAnteriores[$dato->estudio] = $dato->fec_estudio ?? $fechaAntigua;
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? $primeraCita->cod_secuencia;
                        $fechaAntigua = $dato->fec_registro ?? $primeraCita->fecha ?? now()->toDateString();
                    }
                    
                    // Eliminar solo estudios de esa cita específica
                    DB::table('man_estudiosexternos')
                        ->where('codigo', $paciente->codigo)
                        ->where('cod_cita', $primeraCita->cod_secuencia)
                        ->delete();
                } else {
                    // Si NO hay estudios en la primera cita, crear nuevos con datos de la cita
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = $primeraCita->cod_secuencia;
                    $fechaAntigua = $primeraCita->fecha ?? now()->toDateString();
                }
            } else {
                // Si no hay primera cita, buscar la fecha más antigua de estudios
                $fechaAntigua = DB::table('man_estudiosexternos')
                    ->where('codigo', $paciente->codigo)
                    ->min(DB::raw('DATE(fec_registro)'));
                
                if ($fechaAntigua) {
                    $datosAntiguos = DB::table('man_estudiosexternos')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->get();
                    
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->estudio] = $dato->resultado ?? '';
                        $fechasEstudioAnteriores[$dato->estudio] = $dato->fec_estudio ?? $fechaAntigua;
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? null;
                    }
                    
                    DB::table('man_estudiosexternos')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->delete();
                } else {
                    $fechaAntigua = now()->toDateString();
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = null;
                }
            }
            
            // 3. Insertar nuevos estudios
            foreach ($estudios as $estudio) {
                if (!empty($estudio['estudio'])) {
                    $nombreEstudio = $estudio['estudio'];
                    // Obtener valores anteriores
                    $resultadoAnterior = $resultadosAnteriores[$nombreEstudio] ?? 
                                    ($estudio['resultado'] ?? '');
                    $fecEstudioAnterior = $fechasEstudioAnteriores[$nombreEstudio] ?? 
                                        ($estudio['fec_estudio'] ?? null);
                    // Si no hay cod_cita, generamos uno
                    if ($codCitaAntiguo === null) {
                        $maxCodCita = DB::table('man_estudiosexternos')->max('cod_cita');
                        $codCitaAntiguo = $maxCodCita ? $maxCodCita + 1 : 1;
                    }
                    DB::table('man_estudiosexternos')->insert([
                        'codigo' => $paciente->codigo,
                        'estudio' => $nombreEstudio,
                        'resultado' => $resultadoAnterior, // Usar resultado anterior
                        'observaciones' => $estudio['observaciones'] ?? '',
                        'fec_registro' => $fechaAntigua,
                        'fec_modifica' => now(),
                        'user_registro' => $userRegistroAntiguo,
                        'user_modifica' => auth()->user()->name,
                        'cod_cita' => $codCitaAntiguo,
                        'fec_estudio' => $fecEstudioAnterior,
                        'user_registroest' => $userRegistroAntiguo,
                        'fec_registroest' => $fechaAntigua
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Médicos guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storePlanInterconsultas(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $interconsultas = $request->input('interconsultas', []);
            // 1. Buscar la primera cita del paciente
            $primeraCita = Citas::where('cod_paciente', $paciente->codigo)
                ->orderBy('cod_secuencia', 'asc')
                ->first(['cod_secuencia', 'fecha']);
            
            // 2. Variables para mantener valores antiguos
            $userRegistroAntiguo = null;
            $codCitaAntiguo = null;
            $fechaAntigua = null;
            
            // Arrays para guardar valores anteriores
            $respuestasAnteriores = []; // Para respuesta
            $fechasResultadoAnteriores = []; // Para fec_resultado
            $terapeutasAnteriores = []; // Para terapeuta
            $terapeutasExternosAnteriores = []; // Para terapeuta_externo
            
            if ($primeraCita) {
                // Buscar interconsultas específicas de la primera cita
                $datosAntiguos = DB::table('man_interconsultas')
                    ->where('codigo', $paciente->codigo)
                    ->where('cod_cita', $primeraCita->cod_secuencia)
                    ->get();
                
                if ($datosAntiguos->isNotEmpty()) {
                    // Guardar todos los valores anteriores
                    foreach ($datosAntiguos as $dato) {
                        $key = $dato->terapeuta . '_' . $dato->terapeuta_externo . '_' . $dato->pregunta;
                        
                        $respuestasAnteriores[$key] = $dato->respuesta ?? '';
                        $fechasResultadoAnteriores[$key] = $dato->fec_resultado ?? $fechaAntigua;
                        $terapeutasAnteriores[$key] = $dato->terapeuta ?? '';
                        $terapeutasExternosAnteriores[$key] = $dato->terapeuta_externo ?? '';
                        
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? $primeraCita->cod_secuencia;
                        $fechaAntigua = $dato->fec_registro ?? $primeraCita->fecha ?? now()->toDateString();
                    }
                    
                    // Eliminar solo interconsultas de esa cita específica
                    DB::table('man_interconsultas')
                        ->where('codigo', $paciente->codigo)
                        ->where('cod_cita', $primeraCita->cod_secuencia)
                        ->delete();
                } else {
                    // Si NO hay interconsultas en la primera cita, crear nuevos con datos de la cita
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = $primeraCita->cod_secuencia;
                    $fechaAntigua = $primeraCita->fecha ?? now()->toDateString();
                }
            } else {
                // Si no hay primera cita, buscar la fecha más antigua de interconsultas
                $fechaAntigua = DB::table('man_interconsultas')
                    ->where('codigo', $paciente->codigo)
                    ->min(DB::raw('DATE(fec_registro)'));
                
                if ($fechaAntigua) {
                    $datosAntiguos = DB::table('man_interconsultas')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->get();
                    
                    foreach ($datosAntiguos as $dato) {
                        $key = $dato->terapeuta . '_' . $dato->terapeuta_externo . '_' . $dato->pregunta;
                        
                        $respuestasAnteriores[$key] = $dato->respuesta ?? '';
                        $fechasResultadoAnteriores[$key] = $dato->fec_resultado ?? $fechaAntigua;
                        $terapeutasAnteriores[$key] = $dato->terapeuta ?? '';
                        $terapeutasExternosAnteriores[$key] = $dato->terapeuta_externo ?? '';
                        
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? null;
                    }
                    
                    DB::table('man_interconsultas')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->delete();
                } else {
                    $fechaAntigua = now()->toDateString();
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = null;
                }
            }
            
            // 3. Insertar nuevas interconsultas
            foreach ($interconsultas as $interconsulta) {
                if (!empty($interconsulta['terapeuta'])) {
                    // Crear una clave única para buscar valores anteriores
                    $key = ($interconsulta['terapeuta'] ?? '') . '_' . 
                        ($interconsulta['terapeuta_externo'] ?? '') . '_' . 
                        ($interconsulta['pregunta'] ?? '');
                    
                    // Obtener valores anteriores si existen
                    $respuestaAnterior = $respuestasAnteriores[$key] ?? '';
                    $fecResultadoAnterior = $fechasResultadoAnteriores[$key] ?? 
                                        ($interconsulta['fec_resultado'] ?? null);
                    
                    // Si no hay cod_cita, generamos uno
                    if ($codCitaAntiguo === null) {
                        $maxCodCita = DB::table('man_interconsultas')->max('cod_cita');
                        $codCitaAntiguo = $maxCodCita ? $maxCodCita + 1 : 1;
                    }
                    
                    DB::table('man_interconsultas')->insert([
                        'codigo' => $paciente->codigo,
                        'cod_cita' => $codCitaAntiguo,
                        'terapeuta' => $interconsulta['terapeuta'] ?? '',
                        'terapeuta_externo' => $interconsulta['terapeuta_externo'] ?? '',
                        'pregunta' => $interconsulta['pregunta'] ?? '',
                        'fec_resultado' => $fecResultadoAnterior,
                        'respuesta' => $respuestaAnterior,
                        'user_registro' => $userRegistroAntiguo,
                        'fec_registro' => $fechaAntigua,
                        'user_modifica' => auth()->user()->name,
                        'fec_modifica' => now(),
                        'user_registrointer' => $userRegistroAntiguo,
                        'fec_registrointer' => $fechaAntigua
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Interconsultas guardadas correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}

    public function storePlanNoFarmacologicas(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $nofarmacologicos = $request->input('nofarmacologicos', []);
                    
            // 1. Buscar la primera cita del paciente
            $primeraCita = Citas::where('cod_paciente', $paciente->codigo)
                ->orderBy('cod_secuencia', 'asc')
                ->first(['cod_secuencia', 'fecha']);
            
            // 2. Variables para mantener valores antiguos
            $userRegistroAntiguo = null;
            $codCitaAntiguo = null;
            $fechaAntigua = null;
            $resultadosAnteriores = []; // Para resultados anteriores
            $fechasLaboratorioAnteriores = []; // Para fec_laboratorio anteriores
            
            if ($primeraCita) {
                // Buscar no farmacológicos específicos de la primera cita
                $datosAntiguos = DB::table('man_nofarmacologicas')
                    ->where('codigo', $paciente->codigo)
                    ->where('cod_cita', $primeraCita->cod_secuencia)
                    ->get();
                
                if ($datosAntiguos->isNotEmpty()) {
                    // Guardar resultados y fechas anteriores
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->laboratorio] = $dato->resultado ?? '';
                        $fechasLaboratorioAnteriores[$dato->laboratorio] = $dato->fec_laboratorio ?? $fechaAntigua;
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? $primeraCita->cod_secuencia;
                        $fechaAntigua = $dato->fec_registro ?? $primeraCita->fecha ?? now()->toDateString();
                    }
                    
                    // Eliminar solo no farmacológicos de esa cita específica
                    DB::table('man_nofarmacologicas')
                        ->where('codigo', $paciente->codigo)
                        ->where('cod_cita', $primeraCita->cod_secuencia)
                        ->delete();
                } else {
                    // Si NO hay no farmacológicos en la primera cita, crear nuevos con datos de la cita
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = $primeraCita->cod_secuencia;
                    $fechaAntigua = $primeraCita->fecha ?? now()->toDateString();
                }
            } else {
                // Si no hay primera cita, buscar la fecha más antigua de no farmacológicos
                $fechaAntigua = DB::table('man_nofarmacologicas')
                    ->where('codigo', $paciente->codigo)
                    ->min(DB::raw('DATE(fec_registro)'));
                
                if ($fechaAntigua) {
                    $datosAntiguos = DB::table('man_nofarmacologicas')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->get();
                    
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->laboratorio] = $dato->resultado ?? '';
                        $fechasLaboratorioAnteriores[$dato->laboratorio] = $dato->fec_laboratorio ?? $fechaAntigua;
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? null;
                    }
                    
                    DB::table('man_nofarmacologicas')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->delete();
                } else {
                    $fechaAntigua = now()->toDateString();
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = null;
                }
            }
            
            // 3. Insertar nuevos no farmacológicos
            foreach ($nofarmacologicos as $index => $noFarm) {
                if (!empty($noFarm['laboratorio'])) {
                    $laboratorio = $noFarm['laboratorio'];
                    $resultadoAnterior = $resultadosAnteriores[$laboratorio] ?? '';
                    $fecLaboratorioAnterior = $fechasLaboratorioAnteriores[$laboratorio] ?? null; 
                    
                    // Si no hay cod_cita, generamos uno
                    if ($codCitaAntiguo === null) {
                        $maxCodCita = DB::table('man_nofarmacologicas')->max('cod_cita');
                        $codCitaAntiguo = $maxCodCita ? $maxCodCita + 1 : 1;
                    }
                    
                    // Generar cod_secuencia
                    $nuevoCodSecuencia = $index + 1;
                    
                    NoFarmacologicos::create([
                        'codigo' => $paciente->codigo,
                        'cod_cita' => $codCitaAntiguo,
                        'laboratorio' => $laboratorio,
                        'user_registro' => $userRegistroAntiguo,
                        'fec_registro' => $fechaAntigua,
                        'user_modifica' => auth()->user()->name,
                        'fec_modifica' => now(),
                        'resultado' => $resultadoAnterior, // Guardar resultado anterior si existía
                        'user_registrolab' => $userRegistroAntiguo,
                        'fec_registrolab' => $fechaAntigua,
                        'fec_laboratorio' => $fecLaboratorioAnterior 
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'No Farmacológicos guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}
    public function storePlanPendientes(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $pendientes = $request->input('pendientes', []);
                    
            // 1. Buscar la primera cita del paciente
            $primeraCita = Citas::where('cod_paciente', $paciente->codigo)
                ->orderBy('cod_secuencia', 'asc')
                ->first(['cod_secuencia', 'fecha']);
            
            // 2. Variables para mantener valores antiguos
            $userRegistroAntiguo = null;
            $codCitaAntiguo = null;
            $fechaAntigua = null;
            $resultadosAnteriores = [];
            $fechasLaboratorioAnteriores = [];
            
            if ($primeraCita) {
                // Buscar pendientes específicos de la primera cita
                $datosAntiguos = DB::table('man_pendientes')
                    ->where('codigo', $paciente->codigo)
                    ->where('cod_cita', $primeraCita->cod_secuencia)
                    ->get();
                
                if ($datosAntiguos->isNotEmpty()) {
                    // Guardar resultados y fechas anteriores
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->laboratorio] = $dato->resultado ?? '';
                        $fechasLaboratorioAnteriores[$dato->laboratorio] = $dato->fec_laboratorio ?? $fechaAntigua;
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? $primeraCita->cod_secuencia;
                        $fechaAntigua = $dato->fec_registro ?? $primeraCita->fecha ?? now()->toDateString();
                    }
                    
                    // Eliminar solo pendientes de esa cita específica
                    DB::table('man_pendientes')
                        ->where('codigo', $paciente->codigo)
                        ->where('cod_cita', $primeraCita->cod_secuencia)
                        ->delete();
                } else {
                    // Si NO hay pendientes en la primera cita, crear nuevos con datos de la cita
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = $primeraCita->cod_secuencia;
                    $fechaAntigua = $primeraCita->fecha ?? now()->toDateString();
                }
            } else {
                // Si no hay primera cita, buscar la fecha más antigua de pendientes
                $fechaAntigua = DB::table('man_pendientes')
                    ->where('codigo', $paciente->codigo)
                    ->min(DB::raw('DATE(fec_registro)'));
                
                if ($fechaAntigua) {
                    $datosAntiguos = DB::table('man_pendientes')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->get();
                    
                    foreach ($datosAntiguos as $dato) {
                        $resultadosAnteriores[$dato->laboratorio] = $dato->resultado ?? '';
                        $fechasLaboratorioAnteriores[$dato->laboratorio] = $dato->fec_laboratorio ?? $fechaAntigua;
                        $userRegistroAntiguo = $dato->user_registro ?? auth()->user()->name;
                        $codCitaAntiguo = $dato->cod_cita ?? null;
                    }
                    
                    DB::table('man_pendientes')
                        ->where('codigo', $paciente->codigo)
                        ->whereDate('fec_registro', $fechaAntigua)
                        ->delete();
                } else {
                    $fechaAntigua = now()->toDateString();
                    $userRegistroAntiguo = auth()->user()->name;
                    $codCitaAntiguo = null;
                }
            }
            
            // 3. Insertar nuevos pendientes
            foreach ($pendientes as $index => $pend) {
                if (!empty($pend['laboratorio'])) {
                    $laboratorio = $pend['laboratorio'];
                    $resultadoAnterior = $resultadosAnteriores[$laboratorio] ?? '';
                    $fecLaboratorioAnterior = $fechasLaboratorioAnteriores[$laboratorio] ?? null;
                    
                    // Si no hay cod_cita, generamos uno
                    if ($codCitaAntiguo === null) {
                        $maxCodCita = DB::table('man_pendientes')->max('cod_cita');
                        $codCitaAntiguo = $maxCodCita ? $maxCodCita + 1 : 1;
                    }
                    
                    Pendientes::create([
                        'codigo' => $paciente->codigo,
                        'cod_cita' => $codCitaAntiguo,
                        'laboratorio' => $laboratorio,
                        'user_registro' => $userRegistroAntiguo,
                        'fec_registro' => $fechaAntigua,
                        'user_modifica' => auth()->user()->name,
                        'fec_modifica' => now(),
                        'resultado' => $resultadoAnterior, // Guardar resultado anterior si existía
                        'user_registrolab' => $userRegistroAntiguo,
                        'fec_registrolab' => $fechaAntigua,
                        'fec_laboratorio' => $fecLaboratorioAnterior
                    ]);
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Pendientes guardados correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
    }}

    private function convertNullToEmptyString(array $data): array
    {
        return array_map(function($value) {
            return $value === null ? '' : $value;
        }, $data);
    }

}
