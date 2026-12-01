<?php

use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\EvaluacionInterfazController;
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
    Route::get('/home/matriz-csv', [HomeController::class, 'exportMatrizCsv'])->name('home.matriz-csv');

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

    // Sprint 5: Asistente IA de Sprint Backlog (conectado a BD + Historial + Exportación + Monday)
    Route::get('/ai-assistant', [AiController::class, 'index'])->name('ai.index');
    Route::post('/ai-assistant/analyze', [AiController::class, 'analyze'])->name('ai.analyze');
    Route::post('/ai-assistant/backlog/generate', [AiController::class, 'generateBacklog'])->name('ai.backlog.generate');
    Route::post('/ai-assistant/backlog/history', [AiController::class, 'saveHistory'])->name('ai.backlog.history.store');
    Route::get('/ai-assistant/backlog/history/{history}', [AiController::class, 'loadHistory'])->name('ai.backlog.history.show');
    Route::delete('/ai-assistant/backlog/history/{history}', [AiController::class, 'deleteHistory'])->name('ai.backlog.history.destroy');
    Route::post('/ai-assistant/backlog/export-md', [AiController::class, 'exportMarkdown'])->name('ai.backlog.export-md');
    Route::post('/ai-assistant/backlog/preview-pdf', [AiController::class, 'previewPdf'])->name('ai.backlog.preview-pdf');
    Route::post('/ai-assistant/backlog/monday', [AiController::class, 'publishMonday'])->name('ai.backlog.monday');

    // Evaluador Integral IHC (URL + 8 Marcos IHC + Inclusión Discapacidades + Prototipo IA)
    Route::get('/evaluador', [EvaluacionInterfazController::class, 'index'])->name('evaluador.index');
    Route::get('/evaluador/crear', [EvaluacionInterfazController::class, 'create'])->name('evaluador.create');
    Route::get('/evaluador/captura-imagen/{filename}', [EvaluacionInterfazController::class, 'mostrarCaptura'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('evaluador.captura-imagen');
    Route::post('/evaluador/sugerir-plan', [EvaluacionInterfazController::class, 'sugerirPlan'])->name('evaluador.sugerir-plan');
    Route::post('/evaluador', [EvaluacionInterfazController::class, 'store'])->name('evaluador.store');
    Route::get('/evaluador/{evaluacion}', [EvaluacionInterfazController::class, 'show'])->name('evaluador.show');
    Route::patch('/evaluador/{evaluacion}/criterios', [EvaluacionInterfazController::class, 'updateCriterios'])->name('evaluador.criterios.update');
    Route::post('/evaluador/{evaluacion}/prototipo', [EvaluacionInterfazController::class, 'generatePrototipo'])->name('evaluador.prototipo.generate');
    Route::get('/evaluador/{evaluacion}/prototipo/descargar', [EvaluacionInterfazController::class, 'downloadPrototipo'])->name('evaluador.prototipo.download');
    Route::post('/evaluador/{evaluacion}/sincronizar-hallazgos', [EvaluacionInterfazController::class, 'syncHallazgos'])->name('evaluador.hallazgos.sync');
    Route::get('/evaluador/{evaluacion}/reporte', [EvaluacionInterfazController::class, 'reporte'])->name('evaluador.reporte');
    Route::get('/evaluador/{evaluacion}/exportar-csv', [EvaluacionInterfazController::class, 'exportCsv'])->name('evaluador.exportar-csv');
    Route::delete('/evaluador/{evaluacion}', [EvaluacionInterfazController::class, 'destroy'])->name('evaluador.destroy');

    // Sprint 5: Módulo de Administración (solo rol admin)
    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('usuarios', UserManagementController::class)
            ->except(['show'])
            ->parameters(['usuarios' => 'usuario']);
        Route::patch('/usuarios/{usuario}/rol', [UserManagementController::class, 'cambiarRol'])->name('usuarios.cambiar-rol');
    });
});
