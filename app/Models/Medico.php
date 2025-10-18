<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medico extends Model
{

    public function pacientes()
    {
        return $this->belongsToMany(Paciente::class, 'pacientes_medicos');
    }

    protected $table = 'medicos';
    protected $fillable = ['nombres', 'apellidos','fotodeperfil', 'fechadenacimiento', 'especialidades'];
}
