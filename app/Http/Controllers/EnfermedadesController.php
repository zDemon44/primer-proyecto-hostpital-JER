<?php

namespace App\Http\Controllers;

use App\Models\Enfermedad;
use Illuminate\Http\Request;

class EnfermedadesController extends Controller
{
    public function index()
    {
        $enfermedades = Enfermedad::all();
        return view('enfermedades.index', compact('enfermedades'));
    }

    public function create(){
        return view('enfermedades.create');
    }

    public function store(Request $request)
    {
        $enfermedad = new Enfermedad();
        $enfermedad->nombre = $request->nombre;
        $enfermedad->descripcion = $request->descripcion;
        $enfermedad->tipo = $request->tipo;
        $enfermedad->sintomas = $request->sintomas;
        $enfermedad->save();
        return redirect()->route('enfermedades.index');
    }

    public function update(Request $request, $id)
{
    $enfermedad = Enfermedad::find($id);
    $enfermedad->nombre = $request->nombre;
    $enfermedad->descripcion = $request->descripcion;
    $enfermedad->tipo = $request->tipo;
    $enfermedad->sintomas = $request->sintomas;
    $enfermedad->save();

    return redirect()->route('enfermedades.index');
}

    public function destroy($enfermedad){
        $enfermedad = Enfermedad::find($enfermedad);
        $enfermedad ->delete();
        return redirect()->route('enfermedades.index');
    }

    public function show($enfermedad){
        $enfermedad = Enfermedad::find($enfermedad);
        return view('enfermedades.show',compact('enfermedad'));
    }

    public function edit($enfermedad){
        $enfermedad = Enfermedad::find($enfermedad);
        return view('enfermedades.edit', compact('enfermedad'));
    }
}
