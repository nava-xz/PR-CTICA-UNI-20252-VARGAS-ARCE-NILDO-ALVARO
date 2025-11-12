<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AsistenciaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ✅ Ruta de Asistencia
    Route::get('/asistencia', [AsistenciaController::class, 'index'])->name('asistencia');

    // ✅ Ruta para eventos del calendario
    Route::get('/asistencia/eventos', [AsistenciaController::class, 'getEventos'])->name('asistencia.eventos');

    // Info
    Route::get('/info', function () {
        return view('info');
    })->name('info');
});

require __DIR__.'/auth.php';
