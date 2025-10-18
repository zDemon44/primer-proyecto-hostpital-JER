<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{

    protected $table = 'pacientes';

    protected $fillable = [
        'nombres',
        'apellidos',
        'fotodeperfil',
        'fechadenacimiento',
    ];

    // Relación con Alergias
    public function alergias()
    {
        return $this->belongsToMany(Alergia::class, 'pacientes_alergias');
    }

    // Relación con Enfermedades
    public function enfermedades()
    {
        return $this->belongsToMany(Enfermedad::class, 'pacientes_enfermedades');
    }

    // Relación con Médicos
    public function medicos()
    {
        return $this->belongsToMany(Medico::class, 'pacientes_medicos');
    }
}



