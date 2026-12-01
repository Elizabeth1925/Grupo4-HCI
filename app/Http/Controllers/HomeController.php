<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\Hallazgo;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Tarea;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'pruebas' => PruebaUsabilidad::count(),
            'tareas' => Tarea::count(),
            'participantes' => Participante::count(),
            'aplicativos' => CatAplicativo::count(),
            'hallazgos' => Hallazgo::count(),
        ];

        $pruebasRecientes = PruebaUsabilidad::with(['metodo', 'estado', 'user'])
            ->withCount(['tareas', 'participantes'])
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact('stats', 'pruebasRecientes'));
    }
}
