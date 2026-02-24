<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostico0 extends Model
{
    use HasFactory;

    protected $table        = 'man_diagnosticos0';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'nombre'
        ];

    protected $guarded =[

    ];

    public function diagnostico1()
    {
        return $this->hasOne(Diagnostico1::class, 'codigo');
    }
}
