<?php

namespace App\Http\Controllers\mantenimientoAdmin\paciente;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Citas;
use App\Models\Diagnostico;
use App\Models\Estudio;
use App\Models\ExamenFisico;
use App\Models\ExamenMental;
use App\Models\Interconsultas;
use App\Models\Laboratorio;
use App\Models\MantLaboratorio;
use App\Models\NoFarmacologicos;
use App\Models\Paciente;
use App\Models\Pendientes;
use App\Models\RecetaMedica;
use App\Models\Subjetivo;
use Illuminate\Http\Request;
use DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
class SeguimientoController extends Controller
{
    public function index($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $subjetivos = Subjetivo::where('codigo', $paciente->codigo)->get();
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');

        return view('pacientes.seguimientos.subjetivo', compact('paciente', 'citasSeguimiento', 'citaSeleccionada', 'subjetivos', 'ultimaSecuencia'));
    }

    public function subjetivo($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $subjetivos = Subjetivo::where('codigo', $paciente->codigo)->get();
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        return view('pacientes.seguimientos.subjetivo', compact('paciente', 'subjetivos', 'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada'));
    }

    public function SegExamenFisico($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');

        $examenFisico = ExamenFisico::where('codigo', $paciente->codigo)->get();

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        return view('pacientes.seguimientos.objetivo.examenFisico', compact('paciente', 'examenFisico', 'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada'));

    }

    public function SegExamenMental($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $examenMental = ExamenMental::where('codigo', $paciente->codigo)->get();

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        return view('pacientes.seguimientos.objetivo.examenMental', compact('paciente', 'examenMental', 'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada'));
    }

    public function SegApreciacion($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $diagnosticos = Diagnostico::where('codigo', $paciente->codigo)->get();

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        return view('pacientes.seguimientos.apreciacion', compact('paciente', 'diagnosticos', 'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada'));

    }
    public function SegMedicamentos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $medicamento = RecetaMedica::where('codigo', $paciente->codigo)
            ->groupBy('cod_cita')
            ->select('cod_cita')
            ->get();
        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        $medicamentosDisponibles = DB::table('man_recetamedica')
            ->select('medicamento')
            ->distinct()
            ->orderBy('medicamento')
            ->get();
        $pacienteMedicamentos = RecetaMedica::where('codigo', $paciente->codigo)->get();

