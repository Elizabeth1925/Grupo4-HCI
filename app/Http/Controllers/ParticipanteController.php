<?php

namespace App\Http\Controllers;

use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipanteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Participante::with('prueba');

        if ($request->filled('prueba_id')) {
            $query->where('prueba_id', $request->prueba_id);
        }

        if ($request->filled('q')) {
            $term = trim($request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('codigo', 'like', "%{$term}%")
                    ->orWhere('perfil', 'like', "%{$term}%")
                    ->orWhere('experiencia', 'like', "%{$term}%");
            });
        }

        $participantes = $query->orderBy('prueba_id', 'desc')->orderBy('codigo')->paginate(12)->withQueryString();
        $pruebas = PruebaUsabilidad::orderBy('nombre')->get();

        return view('participantes.index', compact('participantes', 'pruebas'));
    }

    public function create(Request $request)
    {
        $pruebas = PruebaUsabilidad::latest()->get();
        $selectedPruebaId = $request->query('prueba_id');

        return view('participantes.create', compact('pruebas', 'selectedPruebaId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateParticipante($request);
        $participante = Participante::create($validated);

        if ($request->boolean('redirect_to_prueba')) {
            return redirect()
                ->route('pruebas.show', $participante->prueba_id)
                ->with('success', 'Participante "' . $participante->codigo . '" agregado al plan de prueba.');
        }

        return redirect()
            ->route('participantes.index', ['prueba_id' => $participante->prueba_id])
            ->with('success', 'Participante registrado correctamente.');
    }

    public function edit(Participante $participante)
    {
        $pruebas = PruebaUsabilidad::latest()->get();

        return view('participantes.edit', compact('participante', 'pruebas'));
    }

    public function update(Request $request, Participante $participante)
    {
        $validated = $this->validateParticipante($request, $participante);
        $participante->update($validated);

        return redirect()
            ->route('participantes.index', ['prueba_id' => $participante->prueba_id])
            ->with('success', 'Participante actualizado correctamente.');
    }

    public function destroy(Participante $participante)
    {
        $pruebaId = $participante->prueba_id;
        $participante->delete();

        return redirect()
            ->route('participantes.index', ['prueba_id' => $pruebaId])
            ->with('success', 'Participante eliminado correctamente.');
    }

    protected function validateParticipante(Request $request, ?Participante $participante = null)
    {
        $uniqueCodigo = Rule::unique('participantes', 'codigo')
            ->where(function ($query) use ($request) {
                return $query->where('prueba_id', $request->input('prueba_id'));
            });

        if ($participante) {
            $uniqueCodigo->ignore($participante->id);
        }

        return $request->validate([
            'prueba_id' => ['required', 'integer', 'exists:pruebas_usabilidad,id'],
            'codigo' => ['required', 'string', 'max:10', $uniqueCodigo],
            'perfil' => ['required', 'string', 'max:255'],
            'experiencia' => ['nullable', 'string', 'max:255'],
            'edad' => ['nullable', 'integer', 'min:10', 'max:99'],
        ], [
            'prueba_id.required' => 'Selecciona el plan de prueba al que pertenece el participante.',
            'codigo.required' => 'Ingresa un código para el participante (ej. P1).',
            'codigo.unique' => 'Ya existe un participante con ese código en el plan de prueba seleccionado.',
            'perfil.required' => 'Describe el perfil del participante.',
            'edad.min' => 'La edad debe ser al menos 10 años.',
            'edad.max' => 'La edad no puede superar 99 años.',
        ]);
    }
}
