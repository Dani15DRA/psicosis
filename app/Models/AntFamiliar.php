<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AntFamiliar extends Model
{
    use HasFactory;

    protected $table        = 'man_antecedentesfamiliares';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'vinculo1',
        'vinculo1_texto', 
        'vinculo2', 
        'vinculo2_texto', 
        'vinculo3',
        'vinculo3_texto',
        'vinculo4',
        'vinculo4_texto',
        'vinculo5',
        'vinculo5_texto',
        'vinculo6',
        'vinculo6_texto',
        'vinculo7',
        'vinculo7_texto',
        'vinculo8',
        'vinculo8_texto',
        'vinculo9',
        'vinculo9_texto',
        'vinculo10',
        'vinculo10_texto',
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
