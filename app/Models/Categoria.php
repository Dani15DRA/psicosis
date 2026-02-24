<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $table        = 'man_categoria_lab';
    protected $primaryKey   = 'cat_cod';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'cat_cod'        => 'int',
    ];

    protected $fillable = [
        'cat_cod',
        'cat_descripcion',
        'cat_fecha'
        ];

    protected $guarded =[

    ];


}
