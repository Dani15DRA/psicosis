<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntMedicos extends Model
{
    use HasFactory;

    protected $table        = 'man_antecedentesmedicos';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'enfermedades1',
        'enfermedades2',
        'enfermedades3',
        'enfermedades4',
        'enfermedades5',
        'medicacion1',
        'medicacion2',
        'medicacion3',
        'medicacion4',
        'medicacion5',
        'accidentes',
        'cirugias',
        'hospitalizaciones',
        'tiene_alergia',
        'alergia_breve1',
        'alergia_texto1',
        'alergia_breve2',
        'alergia_texto2',
        'alergia_breve3',
        'alergia_texto3',
        'alergia_breve4',
        'alergia_texto4',
        'alergia_breve5',
        'alergia_texto5',
        'tabaco',
        'tabaco_texto',
        'alcohol',
        'alcohol_texto',
        'thc',
        'thc_texto',
        'cocacina',
        'cocacina_texto',
        'anfetaminas',
        'anfetaminas_texto',
        'opioides',
        'opioides_texto',
        'alucinogenos',
        'alucinogenos_texto',
        'sedantes',
        'sedantes_texto',
        'inhalantes',
        'inhalantes_texto',
        'otros_sustancias',
        'trastornos1',
        'trastornos2',
        'trastornos3',
        'trastornos4',
        'trastornos5',
        'personalidad',   
        'legales',
        'talentos',
        'talentos_texto',
        'cumplimiento',
        'cumplimiento_texto',
        'soportefamiliar',
        'soportefamiliar_texto',
        'segurosalud',
        'segurosalud_texto',
        'otros',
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
