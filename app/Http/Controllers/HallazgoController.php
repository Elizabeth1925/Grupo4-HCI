<?php

namespace App\Http\Controllers;

use App\Models\CatEstadoHallazgo;
use App\Models\CatPrioridad;
use App\Models\CatSeveridad;
use App\Models\Hallazgo;
use App\Models\MarcoIhc;
use App\Models\Observacion;
use App\Models\PruebaUsabilidad;
use Illuminate\Http\Request;

class HallazgoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Hallazgo::with(['prueba', 'severidad', 'prioridad', 'estado', 'criterioIhc.marco']);

        if ($request->filled('prueba_id')) {
            $query->where('prueba_id', $request->prueba_id);
        }

        if ($request->filled('severidad_id')) {
            $query->where('severidad_id', $request->severidad_id);
        }

        if ($request->filled('prioridad_id')) {
            $query->where('prioridad_id', $request->prioridad_id);
        }

        if ($request->filled('estado_id')) {
            $query->where('estado_id', $request->estado_id);
        }

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('problema', 'like', "%{$term}%")
                    ->orWhere('evidencia', 'like', "%{$term}%")
                    ->orWhere('recomendacion', 'like', "%{$term}%");
            });
        }

        $hallazgos = $query->latest()->paginate(12)->withQueryString();
        $pruebas = PruebaUsabilidad::orderBy('nombre')->get();
        $severidades = CatSeveridad::orderBy('id')->get();
        $prioridades = CatPrioridad::orderBy('id')->get();
        $estados = CatEstadoHallazgo::orderBy('id')->get();

        return view('hallazgos.index', compact('hallazgos', 'pruebas', 'severidades', 'prioridades', 'estados'));
    }

    public function create(Request $request)
    {
        $pruebas = PruebaUsabilidad::latest()->get();
        $severidades = CatSeveridad::orderBy('id')->get();
        $prioridades = CatPrioridad::orderBy('id')->get();
        $estados = CatEstadoHallazgo::orderBy('id')->get();
        $marcosIhc = MarcoIhc::with('criterios')->orderBy('orden')->get();

        $prefill = [
            'prueba_id' => $request->query('prueba_id'),
            'severidad_id' => null,
            'problema' => null,
            'evidencia' => null,
            'recomendacion' => null,
        ];

        if ($request->filled('observacion_id')) {
            $obs = Observacion::with(['sesion.participante', 'sesion.tarea', 'sesion.aplicativo'])
                ->find($request->query('observacion_id'));

            if ($obs && $obs->sesion) {
                $prefill['prueba_id'] = $obs->sesion->prueba_id;
                $prefill['severidad_id'] = $obs->severidad_id;
                $prefill['problema'] = $obs->problema_detectado;
                $prefill['evidencia'] = sprintf(
                    'Sesión #%d (%s · %s · %s): %s. Tiempo: %ss, Errores: %d.',
                    $obs->sesion->id,
                    $obs->sesion->participante->codigo ?? 'P?',
                    $obs->sesion->tarea->codigo ?? 'T?',
                    $obs->sesion->aplicativo->nombre ?? 'App',
                    $obs->exito ?? 'N/A',
                    $obs->tiempo_seg ?? '-',
                    $obs->errores
                );
                $prefill['recomendacion'] = $obs->mejora_propuesta;
            }
        }

        return view('hallazgos.create', compact('pruebas', 'severidades', 'prioridades', 'estados', 'marcosIhc', 'prefill'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateHallazgo($request);
        $hallazgo = Hallazgo::create($validated);

        if ($request->boolean('redirect_to_prueba')) {
            return redirect()
                ->route('pruebas.show', $hallazgo->prueba_id)
                ->with('success', 'Hallazgo de usabilidad agregado al plan de prueba.');
        }

        return redirect()
            ->route('hallazgos.show', $hallazgo)
            ->with('success', 'Hallazgo de usabilidad registrado correctamente.');
    }

    public function show(Hallazgo $hallazgo)
    {
        $hallazgo->load(['prueba', 'severidad', 'prioridad', 'estado', 'criterioIhc.marco']);
        $estados = CatEstadoHallazgo::orderBy('id')->get();

        return view('hallazgos.show', compact('hallazgo', 'estados'));
    }

    public function edit(Hallazgo $hallazgo)
    {
        $pruebas = PruebaUsabilidad::latest()->get();
        $severidades = CatSeveridad::orderBy('id')->get();
        $prioridades = CatPrioridad::orderBy('id')->get();
        $estados = CatEstadoHallazgo::orderBy('id')->get();
        $marcosIhc = MarcoIhc::with('criterios')->orderBy('orden')->get();

        return view('hallazgos.edit', compact('hallazgo', 'pruebas', 'severidades', 'prioridades', 'estados', 'marcosIhc'));
    }

    public function update(Request $request, Hallazgo $hallazgo)
    {
        $validated = $this->validateHallazgo($request);
        $hallazgo->update($validated);

        return redirect()
            ->route('hallazgos.show', $hallazgo)
            ->with('success', 'Hallazgo actualizado correctamente.');
    }

    public function cambiarEstado(Request $request, Hallazgo $hallazgo)
    {
        $validated = $request->validate([
            'estado_id' => ['required', 'integer', 'exists:cat_estados_hallazgo,id'],
        ]);

        $hallazgo->update(['estado_id' => $validated['estado_id']]);
        $nuevoEstado = CatEstadoHallazgo::find($validated['estado_id'])->nombre ?? '';

        return back()->with('success', 'Estado del hallazgo actualizado a "' . $nuevoEstado . '".');
    }

    public function destroy(Hallazgo $hallazgo)
    {
        $pruebaId = $hallazgo->prueba_id;
        $hallazgo->delete();

        return redirect()
            ->route('hallazgos.index', ['prueba_id' => $pruebaId])
            ->with('success', 'Hallazgo eliminado correctamente.');
    }

    protected function validateHallazgo(Request $request)
    {
        return $request->validate([
            'prueba_id' => ['required', 'integer', 'exists:pruebas_usabilidad,id'],
            'severidad_id' => ['required', 'integer', 'exists:cat_severidades,id'],
            'prioridad_id' => ['required', 'integer', 'exists:cat_prioridades,id'],
            'estado_id' => ['required', 'integer', 'exists:cat_estados_hallazgo,id'],
            'criterio_ihc_id' => ['nullable', 'integer', 'exists:criterios_ihc,id'],
            'impacto_accesibilidad' => ['nullable', 'string', 'max:120'],
            'problema' => ['required', 'string', 'min:5'],
            'evidencia' => ['nullable', 'string'],
            'frecuencia' => ['nullable', 'string', 'max:20'],
            'recomendacion' => ['required', 'string', 'min:5'],
        ], [
            'prueba_id.required' => 'Selecciona el plan de prueba correspondiente.',
            'severidad_id.required' => 'Selecciona el nivel de severidad.',
            'prioridad_id.required' => 'Selecciona la prioridad de solución.',
            'estado_id.required' => 'Selecciona el estado inicial del hallazgo.',
            'problema.required' => 'Describe el problema de usabilidad detectado.',
            'problema.min' => 'La descripción del problema debe tener al menos 5 caracteres.',
            'recomendacion.required' => 'Indica una recomendación de mejora.',
            'recomendacion.min' => 'La recomendación debe tener al menos 5 caracteres.',
        ]);
    }
}
