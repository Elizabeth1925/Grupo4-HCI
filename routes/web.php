<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\HallazgoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ObservacionController;
use App\Http\Controllers\ParticipanteController;
use App\Http\Controllers\PruebaUsabilidadController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('pages.home');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Catálogos del sistema
    Route::get('/catalogos', [CatalogoController::class, 'index'])->name('catalogos.index');
    Route::post('/catalogos/{tipo}', [CatalogoController::class, 'store'])->name('catalogos.store');
    Route::delete('/catalogos/{tipo}/{id}', [CatalogoController::class, 'destroy'])->name('catalogos.destroy');

    // Sprint 3: Pruebas de Usabilidad, Tareas y Participantes
    Route::resource('pruebas', PruebaUsabilidadController::class)->parameters([
        'pruebas' => 'prueba',
    ]);
    Route::patch('/pruebas/{prueba}/estado', [PruebaUsabilidadController::class, 'cambiarEstado'])->name('pruebas.cambiar-estado');
    Route::get('/pruebas/{prueba}/dependencias', [PruebaUsabilidadController::class, 'dependencias'])->name('pruebas.dependencias');

    Route::resource('tareas', TareaController::class)->parameters([
        'tareas' => 'tarea',
    ]);
    Route::resource('participantes', ParticipanteController::class)
        ->except(['show'])
        ->parameters([
            'participantes' => 'participante',
        ]);

    // Sprint 4: Sesiones, Observaciones y Hallazgos
    Route::resource('sesiones', SesionController::class)
        ->except(['show'])
        ->parameters([
            'sesiones' => 'sesion',
        ]);
    Route::resource('observaciones', ObservacionController::class)->parameters([
        'observaciones' => 'observacion',
    ]);
    Route::resource('hallazgos', HallazgoController::class)->parameters([
        'hallazgos' => 'hallazgo',
    ]);
    Route::patch('/hallazgos/{hallazgo}/estado', [HallazgoController::class, 'cambiarEstado'])->name('hallazgos.cambiar-estado');

    // Asistente IA
    Route::get('/ai-assistant', [AiController::class, 'index'])->name('ai.index');
    Route::post('/ai-assistant/analyze', [AiController::class, 'analyze'])->name('ai.analyze');
});
