<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enfermedad extends Model
{
    protected $table = 'enfermedades';
    protected $fillable = ['nombre', 'descripcion','tipo', 'sintomas',];

    public function pacientes()
    {
        return $this->belongsToMany(Paciente::class, 'pacientes_enfermedades');
    }

}
