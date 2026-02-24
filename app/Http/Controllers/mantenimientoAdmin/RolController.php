<?php
namespace App\Http\Controllers\mantenimientoAdmin;

use App\Http\Controllers\Controller;
use App\Models\TipoDoc;
use Illuminate\Http\Request;
use App\Models\Clase;
use App\Models\roles;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolController extends Controller
{
    public function index(Request $request)
    {
        if ($request) {
            $roles = Role::all();
            $permisos = Permission::all();
            $query = trim($request->get('searchText'));
            return view('mantenimiento.roles.index', ["searchText" => $query], compact('roles','permisos'));
        }
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
            $role = Role::create(['name' => $request->name]);

            if ($request->has('permissions')) {
                $role->permissions()->sync($request->permissions);
            }


        return Redirect::to('mantenimiento/roles')->with('success', 'Rol creado con éxito');

    }



    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        // Obtenemos el rol
        $rol = Role::select('id', 'name', 'created_at', 'updated_at')->findOrFail($id);
        
        // Todos los permisos disponibles, limitamos los atributos a los que son útiles
        $permisos = Permission::select('id', 'name')->get(); 
        
        // Permisos asignados al rol (solo IDs)
        $rolPermisos = $rol->permissions->pluck('id')->toArray();
    
        // Retornamos solo los datos clave
        return response()->json([
            'rol' => $rol,
            'permisos' => $permisos,
            'rolPermisos' => $rolPermisos
        ]);
    }
    
    
    
    
    
    public function update(Request $request, string $id)
    {

        $role = Role::findOrFail($id);
        $role->name = $request->name;
        $role->save();
    
        if ($request->has('permisos')) {
            $role->permissions()->sync($request->permisos);
        } else {
            $role->permissions()->detach();
        }
        
        return response()->json(['success' => 'Rol actualizado con éxito']);
    }
    

    public function destroy(Request $request,string $id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

    
        return response()->json(['success' => 'roles eliminada con éxito']);
    }

    public function listarRoles(Request $request)
    {
        $input = \Arr::except($request->all(), array('_token', '_method'));

        if ($request) {
            $searchText = Str::upper($input['searchText']);

            $data = DB::table('roles as rol')
            ->select('rol.id', 'rol.name')
            ->where(function($query) use ($searchText) {
                $query->where('rol.name', 'like', '%' . $searchText . '%');
            })
            ->get();
            return Datatables::of($data)
                ->addColumn('Actions', function ($data) {
                    return '
                    <button class="btn btn-info btn-sm editRoles" data-id="' . $data->id . '">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm deleteRoles" data-id="' . $data->id . '">
                        <i class="fa fa-trash"></i>
                    </button>';
                })
                ->rawColumns(['estado', 'Actions'])
                ->make(true);
        }
    }
}
