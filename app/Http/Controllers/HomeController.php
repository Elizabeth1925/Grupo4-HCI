<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\Hallazgo;
use App\Models\Observacion;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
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
            'sesiones' => Sesion::count(),
            'observaciones' => Observacion::count(),
            'hallazgos' => Hallazgo::count(),
            'aplicativos' => CatAplicativo::count(),
        ];

        $pruebasRecientes = PruebaUsabilidad::with(['metodo', 'estado', 'user'])
            ->withCount(['tareas', 'participantes', 'sesiones', 'hallazgos'])
            ->latest()
            ->take(5)
            ->get();

        $hallazgosRecientes = Hallazgo::with(['prueba', 'severidad', 'prioridad', 'estado'])
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact('stats', 'pruebasRecientes', 'hallazgosRecientes'));
    }
}
