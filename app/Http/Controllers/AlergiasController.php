<?php

namespace App\Http\Controllers;

use App\Models\Alergia;
use Illuminate\Http\Request;

class AlergiasController extends Controller
{
    public function index()
    {
        $alergias = Alergia::all();
        return view('alergias.index', compact('alergias'));
    }

    public function create(){
        return view('alergias.create');
    }

    public function store(Request $request)
    {
        $alergia = new Alergia();
        $alergia->nombre = $request->nombre;
        $alergia->descripcion = $request->descripcion;
        $alergia->tipo = $request->tipo;
        $alergia->sintomas = $request->sintomas;
        $alergia->save();
        return redirect()->route('alergias.index');
    }

    public function update(Request $request, $id)
{
    $alergia = Alergia::find($id);
    $alergia->nombre = $request->nombre;
    $alergia->descripcion = $request->descripcion;
    $alergia->tipo = $request->tipo;
    $alergia->sintomas = $request->sintomas;
    $alergia->save();

    return redirect()->route('alergias.index');
}

    public function destroy($alergia){
        $alergia = Alergia::find($alergia);
        $alergia ->delete();
        return redirect()->route('alergias.index');
    }

    public function show($alergia){
        $alergia = Alergia::find($alergia);
        return view('alergias.show',compact('alergia'));
    }

    public function edit($alergia){
        $alergia = Alergia::find($alergia);
        return view('alergias.edit', compact('alergia'));
    }
}