        return view('pacientes.seguimientos.tratamiento.medicamentos', compact('paciente', 'medicamento', 'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada', 
        'medicamentosDisponibles', 'pacienteMedicamentos'));

    }
    public function SegLaboratorio($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $laboratorio2 = Laboratorio::where('codigo', $paciente->codigo)
            ->groupBy('cod_cita')
            ->select('cod_cita')
            ->get();
        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        $pacienteLaboratorio = DB::table('man_analisislaboratorio as a')
            ->select(
                'a.*',
                'l.lab_descripcion',
                'c.cat_cod',
                'c.cat_descripcion'
            )
            ->leftJoin('man_laboratorio as l', 'a.lab_cod', '=', 'l.lab_cod')
            ->leftJoin('man_categoria_lab as c', 'l.cat_cod', '=', 'c.cat_cod')
            ->where('a.codigo', $paciente->codigo)
            ->get()
            ->map(function($item) {
                return (object) $item; // Convertir a objeto para compatibilidad
            });
        
        $categoria = Categoria::all();
        $laboratorio = MantLaboratorio::all();
        return view('pacientes.seguimientos.tratamiento.laboratorio', compact('paciente', 'laboratorio', 'ultimaSecuencia', 'citasSeguimiento', 
        'citaSeleccionada', 'pacienteLaboratorio', 'laboratorio2', 'categoria'));

    }
    public function SegEstudios($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $estudio2 = Estudio::where('codigo', $paciente->codigo)
                    ->groupBy('cod_cita')
                    ->select('cod_cita')
                    ->get();
        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        $pacienteEstudios2 = Estudio::where('codigo', $paciente->codigo)->get();
        $estudiosDisponibles = DB::table('man_estudiosexternos') // Ajusta según tu tabla de estudios
                       ->select('estudio') // Ajusta según el nombre del campo
                       ->distinct()
                       ->orderBy('estudio')
                       ->get();
        return view('pacientes.seguimientos.tratamiento.estudios', compact('paciente', 'estudio2', 'ultimaSecuencia',
         'citasSeguimiento', 'citaSeleccionada', 'pacienteEstudios2', 'estudiosDisponibles'));
    }
    public function SegInterconsultas($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $interconsulta2 = Interconsultas::where('codigo', $paciente->codigo)
                    ->groupBy('cod_cita')
                    ->select('cod_cita')
                    ->get();

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        $pacienteInterconsultas2 = Interconsultas::where('codigo', $paciente->codigo)->get();

        return view('pacientes.seguimientos.tratamiento.interconsultas', compact('paciente', 'interconsulta2', 
        'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada', 'pacienteInterconsultas2'));
    }
    public function SegNoFarmacologicos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $nofarmacologico2 = NoFarmacologicos::where('codigo', $paciente->codigo)
            ->groupBy('cod_cita')
            ->select('cod_cita')
            ->get();
        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        $pacienteNoFarmacologicos2 = NoFarmacologicos::where('codigo', $paciente->codigo)->get();
        return view('pacientes.seguimientos.tratamiento.nofarmacologicas', compact('paciente', 'nofarmacologico2', 
        'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada', 'pacienteNoFarmacologicos2'));
    }
    public function SegPendientes($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');
        $pendiente2 = Pendientes::where('codigo', $paciente->codigo)
            ->groupBy('cod_cita')
            ->select('cod_cita')
            ->get();
        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        $pacientePendientes2 = Pendientes::where('codigo', $paciente->codigo)->get();

        return view('pacientes.seguimientos.tratamiento.pendientes', compact('paciente', 'pendiente2', 
        'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada', 'pacientePendientes2'));
    }

    public function proximaCita($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $proximasCitas = Citas::where('cod_paciente', $paciente->codigo)->get();
        $ultimaSecuencia = Citas::where('cod_paciente', $codigo)
        ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB','TPSI'])
        ->max('cod_secuencia');

        $citasSeguimiento = Citas::where('cod_paciente', $codigo)
        ->whereNotIn('tipo_cita', ['NUEV'])
        ->orderBy('fecha', 'desc')->orderBy('hora', 'desc')
        ->get();
        $citaSeleccionada = request()->get('cita');
        return view('pacientes.seguimientos.proximaCita', compact('paciente', 'proximasCitas', 'ultimaSecuencia', 'citasSeguimiento', 'citaSeleccionada'));
    }

    public function horasDisponibles($fecha)
    {
        try {
            // Validar formato de fecha
            if (!strtotime($fecha)) {
                return response()->json(['error' => 'Fecha inválida'], 400);
            }

            // Obtener todas las citas para la fecha seleccionada
            $citasExistentes = Citas::where('fecha', $fecha)
                ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB', 'TPSI'])
                ->pluck('hora')
                ->map(function($hora) {
                    // Extraer solo HH:MM de la hora completa (HH:MM:SS)
                    return substr($hora, 0, 5);
                })
                ->toArray();

            // Generar SOLO las horas disponibles (sin incluir las ocupadas)
            $horasDisponibles = $this->generarHorasDisponibles($citasExistentes);

            return response()->json([
                'success' => true,
                'horas' => $horasDisponibles,
                'ocupadas' => $citasExistentes
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener horas disponibles: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generarHorasDisponibles($citasExistentes)
    {
        $horas = [];
        
        // Configurar horario de atención
        $horaInicio = 8;  // 8:00 AM
        $horaFin = 21;    // 9:00 PM
        $intervaloMinutos = 30; // Intervalo de 30 minutos
        
        $horaActual = Carbon::today()->setTime($horaInicio, 0);
        $horaLimite = Carbon::today()->setTime($horaFin, 0);
        
        while ($horaActual <= $horaLimite) {
            $horaFormateada = $horaActual->format('H:i');
            
            // SOLO agregar si la hora está disponible (NO está en citasExistentes)
            if (!in_array($horaFormateada, $citasExistentes)) {
                $horas[] = [
                    'value' => $horaFormateada,
                    'label' => $horaActual->format('H:i') . ' hrs',
                    'disponible' => true
                ];
            }
            // NO agregamos las horas ocupadas al array
            
            $horaActual->addMinutes($intervaloMinutos);
        }
        
        return $horas;
    }

    public function storeSubjetivo(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $codCita = $request->input('cod_cita');
            
            // Eliminar la validación que restringe solo a la última cita
            // Ahora se puede modificar cualquier cita
            
            $subjetivoData = $request->only(['observacion']);
            $subjetivoData = $this->convertNullToEmptyString($subjetivoData);
            $subjetivoData['fec_modifica'] = now();
            $subjetivoData['user_modifica'] = auth()->user()->name;

            // Verificar si existe el registro
            $existe = Subjetivo::where('codigo', $paciente->codigo)
                ->where('cod_cita', $codCita)
                ->exists();

            if ($existe) {
                // Actualizar si existe
                Subjetivo::where('codigo', $paciente->codigo)
                    ->where('cod_cita', $codCita)
                    ->update($subjetivoData);
            } else {
                // Crear nuevo si no existe
                $subjetivoData['codigo'] = $paciente->codigo;
                $subjetivoData['cod_cita'] = $codCita;
                $subjetivoData['fec_registro'] = now();
                $subjetivoData['user_registro'] = auth()->user()->name;
                
                Subjetivo::create($subjetivoData);
            }

            return response()->json([
                'success' => true,
                'message' => 'Subjetivo guardado correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }
    public function storeExamenFisico(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $codCita = $request->input('cod_cita');
            
            // Eliminar la validación que restringe solo a la última cita
            // Ahora se puede modificar cualquier cita
            
            $examenFisicoData = $request->only([
                'fc', 'pa', 'fr', 'temp', 'peso', 'talla',
                'per_abd', 'general', 'general_texto', 'piel',
                'piel_texto', 'cabeza', 'cabeza_texto', 'cardiovascular',
                'cardiovascular_texto', 'torax', 'torax_texto',
                'gastrointestinal', 'gastrointestinal_texto', 'extremidades',
                'extremidades_texto', 'neurologico', 'neurologico_texto'
            ]);

            $examenFisicoData = $this->convertNullToEmptyString($examenFisicoData);
            $examenFisicoData['fec_modifica'] = now();
            $examenFisicoData['user_modifica'] = auth()->user()->name;

            // Verificar si existe el registro
            $existe = ExamenFisico::where('codigo', $paciente->codigo)
                ->where('cod_cita', $codCita)
                ->exists();

            if ($existe) {
                // Actualizar si existe
                ExamenFisico::where('codigo', $paciente->codigo)
                    ->where('cod_cita', $codCita)
                    ->update($examenFisicoData);
            } else {
                // Crear nuevo si no existe
                $examenFisicoData['codigo'] = $paciente->codigo;
                $examenFisicoData['cod_cita'] = $codCita;
                $examenFisicoData['fec_registro'] = now();
                $examenFisicoData['user_registro'] = auth()->user()->name;
                
                ExamenFisico::create($examenFisicoData);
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
        }
    }
    

    public function storeExamenMental(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $codCita = $request->input('cod_cita');
            
            // Eliminar la validación que restringe solo a la última cita
            // Ahora se puede modificar cualquier cita
            
            $examenMentalData = $request->only([
                'aspecto', 'aspecto_texto', 'lenguaje', 'lenguaje_texto',
                'animo', 'animo_texto', 'afecto', 'afecto_texto',
                'percepcion', 'percepcion_texto', 'pensamiento', 'pensamiento_texto',
                'sensorio', 'sensorio_texto', 'conciencia', 'conciencia_texto'
            ]);

            $examenMentalData = $this->convertNullToEmptyString($examenMentalData);
            $examenMentalData['fec_modifica'] = now();
            $examenMentalData['user_modifica'] = auth()->user()->name;

            // Verificar si existe el registro
            $existe = ExamenMental::where('codigo', $paciente->codigo)
                ->where('cod_cita', $codCita)
                ->exists();

            if ($existe) {
                // Actualizar si existe
                ExamenMental::where('codigo', $paciente->codigo)
                    ->where('cod_cita', $codCita)
                    ->update($examenMentalData);
            } else {
                // Crear nuevo si no existe
                $examenMentalData['codigo'] = $paciente->codigo;
                $examenMentalData['cod_cita'] = $codCita;
                $examenMentalData['fec_registro'] = now();
                $examenMentalData['user_registro'] = auth()->user()->name;
                
                ExamenMental::create($examenMentalData);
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
        }
    }
    public function storeApreciacion(Request $request, $codigo) 
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            $codCita = $request->input('cod_cita');
            
            // Eliminar la validación que restringe solo a la última cita
            // Ahora se puede modificar cualquier cita
            
            // Obtener todos los datos del request
            $requestData = $request->all();
            
            // Preparar el array para la base de datos
            $diagnosticoData = [
                'diagnostico_anterior' => $requestData['diagnostico_anterior'][$codCita] ?? null,
                'fec_modifica' => now(),
                'user_modifica' => auth()->user()->name
            ];
            
            // Procesar diagnósticos biomédicos (b2_*)
            for ($i = 1; $i <= 5; $i++) {
                $diagnosticoKey = "b2_diagnostico{$i}_{$codCita}";
                $opcionKey = "b2_op{$i}_{$codCita}";
                $diagnosticoData["b_diagnostico{$i}"] = $requestData[$diagnosticoKey] ?? null;
                $diagnosticoData["b_op{$i}"] = $requestData[$opcionKey] ?? 0;
            }
            
            // Procesar diagnósticos de salud mental (s2_*)
            for ($i = 1; $i <= 5; $i++) {
                $diagnosticoKey = "s2_diagnostico{$i}_{$codCita}";
                $opcionKey = "s2_op{$i}_{$codCita}";
                $diagnosticoData["s_diagnostico{$i}"] = $requestData[$diagnosticoKey] ?? null;
                $diagnosticoData["s_op{$i}"] = $requestData[$opcionKey] ?? 0;
            }
            
            // Convertir null a string vacío
            $diagnosticoData = $this->convertNullToEmptyString($diagnosticoData);
            
            // Verificar si existe el registro
            $existe = Diagnostico::where('codigo', $paciente->codigo)
                ->where('cod_cita', $codCita)
                ->exists();

            if ($existe) {
                // Actualizar si existe
                Diagnostico::where('codigo', $paciente->codigo)
                    ->where('cod_cita', $codCita)
                    ->update($diagnosticoData);
            } else {
                // Crear nuevo si no existe
                $diagnosticoData['codigo'] = $paciente->codigo;
                $diagnosticoData['cod_cita'] = $codCita;
                $diagnosticoData['fec_registro'] = now();
                $diagnosticoData['user_registro'] = auth()->user()->name;
                
                Diagnostico::create($diagnosticoData);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Apreciación guardada correctamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }
public function storeMedicamentos(Request $request, $codigo) 
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $codCita = $request->input('cod_cita');
            
            // ELIMINAR la validación que restringe solo a la última cita
            // Ahora se puede modificar cualquier cita
            
            // Eliminar medicamentos existentes de esta cita
            RecetaMedica::where('codigo', $paciente->codigo)
                ->where('cod_cita', $codCita)
                ->delete();

            // Obtener los medicamentos del request
            $medicamentos = $request->input('medicamentosSeg', []);
            
            Log::info('Medicamentos recibidos:', ['medicamentos' => $medicamentos, 'codCita' => $codCita]);
            
            $medicamentosGuardados = 0;
            
            if (isset($medicamentos[$codCita]) && is_array($medicamentos[$codCita])) {
                foreach ($medicamentos[$codCita] as $index => $medicamento) {
                    if (!empty(trim($medicamento['medicamento'] ?? ''))) {
                        RecetaMedica::create([
                            'codigo' => $paciente->codigo,
                            'cod_cita' => $codCita,
                            'medicamento' => trim($medicamento['medicamento']),
                            'observaciones' => trim($medicamento['observaciones'] ?? ''),
                            'cantidad' => trim($medicamento['cantidad'] ?? ''),
                            'user_registro' => auth()->user()->name,
                            'fec_registro' => now(),
                            'user_modifica' => auth()->user()->name,
                            'fec_modifica' => now(),
                            'fec_medicamento' => now(),
                            'user_registromed' => auth()->user()->name,
                            'fec_registromed' => now(),
                            'resultado' => ''
                        ]);
                        $medicamentosGuardados++;
                    }
                }
            }
            
            Log::info('Medicamentos guardados:', ['cantidad' => $medicamentosGuardados]);
            
            return response()->json([
                'success' => true, 
                'message' => 'Medicamentos guardados correctamente',
                'guardados' => $medicamentosGuardados
            ]);
            
        } catch (\Exception $e) {
            Log::error('Error al guardar medicamentos:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'error' => 'Error al guardar medicamentos: ' . $e->getMessage()
            ], 500);
        }
    }


    public function storeLaboratorio(Request $request, $codigo) 
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

        $codCita = $request->input('cod_cita');
        
        // Verificar que es la última cita
        $ultimaCita = DB::table('man_citas')
            ->where('cod_paciente', $paciente->codigo)
            ->orderByDesc('cod_secuencia')
            ->value('cod_secuencia');
            
        if ($codCita != $ultimaCita) {
            return response()->json(['error' => 'Solo se puede modificar la última cita'], 403);
        }
        
        try {
            DB::beginTransaction();
            
            // Eliminar laboratorios existentes de esta cita
            Laboratorio::where('cod_cita', $codCita)->delete();
            
            // Obtener los laboratorios del request con la nueva estructura
            $laboratorios = $request->input('laboratorios', []);
            
            if (isset($laboratorios[$codCita]) && is_array($laboratorios[$codCita])) {
                foreach ($laboratorios[$codCita] as $laboratorio) {
                    if (!empty($laboratorio['lab_cod'])) {
                        // Obtener información del laboratorio
                        $labInfo = DB::table('man_laboratorio')
                            ->where('lab_cod', $laboratorio['lab_cod'])
                            ->first();
                        
                        if ($labInfo) {
                            Laboratorio::create([
                                'codigo' => $paciente->codigo,
                                'cod_cita' => $codCita,
                                'laboratorio' => $labInfo->lab_descripcion,
                                'lab_cod' => $laboratorio['lab_cod'],
                                'user_registro' => auth()->user()->name,
                                'fec_registro' => now(),
                                'user_modifica' => auth()->user()->name,
                                'fec_modifica' => now(),
                                'user_registrolab' => auth()->user()->name,
                                'fec_registrolab' => now(),
                                'resultado' => ''
                            ]);
                        }
                    }
                }
            }
            
            DB::commit();
            
            return response()->json(['success' => true, 'message' => 'Laboratorios guardados correctamente']);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Error al guardar laboratorios: ' . $e->getMessage()], 500);
        }
    }
    public function storeEstudios(Request $request, $codigo) 
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
        $codCita = $request->input('cod_cita');
                    
        // Verificar que es la última cita
        $ultimaCita = DB::table('man_citas')
            ->where('cod_paciente', $paciente->codigo)
            ->orderByDesc('cod_secuencia')
            ->value('cod_secuencia');
        
        if ($codCita != $ultimaCita) {
            return response()->json(['error' => 'Solo se puede modificar la última cita'], 403);
        }

        try {
            // Eliminar estudios existentes de esta cita
            Estudio::where('cod_cita', $codCita)->delete();

            // Obtener los estudios del request - CORREGIDO: 'estudiosSeg'
            $estudios = $request->input('estudiosSeg', []);
            
            // Debug: Verificar qué datos llegan
            \Log::info('Estudios recibidos:', ['estudios' => $estudios, 'codCita' => $codCita]);
            
            if (isset($estudios[$codCita]) && is_array($estudios[$codCita])) {
                foreach ($estudios[$codCita] as $index => $estudio) {
                    \Log::info('Procesando estudio:', ['index' => $index, 'estudio' => $estudio]);
                    
                    if (!empty(trim($estudio['estudio'] ?? ''))) {
                        Estudio::create([
                            'codigo' => $paciente->codigo,
                            'cod_cita' => $codCita,
                            'estudio' => trim($estudio['estudio']),
                            'observaciones' => trim($estudio['observaciones'] ?? ''),
                            'user_registro' => auth()->user()->name,
                            'fec_registro' => now(),
                            'user_modifica' => auth()->user()->name,
                            'fec_modifica' => now(),
                            'user_registroest' => auth()->user()->name,
                            'fec_registroest' => now(),
                            'resultado' => ''
                        ]);
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Estudios guardados correctamente']);
            
        } catch (\Exception $e) {
            \Log::error('Error al guardar estudios:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Error al guardar estudios: ' . $e->getMessage()], 500);
        }
    }

    public function storeInterconsultas(Request $request, $codigo) 
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
        $codCita = $request->input('cod_cita');
                    
        // Verificar que es la última cita
        $ultimaCita = DB::table('man_citas')
            ->where('cod_paciente', $paciente->codigo)
            ->orderByDesc('cod_secuencia')
            ->value('cod_secuencia');
        
        if ($codCita != $ultimaCita) {
            return response()->json(['error' => 'Solo se puede modificar la última cita'], 403);
        }

        try {
            // Eliminar interconsultas existentes de esta cita
            Interconsultas::where('cod_cita', $codCita)->delete();

            // Obtener las interconsultas del request
            $interconsultas = $request->input('interconsultasSeg', []);
            
            if (isset($interconsultas[$codCita]) && is_array($interconsultas[$codCita])) {
                foreach ($interconsultas[$codCita] as $index => $interconsulta) {
                    if (!empty(trim($interconsulta['terapeuta'] ?? ''))) {
                        Interconsultas::create([
                            'codigo' => $paciente->codigo,
                            'cod_cita' => $codCita,
                            'terapeuta' => trim($interconsulta['terapeuta']),
                            'terapeuta_externo' => trim($interconsulta['terapeuta_externo'] ?? ''),
                            'pregunta' => trim($interconsulta['pregunta'] ?? ''),
                            'user_registro' => auth()->user()->name,
                            'fec_registro' => now(),
                            'user_modifica' => auth()->user()->name,
                            'fec_modifica' => now(),
                            'user_registrointer' => auth()->user()->name,
                            'fec_registrointer' => now(),
                            'respuesta' => ''
                        ]);
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Interconsultas guardadas correctamente']);
            
        } catch (\Exception $e) {
            \Log::error('Error al guardar interconsultas:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Error al guardar interconsultas: ' . $e->getMessage()], 500);
        }
    }

    public function storeNoFarmacologicos(Request $request, $codigo) 
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
        $codCita = $request->input('cod_cita');
                    
        // Verificar que es la última cita
        $ultimaCita = DB::table('man_citas')
            ->where('cod_paciente', $paciente->codigo)
            ->orderByDesc('cod_secuencia')
            ->value('cod_secuencia');
        
        if ($codCita != $ultimaCita) {
            return response()->json(['error' => 'Solo se puede modificar la última cita'], 403);
        }

        try {
            // Eliminar no farmacológicos existentes de esta cita
            NoFarmacologicos::where('cod_cita', $codCita)->delete();

            // Obtener los no farmacológicos del request
            $nofarmacologicos = $request->input('nofarmacologicosSeg', []);
            
            if (isset($nofarmacologicos[$codCita]) && is_array($nofarmacologicos[$codCita])) {
                foreach ($nofarmacologicos[$codCita] as $index => $nofarmacologico) {
                    if (!empty(trim($nofarmacologico['laboratorio'] ?? ''))) {
                        NoFarmacologicos::create([
                            'codigo' => $paciente->codigo,
                            'cod_cita' => $codCita,
                            'laboratorio' => trim($nofarmacologico['laboratorio']),
                            'user_registro' => auth()->user()->name,
                            'fec_registro' => now(),
                            'user_modifica' => auth()->user()->name,
                            'fec_modifica' => now(),
                            'resultado' => '',
                            'user_registrolab' => auth()->user()->name,
                            'fec_registrolab' => now()
                        ]);
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'No farmacológicos guardados correctamente']);
            
        } catch (\Exception $e) {
            \Log::error('Error al guardar no farmacológicos:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Error al guardar no farmacológicos: ' . $e->getMessage()], 500);
        }

    }

    public function storePendientes(Request $request, $codigo) 
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
        $codCita = $request->input('cod_cita');
                    
        // Verificar que es la última cita
        $ultimaCita = DB::table('man_citas')
            ->where('cod_paciente', $paciente->codigo)
            ->orderByDesc('cod_secuencia')
            ->value('cod_secuencia');
        
        if ($codCita != $ultimaCita) {
            return response()->json(['error' => 'Solo se puede modificar la última cita'], 403);
        }

        try {
            // Eliminar pendientes existentes de esta cita
            Pendientes::where('cod_cita', $codCita)->delete();

            // Obtener los pendientes del request
            $pendientes = $request->input('pendientesSeg', []);
            
            if (isset($pendientes[$codCita]) && is_array($pendientes[$codCita])) {
                foreach ($pendientes[$codCita] as $index => $pendiente) {
                    if (!empty(trim(string: $pendiente['laboratorio'] ?? ''))) {
                        Pendientes::create([
                            'codigo' => $paciente->codigo,
                            'cod_cita' => $codCita,
                            'laboratorio' => trim($pendiente['laboratorio']),
                            'user_registro' => auth()->user()->name,
                            'fec_registro' => now(),
                            'user_modifica' => auth()->user()->name,
                            'fec_modifica' => now(),
                            'resultado' => '',
                            'user_registrolab' => auth()->user()->name,
                            'fec_registrolab' => now()
                        ]);
                    }
                }
            }

            return response()->json(['success' => true, 'message' => 'Pendientes guardados correctamente']);
            
        } catch (\Exception $e) {
            \Log::error('Error al guardar pendientes:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Error al guardar pendientes: ' . $e->getMessage()], 500);
        }
    }
    private function convertNullToEmptyString(array $data): array
    {
        // Estos campos NUNCA deben convertirse a string vacío
        $camposFechaHora = [
            'proximaCitaFecha',
            'proximaCitaHora',
            'fecha_firma'
        ];
        
        $result = [];
        foreach ($data as $key => $value) {
            // Si es un campo de fecha/hora y es null, mantenerlo como null
            if (in_array($key, $camposFechaHora) && $value === null) {
                $result[$key] = null;
            } 
            // Para otros campos, convertir null a string vacío
            else if ($value === null) {
                $result[$key] = '';
            } 
            // Mantener otros valores como están
            else {
                $result[$key] = $value;
            }
        }
        
        return $result;
    }

    public function storeProximaCita(Request $request, $codigo)
    {
        try {
            $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

            $codSecuencia = $request->input('cod_secuencia');
            
            // Buscar cod_secuencia más reciente
            $ultimaCita = DB::table('man_citas')
                ->where('cod_paciente', $paciente->codigo)
                ->orderByDesc('cod_secuencia')
                ->value('cod_secuencia');
                
            if ($codSecuencia != $ultimaCita) {
                return response()->json([
                    'success' => false,
                    'error' => 'Solo se puede modificar la última cita'
                ], 403);
            }

            // Preparar datos para actualizar la cita actual
            $citaData = [];
            
            // Determinar el valor de proximaCitaEst (1 = Sí, 0 = No)
            $tieneProximaCita = $request->has('tiene_proxima_cita') ? 1 : 0;
            $citaData['proximaCitaEst'] = $tieneProximaCita;
            
            // Si tiene próxima cita, guardar fecha y hora
            if ($tieneProximaCita) {
                $citaData['proximaCitaFecha'] = $request->input('proximaCitaFecha');
                $citaData['proximaCitaHora'] = $request->input('proximaCitaHora');
            } else {
                // Si no tiene próxima cita, limpiar los campos (usar NULL, no string vacío)
                $citaData['proximaCitaFecha'] = null;
                $citaData['proximaCitaHora'] = null;
                $citaData['cita_destino'] = null;
            }
            
            // Agregar datos de auditoría
            $citaData['fec_modifica'] = now();
            $citaData['user_modifica'] = auth()->user()->name;

            // Manejar firma digital
            $citaData['firma_digital'] = $request->has('firma_digital') ? 1 : 0;

            // Si hay datos de firma, guardar la imagen
            if ($request->has('firma_data') && !empty($request->firma_data)) {
                $firmaData = $request->firma_data;
                $firmaData = str_replace('data:image/png;base64,', '', $firmaData);
                $firmaData = str_replace(' ', '+', $firmaData);
                $firmaImage = base64_decode($firmaData);
                
                // Validar que la imagen sea válida
                if ($firmaImage === false) {
                    throw new \Exception('La imagen de la firma no es válida');
                }
                
                // Crear imagen con GD
                $imagen = imagecreatefromstring($firmaImage);
                
                // 1. MARCA DE AGUA VISIBLE pero tenue (más efectiva)
                $grisClaro = imagecolorallocatealpha($imagen, 100, 100, 100, 60); // Gris semi-transparente
                $textoVisible = 'FIRMADO DIGITALMENTE - ' . now()->format('d/m/Y H:i');
                imagestring($imagen, 2, 10, 10, $textoVisible, $grisClaro);
                
                // 2. MARCA DE AGUA INVISIBLE (forense)
                $blanco = imagecolorallocate($imagen, 255, 255, 255);
                $textoOculto = 'PACIENTE: ' . $paciente->codigo . ' | CITA: ' . $codSecuencia . ' | FECHA: ' . now()->format('YmdHis');
                imagestring($imagen, 1, 5, 30, $textoOculto, $blanco);
                
                // 3. Agregar un borde de seguridad
                $negro = imagecolorallocate($imagen, 0, 0, 0);
                imagerectangle($imagen, 0, 0, imagesx($imagen)-1, imagesy($imagen)-1, $negro);
                
                // Guardar imagen
                ob_start();
                imagepng($imagen);
                $imagenConMetadatos = ob_get_clean();
                imagedestroy($imagen);
                
                // Crear directorio si no existe
                if (!Storage::disk('public')->exists('uploads/firmas')) {
                    Storage::disk('public')->makeDirectory('uploads/firmas');
                }
                
                $nombreFirma = 'firma_' . $codSecuencia . '_' . time() . '.png';
                $rutaFirma = 'uploads/firmas/' . $nombreFirma;
                
                Storage::disk('public')->put($rutaFirma, $imagenConMetadatos);
                
                // Guardar todo en la base de datos
                $citaData['ruta_firma'] = $rutaFirma;
                $citaData['hash_firma'] = hash('sha256', $firmaImage);
                $citaData['fecha_firma'] = now();
                $citaData['user_firma'] = auth()->user()->name;
                
            } else {
                $citaData['ruta_firma'] = null;
                $citaData['hash_firma'] = null;
                $citaData['fecha_firma'] = null;
                $citaData['user_firma'] = null;
            }
            
            // ANTES de aplicar convertNullToEmptyString, guardar los campos que deben ser NULL
            $camposQueDebenSerNull = [
                'proximaCitaFecha',
                'proximaCitaHora',
                'cita_destino',
                'fecha_firma',
                'ruta_firma',
                'user_firma'
            ];
            
            $valoresOriginalesNull = [];
            foreach ($camposQueDebenSerNull as $campo) {
                if (array_key_exists($campo, $citaData)) {
                    $valoresOriginalesNull[$campo] = $citaData[$campo];
                }
            }
            
            // AHORA aplicar convertNullToEmptyString a TODO
            $citaData = $this->convertNullToEmptyString($citaData);
            
            // RESTAURAR los campos que deben ser NULL
            foreach ($valoresOriginalesNull as $campo => $valor) {
                if (is_null($valor)) {
                    $citaData[$campo] = null;  // Restaurar null
                }
            }

            // Actualizar los datos de la cita actual
            DB::table('man_citas')
                ->where('cod_secuencia', $codSecuencia)
                ->update($citaData);

            $response = [
                'success' => true,
                'message' => 'Cita guardada correctamente',
                'cita_creada' => false
            ];

            // Si tiene próxima cita, verificar si ya existe o crear una nueva
            if ($tieneProximaCita) {
                $fechaProxima = $request->input('proximaCitaFecha');
                $horaProxima = $request->input('proximaCitaHora');
                
                // Verificar si ya existe una cita para esa fecha/hora
                $citaExistente = DB::table('man_citas')
                    ->where('cod_paciente', $paciente->codigo)
                    ->where('fecha', $fechaProxima)
                    ->where('hora', $horaProxima)
                    ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB', 'TPSI'])
                    ->first();
                
                // Si no existe, crear una nueva cita de seguimiento
                if (!$citaExistente) {
                    // Preparar datos de la nueva cita
                    $nuevaCita = [
                        'cod_paciente' => $paciente->codigo,
                        'fecha' => $fechaProxima,
                        'hora' => $horaProxima,
                        'tipo_cita' => 'SEGU',
                        'estado' => 0, // Pendiente
                        'proximaCitaEst' => 0,
                        'cita_origen' => $codSecuencia,
                        'user_registro' => auth()->user()->name,
                        'fec_registro' => now(),
                        'user_modifica' => auth()->user()->name,
                        'fec_modifica' => now(),
                        'fec_cierre' => now(),
                        'user_cierre' => ''
                    ];
                    
                    // Insertar nueva cita
                    $nuevoId = DB::table('man_citas')->insertGetId($nuevaCita);
                    
                    // Obtener la cita recién creada
                    $nuevaCitaCreada = DB::table('man_citas')
                        ->where('cod_paciente', $paciente->codigo)
                        ->where('fecha', $fechaProxima)
                        ->where('hora', $horaProxima)
                        ->orderByDesc('cod_secuencia')
                        ->first();
                    
                    // ACTUALIZAR LA CITA ORIGEN con el destino
                    DB::table('man_citas')
                        ->where('cod_secuencia', $codSecuencia)
                        ->update([
                            'cita_destino' => $nuevaCitaCreada->cod_secuencia
                        ]);
                    
                    // Crear registros relacionados para la nueva cita
                    $this->createRecordsForOtherCitas($paciente->codigo, $nuevaCitaCreada->cod_secuencia);

                    $response['cita_creada'] = true;
                    $response['fecha_proxima'] = date('d/m/Y', strtotime($fechaProxima));
                    $response['nueva_cita_url'] = route('paciente.seguimiento.proximaCita', [
                        'codigo' => $paciente->codigo,
                        'cita' => $nuevaCitaCreada->cod_secuencia
                    ]);
                    $response['message'] = 'Cita actualizada y nueva cita creada para el ' . date('d/m/Y', strtotime($fechaProxima));
                    
                } else {
                    // Si ya existe una cita, verificamos si ya está vinculada
                    if (!$citaExistente->cita_origen) {
                        // Si la cita existente no tiene origen, la vinculamos
                        DB::table('man_citas')
                            ->where('cod_secuencia', $citaExistente->cod_secuencia)
                            ->update([
                                'cita_origen' => $codSecuencia
                            ]);
                        
                        DB::table('man_citas')
                            ->where('cod_secuencia', $codSecuencia)
                            ->update([
                                'cita_destino' => $citaExistente->cod_secuencia
                            ]);
                    }
                    
                    $response['message'] = 'Cita actualizada. Ya existe una cita programada para el ' . date('d/m/Y', strtotime($fechaProxima)) . ' a las ' . substr($horaProxima, 0, 5);
                }
            }

            return response()->json($response);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar: ' . $e->getMessage()
            ], 500);
        }
    }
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



}
