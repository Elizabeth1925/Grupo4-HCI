<?php

namespace App\Http\Controllers;

use App\Models\CatEstadoHallazgo;
use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\PruebaUsabilidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PruebaUsabilidadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = PruebaUsabilidad::with(['user', 'metodo', 'estado'])
            ->withCount(['tareas', 'participantes', 'sesiones', 'hallazgos']);

        if ($request->filled('estado_id')) {
            $query->where('estado_id', $request->estado_id);
        }

        if ($request->filled('metodo_id')) {
            $query->where('metodo_id', $request->metodo_id);
        }

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('nombre', 'like', "%{$term}%")
                    ->orWhere('producto', 'like', "%{$term}%")
                    ->orWhere('modulo', 'like', "%{$term}%");
            });
        }

        $pruebas = $query->latest()->paginate(10)->withQueryString();
        $metodos = CatMetodo::orderBy('nombre')->get();
        $estados = CatEstadoPrueba::orderBy('id')->get();

        return view('pruebas.index', compact('pruebas', 'metodos', 'estados'));
    }

    public function create()
    {
        $metodos = CatMetodo::orderBy('nombre')->get();
        $estados = CatEstadoPrueba::orderBy('id')->get();

        return view('pruebas.create', compact('metodos', 'estados'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePrueba($request);
        $validated['user_id'] = Auth::id();

        $prueba = PruebaUsabilidad::create($validated);

        return redirect()
            ->route('pruebas.show', $prueba)
            ->with('success', 'Plan de prueba de usabilidad creado correctamente.');
    }

    public function show(PruebaUsabilidad $prueba)
    {
        $prueba->load([
            'user',
            'metodo',
            'estado',
            'tareas' => function ($query) {
                $query->orderBy('codigo');
            },
            'participantes' => function ($query) {
                $query->orderBy('codigo');
            },
            'sesiones' => function ($query) {
                $query->with(['participante', 'tarea', 'aplicativo', 'observacion.severidad'])
                    ->latest('fecha_sesion')
                    ->latest('id');
            },
            'hallazgos' => function ($query) {
                $query->with(['severidad', 'prioridad', 'estado'])->latest();
            },
        ])->loadCount(['sesiones', 'hallazgos']);

        $estadosPrueba = CatEstadoPrueba::orderBy('id')->get();
        $estadosHallazgo = CatEstadoHallazgo::orderBy('id')->get();

        return view('pruebas.show', compact('prueba', 'estadosPrueba', 'estadosHallazgo'));
    }

    public function edit(PruebaUsabilidad $prueba)
    {
        $metodos = CatMetodo::orderBy('nombre')->get();
        $estados = CatEstadoPrueba::orderBy('id')->get();

        return view('pruebas.edit', compact('prueba', 'metodos', 'estados'));
    }

    public function update(Request $request, PruebaUsabilidad $prueba)
    {
        $validated = $this->validatePrueba($request);
        $prueba->update($validated);

        return redirect()
            ->route('pruebas.show', $prueba)
            ->with('success', 'Plan de prueba actualizado correctamente.');
    }

    public function cambiarEstado(Request $request, PruebaUsabilidad $prueba)
    {
        $validated = $request->validate([
            'estado_id' => ['required', 'integer', 'exists:cat_estados_prueba,id'],
        ]);

        $prueba->update(['estado_id' => $validated['estado_id']]);
        $nuevoEstado = CatEstadoPrueba::find($validated['estado_id'])->nombre ?? '';

        return back()->with('success', 'Estado del plan actualizado a "' . $nuevoEstado . '".');
    }

    public function dependencias(PruebaUsabilidad $prueba)
    {
        return response()->json([
            'participantes' => $prueba->participantes()
                ->orderBy('codigo')
                ->get(['id', 'codigo', 'perfil']),
            'tareas' => $prueba->tareas()
                ->orderBy('codigo')
                ->get(['id', 'codigo', 'nombre']),
        ]);
    }

    public function destroy(PruebaUsabilidad $prueba)
    {
        $prueba->delete();

        return redirect()
            ->route('pruebas.index')
            ->with('success', 'Plan de prueba eliminado correctamente.');
    }

    protected function validatePrueba(Request $request)
    {
        return $request->validate([
            'metodo_id' => ['required', 'integer', 'exists:cat_metodos,id'],
            'estado_id' => ['required', 'integer', 'exists:cat_estados_prueba,id'],
            'nombre' => ['required', 'string', 'max:255'],
            'producto' => ['required', 'string', 'max:255'],
            'modulo' => ['nullable', 'string', 'max:255'],
            'objetivo' => ['required', 'string', 'min:10'],
            'perfil_usuarios' => ['nullable', 'string'],
            'fecha' => ['nullable', 'date'],
            'lugar' => ['nullable', 'string', 'max:255'],
            'duracion' => ['nullable', 'string', 'max:100'],
        ], [
            'metodo_id.required' => 'Selecciona un método de evaluación.',
            'estado_id.required' => 'Selecciona el estado de la prueba.',
            'nombre.required' => 'El nombre del plan de prueba es obligatorio.',
            'producto.required' => 'El nombre del producto o sistema evaluado es obligatorio.',
            'objetivo.required' => 'Describe el objetivo de la prueba.',
            'objetivo.min' => 'El objetivo debe tener al menos 10 caracteres.',
        ]);
    }
}
