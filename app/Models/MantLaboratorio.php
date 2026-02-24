<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MantLaboratorio extends Model
{
    use HasFactory;

    protected $table        = 'man_laboratorio';
    protected $primaryKey   = 'lab_cod';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'lab_cod'        => 'int',
    ];

    protected $fillable = [
        'lab_cod',
        'lab_descripcion',
        'lab_fecha',
        'cat_cod'
        ];

    protected $guarded =[

    ];

     public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'cat_cod', 'cat_cod');
    }
    
    public function laboratorios()
    {
        return $this->hasMany(Laboratorio::class, 'lab_cod', 'lab_cod');
    }

}
