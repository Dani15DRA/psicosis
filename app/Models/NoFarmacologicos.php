<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoFarmacologicos extends Model
{
    use HasFactory;

    protected $table = 'man_nofarmacologicas';
    protected $primaryKey = 'codigo';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'codigo' => 'string',
    ];

    protected $fillable = [
        'codigo',
        'cod_cita',
        'laboratorio',
        'user_registro',
        'fec_registro',
        'user_modifica',
        'fec_modifica',
        'cod_secuencia',
        'fec_laboratorio',
        'resultado',
        'user_registrolab',
        'fec_registrolab'
        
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