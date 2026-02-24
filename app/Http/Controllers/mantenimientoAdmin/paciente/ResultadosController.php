<?php

namespace App\Http\Controllers\mantenimientoAdmin\paciente;

use App\Http\Controllers\Controller;
use App\Models\Citas;
use App\Models\Estudio;
use App\Models\Interconsultas;
use App\Models\Laboratorio;
use App\Models\NoFarmacologicos;
use App\Models\Paciente;
use App\Models\Pendientes;
use App\Models\RecetaMedica;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResultadosController extends Controller
{
    public function index($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        $medicamentos = RecetaMedica::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();
        
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        $medicamentosUnicos = $medicamentos->pluck('medicamento')->unique()->values();
        $resultadosMedicamentos = $medicamentos->map(function($item) {
            return [
                'medicamento' => $item->medicamento,
                'fecha_cita' => $item->cita->fecha ?? null,
                'observaciones' => $item->observaciones,
                'resultado' => $item->resultado,
                'fec_registro' => $item->fec_registro,
                'cod_cita' => $item->cod_cita,
                'cod_secuencia' => $item->cod_secuencia
            ];
        })->filter(function($item) {
            return !is_null($item['fecha_cita']);
        });

        return view('pacientes.resultados.tratamiento.medicamentos', compact('paciente', 'citasResultado', 'fechasCitas', 'medicamentosUnicos', 'resultadosMedicamentos'));
    }
    public function planMedicamentos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        $medicamentos = RecetaMedica::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();
        
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        $medicamentosUnicos = $medicamentos->pluck('medicamento')->unique()->values();
        $resultadosMedicamentos = $medicamentos->map(function($item) {
            return [
                'medicamento' => $item->medicamento,
                'fecha_cita' => $item->cita->fecha ?? null,
                'observaciones' => $item->observaciones,
                'resultado' => $item->resultado,
                'fec_registro' => $item->fec_registro,
                'cod_cita' => $item->cod_cita,
                'cod_secuencia' => $item->cod_secuencia
            ];
        })->filter(function($item) {
            return !is_null($item['fecha_cita']);
        });
        return view('pacientes.resultados.tratamiento.medicamentos', compact('paciente', 'fechasCitas', 'medicamentosUnicos', 'resultadosMedicamentos'));
    }
    public function planLaboratorio($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        
        // Obtener datos actualizados
        $laboratorios = Laboratorio::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();

        $laboratoriosUnicos = $laboratorios->pluck('laboratorio')->unique()->values();
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        
        // Fechas que tienen laboratorios (con o sin resultados)
        $fechasLaboratorios = $laboratorios
            ->pluck('fec_laboratorio')
            ->filter()
            ->unique()
            ->sort()
            ->values();
        
        // Agrupar resultados por fecha para facilitar la edición
        $resultadosPorFecha = $laboratorios
            ->filter(function($item) {
                return !is_null($item->fec_laboratorio);
            })
            ->groupBy('fec_laboratorio')
            ->map(function($grupo) {
                return $grupo->map(function($item) {
                    return [
                        'laboratorio' => $item->laboratorio,
                        'fecha_cita' => $item->cita->fecha ?? null,
                        'fec_laboratorio' => $item->fec_laboratorio,
                        'observaciones' => $item->observaciones,
                        'resultado' => $item->resultado,
                        'fec_registro' => $item->fec_registro,
                        'cod_cita' => $item->cod_cita,
                        'cod_secuencia' => $item->cod_secuencia,
                        'documento' => $item->documento // Asumiendo que existe este campo
                    ];
                });
            });
        
        $resultadosLaboratorios = $laboratorios->map(function($item) {
            return [
                'laboratorio' => $item->laboratorio,
                'fecha_cita' => $item->cita->fecha ?? null,
                'fec_laboratorio' => $item->fec_laboratorio,
                'observaciones' => $item->observaciones,
                'resultado' => $item->resultado,
                'fec_registro' => $item->fec_registro,
                'cod_cita' => $item->cod_cita,
                'cod_secuencia' => $item->cod_secuencia,
                'documento' => $item->documento
            ];
        })->filter(function($item) {
            return !is_null($item['fec_laboratorio']);
        });

        // Fechas que TIENEN laboratorios pendientes (sin resultados)
        $fechasConLaboratoriosPendientes = $laboratorios
            ->filter(function($item) {
                return !is_null($item->fec_laboratorio) && empty($item->resultado);
            })
            ->pluck('fec_laboratorio')
            ->unique()
            ->sort()
            ->values();

        return view('pacientes.resultados.tratamiento.laboratorio', compact(
            'paciente', 
            'fechasCitas', 
            'laboratoriosUnicos', 
            'fechasLaboratorios', 
            'resultadosLaboratorios',
            'resultadosPorFecha',
            'laboratorios',
            'citasResultado',
            'fechasConLaboratoriosPendientes'
        ));
    }

    public function getLaboratoriosPorFecha($codigo, $fecha)
    {
        try {
            $laboratorios = Laboratorio::where('codigo', $codigo)
                ->where('fec_laboratorio', $fecha)
                ->with('cita')
                ->get();
            
            if ($laboratorios->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron laboratorios para esta fecha'
                ], 404);
            }
            
            $baseUrl = config('app.url');
            // Agrupar laboratorios por cita para mostrarlos separados
            $laboratoriosPorCita = $laboratorios->groupBy('cod_cita');
            
            $resultado = [];
            foreach ($laboratoriosPorCita as $codCita => $laboratoriosCita) {
                $primerLaboratorio = $laboratoriosCita->first();
                $documentoGeneral = $primerLaboratorio->documento_general ?? null;
                
                // Construir URL manualmente para evitar localhost
                $documentoUrl = null;
                if ($documentoGeneral) {
                    // Método 1: Usando asset() de Laravel (recomendado)
                    $documentoUrl = asset('storage/' . $documentoGeneral);
                    
                    // O método 2: Construir manualmente
                    // $documentoUrl = $baseUrl . '/storage/' . $documentoGeneral;
                }
                $resultado[] = [
                    'cod_cita' => $codCita,
                    'fecha_cita' => $laboratoriosCita->first()->cita->fecha ?? null,
                    'documento_general' => $documentoGeneral,
                    'documento_url' => $documentoUrl,
                    'laboratorios' => $laboratoriosCita->map(function($item) {
                        return [
                            'cod_secuencia' => $item->cod_secuencia,
                            'laboratorio' => $item->laboratorio,
                            'resultado' => $item->resultado,
                            'cod_cita' => $item->cod_cita
                        ];
                    })->values()
                ];
            }
            
            return response()->json([
                'success' => true,
                'fecha' => $fecha,
                'citas' => $resultado
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error en getLaboratoriosPorFecha: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar laboratorios: ' . $e->getMessage()
            ], 500);
        }
    }
    public function updateLaboratoriosPorFecha(Request $request, $codigo, $fecha)
    {
        try {
            $laboratoriosData = $request->input('laboratorios');
            $documentoGeneral = $request->file('documento_general');
            $usuario = auth()->user()->name;

            if (empty($laboratoriosData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay laboratorios para actualizar'
                ], 400);
            }

            // Procesar documento general si se subió uno
            $documentosPorCita = [];

            if ($documentoGeneral && $documentoGeneral->isValid()) {
                $citasUnicas = collect($laboratoriosData)->pluck('cod_cita')->unique()->filter();

                foreach ($citasUnicas as $codCita) {
                    $dirBase    = 'laboratorios/documentos';
                    $dirPaciente = $dirBase . '/' . $codigo;
                    $dirCita    = $dirPaciente . '/cita_' . $codCita;

                    foreach ([$dirBase, $dirPaciente, $dirCita] as $dir) {
                        if (!Storage::disk('public')->exists($dir)) {
                            Storage::disk('public')->makeDirectory($dir);
                        }
                    }

                    $fechaLimpia = preg_replace('/[^0-9]/', '', $fecha);
                    $extension   = $documentoGeneral->getClientOriginalExtension();
                    $nombreDoc   = 'doc' . $codigo . '_cita' . $codCita . '_' . $fechaLimpia . '.' . $extension;

                    $documentoPath = $documentoGeneral->storeAs($dirCita, $nombreDoc, 'public');

                    if ($documentoPath) {
                        $documentosPorCita[$codCita] = $documentoPath;
                    }
                }
            }

            $actualizados = 0;

            foreach ($laboratoriosData as $codSecuencia => $data) {
                // Verificar que el laboratorio pertenece al paciente y fecha correctos
                $laboratorioExiste = DB::table('man_analisislaboratorio')
                    ->where('cod_secuencia', $codSecuencia)
                    ->where('codigo', $codigo)
                    ->where('fec_laboratorio', $fecha)
                    ->first();

                if (!$laboratorioExiste) {
                    \Log::warning('Laboratorio no encontrado:', [
                        'cod_secuencia' => $codSecuencia,
                        'codigo_paciente' => $codigo,
                        'fecha' => $fecha
                    ]);
                    continue;
                }

                // Armar los campos a actualizar
                $camposActualizar = [
                    'resultado'     => $data['resultado'] ?? null,
                    'fec_modifica'  => now(),
                    'user_modifica' => $usuario,
                ];

                // Asignar documento solo si la cita coincide
                $codCitaLab = $laboratorioExiste->cod_cita;
                if (isset($documentosPorCita[$codCitaLab])) {
                    $camposActualizar['documento_general'] = $documentosPorCita[$codCitaLab];
                }

                // UPDATE usando WHERE cod_secuencia = X directamente
                // No depende del primaryKey del modelo Eloquent
                $filas = DB::table('man_analisislaboratorio')
                    ->where('cod_secuencia', $codSecuencia)
                    ->where('codigo', $codigo) // doble seguridad
                    ->update($camposActualizar);

                if ($filas > 0) {
                    $actualizados++;
                    \Log::info('Laboratorio actualizado:', [
                        'cod_secuencia' => $codSecuencia,
                        'resultado'     => $data['resultado'] ?? 'vacío'
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => $actualizados . ' resultados actualizados correctamente'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en updateLaboratoriosPorFecha: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }
    public function planEstudios($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        $estudios = Estudio::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();

        $estudiosUnicos = $estudios->pluck('estudio')->unique()->values();

        $fechasEstudios = $estudios
            ->pluck('fec_estudio')
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $resultadosEstudios = $estudios->map(function($item) {
            return [
                'estudio' => $item->estudio,
                'fecha_cita' => $item->cita->fecha ?? null,
                'fec_estudio' => $item->fec_estudio,
                'observaciones' => $item->observaciones,
                'resultado' => $item->resultado,
                'fec_registro' => $item->fec_registro,
                'cod_cita' => $item->cod_cita,
                'cod_secuencia' => $item->cod_secuencia
            ];
        })->filter(function($item) {
            return !is_null($item['fec_estudio']);
        });
        return view('pacientes.resultados.tratamiento.estudios', compact('paciente', 'fechasCitas','citasResultado'
        ,'estudios', 'estudiosUnicos', 'fechasEstudios', 'resultadosEstudios'));
    }

    public function planInterconsultas($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        $interconsultas = Interconsultas::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();

        $interconsultasUnicos = $interconsultas->pluck('terapeuta')->unique()->filter()->values();

        $fechasInterconsultas = $interconsultas
            ->pluck('fec_resultado')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('pacientes.resultados.tratamiento.interconsultas', compact('paciente', 'fechasCitas', 
        'interconsultasUnicos', 'fechasInterconsultas','interconsultas','citasResultado'));
    }
    public function planNoFarmacologicos($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        $nofarmacologicos = NoFarmacologicos::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();

        $nofarmacologicosUnicos = $nofarmacologicos->pluck('laboratorio')->unique()->filter()->values();

        $fechasNoFarmacologicos = $nofarmacologicos
            ->pluck('fec_laboratorio')
            ->filter()
            ->unique()
            ->sort()
            ->values();
        return view('pacientes.resultados.tratamiento.nofarmacologicas', compact('paciente', 'fechasCitas', 'nofarmacologicos', 
        'nofarmacologicosUnicos', 'fechasNoFarmacologicos','citasResultado'));
    }
    
    public function planPendientes($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        $citasResultado = Citas::where('cod_paciente', $codigo)
            ->orderBy('fecha', 'asc')
            ->get();
        $fechasCitas = $citasResultado->pluck('fecha')->unique()->sort()->values();
        $pendientes = Pendientes::where('codigo', $codigo)
            ->with(['cita' => function($query) {
                $query->select('cod_secuencia', 'fecha');
            }])
            ->orderBy('fec_registro', 'desc')
            ->get();

        $pendientesUnicos = $pendientes->pluck('laboratorio')->unique()->filter()->values();

        // Para pendientes, también vamos a usar fec_laboratorio
        $fechasPendientes = $pendientes
            ->pluck('fec_laboratorio')
            ->filter()
            ->unique()
            ->sort()
            ->values();
            
        $resultadosPendientes = $pendientes->map(function($item) {
            return [
                'laboratorio' => $item->laboratorio,
                'fecha_cita' => $item->cita->fecha ?? null,
                'fec_laboratorio' => $item->fec_laboratorio,
                'resultado' => $item->resultado,
                'fec_registro' => $item->fec_registro,
                'cod_cita' => $item->cod_cita,
                'cod_secuencia' => $item->cod_secuencia,
                'completado' => ($item->resultado === 'Completado') // Solo si es exactamente "Completado"
            ];
        })->filter(function($item) {
            return !is_null($item['fecha_cita']);
        });
        
        return view('pacientes.resultados.tratamiento.pendientes', compact('paciente', 'fechasCitas','citasResultado', 'resultadosPendientes', 'pendientesUnicos', 'fechasPendientes'));
    }

    public function laboratoriosPorFecha($id, Request $request)
    {
        $fecha = $request->query('fecha');
        
        $laboratorios = Laboratorio::where('codigo', $id)
            ->whereHas('cita', function($query) use ($fecha) {
                $query->where('fecha', $fecha);
            })
            ->get();
        
        return response()->json([
            'success' => true,
            'laboratorios' => $laboratorios
        ]);
    }
    public function estudiosPorFecha($id, Request $request)
        {
            $fecha = $request->query('fecha');
            
            $estudios = Estudio::where('codigo', $id)
                ->whereHas('cita', function($query) use ($fecha) {
                    $query->where('fecha', $fecha);
                })
                ->get();
            
            return response()->json([
                'success' => true,
                'estudios' => $estudios
            ]);
    }
    public function getEstudiosPorFecha($codigo, $fecha)
    {
        try {
            $estudios = Estudio::where('codigo', $codigo)
                ->where('fec_estudio', $fecha)
                ->with('cita')
                ->get();
            
            if ($estudios->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se encontraron estudios para esta fecha'
                ], 404);
            }
            
            $baseUrl = config('app.url');
            $estudiosPorCita = $estudios->groupBy('cod_cita');
            
            $resultado = [];
            foreach ($estudiosPorCita as $codCita => $estudiosCita) {
                $primerEstudio = $estudiosCita->first();
                $documentoGeneral = $primerEstudio->documento_general ?? null;
                
                $documentoUrl = null;
                if ($documentoGeneral) {
                    $documentoUrl = asset('storage/' . $documentoGeneral);
                }
                
                $resultado[] = [
                    'cod_cita' => $codCita,
                    'fecha_cita' => $estudiosCita->first()->cita->fecha ?? null,
                    'documento_general' => $documentoGeneral,
                    'documento_url' => $documentoUrl,
                    'estudios' => $estudiosCita->map(function($item) {
                        return [
                            'cod_secuencia' => $item->cod_secuencia,
                            'estudio' => $item->estudio,
                            'resultado' => $item->resultado,
                            'observaciones' => $item->observaciones,
                            'cod_cita' => $item->cod_cita
                        ];
                    })->values()
                ];
            }
            
            return response()->json([
                'success' => true,
                'fecha' => $fecha,
                'citas' => $resultado
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error en getEstudiosPorFecha: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar estudios: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateEstudiosPorFecha(Request $request, $codigo, $fecha)
    {
        try {
            $estudiosData = $request->input('estudios');
            $documentoGeneral = $request->file('documento_general');
            $usuario = auth()->user()->name;

            if (empty($estudiosData)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay estudios para actualizar'
                ], 400);
            }

            // Procesar documento general si se subió uno
            $documentosPorCita = [];

            if ($documentoGeneral && $documentoGeneral->isValid()) {
                $citasUnicas = collect($estudiosData)->pluck('cod_cita')->unique()->filter();

                foreach ($citasUnicas as $codCita) {
                    $dirBase    = 'estudios/documentos';
                    $dirPaciente = $dirBase . '/' . $codigo;
                    $dirCita    = $dirPaciente . '/cita_' . $codCita;

                    foreach ([$dirBase, $dirPaciente, $dirCita] as $dir) {
                        if (!Storage::disk('public')->exists($dir)) {
                            Storage::disk('public')->makeDirectory($dir);
                        }
                    }

                    $fechaLimpia = preg_replace('/[^0-9]/', '', $fecha);
                    $extension   = $documentoGeneral->getClientOriginalExtension();
                    $nombreDoc   = 'doc_estudio_' . $codigo . '_cita' . $codCita . '_' . $fechaLimpia . '.' . $extension;

                    $documentoPath = $documentoGeneral->storeAs($dirCita, $nombreDoc, 'public');

                    if ($documentoPath) {
                        $documentosPorCita[$codCita] = $documentoPath;
                    }
                }
            }

            $actualizados = 0;

            foreach ($estudiosData as $codSecuencia => $data) {
                // Verificar que el estudio pertenece al paciente y fecha correctos
                $estudioExiste = DB::table('man_estudiosexternos')
                    ->where('cod_secuencia', $codSecuencia)
                    ->where('codigo', $codigo)
                    ->where('fec_estudio', $fecha)
                    ->first();

                if (!$estudioExiste) {
                    \Log::warning('Estudio no encontrado:', [
                        'cod_secuencia' => $codSecuencia,
                        'codigo_paciente' => $codigo,
                        'fecha' => $fecha
                    ]);
                    continue;
                }

                // Armar los campos a actualizar
                $camposActualizar = [
                    'resultado'     => $data['resultado'] ?? null,
                    'observaciones' => $data['observaciones'] ?? null,
                    'fec_modifica'  => now(),
                    'user_modifica' => $usuario,
                ];

                // Asignar documento solo si la cita coincide
                $codCitaEst = $estudioExiste->cod_cita;
                if (isset($documentosPorCita[$codCitaEst])) {
                    $camposActualizar['documento_general'] = $documentosPorCita[$codCitaEst];
                }

                // UPDATE usando WHERE cod_secuencia = X directamente
                $filas = DB::table('man_estudiosexternos')
                    ->where('cod_secuencia', $codSecuencia)
                    ->where('codigo', $codigo)
                    ->update($camposActualizar);

                if ($filas > 0) {
                    $actualizados++;
                    \Log::info('Estudio actualizado:', [
                        'cod_secuencia' => $codSecuencia,
                        'resultado'     => $data['resultado'] ?? 'vacío'
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => $actualizados . ' resultados actualizados correctamente'
            ]);

        } catch (\Exception $e) {
            \Log::error('Error en updateEstudiosPorFecha: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getInterconsultasByFecha($id, Request $request)
    {
        $fecha = $request->query('fecha');
        
        $interconsultas = Interconsultas::where('codigo', $id)
            ->whereHas('cita', function($query) use ($fecha) {
                $query->where('fecha', $fecha);
            })
            ->get()
            ->map(function($item) {
                return [
                    'cod_secuencia' => $item->cod_secuencia,
                    'cod_cita' => $item->cod_cita,
                    'terapeuta' => $item->terapeuta,
                    'terapeuta_externo' => $item->terapeuta_externo,
                    'pregunta' => $item->pregunta,
                    'respuesta' => $item->respuesta
                ];
            });
        
        return response()->json([
            'success' => true,
            'interconsultas' => $interconsultas
        ]);
    }

    public function getNoFarmacologicosByFecha($id, Request $request)
    {
        $fecha = $request->query('fecha');
        
        $nofarmacologicos = NoFarmacologicos::where('codigo', $id)
            ->whereHas('cita', function($query) use ($fecha) {
                $query->where('fecha', $fecha);
            })
            ->get()
            ->map(function($item) {
                return [
                    'cod_secuencia' => $item->cod_secuencia,
                    'cod_cita' => $item->cod_cita,
                    'laboratorio' => $item->laboratorio,
                    'resultado' => $item->resultado
                ];
            });
        
        return response()->json([
            'success' => true,
            'nofarmacologicos' => $nofarmacologicos
        ]);
    }
    // Fu
    public function storeLaboratorio(Request $request, $codigo)
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
        try {
            $codPaciente = $paciente->codigo;
            $fechaCita = $request->input('fecha_cita');
            $fechaLaboratorio = $request->input('fec_laboratorio'); // Nueva variable
            $laboratorios = $request->input('laboratorios', []);
            $usuario = auth()->user()->name;

            foreach ($laboratorios as $codSecuencia => $data) {
                // Solo actualizar si hay un resultado
                if (!empty($data['resultado_lab'])) {
                    DB::table('man_analisislaboratorio')
                        ->where('codigo', $codPaciente)
                        ->where('cod_cita', $data['cod_cita'])
                        ->where('cod_secuencia', $codSecuencia)
                        ->update([
                            'resultado' => $data['resultado_lab'] ?? '',
                            'fec_laboratorio' => $fechaLaboratorio, // Guardar la fecha del laboratorio
                            'fec_modifica' => now(),
                            'user_modifica' => $usuario,
                            'fec_registrolab' => now(), // Si tienes este campo
                            'user_registrolab' => $usuario // Si tienes este campo
                        ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Resultados de laboratorios guardados correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar resultados de laboratorios: ' . $e->getMessage()
            ], 500);
        }
    }
    public function storeEstudios(Request $request, $codigo)
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();

        try {
            $codPaciente = $paciente->codigo;
            $fechaCita = $request->input('fecha_cita');
            $fechaEstudio = $request->input('fecha_estudio'); // Nueva variable
            $estudios = $request->input('estudios', []);
            $usuario = auth()->user()->name;

            foreach ($estudios as $codSecuencia => $data) {
                // Solo actualizar si hay un resultado
                if (!empty($data['resultado'])) {
                    DB::table('man_estudiosexternos')
                        ->where('codigo', $codPaciente)
                        ->where('cod_cita', $data['cod_cita'])
                        ->where('cod_secuencia', $codSecuencia)
                        ->update([
                            'resultado' => $data['resultado'] ?? '',
                            'observaciones' => $data['observaciones_resultado'] ?? '',
                            'fec_estudio' => $fechaEstudio, // Guardar la fecha del estudio
                            'fec_modifica' => now(),
                            'user_modifica' => $usuario,
                            'fec_registroest' => now(),
                            'user_registroest' => $usuario
                        ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Resultados de estudios guardados correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar resultados de estudios: ' . $e->getMessage()
            ], 500);
        }
    }
    public function storeInterconsultas(Request $request, $codigo)
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
        try {
            $codPaciente = $paciente->codigo;
            $fechaCita = $request->input('fecha_cita');
            $fechaResultado = $request->input('fecha_resultado');
            $interconsultas = $request->input('interconsultas', []);
            $usuario = auth()->user()->name;

            foreach ($interconsultas as $codSecuencia => $data) {
                if (!empty($data['respuesta'])) {
                    DB::table('man_interconsultas')
                        ->where('codigo', $codPaciente)
                        ->where('cod_cita', $data['cod_cita'])
                        ->where('cod_secuencia', $codSecuencia)
                        ->update([
                            'respuesta' => $data['respuesta'] ?? '',
                            'fec_resultado' => $fechaResultado,
                            'fec_modifica' => now(),
                            'user_modifica' => $usuario,
                            'fec_registrointer' => now(),
                            'user_registrointer' => $usuario
                        ]);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Resultados de interconsultas guardados correctamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar resultados de interconsultas: ' . $e->getMessage()
            ], 500);
        }
    }
    public function storeNoFarmacologicos(Request $request, $codigo)
    {
        $paciente = Paciente::where('codigo', $codigo)->firstOrFail();
            try {
                $codPaciente = $paciente->codigo;
                $fechaCita = $request->input('fecha_cita');
                $fechaLaboratorio = $request->input('fecha_laboratorio');
                $nofarmacologicos = $request->input('nofarmacologicos', []);
                $usuario = auth()->user()->name;

                foreach ($nofarmacologicos as $codSecuencia => $data) {
                    if (!empty($data['resultado'])) {
                        DB::table('man_nofarmacologicas')
                            ->where('codigo', $codPaciente)
                            ->where('cod_cita', $data['cod_cita'])
                            ->where('cod_secuencia', $codSecuencia)
                            ->update([
                                'resultado' => $data['resultado'] ?? '',
                                'fec_laboratorio' => $fechaLaboratorio,
                                'fec_modifica' => now(),
                                'user_modifica' => $usuario,
                                'fec_registrolab' => now(),
                                'user_registrolab' => $usuario
                            ]);
                    }
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Resultados de no farmacológicos guardados correctamente'
                ]);

            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error al guardar resultados de no farmacológicos: ' . $e->getMessage()
                ], 500);
            }

    }
    public function togglePendiente(Request $request, $codigo)
    {
        try {
            $completado = filter_var($request->input('completado'), FILTER_VALIDATE_BOOLEAN);
            
            // Si está completado, asignamos "Completado" como resultado
            // Si NO está completado, asignamos STRING VACÍO '' para eliminar la palabra "Completado"
            $resultado = $completado ? 'Completado' : '';
            
            $affected = DB::table('man_pendientes')
                ->where('codigo', $codigo)
                ->where('cod_cita', $request->input('cod_cita'))
                ->where('cod_secuencia', $request->input('cod_secuencia'))
                ->update([
                    'resultado' => $resultado, // '' (string vacío) cuando se desmarca
                    'user_modifica' => auth()->user()->name,
                    'fec_modifica' => now(),
                    'fec_registrolab' => $completado ? now() : null
                ]);
            
            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'affected' => $affected
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error en togglePendiente: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar estado: ' . $e->getMessage()
            ], 500);
        }
    }

}
