<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Storage; // ¡Agrega esto!

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'id',
        'name',
        'email',
        'password',
        'per_id',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Cargar automáticamente la relación persona
    protected $with = ['persona'];

    // Relación con personas
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'per_id', 'id');
    }

    // Imagen del usuario
    public function adminlte_image()
    {
        // Si el usuario tiene avatar y el archivo existe
        if ($this->avatar && Storage::disk('public')->exists(str_replace('storage/', '', $this->avatar))) {
            return asset($this->avatar);
        }
        
        // Verificar si existe una imagen por defecto
        if (file_exists(public_path('dist/img/default-avatar.png'))) {
            return asset('dist/img/default-avatar.png');
        }
        
        // Si no hay ninguna imagen, usar una por defecto de AdminLTE o una URL genérica
        return asset('vendor/adminlte/dist/img/avatar.png');
    }

    // Nombre mostrado arriba de la imagen
    public function adminlte_profile()
    {
        if ($this->persona && $this->persona->nombres) {
            return $this->persona->nombres;
        }
        return $this->name ?? 'Usuario';
    }

    // Descripción del usuario (rol)
    public function adminlte_desc()
    {
        $roles = $this->getRoleNames();
        
        if ($roles->isNotEmpty()) {
            return $roles->first();
        }
        
        return 'Sin rol';
    }

    // Nombre que aparece debajo de la imagen
    public function adminlte_username()
    {
        if ($this->persona && $this->persona->nombres) {
            return $this->persona->nombres;
        }
        return $this->name ?? 'Usuario';
    }
}