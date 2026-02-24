<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenMental extends Model
{
    use HasFactory;

    protected $table        = 'man_examenmental';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'aspecto',
        'aspecto_texto',
        'lenguaje',
        'lenguaje_texto',
        'animo',
        'animo_texto',
        'afecto',
        'afecto_texto',
        'percepcion',
        'percepcion_texto',
        'pensamiento',
        'pensamiento_texto',
        'sensorio',
        'sensorio_texto',
        'conciencia',
        'conciencia_texto',
        'user_registro',
        'user_modifica',
        'fec_registro',
        'fec_modifica',
        'cod_secuencia'
        ];

    protected $guarded =[

    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'codigo');
    }
}
