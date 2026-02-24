<?php
namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('name', 'password');
    
        if (!auth()->attempt($credentials)) {
            return back()->withErrors([
                'message' => 'El nombre o contraseña es incorrecto, intenta de nuevo',
            ]);
        }
    
        $user = auth()->user();
    
        if ($user->hasRole('ADMINISTRADOR')) {
            return redirect()->to('/dashboard');
        } elseif ($user->hasRole('USUARIO')) {
            return redirect()->to('/votar');
        } else {
            return redirect()->to('/');
        }
    }
    
    public function destroy(Request $request)
    {
        auth()->logout();
        
        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login.index')->with('logout', true)->with('timestamp', time());
    }
}


