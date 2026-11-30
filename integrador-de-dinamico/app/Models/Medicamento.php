<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamento extends Model
{
    protected $table = 'medicamentos';
    
    protected $fillable = [
        'nombre',
        'descripcion',
        'laboratorio',
        'precio',
        'stock',
        'vencimiento'
    ];


    public function recetas()
    {
        return $this->hasMany(Receta::class);
    }
}//Aca rompi el Model XD (Habia terminado la clase despues de el segundo protected) )