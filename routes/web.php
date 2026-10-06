<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('pages.home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/ai-assistant', [App\Http\Controllers\AiController::class, 'index'])->name('ai.index');
Route::post('/ai-assistant/analyze', [App\Http\Controllers\AiController::class, 'analyze'])->name('ai.analyze');
