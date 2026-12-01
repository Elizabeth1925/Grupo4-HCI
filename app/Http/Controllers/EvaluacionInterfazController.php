<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\CatEstadoHallazgo;
use App\Models\CatEstadoPrueba;
use App\Models\CatMetodo;
use App\Models\CatPrioridad;
use App\Models\CatSeveridad;
use App\Models\EvaluacionCriterio;
use App\Models\EvaluacionInterfaz;
use App\Models\Hallazgo;
use App\Models\MarcoIhc;
use App\Models\PruebaUsabilidad;
use App\Models\Tarea;
use App\Services\GeminiService;
use App\Services\InterfaceEvaluatorService;
use Database\Seeders\CatalogoSeeder;
use Database\Seeders\MarcoIhcSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EvaluacionInterfazController extends Controller
{
    protected $evaluator;
    protected $gemini;

    public function __construct(InterfaceEvaluatorService $evaluator, GeminiService $gemini)
    {
        $this->middleware('auth');
        $this->evaluator = $evaluator;
        $this->gemini = $gemini;
    }

    protected function ensureMarcosExist(): void
    {
        if (MarcoIhc::count() === 0) {
            (new MarcoIhcSeeder())->run();
        }
    }

    public function index()
    {
        $this->ensureMarcosExist();

        $evaluaciones = EvaluacionInterfaz::with(['prueba', 'aplicativo', 'user'])
            ->withCount('criteriosEvaluados')
            ->latest()
            ->paginate(10);

        $marcos = MarcoIhc::withCount('criterios')->orderBy('orden')->get();
        $pruebas = PruebaUsabilidad::orderByDesc('id')->get(['id', 'nombre', 'producto']);
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $geminiConfigured = $this->gemini->hasValidKey();

        return view('evaluador.index', compact(
            'evaluaciones',
            'marcos',
            'pruebas',
            'aplicativos',
            'geminiConfigured'
        ));
    }

    public function create(Request $request)
    {
        $this->ensureMarcosExist();

        $marcos = MarcoIhc::with('criterios')->orderBy('orden')->get();
        $pruebas = PruebaUsabilidad::withCount('tareas')->orderByDesc('id')->get();
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $geminiConfigured = $this->gemini->hasValidKey();

        $prefillUrl = $request->query('url', '');
        $prefillPrueba = $request->query('prueba_id', '');

        return view('evaluador.create', compact(
            'marcos',
            'pruebas',
            'aplicativos',
            'geminiConfigured',
            'prefillUrl',
            'prefillPrueba'
        ));
    }

    protected function saveScreenshotFromDataOrFile($uploadedFile, ?string $base64Data): ?string
    {
        $dir = storage_path('app/capturas');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        if ($uploadedFile && $uploadedFile->isValid()) {
            $ext = strtolower($uploadedFile->getClientOriginalExtension() ?: 'png');
            if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp'], true)) {
                return null;
            }
            $name = 'cap_' . Str::uuid() . '.' . $ext;
            $uploadedFile->move($dir, $name);
            return $name;
        }

        if (is_string($base64Data) && preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', trim($base64Data), $m)) {
            $ext = strtolower($m[1]) === 'jpeg' ? 'jpg' : strtolower($m[1]);
            $binary = base64_decode($m[2], true);
            if ($binary !== false && strlen($binary) <= 5 * 1024 * 1024) {
                $name = 'cap_' . Str::uuid() . '.' . $ext;
                file_put_contents($dir . DIRECTORY_SEPARATOR . $name, $binary);
                return $name;
            }
        }

        return null;
    }

    protected function extractPantallasInput(Request $request, string $fallbackUrl): array
    {
        $rawPantallas = $request->input('pantallas', []);
        if (!is_array($rawPantallas)) {
            return [];
        }

        $result = [];
        foreach ($rawPantallas as $idx => $p) {
            if (!is_array($p)) {
                continue;
            }
            $nombre = trim((string) ($p['nombre'] ?? ''));
            $pUrl = trim((string) ($p['url'] ?? '')) ?: $fallbackUrl;
            $notas = trim((string) ($p['notas'] ?? ''));
            $html = is_string($p['html'] ?? null) ? trim($p['html']) : '';

            $htmlFile = $request->file("pantallas.{$idx}.html_file");
            if ($html === '' && $htmlFile && $htmlFile->isValid()) {
                $contents = @file_get_contents($htmlFile->getRealPath());
                if (is_string($contents)) {
                    $html = trim($contents);
                }
            }

            $screenshotFile = $request->file("pantallas.{$idx}.screenshot_file");
            $screenshotData = is_string($p['screenshot_data'] ?? null) ? $p['screenshot_data'] : null;
            $savedScreenshot = $this->saveScreenshotFromDataOrFile($screenshotFile, $screenshotData);

            if ($nombre === '' && $html === '' && !$savedScreenshot && $notas === '') {
                continue;
            }

            $result[] = [
                'nombre' => $nombre ?: ('Pantalla ' . (count($result) + 1)),
                'url' => $pUrl,
                'html' => $html !== '' ? mb_substr($html, 0, 1500000) : null,
                'screenshot_file' => $savedScreenshot,
                'notas' => $notas,
            ];
        }

        return $result;
    }

    public function mostrarCaptura(string $filename)
    {
        $safe = basename($filename);
        $path = storage_path('app/capturas/' . $safe);
        if (!is_file($path)) {
            abort(404);
        }

        return response()->file($path);
    }

    protected function extractRawHtml(Request $request): ?string
    {
        if ($request->hasFile('html_archivo') && $request->file('html_archivo')->isValid()) {
            $contents = @file_get_contents($request->file('html_archivo')->getRealPath());
            if (is_string($contents) && trim($contents) !== '') {
                return mb_substr($contents, 0, 1500000);
            }
        }

        $pasted = $request->input('html_renderizado');
        if (is_string($pasted) && trim($pasted) !== '') {
            return mb_substr($pasted, 0, 1500000);
        }

        return null;
    }

    public function sugerirPlan(Request $request)
    {
        $validated = $request->validate([
            'url_evaluada' => ['required', 'url', 'max:500'],
            'contexto_usuario' => ['nullable', 'string', 'max:2000'],
            'html_renderizado' => ['nullable', 'string'],
            'html_archivo' => ['nullable', 'file', 'max:4096'],
        ], [
            'url_evaluada.required' => 'Ingresa primero un enlace válido para inspeccionar.',
            'url_evaluada.url' => 'El enlace debe comenzar con http:// o https://.',
        ]);

        $rawHtml = $this->extractRawHtml($request);

        $draft = $this->evaluator->suggestStudyPlan(
            $validated['url_evaluada'],
            $validated['contexto_usuario'] ?? null,
            $rawHtml
        );

        return response()->json($draft);
    }

    public function store(Request $request)
    {
        $this->ensureMarcosExist();
        if (CatMetodo::count() === 0 || CatEstadoPrueba::count() === 0) {
            (new CatalogoSeeder())->run();
        }

        $validated = $request->validate([
            'modo_evaluacion' => ['nullable', 'string', 'in:rapido,estudio_completo'],
            'alcance_evaluacion' => ['nullable', 'string', 'in:principales,todas'],
            'titulo' => ['required', 'string', 'min:3', 'max:180'],
            'url_evaluada' => ['required', 'url', 'max:500'],
            'producto' => ['nullable', 'string', 'max:150'],
            'objetivo_plan' => ['nullable', 'string', 'max:1000'],
            'prueba_id' => ['nullable', 'integer', 'exists:pruebas_usabilidad,id'],
            'aplicativo_id' => ['nullable', 'integer', 'exists:cat_aplicativos,id'],
            'contexto_usuario' => ['nullable', 'string', 'max:2000'],
            'html_renderizado' => ['nullable', 'string'],
            'html_archivo' => ['nullable', 'file', 'max:4096'],
            'generar_prototipo' => ['nullable', 'boolean'],
            'pantallas' => ['nullable', 'array', 'max:12'],
            'pantallas.*.nombre' => ['nullable', 'string', 'max:100'],
            'pantallas.*.url' => ['nullable', 'string', 'max:500'],
            'pantallas.*.html' => ['nullable', 'string'],
            'pantallas.*.notas' => ['nullable', 'string', 'max:600'],
            'pantallas.*.html_file' => ['nullable', 'file', 'max:4096'],
            'pantallas.*.screenshot_file' => ['nullable', 'image', 'max:5120'],
            'pantallas.*.screenshot_data' => ['nullable', 'string'],
            'tareas_sugeridas' => ['nullable', 'array'],
            'tareas_sugeridas.*.codigo' => ['nullable', 'string', 'max:20'],
            'tareas_sugeridas.*.nombre' => ['nullable', 'string', 'max:160'],
            'tareas_sugeridas.*.escenario' => ['nullable', 'string', 'max:1500'],
            'tareas_sugeridas.*.resultado_esperado' => ['nullable', 'string', 'max:1000'],
            'tareas_sugeridas.*.criterio_exito' => ['nullable', 'string', 'max:255'],
            'tareas_sugeridas.*.guion_texto' => ['nullable', 'string', 'max:1500'],
        ], [
            'titulo.required' => 'Ingresa un título descriptivo para la evaluación.',
            'url_evaluada.required' => 'Ingresa el enlace (URL) de la página a evaluar.',
            'url_evaluada.url' => 'El enlace debe ser una URL válida que comience con http:// o https://.',
        ]);

        $modo = $validated['modo_evaluacion'] ?? 'rapido';
        $alcance = $validated['alcance_evaluacion'] ?? 'principales';
        $rawHtml = $this->extractRawHtml($request);
        $pantallasInput = $this->extractPantallasInput($request, $validated['url_evaluada']);
        $generarPrototipo = $request->has('generar_prototipo')
            ? $request->boolean('generar_prototipo')
            : true;

        $prueba = null;
        $aplicativoId = $validated['aplicativo_id'] ?? null;

        if ($modo === 'estudio_completo') {
            $host = parse_url($validated['url_evaluada'], PHP_URL_HOST) ?: $validated['titulo'];
            $productoNombre = trim((string) ($validated['producto'] ?? '')) ?: Str::limit($validated['titulo'], 100);
            $appNombre = Str::limit($productoNombre, 95);

            // 1. Registrar o reutilizar Aplicativo con la URL
            if (!$aplicativoId) {
                $aplicativo = CatAplicativo::firstOrCreate(
                    ['nombre' => $appNombre],
                    ['url' => Str::limit($validated['url_evaluada'], 250)]
                );
                if (empty($aplicativo->url)) {
                    $aplicativo->update(['url' => Str::limit($validated['url_evaluada'], 250)]);
                }
                $aplicativoId = $aplicativo->id;
            }

            // 2. Crear Plan de Prueba vinculado al estudio
            $metodo = CatMetodo::where('nombre', 'like', '%heurística%')->first() ?? CatMetodo::first();
            $estado = CatEstadoPrueba::where('nombre', 'En curso')->first()
                ?? CatEstadoPrueba::where('nombre', 'Planificada')->first()
                ?? CatEstadoPrueba::first();

            $prueba = PruebaUsabilidad::create([
                'user_id' => Auth::id(),
                'metodo_id' => $metodo->id,
                'estado_id' => $estado->id,
                'nombre' => Str::limit($validated['titulo'], 150),
                'producto' => Str::limit($productoNombre, 120),
                'modulo' => Str::limit($host, 120),
                'objetivo' => trim((string) ($validated['objetivo_plan'] ?? ''))
                    ?: "Evaluar la usabilidad por tareas, los 8 métodos IHC y las adaptaciones inclusivas para personas con discapacidad en {$productoNombre}.",
                'perfil_usuarios' => 'Usuarios finales del sistema (incluyendo perfiles de accesibilidad).',
                'fecha' => now()->toDateString(),
            ]);

            // 3. Guardar las Tareas confirmadas/editadas por el usuario (o borrador sugerido si llegaron vacías)
            $tareasInput = collect($validated['tareas_sugeridas'] ?? [])
                ->filter(fn ($t) => !empty(trim((string) ($t['nombre'] ?? ''))))
                ->values();

            if ($tareasInput->isEmpty()) {
                $draft = $this->evaluator->suggestStudyPlan($validated['url_evaluada'], $validated['contexto_usuario'] ?? null, $rawHtml);
                $tareasInput = collect($draft['tareas'] ?? []);
            }

            $usedCodes = [];
            foreach ($tareasInput as $idx => $t) {
                $rawCode = strtoupper(trim((string) ($t['codigo'] ?? '')));
                $code = ($rawCode !== '' && !in_array($rawCode, $usedCodes, true))
                    ? Str::limit($rawCode, 20, '')
                    : ('T' . ($idx + 1));
                $usedCodes[] = $code;

                Tarea::create([
                    'prueba_id' => $prueba->id,
                    'codigo' => $code,
                    'nombre' => Str::limit(trim((string) $t['nombre']), 150),
                    'escenario' => trim((string) ($t['escenario'] ?? '')) ?: ('Ejecutar ' . trim((string) $t['nombre']) . ' en ' . $productoNombre),
                    'resultado_esperado' => trim((string) ($t['resultado_esperado'] ?? '')) ?: 'Completar la tarea con claridad y sin bloqueos.',
                    'metrica_principal' => 'Tasa de éxito, tiempo y errores',
                    'criterio_exito' => Str::limit(trim((string) ($t['criterio_exito'] ?? 'Completar en menos de 90s sin ayuda.')), 150),
                    'guion_texto' => trim((string) ($t['guion_texto'] ?? '')) ?: ('Intenta realizar la tarea: ' . trim((string) $t['nombre'])),
                    'pregunta_seguimiento' => '¿Qué te resultó confuso o difícil de entender en este paso?',
                ]);
            }

            $prueba->load(['tareas', 'hallazgos.severidad']);
        } elseif (!empty($validated['prueba_id'])) {
            $prueba = PruebaUsabilidad::with(['tareas', 'hallazgos.severidad'])->find($validated['prueba_id']);
        }

        $result = $this->evaluator->evaluate(
            $validated['url_evaluada'],
            $validated['titulo'],
            $prueba,
            $validated['contexto_usuario'] ?? null,
            $generarPrototipo,
            $rawHtml,
            $pantallasInput
        );

        $evaluacion = DB::transaction(function () use ($validated, $result, $prueba, $aplicativoId, $alcance) {
            $eval = EvaluacionInterfaz::create([
                'user_id' => Auth::id(),
                'prueba_id' => $prueba ? $prueba->id : ($validated['prueba_id'] ?? null),
                'aplicativo_id' => $aplicativoId,
                'titulo' => $validated['titulo'],
                'url_evaluada' => $validated['url_evaluada'],
                'alcance_evaluacion' => $alcance,
                'contexto_usuario' => $validated['contexto_usuario'] ?? null,
                'resumen_tecnico' => $result['resumen_tecnico'],
                'pantallas_capturadas' => $result['pantallas_capturadas'] ?? [],
                'puntaje_global' => $result['puntaje_global'],
                'puntaje_accesibilidad' => $result['puntaje_accesibilidad'],
                'evaluacion_discapacidades' => $result['evaluacion_discapacidades'],
                'matriz_resultados' => $result['matriz_resultados'],
                'resumen_ejecutivo' => $result['resumen_ejecutivo'],
                'plan_mejoras' => $result['plan_mejoras'],
                'prototipo_html' => $result['prototipo_html'],
                'prototipo_justificacion' => $result['prototipo_justificacion'],
                'fuente_ia' => $result['fuente_ia'],
            ]);

            foreach ($result['criterios'] as $row) {
                EvaluacionCriterio::create([
                    'evaluacion_id' => $eval->id,
                    'criterio_ihc_id' => $row['criterio_ihc_id'],
                    'tarea_id' => $row['tarea_id'] ?? null,
                    'puntaje' => $row['puntaje'],
                    'cumplimiento' => $row['cumplimiento'],
                    'evidencia' => $row['evidencia'],
                    'mejora_propuesta' => $row['mejora_propuesta'],
                    'aplica_discapacidad' => (bool) ($row['aplica_discapacidad'] ?? false),
                ]);
            }

            return $eval;
        });

        $msg = $modo === 'estudio_completo'
            ? 'Estudio completo creado: se registró el Aplicativo, el Plan de Prueba, tus Tareas confirmadas, la Matriz de 8 Métodos IHC, el diagnóstico de discapacidades y el prototipo IA.'
            : 'Evaluación integral IHC completada con matriz de 8 métodos, diagnóstico de accesibilidad inclusiva y prototipo rediseñado.';

        return redirect()
            ->route('evaluador.show', $evaluacion)
            ->with('success', $msg);
    }

    public function show(EvaluacionInterfaz $evaluacion)
    {
        $this->ensureMarcosExist();

        $evaluacion->load([
            'user',
            'prueba.tareas',
            'prueba.participantes',
            'prueba.sesiones.observacion',
            'prueba.hallazgos.severidad',
            'aplicativo',
            'criteriosEvaluados.criterio.marco',
            'criteriosEvaluados.tarea',
        ]);

        $marcos = MarcoIhc::with('criterios')->orderBy('orden')->get();
        $criteriosPorMarco = $evaluacion->criteriosEvaluados->groupBy(fn ($ec) => $ec->criterio->marco->codigo ?? 'OTRO');
        $tareas = $evaluacion->prueba ? $evaluacion->prueba->tareas : collect();
        $pruebas = PruebaUsabilidad::orderByDesc('id')->get(['id', 'nombre', 'producto']);
        $geminiConfigured = $this->gemini->hasValidKey();

        $avanceEstudio = [
            'tiene_plan' => (bool) $evaluacion->prueba,
            'tareas_count' => $tareas->count(),
            'participantes_count' => $evaluacion->prueba ? $evaluacion->prueba->participantes->count() : 0,
            'sesiones_count' => $evaluacion->prueba ? $evaluacion->prueba->sesiones->count() : 0,
            'observaciones_count' => $evaluacion->prueba ? $evaluacion->prueba->sesiones->filter(fn ($s) => (bool) $s->observacion)->count() : 0,
            'hallazgos_count' => $evaluacion->prueba ? $evaluacion->prueba->hallazgos->count() : 0,
            'tiene_prototipo' => !empty($evaluacion->prototipo_html),
        ];

        // Matriz Tareas × Marcos IHC
        $matrizTareas = [];
        if ($tareas->isNotEmpty()) {
            foreach ($tareas as $t) {
                $vinc = $evaluacion->criteriosEvaluados->where('tarea_id', $t->id);
                $matrizTareas[] = [
                    'tarea' => $t,
                    'total' => $vinc->count(),
                    'criticos' => $vinc->where('puntaje', '<=', 2)->values(),
                    'ok' => $vinc->where('puntaje', '>=', 3)->count(),
                ];
            }
        }

        $mejorasPrioritarias = $evaluacion->criteriosEvaluados
            ->where('puntaje', '<=', 2)
            ->sortBy('puntaje')
            ->values();

        return view('evaluador.show', compact(
            'evaluacion',
            'marcos',
            'criteriosPorMarco',
            'tareas',
            'pruebas',
            'matrizTareas',
            'mejorasPrioritarias',
            'avanceEstudio',
            'geminiConfigured'
        ));
    }

    public function updateCriterios(Request $request, EvaluacionInterfaz $evaluacion)
    {
        $validated = $request->validate([
            'criterios' => ['required', 'array'],
            'criterios.*.puntaje' => ['required', 'integer', 'min:0', 'max:4'],
            'criterios.*.cumplimiento' => ['required', 'string', 'in:Cumple,Parcial,No cumple,No aplica'],
            'criterios.*.tarea_id' => ['nullable', 'integer', 'exists:tareas,id'],
            'criterios.*.evidencia' => ['nullable', 'string', 'max:2000'],
            'criterios.*.mejora_propuesta' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($validated, $evaluacion) {
            foreach ($validated['criterios'] as $id => $data) {
                $ec = EvaluacionCriterio::where('evaluacion_id', $evaluacion->id)
                    ->where('id', $id)
                    ->first();

                if ($ec) {
                    $ec->update([
                        'puntaje' => (int) $data['puntaje'],
                        'cumplimiento' => $data['cumplimiento'],
                        'tarea_id' => !empty($data['tarea_id']) ? (int) $data['tarea_id'] : null,
                        'evidencia' => $data['evidencia'] ?? null,
                        'mejora_propuesta' => $data['mejora_propuesta'] ?? null,
                    ]);
                }
            }
        });

        $this->evaluator->recalculateFromDatabase($evaluacion);

        return redirect()
            ->route('evaluador.show', [$evaluacion, '#pane-matriz'])
            ->with('success', 'Matriz de criterios IHC actualizada y puntajes recalculados correctamente.');
    }

    public function generatePrototipo(Request $request, EvaluacionInterfaz $evaluacion)
    {
        $validated = $request->validate([
            'instrucciones_extra' => ['nullable', 'string', 'max:1500'],
        ]);

        $proto = $this->evaluator->regeneratePrototype($evaluacion, $validated['instrucciones_extra'] ?? null);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Prototipo de interfaz rediseñada generado correctamente.',
                'html' => $proto['html'],
                'justificacion' => $proto['justificacion'],
                'source' => $proto['source'] ?? 'local',
            ]);
        }

        return redirect()
            ->route('evaluador.show', [$evaluacion, '#pane-prototipo'])
            ->with('success', 'Prototipo de interfaz rediseñada regenerado con éxito.');
    }

    public function downloadPrototipo(EvaluacionInterfaz $evaluacion)
    {
        if (empty($evaluacion->prototipo_html)) {
            $this->evaluator->regeneratePrototype($evaluacion);
            $evaluacion->refresh();
        }

        $filename = 'Prototipo-IHC-' . Str::slug($evaluacion->titulo) . '-' . now()->format('Ymd') . '.html';

        return response()->streamDownload(function () use ($evaluacion) {
            echo $evaluacion->prototipo_html;
        }, $filename, [
            'Content-Type' => 'text/html; charset=UTF-8',
        ]);
    }

    public function syncHallazgos(Request $request, EvaluacionInterfaz $evaluacion)
    {
        $validated = $request->validate([
            'prueba_id' => ['required', 'integer', 'exists:pruebas_usabilidad,id'],
        ], [
            'prueba_id.required' => 'Selecciona el plan de prueba al que deseas enviar los hallazgos.',
        ]);

        $evaluacion->load('criteriosEvaluados.criterio.marco');
        $criticos = $evaluacion->criteriosEvaluados->where('puntaje', '<=', 2);

        if ($criticos->isEmpty()) {
            return back()->with('error', 'No hay criterios con puntaje bajo (<= 2) para exportar como hallazgos.');
        }

        $sevAlta = CatSeveridad::where('nombre', 'Alta')->first() ?? CatSeveridad::first();
        $sevMedia = CatSeveridad::where('nombre', 'Media')->first() ?? $sevAlta;
        $priAlta = CatPrioridad::where('nombre', 'Alta')->first() ?? CatPrioridad::first();
        $priMedia = CatPrioridad::where('nombre', 'Media')->first() ?? $priAlta;
        $estadoAbierto = CatEstadoHallazgo::where('nombre', 'Abierto')->first() ?? CatEstadoHallazgo::first();

        if (!$sevAlta || !$priAlta || !$estadoAbierto) {
            return back()->with('error', 'Faltan catálogos base (severidad, prioridad o estado de hallazgo).');
        }

        $creados = 0;
        foreach ($criticos as $ec) {
            $criterio = $ec->criterio;
            $marcoNombre = $criterio->marco->nombre ?? 'IHC';
            $problemaTexto = "[{$criterio->codigo} · {$marcoNombre}] {$criterio->nombre}: " . ($ec->evidencia ?: 'Incumplimiento detectado en evaluación.');

            $existe = Hallazgo::where('prueba_id', $validated['prueba_id'])
                ->where('criterio_ihc_id', $criterio->id)
                ->exists();

            if ($existe) {
                continue;
            }

            Hallazgo::create([
                'prueba_id' => $validated['prueba_id'],
                'severidad_id' => $ec->puntaje <= 1 ? $sevAlta->id : $sevMedia->id,
                'prioridad_id' => $ec->puntaje <= 1 ? $priAlta->id : $priMedia->id,
                'estado_id' => $estadoAbierto->id,
                'criterio_ihc_id' => $criterio->id,
                'impacto_accesibilidad' => $criterio->discapacidad_impactada,
                'problema' => $problemaTexto,
                'evidencia' => "Evaluación URL: {$evaluacion->url_evaluada} (Puntaje {$ec->puntaje}/4).",
                'frecuencia' => 'Evaluación IHC',
                'recomendacion' => $ec->mejora_propuesta ?: 'Aplicar mejora según principio IHC.',
            ]);
            $creados++;
        }

        if (!$evaluacion->prueba_id) {
            $evaluacion->update(['prueba_id' => $validated['prueba_id']]);
        }

        return redirect()
            ->route('hallazgos.index', ['prueba_id' => $validated['prueba_id']])
            ->with('success', "Se promovieron {$creados} hallazgo(s) priorizados desde la matriz IHC al plan de prueba.");
    }

    public function reporte(EvaluacionInterfaz $evaluacion)
    {
        $evaluacion->load(['prueba.tareas', 'aplicativo', 'user', 'criteriosEvaluados.criterio.marco', 'criteriosEvaluados.tarea']);
        $marcos = MarcoIhc::with('criterios')->orderBy('orden')->get();
        $criteriosPorMarco = $evaluacion->criteriosEvaluados->groupBy(fn ($ec) => $ec->criterio->marco->codigo ?? 'OTRO');

        return view('evaluador.reporte', compact('evaluacion', 'marcos', 'criteriosPorMarco'));
    }

    public function exportCsv(EvaluacionInterfaz $evaluacion)
    {
        $evaluacion->load(['criteriosEvaluados.criterio.marco', 'criteriosEvaluados.tarea']);
        $filename = 'Matriz-IHC-' . Str::slug($evaluacion->titulo) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($evaluacion) {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 para que Excel muestre tildes y ñ correctamente
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Marco IHC',
                'Código',
                'Criterio Evaluado',
                'Tarea Vinculada',
                'Puntaje (0-4)',
                'Estado',
                'Discapacidad Impactada',
                'Evidencia Observada',
                'Mejora Propuesta',
            ]);

            $sorted = $evaluacion->criteriosEvaluados->sortBy(function ($ec) {
                $mOrd = str_pad((string) ($ec->criterio->marco->orden ?? 99), 2, '0', STR_PAD_LEFT);
                $cOrd = str_pad((string) ($ec->criterio->orden ?? 99), 2, '0', STR_PAD_LEFT);
                return $mOrd . '-' . $cOrd;
            });

            foreach ($sorted as $ec) {
                fputcsv($out, [
                    $ec->criterio->marco->nombre ?? '-',
                    $ec->criterio->codigo ?? '-',
                    $ec->criterio->nombre ?? '-',
                    $ec->tarea ? ($ec->tarea->codigo . ': ' . $ec->tarea->nombre) : 'General',
                    $ec->puntaje,
                    $ec->cumplimiento,
                    $ec->criterio->discapacidad_impactada ?? '-',
                    $ec->evidencia ?? '',
                    $ec->mejora_propuesta ?? '',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(EvaluacionInterfaz $evaluacion)
    {
        $evaluacion->delete();

        return redirect()
            ->route('evaluador.index')
            ->with('success', 'Evaluación de interfaz eliminada correctamente.');
    }
}
