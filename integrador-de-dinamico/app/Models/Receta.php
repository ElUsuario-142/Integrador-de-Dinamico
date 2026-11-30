<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    //
    Protected $table = 'recetas';
    
    protected $fillable = [
        'fecha',
        'medicamento',
        'paciente',
        'doctor',
        "fecha_emision",
        "dosis",
        "indicaciones"
    ];

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }
}

