<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laboratorio extends Model
{
    use HasFactory;

    protected $table = 'man_analisislaboratorio';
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
        'fec_registrolab',
        'lab_cod',  
        'documento_general'
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'codigo', 'codigo');
    }

    public function cita()
    {
        return $this->belongsTo(Citas::class, 'cod_cita', 'cod_secuencia');
    }
    
    public function mantLaboratorio()
    {
        return $this->belongsTo(MantLaboratorio::class, 'lab_cod', 'lab_cod');
    }
    
    // Método para acceder a la categoría a través de mantLaboratorio
    public function categoria()
    {
        // Accede a la categoría a través de la relación mantLaboratorio
        return $this->hasOneThrough(
            Categoria::class,       // Modelo final
            MantLaboratorio::class, // Modelo intermedio
            'lab_cod',              // Clave foránea en MantLaboratorio
            'cat_cod',              // Clave foránea en Categoria
            'lab_cod',              // Clave local en Laboratorio
            'cat_cod'               // Clave local en MantLaboratorio
        );
    }
    
    // O un método más simple usando el acceso a través de la relación
    public function getCategoriaAttribute()
    {
        if ($this->mantLaboratorio && $this->mantLaboratorio->categoria) {
            return $this->mantLaboratorio->categoria;
        }
        return null;
    }
}