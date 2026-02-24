<?php
// Controlador actualizado
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Citas;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $añoActual = now()->year;
        $mesActual = now()->month;
        
        // Estadísticas principales
        $totalPacientes = Paciente::count();
        $citasHoy = Citas::whereDate('fecha', today())->count();
        $citasMes = Citas::whereYear('fecha', $añoActual)
                        ->whereMonth('fecha', $mesActual)
                        ->count();
        $nuevosPacientesMes = Paciente::whereYear('fec_registro', $añoActual)
                                    ->whereMonth('fec_registro', $mesActual)
                                    ->count();
        
        // Datos para gráficos
        $pacientesPorMes = $this->getPacientesRegistradosPorMes();
        $citasPorEstado = $this->getCitasPorEstado();
        $distribucionPorGenero = $this->getDistribucionPorGenero();
        $citasPorMes = $this->getCitasPorMes();
        $tiposCita = $this->getTiposCita();

        // Próximas citas y pacientes recientes
        $proximasCitas = Citas::with('paciente')
            ->whereDate('fecha', '>=', today())
            ->orderBy('fecha', 'asc')
            ->orderBy('hora', 'asc')
            ->take(5)
            ->get();

        $pacientesRecientes = Paciente::orderBy('fec_registro', 'desc')->take(5)->get();

        return view('dashboard', compact(
            'totalPacientes', 'citasHoy', 'citasMes', 'nuevosPacientesMes',
            'pacientesPorMes', 'citasPorEstado', 'distribucionPorGenero',
            'proximasCitas', 'pacientesRecientes', 'citasPorMes', 'tiposCita'
        ));
    }

    // Método para filtrar citas (AJAX)
    public function filterCitas(Request $request)
    {
        $tipo = $request->get('tipo', 'all');
        $year = $request->get('year', date('Y'));
        
        $query = Citas::selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
            ->whereYear('fecha', $year);
            
        if ($tipo !== 'all') {
            $query->where('tipo_cita', $tipo);
        }
        
        $data = $query->groupBy('mes')->orderBy('mes')->get();
        
        $meses = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
        ];
        
        $resultado = [];
        foreach ($meses as $numero => $nombre) {
            $encontrado = $data->firstWhere('mes', $numero);
            $resultado[$nombre] = $encontrado ? $encontrado->total : 0;
        }
        
        return response()->json([
            'labels' => array_keys($resultado),
            'values' => array_values($resultado),
            'label' => $tipo === 'all' ? 'Todas las Citas' : "Citas de {$tipo}"
        ]);
    }

    private function getCitasPorMes()
    {
        $data = Citas::selectRaw('MONTH(fecha) as mes, COUNT(*) as total')
            ->whereYear('fecha', now()->year)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $meses = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
        ];

        $resultado = [];
        foreach ($meses as $numero => $nombre) {
            $encontrado = $data->firstWhere('mes', $numero);
            $resultado[$nombre] = $encontrado ? $encontrado->total : 0;
        }

        return $resultado;
    }

private function getTiposCita()
    {
        $labels = [
            'NUEV' => 'Nuevo',
            'SEGU' => 'Seguimiento',
            'GRUP' => 'Grupo',
            'TLAB' => 'Test Lab.',
            'TPSI' => 'Test Psic.',
        ];

        // Traer solo los códigos existentes en la BD
        $tipos = Citas::selectRaw('DISTINCT tipo_cita')
            ->whereNotNull('tipo_cita')
            ->pluck('tipo_cita')
            ->toArray();

        // Mapear códigos → etiquetas, solo para los que existen
        $resultado = [];
        foreach ($tipos as $tipo) {
            $resultado[$tipo] = $labels[$tipo] ?? $tipo; 
        }

        return $resultado;
    }


    private function getPacientesRegistradosPorMes()
    {
        $data = Paciente::selectRaw('MONTH(fec_registro) as mes, COUNT(*) as total')
            ->whereYear('fec_registro', now()->year)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();

        $meses = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr',
            5 => 'May', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago',
            9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic'
        ];

        $resultado = [];
        foreach ($meses as $numero => $nombre) {
            $encontrado = $data->firstWhere('mes', $numero);
            $resultado[$nombre] = $encontrado ? $encontrado->total : 0;
        }

        return $resultado;
    }

    private function getCitasPorEstado()
    {
        return Citas::selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado')
            ->toArray();
    }

private function getDistribucionPorGenero()
    {
        $labels = [
            'M' => 'Masculino',
            'F' => 'Femenino',
            'O' => 'Otro', // por si acaso
        ];

        $data = Paciente::selectRaw('sexo, COUNT(*) as total')
            ->where('sexo', '!=', '')
            ->groupBy('sexo')
            ->pluck('total', 'sexo')
            ->toArray();

        $resultado = [];
        foreach ($data as $codigo => $total) {
            $resultado[$labels[$codigo] ?? $codigo] = $total;
        }

        return $resultado;
    }

}