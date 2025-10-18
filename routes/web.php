<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MedicosController;
use App\Http\Controllers\PacientesController;
use App\Http\Controllers\AlergiasController;
use App\Http\Controllers\EnfermedadesController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/gene', [HomeController::class, 'contact']);


//RUTAS PARA MEDICOS
Route::get('/medicos', [MedicosController::class, 'index'])->name('medicos.index');
Route::get('/medicos/create', [MedicosController::class, 'create']);
Route::post('/medicos', [MedicosController::class, 'store'])->name('medicos.store');
Route::get('/medicos/{medico}', [MedicosController::class, 'show'])->name('medicos.show');
Route::get('/medicos/{medico}/edit', [MedicosController::class, 'edit'])->name('medicos.edit');
Route::put('/medicos/{medico}', [MedicosController::class, 'update'])->name('medicos.update');
Route::delete('/medicos/{medico}', [MedicosController::class, 'destroy']);

//RUTAS PARA PACIENTES
Route::get('/pacientes', [PacientesController::class, 'index'])->name('pacientes.index');
Route::get('/pacientes/create', [PacientesController::class, 'create']);
Route::post('/pacientes', [PacientesController::class, 'store'])->name('pacientes.store');
Route::get('/pacientes/{paciente}', [PacientesController::class, 'show'])->name('pacientes.show');
Route::get('/pacientes/{paciente}/pdf', [PacientesController::class, 'generatePDF'])->name('pacientes.pdf');
Route::get('pacientes/{id}/edit', [PacientesController::class, 'edit'])->name('pacientes.edit');
Route::put('pacientes/{paciente}', [PacientesController::class, 'update'])->name('pacientes.update');
Route::delete('/pacientes/{paciente}', [PacientesController::class, 'destroy']);


//RUTAS PARA ALERGIAS
Route::get('/alergias', [AlergiasController::class, 'index'])->name('alergias.index');
Route::get('/alergias/create', [AlergiasController::class, 'create']);
Route::post('/alergias', [AlergiasController::class, 'store'])->name('alergias.store');
Route::get('/alergias/{alergia}', [AlergiasController::class, 'show'])->name('alergias.show');
Route::get('/alergias/{alergia}/edit', [AlergiasController::class, 'edit'])->name('alergias.edit');
Route::put('/alergias/{alergia}', [AlergiasController::class, 'update'])->name('alergias.update');
Route::delete('/alergias/{alergia}', [AlergiasController::class, 'destroy']);

//RUTAS PARA ENFERMEDADES
Route::get('/enfermedades', [EnfermedadesController::class, 'index'])->name('enfermedades.index');
Route::get('/enfermedades/create', [EnfermedadesController::class, 'create']);
Route::post('/enfermedades', [EnfermedadesController::class, 'store'])->name('enfermedades.store');
Route::get('/enfermedades/{enfermedad}', [EnfermedadesController::class, 'show'])->name('enfermedades.show');
Route::get('/enfermedades/{enfermedad}/edit', [EnfermedadesController::class, 'edit'])->name('enfermedades.edit');
Route::put('/enfermedades/{enfermedad}', [EnfermedadesController::class, 'update'])->name('enfermedades.update');
Route::delete('/enfermedades/{enfermedad}', [EnfermedadesController::class, 'destroy']);