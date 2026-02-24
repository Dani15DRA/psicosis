<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecetaMedica extends Model
{
    use HasFactory;

    protected $table        = 'man_recetamedica';
    protected $primaryKey   = false;
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'medicamento',
        'cantidad',
        'observaciones',
        'user_registro',
        'fec_registro',
        'user_modifica',
        'fec_modifica',
        'cod_secuencia',
        'fec_medicamento',
        'resultado',
        'user_registromed',
        'fec_registromed'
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
