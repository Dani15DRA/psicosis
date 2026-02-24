<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntInfancia extends Model
{
    use HasFactory;

    protected $table        = 'man_antecedentesinfancia';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'vacunas',
        'lactancia', 
        'dp_levantarcabeza1', 
        'dp_levantarcabeza2',
        'dp_levantarcabeza3',
        'dp_gatear1',
        'dp_gatear2',
        'dp_gatear3',
        'dp_ponersepie1',
        'dp_ponersepie2',       
        'dp_ponersepie3',
        'dp_caminarapoyo1',
        'dp_caminarapoyo2',
        'dp_caminarapoyo3',
        'dp_caminarsolo1',
        'dp_caminarsolo2',
        'dp_caminarsolo3',
        'dp_primeraspalabras1',
        'dp_primeraspalabras2',
        'dp_primeraspalabras3',
        'ni_socializacion',
        'ni_timidez',
        'ni_aislamiento',
        'ni_enuresis',
        'ni_encopresis',
        'rendimiento_academico',
        'rendimiento_academico_texto',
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
