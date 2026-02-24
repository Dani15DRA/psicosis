<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamenFisico extends Model
{
    use HasFactory;

    protected $table        = 'man_examenfisico';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'fc', 
        'pa', 
        'fr',
        'temp',
        'peso',
        'talla',
        'per_abd',
        'general',
        'general_texto',
        'piel',
        'piel_texto',
        'cabeza',
        'cabeza_texto',
        'cardiovascular',
        'cardiovascular_texto',
        'torax',
        'torax_texto',
        'gastrointestinal',
        'gastrointestinal_texto',
        'extremidades',
        'extremidades_texto',
        'neurologico',
        'neurologico_texto',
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
