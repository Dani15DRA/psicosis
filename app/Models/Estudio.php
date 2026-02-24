<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Estudio extends Model
{
    use HasFactory;

    protected $table        = 'man_estudiosexternos';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;
    protected $keyType = 'string';

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'estudio',
        'observaciones', 
        'user_registro',
        'user_modifica',
        'fec_registro',
        'fec_modifica',
        'cod_secuencia',
        'fec_estudio',
        'resultado',
        'user_registroest',
        'fec_registroest'
    ];

    protected $guarded =[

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
