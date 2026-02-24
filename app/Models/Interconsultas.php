<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Interconsultas extends Model
{
    use HasFactory;

    protected $table = 'man_interconsultas';
    protected $primaryKey = 'codigo';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'codigo' => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'terapeuta',
        'terapeuta_externo',
        'pregunta',
        'fec_resultado',
        'respuesta',
        'user_registro',
        'fec_registro',
        'user_modifica',
        'fec_modifica',
        'cod_secuencia',
        'user_registrointer',
        'fec_registrointer',
        
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'codigo', 'codigo');
    }

    public function cita()
    {
        return $this->belongsTo(Citas::class, 'cod_cita', 'cod_secuencia');
    }
    
    
}