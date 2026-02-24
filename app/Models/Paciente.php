<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $table        = 'man_pacientes';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;
    protected $keyType = 'string';

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'tipo_documento', 
        'nro_documento',
        'nombres', 
        'paterno', 
        'materno', 
        'fec_nacimiento',
        'lug_nacimiento', 
        'est_civil', 
        'grado_instruccion',
        'sexo', 
        'ocupacion', 
        'centro_laboral', 
        'domicilio',
        'distrito', 
        'raza', 
        'religion', 
        'telefono', 
        'celular',
        'correo', 
        'responsable', 
        'informante', 
        'fuente',
        'terapeuta', 
        'fuente2',
        'user_registro',
        'user_modifica',
        'fec_registro',
        'fec_modifica'
    ];

    protected $guarded =[

    ];

    public function anamnesis()
    {
        return $this->hasOne(Anamnesis::class, 'codigo');
    }
    public function prenatal()
    {
        return $this->hasOne(AntPrenatales::class, 'codigo');
    }

    public function antecedentesFamiliares()
    {
        return $this->hasOne(AntFamiliar::class, 'codigo');
    }

    public function antecedentesAdolescente()
    {
        return $this->hasOne(AntAdolescente::class, 'codigo');
    }

    public function antecedentesInfancia()
    {
        return $this->hasOne(AntInfancia::class, 'codigo');
    }
    public function antecedentesMedicos()
    {
        return $this->hasOne(AntMedicos::class, 'codigo');
    }

    public function examenFisico()
    {
        return $this->hasOne(ExamenFisico::class, 'codigo');
    }

    public function examenMental()
    {
        return $this->hasOne(ExamenMental::class, 'codigo');
    }

    public function diagnostico()
    {
        return $this->hasOne(Diagnostico::class, 'codigo');
    }

    public function recetaMedica()
    {
        return $this->hasMany(RecetaMedica::class, 'codigo');
    }

    
    public function subjetivo()
    {
        return $this->hasMany(Subjetivo::class, 'codigo');
    }
    
}
