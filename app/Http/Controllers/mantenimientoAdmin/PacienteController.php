<?php

namespace App\Http\Controllers\mantenimientoAdmin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Citas;
use App\Models\Diagnostico;
use App\Models\Estudio;
use App\Models\ExamenFisico;
use App\Models\ExamenMental;
use App\Models\Laboratorio;
use App\Models\Paciente;
use App\Models\RecetaMedica;
use App\Models\Subjetivo;
use DB;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class PacienteController extends Controller
{
    /**
     * LISTADO DE PACIENTES
     */
    // En el controlador
    public function index(Request $request)
    {
        $search = $request->get('search', '');
        
        $pacientes = Paciente::when($search, function($query, $search) {
            return $query->where(function($q) use ($search) {
                $q->where('nro_documento', 'LIKE', "%{$search}%")
                ->orWhere('paterno', 'LIKE', "%{$search}%")
                ->orWhere('materno', 'LIKE', "%{$search}%")
                ->orWhere('nombres', 'LIKE', "%{$search}%")
                ->orWhere('codigo', 'LIKE', "%{$search}%");
            });
        })
        ->whereIn('codigo', function($query) {
            $query->select('cod_paciente')
                ->from('man_citas')
                ->groupBy('cod_paciente');
        })
        ->orderBy('paterno')
        ->paginate(15);
        
        return view('pacientes.index', compact('pacientes', 'search'));
    }
        
    /**
     * VISTA DETALLE DEL PACIENTE
     */
    public function show($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        return view('pacientes.show', compact('paciente'));
    }
    
    /**
     * HISTORIA CLÍNICA
     */
    public function showHistoria($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        return view('pacientes.historia', compact('paciente'));
    }
    
    /**
     * SEGUIMIENTO
     */
    public function showSeguimiento($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        return view('pacientes.seguimiento', compact('paciente'));
    }
    
    /**
     * RESULTADOS
     */
    public function showResultados($codigo)
    {
        $paciente = Paciente::findOrFail($codigo);
        return view('pacientes.resultados', compact('paciente'));
    }
    
    public function validarNroDoc(Request $request)
    {
        $nroDocumento = $request->input('nro_documento');
        $codigoPaciente = $request->input('codigo');
        
        // Si se envía un número de documento específico, validar solo ese
        if ($nroDocumento) {
            $query = Paciente::where('nro_documento', $nroDocumento)
                ->whereIn('codigo', function($query) {
                    $query->select('cod_paciente')
                        ->from('man_citas')
                        ->groupBy('cod_paciente');
                });
            
            // Excluir el paciente actual si estamos editando
            if ($codigoPaciente) {
                $query->where('codigo', '!=', $codigoPaciente);
            }
            
            $existe = $query->exists();

            return response()->json([
                'existe' => $existe,
                'nro_documento' => $nroDocumento
            ]);
        } else {
            // Si no se envía documento, devolver todos (para carga inicial si es necesario)
            $nroDocDisponible = Paciente::select('nro_documento')
                ->whereIn('codigo', function($query) {
                    $query->select('cod_paciente')
                        ->from('man_citas')
                        ->groupBy('cod_paciente');
                })
                ->distinct()
                ->pluck('nro_documento'); // Usar pluck para obtener solo los valores

            return response()->json([
                'nroDocDisponible' => $nroDocDisponible
            ]);
        }
    }

    /**
     * Actualizar información básica
        */
    public function update(Request $request, $codigo)
    {
        $paciente = Paciente::findOrFail($codigo);

        $data = $request->only([
            'tipo_documento', 'nro_documento','nombres', 'paterno', 
            'materno', 'lug_nacimiento', 'est_civil', 
            'grado_instruccion', 'sexo', 'ocupacion', 'centro_laboral', 
            'domicilio', 'distrito', 'raza', 'religion', 'telefono', 'celular',
            'correo', 'responsable', 'informante', 'fuente','terapeuta', 'fuente2'
        ]);

        // Manejar fec_nacimiento por separado
        $fecNacimiento = $request->input('fec_nacimiento');
        if ($fecNacimiento === '' || $fecNacimiento === null) {
            $data['fec_nacimiento'] = null; // Mantener como null para MySQL
        } else {
            $data['fec_nacimiento'] = $fecNacimiento;
        }

        $data['fec_modifica'] = now();

        // Convertir null a cadena vacía para otros campos, pero NO para fec_nacimiento
        $data = $this->convertNullToEmptyString($data);

        $paciente->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Datos actualizados correctamente'
        ]);
    }

    private function convertNullToEmptyString(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            // Excluir fec_nacimiento de la conversión a cadena vacía
            if ($key === 'fec_nacimiento') {
                $result[$key] = $value; // Mantener como null o el valor original
            } else {
                $result[$key] = $value === null ? '' : $value;
            }
        }
        return $result;
    }

   
    public function imprimirHistoria($id)
    {
        $paciente = Paciente::with([
            'anamnesis',
            'prenatal',
            'antecedentesInfancia',
            'antecedentesAdolescente',
            'antecedentesMedicos',
            'antecedentesFamiliares',
            'examenFisico' => function($query) {
                $query->orderBy('fec_registro', 'asc');
            },
            'examenMental' => function($query) {
                $query->orderBy('fec_registro', 'asc');
            },
            'diagnostico' => function($query) {
                $query->orderBy('fec_registro', 'asc');
            }
        ])->findOrFail($id);

        // Obtener datos específicos como en el método edit
        $primerExamenFisico = ExamenFisico::where('codigo', $id)
            ->orderBy('fec_registro', 'asc')
            ->first();
        
        $primerExamenMental = ExamenMental::where('codigo', $id)
            ->orderBy('fec_registro', 'asc')
            ->first();
                
        $primerDiagnostico = Diagnostico::where('codigo', $id)
            ->orderBy('fec_registro', 'asc')
            ->first();
        
        $pacienteMedicamentos = collect(DB::select("
            SELECT * 
            FROM man_recetamedica a 
            WHERE DATE(a.fec_registro) = (
                SELECT DATE(MIN(b.fec_registro)) 
                FROM man_recetamedica b
                WHERE b.codigo = ?
            )
            AND a.codigo = ?
        ", [$id, $id]));
        
        $pacienteLaboratorio = collect(DB::select("
            SELECT a.*, l.cat_cod , c.cat_descripcion
            FROM man_analisislaboratorio a
            LEFT JOIN man_laboratorio l ON a.lab_cod = l.lab_cod
            LEFT JOIN man_categoria_lab c ON c.cat_cod = l.cat_cod
            WHERE DATE(a.fec_registro) = (
                SELECT DATE(MIN(b.fec_registro)) 
                FROM man_analisislaboratorio b
                WHERE b.codigo = ?
            )
            AND a.codigo = ?
        ", [$id, $id]));
        
        $pacienteEstudios = collect(DB::select("
            SELECT * 
            FROM man_estudiosexternos a 
            WHERE DATE(a.fec_registro) = (
                SELECT DATE(MIN(b.fec_registro)) 
                FROM man_estudiosexternos b
                WHERE b.codigo = ?
            )
            AND a.codigo = ?
        ", [$id, $id]));

        $citasSeguimiento = Citas::where('cod_paciente', $id)
            ->whereNotIn('tipo_cita', ['NUEV'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->get();

        $primeraCita = Citas::where('cod_paciente', $id)
            ->whereIn('tipo_cita', ['NUEV'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'desc')
            ->first();
                
        $fecha_cita = $primeraCita ? $primeraCita->fecha : now();

        $data = [
            'paciente' => $paciente,
            'primerExamenFisico' => $primerExamenFisico,
            'primerExamenMental' => $primerExamenMental,
            'primerDiagnostico' => $primerDiagnostico,
            'pacienteMedicamentos' => $pacienteMedicamentos,
            'pacienteLaboratorio' => $pacienteLaboratorio,
            'pacienteEstudios' => $pacienteEstudios,
            'citasSeguimiento' => $citasSeguimiento,
            'fecha_actual' => now()->format('d/m/Y'),
            'fecha_cita' => $fecha_cita, // Agregar esto

        ];

        function limpiarTextoQuill($html) {
        if (empty($html)) {
            return '';
        }
        
        // Decodificar entidades HTML
        $texto = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // Reemplazar etiquetas de párrafo por saltos de línea dobles
        $texto = str_replace(['<p>', '</p>'], ['', "\n\n"], $texto);
        
        // Reemplazar etiquetas de salto de línea
        $texto = str_replace(['<br>', '<br/>', '<br />'], "\n", $texto);
        
        // Eliminar cualquier otra etiqueta HTML
        $texto = strip_tags($texto);
        
        // Limpiar espacios múltiples
        $texto = preg_replace('/\s+/', ' ', $texto);
        
        // Limpiar saltos de línea múltiples
        $texto = preg_replace('/\n\s*\n/', "\n\n", $texto);
        
        return trim($texto);
    }
    
    // Limpiar los textos específicos
    if ($paciente->anamnesis) {
        $paciente->anamnesis->sintomas_limpio = limpiarTextoQuill($paciente->anamnesis->sintomas);
        $paciente->anamnesis->motivo_limpio = limpiarTextoQuill($paciente->anamnesis->motivo);
    }
    
    // Limpiar otros campos que usen Quill
    if ($primerExamenFisico) {
        $primerExamenFisico->general_texto_limpio = limpiarTextoQuill($primerExamenFisico->general_texto);
        $primerExamenFisico->piel_texto_limpio = limpiarTextoQuill($primerExamenFisico->piel_texto);
        // Agrega otros campos si es necesario
    }
    
    if ($primerExamenMental) {
        $primerExamenMental->aspecto_texto_limpio = limpiarTextoQuill($primerExamenMental->aspecto_texto);
        $primerExamenMental->lenguaje_texto_limpio = limpiarTextoQuill($primerExamenMental->lenguaje_texto);
        $primerExamenMental->animo_texto_limpio = limpiarTextoQuill($primerExamenMental->animo_texto);
        // Agrega otros campos si es necesario
    }
    
        // Opción 1: Vista HTML normal
        return view('pacientes.imprimir.imprimir-historia', $data);
    
    }

    public function imprimirSeguimiento($id, Request $request)
    {
        // Obtener el paciente
        $paciente = Paciente::where('codigo', $id)->firstOrFail();
        
        // Obtener la cita seleccionada para imprimir (si viene en el request)
        $codCita = $request->input('cita');
        
        // Si no viene cita específica, obtener la última
        if (!$codCita) {
            $codCita = Citas::where('cod_paciente', $id)
                ->whereIn('tipo_cita', ['SEGU', 'GRUP', 'TLAB', 'TPSI'])
                ->max('cod_secuencia');
        }
        
        // Obtener información de la cita
        $cita = Citas::where('cod_secuencia', $codCita)->first();
        
        // Obtener todos los datos para esta cita específica
        $subjetivo = Subjetivo::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->first();
        
        $examenFisico = ExamenFisico::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->first();
        
        $examenMental = ExamenMental::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->first();
        
        $diagnostico = Diagnostico::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->first();
        
        $medicamentos = RecetaMedica::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->get();
        
        $laboratorios = Laboratorio::select(
                'man_analisislaboratorio.*',
                'man_laboratorio.lab_descripcion',
                'man_categoria_lab.cat_cod',
                'man_categoria_lab.cat_descripcion'
            )
            ->leftJoin('man_laboratorio', 'man_analisislaboratorio.lab_cod', '=', 'man_laboratorio.lab_cod')
            ->leftJoin('man_categoria_lab', 'man_laboratorio.cat_cod', '=', 'man_categoria_lab.cat_cod')
            ->where('man_analisislaboratorio.codigo', $paciente->codigo)
            ->where('man_analisislaboratorio.cod_cita', $codCita)
            ->get();

        $estudios = Estudio::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->get();
        
        // También necesitamos todas las citas para el selector
        $citasSeguimiento = Citas::where('cod_paciente', $id)
            ->whereNotIn('tipo_cita', ['NUEV'])
            ->orderBy('fecha', 'desc')
            ->get();
        
        // Obtener datos adicionales necesarios
        $categoria = DB::table('man_categoria_lab')->get();
        
        // Preparar datos para la vista
        $data = [
            'paciente' => $paciente,
            'cita' => $cita,
            'subjetivo' => $subjetivo,
            'examenFisico' => $examenFisico,
            'examenMental' => $examenMental,
            'diagnostico' => $diagnostico,
            'medicamentos' => $medicamentos,
            'laboratorios' => $laboratorios,
            'estudios' => $estudios,
            'citasSeguimiento' => $citasSeguimiento,
            'categoria' => $categoria,
            'codCitaSeleccionada' => $codCita,
        ];
        
        return view('pacientes.imprimir.imprimir-seguimiento', $data);
    }
    
    public function imprimirLaboratorio($id, Request $request)
    {
        // Obtener el paciente
        $paciente = Paciente::where('codigo', $id)->firstOrFail();
        
        // Obtener la cita seleccionada
        $codCita = $request->input('cita');
        
        // Si no viene cita específica, obtener la última de SEGUIMIENTO
        if (!$codCita) {
            $codCita = Citas::where('cod_paciente', $id)
                //->where('tipo_cita', 'SEGU')
                ->orderBy('fecha', 'asc')
                ->value('cod_secuencia');
        }
        
        // Validar que exista la cita
        if (!$codCita) {
            abort(404, 'No se encontraron citas de seguimiento para este paciente');
        }
        
        // Obtener información de la cita
        $cita = Citas::where('cod_secuencia', $codCita)->first();
        
        // Obtener laboratorios de esa cita específica CON SUS RELACIONES
        $laboratorios = Laboratorio::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->with(['mantLaboratorio.categoria']) // Cargar mantLaboratorio y su categoría
            ->get();
        
        // Agrupar por categoría (accediendo a través de mantLaboratorio->categoria)
        $laboratoriosAgrupados = $laboratorios->groupBy(function($item) {
            if ($item->mantLaboratorio && $item->mantLaboratorio->categoria) {
                return $item->mantLaboratorio->categoria->cat_cod;
            }
            return 0; // Sin categoría
        });
        
        // Obtener todas las categorías
        $categorias = Categoria::orderBy('cat_descripcion')->get();
        
        // También necesitamos todas las citas para el selector
        $citasSeguimiento = Citas::where('cod_paciente', $id)
            ->where('tipo_cita', 'SEGU')
            ->orderBy('fecha', 'desc')
            ->get();
        
        return view('pacientes.imprimir.imprimir-laboratorio', [
            'paciente' => $paciente,
            'cita' => $cita,
            'laboratorios' => $laboratoriosAgrupados,
            'categorias' => $categorias,
            'citasSeguimiento' => $citasSeguimiento,
            'codCitaSeleccionada' => $codCita,
        ]);
    }
    public function imprimirMedicamentos($id, Request $request)
    {
        // Obtener el paciente
        $paciente = Paciente::where('codigo', $id)->firstOrFail();
        
        // Obtener la cita seleccionada
        $codCita = $request->input('cita');
        
        // Si no viene cita específica, obtener la última de SEGUIMIENTO
        if (!$codCita) {
            $codCita = Citas::where('cod_paciente', $id)
                //->where('tipo_cita', 'SEGU')
                ->orderBy('fecha', 'asc')
                ->value('cod_secuencia');
        }
        
        // Validar que exista la cita
        if (!$codCita) {
            abort(404, 'No se encontraron citas de seguimiento para este paciente');
        }
        
        // Obtener información de la cita
        $cita = Citas::where('cod_secuencia', $codCita)->first();
        
        $medicamentos = RecetaMedica::where('codigo', $paciente->codigo)
        ->where('cod_cita', $codCita)
        ->get();
        
        // También necesitamos todas las citas para el selector
        $citasSeguimiento = Citas::where('cod_paciente', $id)
            ->where('tipo_cita', 'SEGU')
            ->orderBy('fecha', 'desc')
            ->get();
        
        return view('pacientes.imprimir.imprimir-medicamentos', [
            'paciente' => $paciente,
            'cita' => $cita,
            'medicamentos' => $medicamentos,
            'citasSeguimiento' => $citasSeguimiento,
            'codCitaSeleccionada' => $codCita,
        ]);
    }
    
    public function imprimirEstudios($id, Request $request)
    {
        // Obtener el paciente
        $paciente = Paciente::where('codigo', $id)->firstOrFail();
        
        // Obtener la cita seleccionada
        $codCita = $request->input('cita');
        
        // Si no viene cita específica, obtener la última de SEGUIMIENTO
        if (!$codCita) {
            $codCita = Citas::where('cod_paciente', $id)
                //->where('tipo_cita', 'SEGU')
                ->orderBy('fecha', 'asc')
                ->value('cod_secuencia');
        }
        
        // Validar que exista la cita
        if (!$codCita) {
            abort(404, 'No se encontraron citas de seguimiento para este paciente');
        }
        
        // Obtener información de la cita
        $cita = Citas::where('cod_secuencia', $codCita)->first();
        
        // Obtener estudios de esa cita específica
        $estudios = Estudio::where('codigo', $paciente->codigo)
            ->where('cod_cita', $codCita)
            ->get();
        
        // También necesitamos todas las citas para el selector
        $citasSeguimiento = Citas::where('cod_paciente', $id)
            ->where('tipo_cita', 'SEGU')
            ->orderBy('fecha', 'desc')
            ->get();
        
        return view('pacientes.imprimir.imprimir-estudios', [
            'paciente' => $paciente,
            'cita' => $cita,
            'estudios' => $estudios,
            'citasSeguimiento' => $citasSeguimiento,
            'codCitaSeleccionada' => $codCita,
        ]);
    }

}