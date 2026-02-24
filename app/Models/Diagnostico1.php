<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnostico1 extends Model
{
    use HasFactory;

    protected $table        = 'man_diagnosticos1';
    protected $primaryKey   = 'codigo';
    public $incrementing    = false;
    public $timestamps      = false;

    protected $casts = [
        'codigo'        => 'string',
    ];

    protected $fillable = [
        'codigo',
        'codref',
        'nombre',
        ];

    protected $guarded =[

    ];

    public function Diagnostico0()
    {
        return $this->belongsTo(Diagnostico0::class, 'codref');
    }
}
