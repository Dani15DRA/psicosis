<?php
namespace App\Http\Controllers\mantenimientoAdmin;

use App\Http\Controllers\Controller;
use App\Models\Persona;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\DataTables;
use DB;
use Illuminate\Support\Facades\Hash;

class AdministradorController extends Controller
{
    public function index(Request $request)
    {
        if ($request) {
            $roles = Role::all();
            $query = trim($request->get('searchText'));
            return view('mantenimiento.administrador.index', ["searchText" => $query], compact('roles'));
        }
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
{
    $request->validate([
        'txtUsuario' => [
            'required',
            'max:255',
            function ($attribute, $value, $fail) {
                $existsInUsers = User::where('name', $value)->exists();

                if ($existsInUsers) {
                    $fail('El nombre de usuario ya está en uso.');}
            },
        ],
    ]);

    try {
        $lastIdP = Persona::max('id');
        $newIdP = $lastIdP ? $lastIdP + 1 : 1;

        $persona = new Persona();
        $persona->id = $newIdP;
        $persona->nombres = $request->input('txtNombres');
        $persona->paterno = $request->input('txtPaterno');
        $persona->materno = $request->input('txtMaterno');
        $persona->nrodocumento = $request->input('documento');
        $persona->save();

        $lastId = User::max('id');
        $newId = $lastId ? $lastId + 1 : 1;
        $user = new User();
        $user->id = $newId;
        $user->name = $request->input('txtUsuario');
        $user->password = Hash::make($request->input('txtContra'));
        $user->per_id = $newIdP;
        $role = Role::where('name', 'ADMINISTRADOR')->first();
        if ($role) {
            $user->roles()->sync($role->id);
        }
        $user->save();

        return Redirect::to('mantenimiento/administrador')->with('success', 'Administrador creado con éxito');
    } catch (\Exception $e) {
        return Redirect::back()->with('error', 'Ocurrió un error al crear el administrador: ' . $e->getMessage());
    }
}


public function edit(string $id)
{
    $user = User::findOrFail($id);
    $persona = Persona::find($user->per_id);
    $userRole = $user->roles->pluck('id')->toArray(); 
    return response()->json([
        'usr' => $user, 
        'persona' => $persona
    ]);
}

public function update(Request $request, string $id)
{
    $user = User::findOrFail($id);
    $persona = Persona::find($user->per_id);

    $request->validate([
        'txtUsuario' => [
            'required',
            'max:255',
            function ($attribute, $value, $fail) use ($user) {
                $existsInUsers = User::where('name', $value)->where('id', '!=', $user->id)->exists();

                if ($existsInUsers) {
                    $fail('El nombre de administrador ya está en uso.');
                }
            },
        ],
    ]);

    try {

        $persona->nombres = $request->input('txtNombres');
        $persona->paterno = $request->input('txtPaterno');
        $persona->materno = $request->input('txtMaterno');
        $persona->nrodocumento = $request->input('documento');
        $persona->save();

        $user->name = $request->input('txtUsuario');
        if ($request->filled('txtContra')) {
            $user->password = Hash::make($request->input('txtContra'));
        } 
        $user->save();

        return response()->json(['success' => 'Administrador actualizado con éxito']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ocurrió un error al actualizar el administrador: ' . $e->getMessage()], 500);
    }
}
public function destroy(Request $request, string $id)
{
    try {
        $usuario = User::findOrFail($id);

        $personaId = $usuario->per_id;

        $usuario->delete();

        $persona = Persona::findOrFail($personaId);  
        $persona->delete();

        return response()->json(['success' => 'Usuario y persona eliminados con éxito']);
    } catch (\Exception $e) {
        return response()->json(['error' => 'Ocurrió un error: ' . $e->getMessage()]);
    }
}


    public function listarAdministrador(Request $request)
    {
        $input = \Arr::except($request->all(), ['_token', '_method']);
    
        if ($request) {
            $searchText = Str::upper($input['searchText']);
    
            $data = DB::table('users as usr')
                ->join('model_has_roles as mhr', 'usr.id', '=', 'mhr.model_id')
                ->join('roles as r', 'mhr.role_id', '=', 'r.id')
                ->join('persona as per', 'per.id', '=', 'usr.per_id')
                ->select('usr.id', 'usr.name', DB::raw("CONCAT(per.paterno, ' ', per.materno, ' ', per.nombres) as full_name"),'per.nrodocumento')
                ->where('r.name', 'ADMINISTRADOR')  // Filtra solo los usuarios con el rol 'USUARIO'
                ->where(function($query) use ($searchText) {
                    $query->where('per.nrodocumento', 'like', '%' . $searchText . '%')
                        ->orWhere('usr.name', 'like', '%' . $searchText . '%')
                        ->orWhere('per.paterno', 'like', '%' . $searchText . '%')
                        ->orWhere('per.materno', 'like', '%' . $searchText . '%')
                        ->orWhere('per.nombres', 'like', '%' . $searchText . '%');
                })
                ->get();
    
            return Datatables::of($data)
                ->addColumn('Actions', function ($data) {
                    return '
                    <button class="btn btn-info btn-sm editAdministrador" data-id="' . $data->id . '">
                        <i class="fa fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm deleteAdministrador" data-id="' . $data->id . '">
                        <i class="fa fa-trash"></i>
                    </button>';
                })
                ->rawColumns(['Actions'])
                ->make(true);
        }
}}
