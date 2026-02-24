<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Citas extends Model
{
    use HasFactory;

    protected $table        = 'man_citas';
    protected $primaryKey   = 'cod_secuencia';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'cod_secuencia'        => 'string',
    ];

    protected $fillable = [
        'fecha',
        'hora',
        'cod_paciente',
        'tipo_cita',
        'estado',
        'proximaCitaEst',
        'proximaCitaFecha',   
        'proximaCitaHora',
        'cita_origen',    
        'cita_destino',
        'user_cierre',
        'fec_cierre',
        'user_registro',
        'fec_registro',
        'user_modifica',
        'fec_modifica',
        'cod_secuencia',
        'firma_digital',      // 0=No firmado, 1=Firmado
        'ruta_firma',         // Ruta de la imagen de la firma
        'fecha_firma',         // Fecha y hora de la firma
        'user_firma', 
        ];

    protected $guarded =[

    ];

public function paciente()
{
    return $this->belongsTo(Paciente::class, 'cod_paciente', 'codigo');

}
}
