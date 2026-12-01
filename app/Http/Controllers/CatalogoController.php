<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\CatEstadoHallazgo;
use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\CatPrioridad;
use App\Models\CatSeveridad;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    private const CATALOGOS = [
        'aplicativos' => [
            'model' => CatAplicativo::class,
            'table' => 'cat_aplicativos',
            'label' => 'Aplicativos',
            'max' => 100,
            'has_url' => true,
        ],
        'metodos' => [
            'model' => CatMetodo::class,
            'table' => 'cat_metodos',
            'label' => 'Métodos de Evaluación',
            'max' => 100,
            'has_url' => false,
        ],
        'estados-prueba' => [
            'model' => CatEstadoPrueba::class,
            'table' => 'cat_estados_prueba',
            'label' => 'Estados de Prueba',
            'max' => 50,
            'has_url' => false,
        ],
        'severidades' => [
            'model' => CatSeveridad::class,
            'table' => 'cat_severidades',
            'label' => 'Severidades',
            'max' => 20,
            'has_url' => false,
        ],
        'prioridades' => [
            'model' => CatPrioridad::class,
            'table' => 'cat_prioridades',
            'label' => 'Prioridades',
            'max' => 20,
            'has_url' => false,
        ],
        'estados-hallazgo' => [
            'model' => CatEstadoHallazgo::class,
            'table' => 'cat_estados_hallazgo',
            'label' => 'Estados de Hallazgo',
            'max' => 50,
            'has_url' => false,
        ],
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $tab = $request->query('tab', 'aplicativos');
        if (!array_key_exists($tab, self::CATALOGOS)) {
            $tab = 'aplicativos';
        }

        $catalogosData = [
            'aplicativos' => CatAplicativo::orderBy('id')->get(),
            'metodos' => CatMetodo::withCount('pruebasUsabilidad')->orderBy('id')->get(),
            'estados-prueba' => CatEstadoPrueba::withCount('pruebasUsabilidad')->orderBy('id')->get(),
            'severidades' => CatSeveridad::withCount(['hallazgos', 'observaciones'])->orderBy('id')->get(),
            'prioridades' => CatPrioridad::withCount('hallazgos')->orderBy('id')->get(),
            'estados-hallazgo' => CatEstadoHallazgo::withCount('hallazgos')->orderBy('id')->get(),
        ];

        return view('catalogos.index', [
            'catalogosMeta' => self::CATALOGOS,
            'catalogosData' => $catalogosData,
            'activeTab' => $tab,
        ]);
    }

    public function store(Request $request, $tipo)
    {
        abort_unless(array_key_exists($tipo, self::CATALOGOS), 404);
        $meta = self::CATALOGOS[$tipo];

        $rules = [
            'nombre' => ['required', 'string', 'max:' . $meta['max'], 'unique:' . $meta['table'] . ',nombre'],
        ];

        if ($meta['has_url']) {
            $rules['url'] = ['nullable', 'url', 'max:255'];
        }

        $validated = $request->validate($rules, [
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.unique' => 'Ya existe un registro con ese nombre en ' . $meta['label'] . '.',
            'url.url' => 'La URL debe tener un formato válido (ej. https://ejemplo.com).',
        ]);

        $modelClass = $meta['model'];
        $modelClass::create($validated);

        return redirect()
            ->route('catalogos.index', ['tab' => $tipo])
            ->with('success', 'Registro agregado correctamente en ' . $meta['label'] . '.');
    }

    public function destroy($tipo, $id)
    {
        abort_unless(array_key_exists($tipo, self::CATALOGOS), 404);
        $meta = self::CATALOGOS[$tipo];
        $modelClass = $meta['model'];

        $item = $modelClass::findOrFail($id);

        try {
            $item->delete();
        } catch (QueryException $e) {
            return redirect()
                ->route('catalogos.index', ['tab' => $tipo])
                ->with('error', 'No se puede eliminar "' . $item->nombre . '" porque está asociado a registros existentes.');
        }

        return redirect()
            ->route('catalogos.index', ['tab' => $tipo])
            ->with('success', 'Registro eliminado de ' . $meta['label'] . '.');
    }
}
