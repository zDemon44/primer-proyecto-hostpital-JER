<?php

namespace App\Http\Controllers;

use App\Models\Alergia;
use App\Models\Enfermedad;
use App\Models\Medico;
use App\Models\Paciente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PacientesController extends Controller
{
    public function index()
    {
        $pacientes = Paciente::all();
        return view('pacientes.index', compact('pacientes'));
    }

    public function create()
    {
        $alergias = Alergia::all()->map(function ($alergia) {
            return [
                'id' => $alergia->id,
                'nombre' => $alergia->nombre,
            ];
        });
    
        $enfermedades = Enfermedad::all()->map(function ($enfermedad) {
            return [
                'id' => $enfermedad->id,
                'nombre' => $enfermedad->nombre,
            ];
        });
    
        $medicos = Medico::all()->map(function ($medico) {
            return [
                'id' => $medico->id,
                'nombre' => $medico->nombres . ' ' . $medico->apellidos,
            ];
        });
    
        return view('pacientes.create', compact('alergias', 'enfermedades', 'medicos'));
    }
    
    

    public function store(Request $request)
    {
        // Validación de los datos
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'fechadenacimiento' => 'required|date',
            'fotodeperfil' => 'nullable|image',
            'alergias' => 'nullable|array',
            'enfermedades' => 'nullable|array',
            'medicos' => 'nullable|array',
        ]);
    
        // Crear el paciente
        $paciente = new Paciente();
        $paciente->nombres = $request->nombres;
        $paciente->apellidos = $request->apellidos;
        $paciente->fechadenacimiento = $request->fechadenacimiento;
        
        // Subir foto de perfil si se proporciona
        if ($request->hasFile('fotodeperfil')) {
            $paciente->fotodeperfil = $request->file('fotodeperfil')->store('fotos_perfil', 'public');
        }
        
        $paciente->save();
    
        // Crear las relaciones de alergias
        if ($request->has('alergias')) {
            foreach ($request->alergias as $alergiaId) {
                $paciente->alergias()->attach($alergiaId);
            }
        }
    
        // Crear las relaciones de enfermedades
        if ($request->has('enfermedades')) {
            foreach ($request->enfermedades as $enfermedadId) {
                $paciente->enfermedades()->attach($enfermedadId);
            }
        }
    
        // Crear las relaciones de médicos
        if ($request->has('medicos')) {
            foreach ($request->medicos as $medicoId) {
                $paciente->medicos()->attach($medicoId);
            }
        }
    
        return redirect()->route('pacientes.index')->with('success', 'Paciente creado exitosamente');
    }
    


    public function show($paciente)
    {
        // Recupera al paciente y carga las relaciones 'medicos', 'alergias' y 'enfermedades'
        $paciente = Paciente::with(['medicos', 'alergias', 'enfermedades'])->findOrFail($paciente);
        
        // Construir la ruta completa de la imagen o asignar null si no tiene una foto
        $value = $paciente->fotodeperfil 
            ? asset('storage/' . $paciente->fotodeperfil) // Ruta a la imagen almacenada
            : null; // No hay imagen, por lo que no pasamos nada
        
        // Generar el código QR que enlace a la vista del PDF
        $qrCode = QrCode::size(200)->generate(route('pacientes.pdf', $paciente->id));

        return view('pacientes.show', compact('paciente', 'value', 'qrCode'));
    }

    public function generatePDF($id)
    {
        $paciente = Paciente::with(['medicos', 'alergias', 'enfermedades'])->findOrFail($id);

        $pdf = Pdf::loadView('pacientes.pdf', compact('paciente'));
        return $pdf->stream('paciente_' . $paciente->id . '.pdf'); // Para visualizar en el navegador
        // return $pdf->download('paciente_' . $paciente->id . '.pdf'); // Para descargar automáticamente
    }

    
    public function edit($id)
    {
        $paciente = Paciente::findOrFail($id);
        
        $medicos = Medico::all();
        $enfermedades = Enfermedad::all();
        $alergias = Alergia::all();

        // Asignaciones del paciente
        $pacienteMedicos = $paciente->medicos;
        $pacienteEnfermedades = $paciente->enfermedades;
        $pacienteAlergias = $paciente->alergias;

        $value = $paciente->fotodeperfil 
            ? asset('storage/' . $paciente->fotodeperfil) // Ruta a la imagen almacenada
            : null; // No hay imagen, por lo que no pasamos nada

        // Verificar la estructura de los datos
        // dd($medicos);

        return view('pacientes.edit', compact('value', 'paciente', 'medicos', 'enfermedades', 'alergias',
            'pacienteMedicos', 'pacienteEnfermedades', 'pacienteAlergias'
        ));
    }


    public function update(Request $request, $id)
{
    $paciente = Paciente::find($id);

    if (!$paciente) {
        return redirect()->route('pacientes.index')->with('error', 'Paciente no encontrado');
    }

    // Actualizar los campos básicos como nombre, apellido, etc.
    $paciente->nombres = $request->nombres;
    $paciente->apellidos = $request->apellidos;
    $paciente->fechadenacimiento = $request->fechadenacimiento;

    // Verificar si hay una nueva foto de perfil y subirla
    if ($request->hasFile('fotodeperfil')) {
        $path = $request->file('fotodeperfil')->store('profile_photos', 'public');
        $paciente->fotodeperfil = $path;
    }

    // Asegurarse de que solo se sincronicen las relaciones si hay valores
    if ($request->has('medicos')) {
        $paciente->medicos()->sync(array_filter($request->medicos));
    } else {
        $paciente->medicos()->detach();
    }

    if ($request->has('alergias')) {
        $paciente->alergias()->sync(array_filter($request->alergias));
    } else {
        $paciente->alergias()->detach();
    }

    if ($request->has('enfermedades')) {
        $paciente->enfermedades()->sync(array_filter($request->enfermedades));
    } else {
        $paciente->enfermedades()->detach();
    }

    // Guardar los cambios en el paciente
    $paciente->save();

    // Redirigir al usuario a la vista de detalles del paciente
    return redirect()->route('pacientes.index', $paciente->id)->with('success', 'Paciente actualizado correctamente');
}


    public function destroy($paciente){
        $paciente = Paciente::find($paciente);
        $paciente ->delete();
        return redirect()->route('pacientes.index');
    }

}
