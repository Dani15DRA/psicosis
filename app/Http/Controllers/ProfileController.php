<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function show()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = Auth::user();
        
        // Eliminar foto anterior si existe y no es la predeterminada
        if ($user->avatar && !str_contains($user->avatar, 'default')) {
            $oldPhoto = str_replace('storage/', '', $user->avatar);
            Storage::disk('public')->delete($oldPhoto);
        }

        // Procesar y guardar la nueva imagen
        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $fileName = 'avatar-' . $user->id . '-' . time() . '.' . $image->getClientOriginalExtension();
            
            // Guardar en storage SIN redimensionar (versión simple)
            $path = $request->file('avatar')->storeAs('avatars', $fileName, 'public');
            
            // Actualizar el avatar del usuario
            $user->avatar = 'storage/' . $path;
            $user->save();
        }

        return back()->with('success', 'Foto de perfil actualizada exitosamente.');
    }
}