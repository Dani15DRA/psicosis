<?php
namespace App\Http\Controllers\mantenimientoAdmin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Persona;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use DB;
use Illuminate\Support\Facades\Hash;

class CategoriaController extends Controller
{
    public function index(Request $request)
    {
        if ($request) {
            $query = trim($request->get('searchText'));
            return view('mantenimiento.categoria.index', ["searchText" => $query]);
        }
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
{
    try {
        $lastIdP = Categoria::max('cat_cod');
        $newIdP = $lastIdP ? $lastIdP + 1 : 1;

        $categoria = new Categoria();
        $categoria->cat_cod = $newIdP;
        $categoria->cat_descripcion = $request->input('txtDescripcion');
        $categoria->save();

        return Redirect::to('mantenimiento/categoria')->with('success', 'Categoría creada con éxito');
    } catch (\Exception $e) {
        return Redirect::back()->with('error', 'Ocurrió un error al crear la Categoría: ' . $e->getMessage());
    }
}


public function edit(string $id)
{
    $categoria = Categoria::findOrFail($id);
    
    return response()->json([
        'cat' => $categoria
    ]);
}


public function update(Request $request, string $id)
{
    $categoria = Categoria::findOrFail($id);
    try {

        $categoria->cat_descripcion = $request->input('txtDescripcion');
        $categoria->save();

        return response()->json(['success' => 'Categoría actualizada con éxito']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ocurrió un error al actualizar: ' . $e->getMessage()], 500);
    }
}

public function destroy(Request $request, string $id)
{
    try {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();

        return response()->json(['success' => 'Categoría eliminada con éxito']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ocurrió un error: ' . $e->getMessage()]);
    }
}



    public function listarCategoria(Request $request)
    {
        $input = \Arr::except($request->all(), ['_token', '_method']);
    
        if ($request) {
            $searchText = Str::upper($input['searchText']);
    
        $data = DB::table('man_categoria_lab as cat')
            ->select('cat.cat_cod', 'cat.cat_descripcion', 'cat.cat_fecha')
            ->where(function($query) use ($searchText) {
                $query->where('cat.cat_descripcion', 'like', '%' . $searchText . '%')
                    ->orWhere('cat.cat_fecha', 'like', '%' . $searchText . '%');
            })
            ->get();
    
            return Datatables::of($data)
                ->addColumn('Actions', function ($data) {
                    return '
                    <button class="btn btn-info btn-sm editCategoria" data-id="' . $data->cat_cod . '">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm deleteCategoria" data-id="' . $data->cat_cod . '">
                        <i class="fa fa-trash"></i>
                    </button>';
                })
                ->rawColumns(['Actions'])
                ->make(true);
        }
}}
