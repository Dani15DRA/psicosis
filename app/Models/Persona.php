<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{
    use HasFactory;

    protected $table        = 'persona';
    protected $primaryKey   = 'id';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'id'        => 'int',
    ];

    protected $fillable = [
        'id',
        'nrodocumento',
        'paterno',
        'materno',
        'nombres',
        'cargo',
        'celular',
        'consultorio',  
        'especialidad',
        'horario',
    ];

    protected $guarded =[

    ];

    
}
