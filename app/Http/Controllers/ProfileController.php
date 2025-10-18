<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function uploadProfilePhoto(Request $request)
    {
        // Validar el archivo
        $request->validate([
            'profile_photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Obtener el archivo
        $file = $request->file('profile_photo');

        // Generar un nombre único para el archivo
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

        // Guardar el archivo en el disco 'public'
        Storage::disk('public')->put("profile_photos/{$fileName}", file_get_contents($file));

        // Retornar la ruta del archivo
        return response()->json(['path' => "profile_photos/{$fileName}"]);
    }
}

