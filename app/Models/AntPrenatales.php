<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntPrenatales extends Model
{
    use HasFactory;

    protected $table        = 'man_antecedentesprenatales';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'embarazo',
        'planificacion', 
        'planificacion_texto', 
        'prenatal', 
        'prenatal_texto',
        'obstetricias',
        'obstericias_texto',
        'parto',
        'parto_texto',
        'informacion_adicional',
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
