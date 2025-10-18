<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicosController extends Controller
{

    public function index()
    {
        $medicos = Medico::all();
        return view('medicos.index', compact('medicos'));
    }

    public function create(){
        return view('medicos.create');
    }

    public function store(Request $request)
    {
        $medico = new Medico();
        $medico->nombres = $request->nombres;
        $medico->apellidos = $request->apellidos;
        $medico->fechadenacimiento = $request->fechadenacimiento;
        $medico->fotodeperfil = $request->fotodeperfil;
        if ($request->hasFile('fotodeperfil')) {
            $path = $request->file('fotodeperfil')->store('profile_photos', 'public');
            $medico->fotodeperfil = $path;
        }        $medico->especialidades = $request->especialidades;
        $medico->save();
        return redirect()->route('medicos.index');
    }

    public function update(Request $request, $id)
    {
        $medico = Medico::find($id);
        $medico->nombres = $request->nombres;
        $medico->apellidos = $request->apellidos;
        $medico->fechadenacimiento = $request->fechadenacimiento;
        $medico->especialidades = $request->especialidades;

        // Verificar si hay una nueva foto de perfil y subirla
        if ($request->hasFile('fotodeperfil')) {
            $path = $request->file('fotodeperfil')->store('profile_photos', 'public');
            $medico->fotodeperfil = $path;
        }

        $medico->save();
    
        return redirect()->route('medicos.index');
    }

    public function destroy($medico){
        $medico = Medico::find($medico);
        $medico ->delete();
        return redirect()->route('medicos.index');
    }

    public function show($medico){
        $medico = Medico::findOrFail($medico); // Recupera al médico por su ID
    
        // Construir la ruta completa de la imagen o asignar null si no tiene una foto
        $value = $medico->fotodeperfil 
            ? asset('storage/' . $medico->fotodeperfil) // Ruta a la imagen almacenada
            : null; // No hay imagen, por lo que no pasamos nada
    
        return view('medicos.show', compact('medico', 'value'));
    }

    public function edit($medico)
    {
        $medico = Medico::findOrFail($medico); // Recupera al médico por su ID
    
        // Construir la ruta completa de la imagen o asignar null si no tiene una foto
        $value = $medico->fotodeperfil 
            ? asset('storage/' . $medico->fotodeperfil) // Ruta a la imagen almacenada
            : null; // No hay imagen, por lo que no pasamos nada
    
        return view('medicos.edit', compact('medico', 'value')); // Enviamos los datos a la vista
    }
    

}
