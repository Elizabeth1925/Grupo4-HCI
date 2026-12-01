<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class SesionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Sesion::with(['prueba', 'participante', 'tarea', 'aplicativo', 'observacion.severidad']);

        if ($request->filled('prueba_id')) {
            $query->where('prueba_id', $request->prueba_id);
        }

        if ($request->filled('aplicativo_id')) {
            $query->where('aplicativo_id', $request->aplicativo_id);
        }

        if ($request->filled('participante_id')) {
            $query->where('participante_id', $request->participante_id);
        }

        if ($request->filled('tarea_id')) {
            $query->where('tarea_id', $request->tarea_id);
        }

        if ($request->input('estado_obs') === 'con') {
            $query->has('observacion');
        } elseif ($request->input('estado_obs') === 'sin') {
            $query->doesntHave('observacion');
        }

        $sesiones = $query->latest('fecha_sesion')->latest('id')->paginate(12)->withQueryString();
        $pruebas = PruebaUsabilidad::orderBy('nombre')->get();
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $participantes = Participante::with('prueba')->orderBy('codigo')->get();
        $tareas = Tarea::with('prueba')->orderBy('codigo')->get();

        return view('sesiones.index', compact('sesiones', 'pruebas', 'aplicativos', 'participantes', 'tareas'));
    }

    public function create(Request $request)
    {
        $pruebas = PruebaUsabilidad::with(['participantes', 'tareas'])->latest()->get();
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $selectedPruebaId = old('prueba_id', $request->query('prueba_id'));

        $participantes = $selectedPruebaId
            ? Participante::where('prueba_id', $selectedPruebaId)->orderBy('codigo')->get()
            : collect();

        $tareas = $selectedPruebaId
            ? Tarea::where('prueba_id', $selectedPruebaId)->orderBy('codigo')->get()
            : collect();

        $defaultModerador = Auth::user()->name;

        return view('sesiones.create', compact(
            'pruebas',
            'aplicativos',
            'participantes',
            'tareas',
            'selectedPruebaId',
            'defaultModerador'
        ));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSesion($request);
        if (empty($validated['moderador'])) {
            $validated['moderador'] = Auth::user()->name;
        }

        $sesion = Sesion::create($validated);

        if ($request->boolean('redirect_to_observacion')) {
            return redirect()
                ->route('observaciones.create', ['sesion_id' => $sesion->id])
                ->with('success', 'Sesión registrada. Ahora puedes capturar su observación de usabilidad.');
        }

        if ($request->boolean('redirect_to_prueba')) {
            return redirect()
                ->route('pruebas.show', $sesion->prueba_id)
                ->with('success', 'Sesión registrada correctamente en el plan de prueba.');
        }

        return redirect()
            ->route('sesiones.index', ['prueba_id' => $sesion->prueba_id])
            ->with('success', 'Sesión de prueba registrada correctamente.');
    }

    public function edit(Sesion $sesion)
    {
        $pruebas = PruebaUsabilidad::latest()->get();
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $selectedPruebaId = old('prueba_id', $sesion->prueba_id);

        $participantes = Participante::where('prueba_id', $selectedPruebaId)->orderBy('codigo')->get();
        $tareas = Tarea::where('prueba_id', $selectedPruebaId)->orderBy('codigo')->get();

        return view('sesiones.edit', compact('sesion', 'pruebas', 'aplicativos', 'participantes', 'tareas', 'selectedPruebaId'));
    }

    public function update(Request $request, Sesion $sesion)
    {
        $validated = $this->validateSesion($request, $sesion);
        $sesion->update($validated);

        return redirect()
            ->route('sesiones.index', ['prueba_id' => $sesion->prueba_id])
            ->with('success', 'Sesión actualizada correctamente.');
    }

    public function destroy(Sesion $sesion)
    {
        $pruebaId = $sesion->prueba_id;
        $sesion->delete();

        return redirect()
            ->route('sesiones.index', ['prueba_id' => $pruebaId])
            ->with('success', 'Sesión eliminada correctamente.');
    }

    protected function validateSesion(Request $request, ?Sesion $sesion = null)
    {
        $pruebaId = $request->input('prueba_id');

        $uniqueCombinacion = Rule::unique('sesiones', 'tarea_id')
            ->where(function ($query) use ($request) {
                return $query
                    ->where('participante_id', $request->input('participante_id'))
                    ->where('aplicativo_id', $request->input('aplicativo_id'));
            });

        if ($sesion) {
            $uniqueCombinacion->ignore($sesion->id);
        }

        return $request->validate([
            'prueba_id' => ['required', 'integer', 'exists:pruebas_usabilidad,id'],
            'participante_id' => [
                'required',
                'integer',
                Rule::exists('participantes', 'id')->where('prueba_id', $pruebaId),
            ],
            'tarea_id' => [
                'required',
                'integer',
                Rule::exists('tareas', 'id')->where('prueba_id', $pruebaId),
                $uniqueCombinacion,
            ],
            'aplicativo_id' => ['required', 'integer', 'exists:cat_aplicativos,id'],
            'fecha_sesion' => ['required', 'date'],
            'moderador' => ['nullable', 'string', 'max:255'],
        ], [
            'prueba_id.required' => 'Selecciona un plan de prueba.',
            'participante_id.required' => 'Selecciona un participante.',
            'participante_id.exists' => 'El participante seleccionado no pertenece a ese plan de prueba.',
            'tarea_id.required' => 'Selecciona la tarea a evaluar.',
            'tarea_id.exists' => 'La tarea seleccionada no pertenece a ese plan de prueba.',
            'tarea_id.unique' => 'Este participante ya tiene una sesión registrada para esa tarea en el aplicativo elegido.',
            'aplicativo_id.required' => 'Selecciona el aplicativo evaluado.',
            'fecha_sesion.required' => 'Indica la fecha y hora de la sesión.',
        ]);
    }
}
