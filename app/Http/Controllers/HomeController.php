<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\Alergia;
use App\Models\Enfermedad;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalMedicos = Medico::count(); // Contar médicos registrados
        $totalPacientes = Paciente::count(); // Contar médicos registrados
        $totalAlergias = Alergia::count(); // Contar médicos registrados
        $totalEnfermedades = Enfermedad::count(); // Contar médicos registrados

        return view('home', compact('totalMedicos', 'totalEnfermedades', 'totalAlergias', 'totalPacientes'));
    }

    public function contact()
    {
            return view('detail');
        }

}