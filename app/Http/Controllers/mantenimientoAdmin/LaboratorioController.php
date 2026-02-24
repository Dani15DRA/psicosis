<?php
namespace App\Http\Controllers\mantenimientoAdmin;

use App\Http\Controllers\Controller;
use App\Models\Laboratorio;
use App\Models\Persona;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Categoria;
use App\Models\MantLaboratorio;
class LaboratorioController extends Controller
{
    public function index(Request $request)
    {
        if ($request) {
            $categoria = Categoria::all();
            $query = trim($request->get('searchText'));
            return view('mantenimiento.laboratorio.index', ["searchText" => $query], compact('categoria'));
        }
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
{
    try {

        $laboratorio = new MantLaboratorio();
        $laboratorio->lab_descripcion = $request->input('txtDescripcion');
        $laboratorio->cat_cod = $request->input('txtCategoria');
        $laboratorio->save();

        return Redirect::to('mantenimiento/laboratorio')->with('success', 'Laboratorio creado con éxito');
    } catch (\Exception $e) {
        return Redirect::back()->with('error', 'Ocurrió un error al crear el Laboratorio: ' . $e->getMessage());
    }
}


public function edit(string $id)
{
    $laboratorio = MantLaboratorio::findOrFail($id);
    $categoria = Categoria::find($laboratorio->cat_cod);
    
    return response()->json([
        'lab' => $laboratorio, 
        'cat' => $categoria
    ]);
}


public function update(Request $request, string $id)
{
    $laboratorio = MantLaboratorio::findOrFail($id);

    try {
        $laboratorio->lab_descripcion = $request->input('txtDescripcion');
        $laboratorio->cat_cod = $request->input('txtCategoria');
        $laboratorio->save();

        return response()->json(['success' => 'Laboratorio actualizado con éxito']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ocurrió un error al actualizar: ' . $e->getMessage()], 500);
    }
}

public function destroy(Request $request, string $id)
{
    try {
        $laboratorio = MantLaboratorio::findOrFail($id);
        $laboratorio->delete();

        return response()->json(['success' => 'Laboratorio eliminado con éxito']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ocurrió un error: ' . $e->getMessage()]);
    }
}



    public function listarLaboratorio(Request $request)
    {
        $input = \Arr::except($request->all(), ['_token', '_method']);
    
        if ($request) {
            $searchText = Str::upper($input['searchText']);
    
        $data = DB::table('man_laboratorio as lab')
            ->join('man_categoria_lab as cat', 'cat.cat_cod', '=', 'lab.cat_cod')
            ->select('lab.lab_cod', 'lab.lab_descripcion', 'cat.cat_descripcion', 'lab.lab_fecha')
            ->where(function($query) use ($searchText) {
                $query->where('lab.lab_descripcion', 'like', '%' . $searchText . '%')
                    ->orWhere('cat.cat_descripcion', 'like', '%' . $searchText . '%');
            })
            ->get();
    
            return Datatables::of($data)
                ->addColumn('Actions', function ($data) {
                    return '
                    <button class="btn btn-info btn-sm editLaboratorio" data-id="' . $data->lab_cod . '">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm deleteLaboratorio" data-id="' . $data->lab_cod . '">
                        <i class="fa fa-trash"></i>
                    </button>';
                })
                ->rawColumns(['Actions'])
                ->make(true);
        }
}}
