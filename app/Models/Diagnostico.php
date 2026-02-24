<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostico extends Model
{
    use HasFactory;

    protected $table        = 'man_diagnostico';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'diagnostico_anterior',
        'b_diagnostico1',
        'b_op1',
        'b_diagnostico2',
        'b_op2',
        'b_diagnostico3',
        'b_op3',
        'b_diagnostico4',
        'b_op4',
        'b_diagnostico5',
        'b_op5',
        's_diagnostico1',
        's_op1',
        's_diagnostico2',
        's_op2',
        's_diagnostico3',   
        's_op3',
        's_diagnostico4',
        's_op4',
        's_diagnostico5',
        's_op5',
        'user_registro',
        'fec_registro',
        'user_modifica',
        'fec_modifica',
        'cod_secuencia'
        
        ];

    protected $guarded =[

    ];

public function paciente()
{
    return $this->belongsTo(Paciente::class, 'codigo', 'codigo');

}
}
