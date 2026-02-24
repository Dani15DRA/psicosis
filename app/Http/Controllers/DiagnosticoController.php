<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DiagnosticoController extends Controller
{
public function buscar(Request $request)
{
    $termino = $request->get('q');
    $tipo = $request->get('tipo'); // 'b', 's', 'b2' o 's2'
    $numero = $request->get('numero');
    $cita = $request->get('cita');
    
    $diagnosticos = DB::table('man_diagnosticos0 as a')
        ->join('man_diagnosticos1 as b', 'a.codigo', '=', 'b.codref')
        ->select('a.codigo as codigo0', 'a.nombre as nombre0', 'b.codigo as codigo1', 'b.nombre as nombre1')
        ->where('a.nombre', 'like', "%$termino%")
        ->orWhere('b.nombre', 'like', "%$termino%")
        ->limit(50)
        ->get();
        
    return view('diagnosticos.buscar', compact('diagnosticos', 'tipo', 'numero', 'cita'));
}
}