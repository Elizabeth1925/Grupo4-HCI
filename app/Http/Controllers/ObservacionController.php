<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\CatSeveridad;
use App\Models\Observacion;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ObservacionController extends Controller
{
    public const EXITO_OPTIONS = [
        'Sí, sin ayuda',
        'Sí, con poca ayuda',
        'Sí, con mucha ayuda',
        'No completó',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Observacion::with([
            'sesion.prueba',
            'sesion.participante',
            'sesion.tarea',
            'sesion.aplicativo',
            'severidad',
        ]);

        if ($request->filled('prueba_id')) {
            $pruebaId = $request->prueba_id;
            $query->whereHas('sesion', function ($sub) use ($pruebaId) {
                $sub->where('prueba_id', $pruebaId);
            });
        }

        if ($request->filled('aplicativo_id')) {
            $aplicativoId = $request->aplicativo_id;
            $query->whereHas('sesion', function ($sub) use ($aplicativoId) {
                $sub->where('aplicativo_id', $aplicativoId);
            });
        }

        if ($request->filled('severidad_id')) {
            $query->where('severidad_id', $request->severidad_id);
        }

        if ($request->filled('exito')) {
            $query->where('exito', $request->exito);
        }

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('comentarios', 'like', "%{$term}%")
                    ->orWhere('problema_detectado', 'like', "%{$term}%")
                    ->orWhere('mejora_propuesta', 'like', "%{$term}%");
            });
        }

        $resumenQuery = clone $query;
        $resumen = [
            'total' => $resumenQuery->count(),
            'tiempo_promedio' => round((float) (clone $query)->avg('tiempo_seg'), 1),
            'errores_totales' => (int) (clone $query)->sum('errores'),
            'satisfaccion_promedio' => round((float) (clone $query)->avg('satisfaccion'), 2),
        ];

        $observaciones = $query->latest()->paginate(12)->withQueryString();
        $pruebas = PruebaUsabilidad::orderBy('nombre')->get();
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $severidades = CatSeveridad::orderBy('id')->get();
        $exitoOptions = self::EXITO_OPTIONS;

        return view('observaciones.index', compact(
            'observaciones',
            'resumen',
            'pruebas',
            'aplicativos',
            'severidades',
            'exitoOptions'
        ));
    }

    public function create(Request $request)
    {
        $sesiones = Sesion::with(['prueba', 'participante', 'tarea', 'aplicativo'])
            ->doesntHave('observacion')
            ->latest('id')
            ->get();

        $severidades = CatSeveridad::orderBy('id')->get();
        $exitoOptions = self::EXITO_OPTIONS;
        $selectedSesionId = old('sesion_id', $request->query('sesion_id'));

        return view('observaciones.create', compact('sesiones', 'severidades', 'exitoOptions', 'selectedSesionId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateObservacion($request);
        $observacion = Observacion::create($validated);

        return redirect()
            ->route('observaciones.show', $observacion)
            ->with('success', 'Observación de usabilidad registrada correctamente.');
    }

    public function show(Observacion $observacion)
    {
        $observacion->load([
            'sesion.prueba',
            'sesion.participante',
            'sesion.tarea',
            'sesion.aplicativo',
            'severidad',
        ]);

        return view('observaciones.show', compact('observacion'));
    }

    public function edit(Observacion $observacion)
    {
        $sesiones = Sesion::with(['prueba', 'participante', 'tarea', 'aplicativo'])
            ->where(function ($query) use ($observacion) {
                $query->doesntHave('observacion')
                    ->orWhere('id', $observacion->sesion_id);
            })
            ->latest('id')
            ->get();

        $severidades = CatSeveridad::orderBy('id')->get();
        $exitoOptions = self::EXITO_OPTIONS;

        return view('observaciones.edit', compact('observacion', 'sesiones', 'severidades', 'exitoOptions'));
    }

    public function update(Request $request, Observacion $observacion)
    {
        $validated = $this->validateObservacion($request, $observacion);
        $observacion->update($validated);

        return redirect()
            ->route('observaciones.show', $observacion)
            ->with('success', 'Observación actualizada correctamente.');
    }

    public function destroy(Observacion $observacion)
    {
        $observacion->delete();

        return redirect()
            ->route('observaciones.index')
            ->with('success', 'Observación eliminada correctamente.');
    }

    protected function validateObservacion(Request $request, ?Observacion $observacion = null)
    {
        $uniqueSesion = Rule::unique('observaciones', 'sesion_id');
        if ($observacion) {
            $uniqueSesion->ignore($observacion->id);
        }

        return $request->validate([
            'sesion_id' => ['required', 'integer', 'exists:sesiones,id', $uniqueSesion],
            'severidad_id' => ['nullable', 'integer', 'exists:cat_severidades,id'],
            'exito' => ['required', Rule::in(self::EXITO_OPTIONS)],
            'eficacia' => ['required', 'integer', 'min:0', 'max:3'],
            'eficiencia' => ['nullable', 'integer', 'min:1', 'max:4'],
            'satisfaccion' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'tiempo_seg' => ['nullable', 'integer', 'min:0', 'max:86400'],
            'errores' => ['required', 'integer', 'min:0', 'max:999'],
            'comentarios' => ['nullable', 'string'],
            'problema_detectado' => ['nullable', 'string'],
            'mejora_propuesta' => ['nullable', 'string'],
        ], [
            'sesion_id.required' => 'Selecciona la sesión evaluada.',
            'sesion_id.unique' => 'Esa sesión ya tiene una observación registrada (relación 1 a 1).',
            'exito.required' => 'Selecciona el nivel de éxito alcanzado en la tarea.',
            'eficacia.required' => 'Indica la eficacia en escala de 0 a 3.',
            'eficacia.min' => 'La eficacia debe estar entre 0 y 3.',
            'eficacia.max' => 'La eficacia debe estar entre 0 y 3.',
            'eficiencia.min' => 'La eficiencia debe estar entre 1 y 4.',
            'eficiencia.max' => 'La eficiencia debe estar entre 1 y 4.',
            'satisfaccion.min' => 'La satisfacción debe estar en escala Likert de 1.0 a 5.0.',
            'satisfaccion.max' => 'La satisfacción debe estar en escala Likert de 1.0 a 5.0.',
            'errores.required' => 'Indica el número de errores cometidos (0 si no hubo).',
        ]);
    }
}
