<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    //
    Protected $table = 'recetas';
    
    protected $fillable = [
        'medicamento_id',
        'paciente',
        'medico',
        "fecha_emision",
        "dosis",
        "indicaciones"
    ];

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class);
    }
}

