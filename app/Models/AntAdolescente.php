<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntAdolescente extends Model
{
    use HasFactory;

    protected $table        = 'man_antecedentesadolescencia';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'conductas_disociales',
        'conductas_disociales_texto', 
        'servicio_militar', 
        'servicio_militar_texto',
        'iniciosexo',
        'iniciosexo_texto',
        'matrimonios',
        'matrimonios_texto',
        'hijos',
        'hijos_texto',
        'aborto',
        'aborto_texto',
        'metodo',
        'metodo_texto',
        'enfermedad',
        'enfermedad_texto',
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
