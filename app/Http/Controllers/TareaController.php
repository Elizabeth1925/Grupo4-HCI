<?php

namespace App\Http\Controllers;

use App\Models\PruebaUsabilidad;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TareaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Tarea::with('prueba');

        if ($request->filled('prueba_id')) {
            $query->where('prueba_id', $request->prueba_id);
        }

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('codigo', 'like', "%{$term}%")
                    ->orWhere('nombre', 'like', "%{$term}%")
                    ->orWhere('escenario', 'like', "%{$term}%");
            });
        }

        $tareas = $query->orderBy('prueba_id', 'desc')->orderBy('codigo')->paginate(12)->withQueryString();
        $pruebas = PruebaUsabilidad::orderBy('nombre')->get();

        return view('tareas.index', compact('tareas', 'pruebas'));
    }

    public function create(Request $request)
    {
        $pruebas = PruebaUsabilidad::latest()->get();
        $selectedPruebaId = $request->query('prueba_id');

        return view('tareas.create', compact('pruebas', 'selectedPruebaId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTarea($request);
        $tarea = Tarea::create($validated);

        if ($request->boolean('redirect_to_prueba')) {
            return redirect()
                ->route('pruebas.show', $tarea->prueba_id)
                ->with('success', 'Tarea "' . $tarea->codigo . '" agregada al plan de prueba.');
        }

        return redirect()
            ->route('tareas.index', ['prueba_id' => $tarea->prueba_id])
            ->with('success', 'Tarea de usabilidad registrada correctamente.');
    }

    public function show(Tarea $tarea)
    {
        $tarea->load('prueba');

        return view('tareas.show', compact('tarea'));
    }

    public function edit(Tarea $tarea)
    {
        $pruebas = PruebaUsabilidad::latest()->get();

        return view('tareas.edit', compact('tarea', 'pruebas'));
    }

    public function update(Request $request, Tarea $tarea)
    {
        $validated = $this->validateTarea($request, $tarea);
        $tarea->update($validated);

        return redirect()
            ->route('tareas.show', $tarea)
            ->with('success', 'Tarea actualizada correctamente.');
    }

    public function destroy(Tarea $tarea)
    {
        $pruebaId = $tarea->prueba_id;
        $tarea->delete();

        return redirect()
            ->route('tareas.index', ['prueba_id' => $pruebaId])
            ->with('success', 'Tarea eliminada correctamente.');
    }

    protected function validateTarea(Request $request, ?Tarea $tarea = null)
    {
        $uniqueCodigo = Rule::unique('tareas', 'codigo')
            ->where(function ($query) use ($request) {
                return $query->where('prueba_id', $request->input('prueba_id'));
            });

        if ($tarea) {
            $uniqueCodigo->ignore($tarea->id);
        }

        return $request->validate([
            'prueba_id' => ['required', 'integer', 'exists:pruebas_usabilidad,id'],
            'codigo' => ['required', 'string', 'max:10', $uniqueCodigo],
            'nombre' => ['required', 'string', 'max:255'],
            'escenario' => ['required', 'string'],
            'resultado_esperado' => ['nullable', 'string'],
            'metrica_principal' => ['nullable', 'string', 'max:255'],
            'criterio_exito' => ['nullable', 'string', 'max:255'],
            'guion_texto' => ['nullable', 'string'],
            'pregunta_seguimiento' => ['nullable', 'string'],
        ], [
            'prueba_id.required' => 'Selecciona el plan de prueba al que pertenece la tarea.',
            'codigo.required' => 'Ingresa un código para la tarea (ej. T1).',
            'codigo.unique' => 'Ya existe una tarea con ese código en el plan de prueba seleccionado.',
            'nombre.required' => 'El nombre de la tarea es obligatorio.',
            'escenario.required' => 'Describe el escenario de la tarea para el usuario.',
        ]);
    }
}
