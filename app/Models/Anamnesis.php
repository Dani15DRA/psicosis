<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anamnesis extends Model
{
    use HasFactory;

    protected $table        = 'man_anamnesis';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'motivo',
        'sintomas', 
        'tiempo1', 
        'tiempo2', 
        'curso',
        'user_registro',
        'user_modifica',
        'fec_registro',
        'fec_modifica'    ];

    protected $guarded =[

    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'codigo');
    }
}
