<?php

namespace App\Services;

use App\Models\CriterioIhc;
use App\Models\EvaluacionCriterio;
use App\Models\EvaluacionInterfaz;
use App\Models\MarcoIhc;
use App\Models\PruebaUsabilidad;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class InterfaceEvaluatorService
{
    protected $inspector;
    protected $gemini;

    public function __construct(UrlInspectorService $inspector, GeminiService $gemini)
    {
        $this->inspector = $inspector;
        $this->gemini = $gemini;
    }

    /**
     * Inspecciona una URL y genera un borrador editable de Plan de Prueba + Tareas concretas
     * (sin guardar nada todavía, respetando human-in-the-loop).
     */
    public function suggestStudyPlan(string $url, ?string $contexto = null, ?string $rawHtml = null): array
    {
        $technical = $this->inspector->inspect($url, $rawHtml);
        $host = parse_url($url, PHP_URL_HOST) ?: $url;
        $siteName = !empty($technical['title']) ? Str::limit($technical['title'], 80) : $host;

        $aiDraft = null;
        $source = 'local';
        if ($this->gemini->hasValidKey()) {
            $aiDraft = $this->gemini->suggestStudyPlanForUrl($url, $technical, $contexto);
            if ($aiDraft) {
                $source = 'gemini';
            }
        }

        if ($aiDraft) {
            $tareas = [];
            foreach (array_values($aiDraft['tareas']) as $idx => $t) {
                $tareas[] = [
                    'codigo' => $t['codigo'] ?? ('T' . ($idx + 1)),
                    'nombre' => Str::limit((string) ($t['nombre'] ?? 'Tarea ' . ($idx + 1)), 140),
                    'escenario' => (string) ($t['escenario'] ?? ''),
                    'resultado_esperado' => (string) ($t['resultado_esperado'] ?? ''),
                    'criterio_exito' => (string) ($t['criterio_exito'] ?? 'Completar en menos de 90s sin ayuda.'),
                    'guion_texto' => (string) ($t['guion_texto'] ?? ''),
                ];
            }

            return [
                'source' => $source,
                'titulo' => (string) ($aiDraft['titulo'] ?? ('Evaluación IHC — ' . $siteName)),
                'producto' => (string) ($aiDraft['producto'] ?? $siteName),
                'objetivo' => (string) ($aiDraft['objetivo'] ?? "Evaluar la usabilidad, accesibilidad inclusiva (POUR) y experiencia de usuario en {$siteName}."),
                'tareas' => $tareas,
                'resumen_url' => [
                    'reachable' => (bool) ($technical['reachable'] ?? false),
                    'source_mode' => $technical['source_mode'] ?? 'http',
                    'is_spa_shell' => (bool) ($technical['is_spa_shell'] ?? false),
                    'spa_notice' => $technical['spa_notice'] ?? null,
                    'http_status' => $technical['http_status'] ?? null,
                    'title' => $technical['title'] ?? null,
                    'alerts_count' => count($technical['auto_alerts'] ?? []),
                    'navigation_items' => $technical['navigation_items'] ?? [],
                    'forms_count' => (int) ($technical['forms']['forms_count'] ?? 0),
                    'buttons_count' => (int) ($technical['interactive']['buttons_total'] ?? 0),
                    'error' => $technical['error'] ?? null,
                ],
            ];
        }

        // Respaldo determinista contextual basado en los elementos reales extraídos del DOM
        $navItems = $technical['navigation_items'] ?? [];
        $firstSection = $navItems[1] ?? ($navItems[0] ?? 'la sección principal de servicios');
        $secondSection = $navItems[2] ?? ($navItems[1] ?? 'información de contacto o ayuda');
        $hasForms = ((int) ($technical['forms']['forms_count'] ?? 0) > 0) || ((int) ($technical['forms']['inputs_total'] ?? 0) > 0);

        $tareas = [
            [
                'codigo' => 'T1',
                'nombre' => "Navegar y localizar \"{$firstSection}\" desde el inicio",
                'escenario' => "El usuario ingresa a {$siteName} por primera vez y debe encontrar la sección \"{$firstSection}\" sin perder orientación.",
                'resultado_esperado' => 'El usuario accede a la sección objetivo en máximo 3 clics.',
                'criterio_exito' => 'Completar en menos de 45 segundos con 0 o 1 clic erróneo.',
                'guion_texto' => "Imagina que visitas {$siteName} por primera vez y necesitas entrar a \"{$firstSection}\". Muéstrame cómo lo harías mientras piensas en voz alta.",
            ],
            [
                'codigo' => 'T2',
                'nombre' => $hasForms
                    ? 'Completar un formulario o búsqueda principal sin errores'
                    : "Consultar información clave en \"{$secondSection}\"",
                'escenario' => $hasForms
                    ? "El usuario debe identificar los campos obligatorios del formulario principal en {$siteName}, llenarlos y comprender los mensajes de validación."
                    : "El usuario debe localizar los datos más relevantes dentro de \"{$secondSection}\" y verificar si la jerarquía visual es clara.",
                'resultado_esperado' => $hasForms
                    ? 'Formulario comprendido y validado con etiquetas claras y feedback visible.'
                    : 'Información encontrada con lectura clara y sin confusión.',
                'criterio_exito' => 'Completar en menos de 90 segundos sin ayuda del moderador.',
                'guion_texto' => $hasForms
                    ? 'Intenta completar la acción o formulario principal que ofrece esta pantalla y dime si entiendes qué pide cada campo.'
                    : "Intenta encontrar la información principal en \"{$secondSection}\" y cuéntame si los títulos y enlaces te resultan claros.",
            ],
            [
                'codigo' => 'T3',
                'nombre' => 'Recorrer la interfaz usando solo el teclado (Accesibilidad Motriz / POUR)',
                'escenario' => 'El usuario intenta desplazarse por el menú principal y activar el botón más importante usando únicamente Tab, Shift+Tab y Enter.',
                'resultado_esperado' => 'El foco visible recorre los controles en orden lógico sin quedar atrapado.',
                'criterio_exito' => 'Llegar al contenido y acción principal solo con teclado en menos de 60 segundos.',
                'guion_texto' => 'Sin usar el ratón, intenta moverte con la tecla Tab hasta el contenido principal y activar una opción del menú.',
            ],
            [
                'codigo' => 'T4',
                'nombre' => 'Evaluar claridad ante errores, retorno y ayuda contextual (Nielsen / Cognitiva)',
                'escenario' => 'El usuario intenta volver al inicio, cancelar una acción o buscar ayuda cuando tiene una duda en la página.',
                'resultado_esperado' => 'Encuentra una salida clara, botón de retorno o sección de ayuda comprensible.',
                'criterio_exito' => 'Recuperarse o encontrar ayuda en menos de 45 segundos con satisfacción >= 4/5.',
                'guion_texto' => 'Si te equivocaras en un paso o tuvieras una duda en esta página, ¿cómo volverías atrás o dónde buscarías ayuda?',
            ],
        ];

        return [
            'source' => 'local',
            'titulo' => 'Evaluación IHC — ' . $siteName,
            'producto' => $siteName,
            'objetivo' => "Evaluar la usabilidad por tareas, los 8 métodos IHC y las adaptaciones para personas con discapacidad en {$siteName}.",
            'tareas' => $tareas,
            'resumen_url' => [
                'reachable' => (bool) ($technical['reachable'] ?? false),
                'source_mode' => $technical['source_mode'] ?? 'http',
                'is_spa_shell' => (bool) ($technical['is_spa_shell'] ?? false),
                'spa_notice' => $technical['spa_notice'] ?? null,
                'http_status' => $technical['http_status'] ?? null,
                'title' => $technical['title'] ?? null,
                'alerts_count' => count($technical['auto_alerts'] ?? []),
                'navigation_items' => $technical['navigation_items'] ?? [],
                'forms_count' => (int) ($technical['forms']['forms_count'] ?? 0),
                'buttons_count' => (int) ($technical['interactive']['buttons_total'] ?? 0),
                'error' => $technical['error'] ?? null,
            ],
        ];
    }

    /**
     * Ejecuta una evaluación completa de una URL contra los 8 marcos de IHC,
     * las tareas del plan vinculado (si existe) y un diagnóstico de accesibilidad
     * por tipo de discapacidad (Visual, Motriz, Auditiva, Cognitiva).
     */
    public function evaluate(
        string $url,
        string $titulo,
        ?PruebaUsabilidad $prueba = null,
        ?string $contextoUsuario = null,
        bool $generarPrototipo = true,
        ?string $rawHtml = null,
        array $pantallasInput = []
    ): array {
        $pantallasEvaluadas = [];
        if (!empty($pantallasInput)) {
            foreach (array_values($pantallasInput) as $idx => $p) {
                $pUrl = !empty($p['url']) ? trim((string) $p['url']) : $url;
                $pNombre = trim((string) ($p['nombre'] ?? '')) ?: ('Pantalla ' . ($idx + 1));
                $pHtml = isset($p['html']) && trim((string) $p['html']) !== '' ? (string) $p['html'] : null;

                $pTech = $pHtml !== null
                    ? $this->inspector->inspect($pUrl, $pHtml)
                    : [
                        'url' => $pUrl,
                        'reachable' => !empty($p['screenshot_file']),
                        'source_mode' => !empty($p['screenshot_file']) ? 'captura_visual' : 'contexto',
                        'is_spa_shell' => false,
                        'title' => $pNombre,
                        'lang' => 'es',
                        'has_viewport' => true,
                        'headings' => ['h1' => 1, 'h2' => 0, 'h3' => 0, 'total' => 1, 'h1_texts' => [$pNombre]],
                        'landmarks' => ['header' => 0, 'nav' => 0, 'main' => 0, 'footer' => 0, 'aside' => 0, 'aria_roles' => 0],
                        'has_skip_link' => false,
                        'images' => ['total' => 0, 'without_alt' => 0],
                        'forms' => ['forms_count' => 0, 'inputs_total' => 0, 'inputs_without_label' => 0, 'required_marked' => 0],
                        'interactive' => ['buttons_total' => 0, 'buttons_without_name' => 0, 'links_total' => 0, 'links_empty' => 0, 'links_vague' => 0, 'positive_tabindex' => 0],
                        'media' => ['videos' => 0, 'audios' => 0, 'tracks' => 0, 'iframes' => 0, 'canvas_or_svg' => 0],
                        'navigation_items' => [],
                        'text_excerpt' => (string) ($p['notas'] ?? ''),
                        'auto_alerts' => [],
                    ];

                $pantallasEvaluadas[] = [
                    'id' => 'pantalla-' . ($idx + 1),
                    'nombre' => Str::limit($pNombre, 100),
                    'url' => Str::limit($pUrl, 500),
                    'screenshot_file' => $p['screenshot_file'] ?? null,
                    'notas' => Str::limit((string) ($p['notas'] ?? ''), 600),
                    'resumen_tecnico' => [
                        'source_mode' => $pTech['source_mode'] ?? 'html_renderizado',
                        'title' => $pTech['title'] ?? $pNombre,
                        'lang' => $pTech['lang'] ?? null,
                        'has_viewport' => (bool) ($pTech['has_viewport'] ?? false),
                        'has_skip_link' => (bool) ($pTech['has_skip_link'] ?? false),
                        'headings' => $pTech['headings'] ?? [],
                        'landmarks' => $pTech['landmarks'] ?? [],
                        'images' => $pTech['images'] ?? [],
                        'forms' => $pTech['forms'] ?? [],
                        'interactive' => $pTech['interactive'] ?? [],
                        'media' => $pTech['media'] ?? [],
                        'navigation_items' => $pTech['navigation_items'] ?? [],
                        'auto_alerts' => $pTech['auto_alerts'] ?? [],
                        'text_excerpt' => Str::limit((string) ($pTech['text_excerpt'] ?? ''), 450),
                    ],
                ];
            }

            $technical = $this->aggregateScreensTechnical($url, $titulo, $pantallasEvaluadas);
        } else {
            $technical = $this->inspector->inspect($url, $rawHtml);
        }

        $marcos = MarcoIhc::with('criterios')->orderBy('orden')->get();

        // 1. Evaluar criterios (Gemini si hay API key, con respaldo determinista basado en DOM + Tareas)
        $aiEvaluation = null;
        $fuente = 'local';

        if ($this->gemini->hasValidKey()) {
            $aiEvaluation = $this->gemini->evaluateInterfaceComprehensive(
                $url,
                $titulo,
                $technical,
                $marcos,
                $prueba,
                $contextoUsuario
            );
            if ($aiEvaluation && !empty($aiEvaluation['criterios'])) {
                $fuente = 'gemini';
            }
        }

        $localData = $this->buildDeterministicEvaluation($url, $titulo, $technical, $marcos, $prueba, $contextoUsuario);

        $criteriosEvaluados = $localData['criterios'];
        if ($aiEvaluation && !empty($aiEvaluation['criterios'])) {
            $aiByCode = collect($aiEvaluation['criterios'])->keyBy('codigo');
            foreach ($criteriosEvaluados as &$row) {
                $aiRow = $aiByCode->get($row['codigo']);
                if (is_array($aiRow)) {
                    $puntaje = max(0, min(4, (int) ($aiRow['puntaje'] ?? $row['puntaje'])));
                    $row['puntaje'] = $puntaje;
                    $row['cumplimiento'] = $this->scoreToStatus($puntaje);
                    if (!empty($aiRow['evidencia'])) {
                        $row['evidencia'] = (string) $aiRow['evidencia'];
                    }
                    if (!empty($aiRow['mejora_propuesta'])) {
                        $row['mejora_propuesta'] = (string) $aiRow['mejora_propuesta'];
                    }
                }
            }
            unset($row);
        }

        $discapacidades = ($aiEvaluation && !empty($aiEvaluation['discapacidades']))
            ? $this->normalizeDisabilities($aiEvaluation['discapacidades'], $localData['discapacidades'])
            : $localData['discapacidades'];

        $resumenEjecutivo = ($aiEvaluation && !empty($aiEvaluation['resumen_ejecutivo']))
            ? (string) $aiEvaluation['resumen_ejecutivo']
            : $localData['resumen_ejecutivo'];

        $scores = $this->computeSummaryScores($marcos, $criteriosEvaluados);
        $planMejoras = $this->buildImprovementPlanMarkdown($titulo, $url, $scores, $criteriosEvaluados, $discapacidades, $prueba);

        $prototipoHtml = null;
        $prototipoJustificacion = [];

        if ($generarPrototipo) {
            $proto = $this->generatePrototypeData(
                $titulo,
                $url,
                $technical,
                $criteriosEvaluados,
                $discapacidades,
                $prueba,
                $contextoUsuario,
                $pantallasEvaluadas
            );
            $prototipoHtml = $proto['html'];
            $prototipoJustificacion = $proto['justificacion'];
            if (($proto['source'] ?? 'local') === 'gemini') {
                $fuente = 'gemini';
            }
        }

        return [
            'resumen_tecnico' => $technical,
            'pantallas_capturadas' => $pantallasEvaluadas,
            'criterios' => $criteriosEvaluados,
            'matriz_resultados' => $scores['por_marco'],
            'puntaje_global' => $scores['global'],
            'puntaje_accesibilidad' => $scores['accesibilidad'],
            'evaluacion_discapacidades' => $discapacidades,
            'resumen_ejecutivo' => $resumenEjecutivo,
            'plan_mejoras' => $planMejoras,
            'prototipo_html' => $prototipoHtml,
            'prototipo_justificacion' => $prototipoJustificacion,
            'fuente_ia' => $fuente,
        ];
    }

    /**
     * Consolida las métricas HTML/DOM de múltiples pantallas capturadas en un único resumen técnico.
     */
    protected function aggregateScreensTechnical(string $baseUrl, string $titulo, array $pantallas): array
    {
        $agg = [
            'url' => $baseUrl,
            'reachable' => true,
            'source_mode' => 'multi_pantalla',
            'screens_count' => count($pantallas),
            'is_spa_shell' => false,
            'spa_notice' => null,
            'http_status' => 200,
            'error' => null,
            'title' => $titulo,
            'lang' => null,
            'has_viewport' => false,
            'meta_description' => null,
            'headings' => ['h1' => 0, 'h2' => 0, 'h3' => 0, 'total' => 0, 'h1_texts' => []],
            'landmarks' => ['header' => 0, 'nav' => 0, 'main' => 0, 'footer' => 0, 'aside' => 0, 'aria_roles' => 0],
            'has_skip_link' => false,
            'images' => ['total' => 0, 'without_alt' => 0],
            'forms' => ['forms_count' => 0, 'inputs_total' => 0, 'inputs_without_label' => 0, 'required_marked' => 0],
            'interactive' => ['buttons_total' => 0, 'buttons_without_name' => 0, 'links_total' => 0, 'links_empty' => 0, 'links_vague' => 0, 'positive_tabindex' => 0],
            'media' => ['videos' => 0, 'audios' => 0, 'tracks' => 0, 'iframes' => 0, 'canvas_or_svg' => 0],
            'navigation_items' => [],
            'text_excerpt' => '',
            'auto_alerts' => [],
        ];

        $excerpts = [];
        foreach ($pantallas as $p) {
            $t = $p['resumen_tecnico'] ?? [];
            if (!empty($t['lang']) && empty($agg['lang'])) {
                $agg['lang'] = $t['lang'];
            }
            if (!empty($t['has_viewport'])) {
                $agg['has_viewport'] = true;
            }
            if (!empty($t['has_skip_link'])) {
                $agg['has_skip_link'] = true;
            }
            foreach (['h1', 'h2', 'h3', 'total'] as $k) {
                $agg['headings'][$k] += (int) ($t['headings'][$k] ?? 0);
            }
            foreach (['header', 'nav', 'main', 'footer', 'aside', 'aria_roles'] as $k) {
                $agg['landmarks'][$k] += (int) ($t['landmarks'][$k] ?? 0);
            }
            foreach (['total', 'without_alt'] as $k) {
                $agg['images'][$k] += (int) ($t['images'][$k] ?? 0);
            }
            foreach (['forms_count', 'inputs_total', 'inputs_without_label', 'required_marked'] as $k) {
                $agg['forms'][$k] += (int) ($t['forms'][$k] ?? 0);
            }
            foreach (['buttons_total', 'buttons_without_name', 'links_total', 'links_empty', 'links_vague', 'positive_tabindex'] as $k) {
                $agg['interactive'][$k] += (int) ($t['interactive'][$k] ?? 0);
            }
            foreach (['videos', 'audios', 'tracks', 'iframes', 'canvas_or_svg'] as $k) {
                $agg['media'][$k] += (int) ($t['media'][$k] ?? 0);
            }
            foreach (($t['navigation_items'] ?? []) as $nav) {
                if (!in_array($nav, $agg['navigation_items'], true) && count($agg['navigation_items']) < 10) {
                    $agg['navigation_items'][] = $nav;
                }
            }
            foreach (($t['auto_alerts'] ?? []) as $al) {
                $agg['auto_alerts'][] = "[{$p['nombre']}] {$al}";
            }
            if (!empty($t['text_excerpt'])) {
                $excerpts[] = "{$p['nombre']}: " . Str::limit($t['text_excerpt'], 260);
            }
        }

        $agg['text_excerpt'] = Str::limit(implode(' | ', $excerpts), 1200);
        return $agg;
    }

    /**
     * Regenera el prototipo HTML/CSS/Bootstrap interactivo a partir de una evaluación persistida.
     */
    public function regeneratePrototype(EvaluacionInterfaz $evaluacion, ?string $instruccionesExtra = null): array
    {
        $evaluacion->load(['prueba.tareas', 'criteriosEvaluados.criterio.marco']);

        $criteriosRows = $evaluacion->criteriosEvaluados->map(function (EvaluacionCriterio $ec) {
            return [
                'criterio_ihc_id' => $ec->criterio_ihc_id,
                'codigo' => $ec->criterio->codigo ?? '',
                'nombre' => $ec->criterio->nombre ?? '',
                'marco_codigo' => $ec->criterio->marco->codigo ?? '',
                'marco_nombre' => $ec->criterio->marco->nombre ?? '',
                'puntaje' => $ec->puntaje,
                'cumplimiento' => $ec->cumplimiento,
                'evidencia' => $ec->evidencia,
                'mejora_propuesta' => $ec->mejora_propuesta,
                'discapacidad_impactada' => $ec->criterio->discapacidad_impactada ?? null,
            ];
        })->all();

        $proto = $this->generatePrototypeData(
            $evaluacion->titulo,
            $evaluacion->url_evaluada,
            $evaluacion->resumen_tecnico ?? [],
            $criteriosRows,
            $evaluacion->evaluacion_discapacidades ?? [],
            $evaluacion->prueba,
            trim(($evaluacion->contexto_usuario ?? '') . "\n" . ($instruccionesExtra ?? '')),
            $evaluacion->pantallas_capturadas ?? []
        );

        $evaluacion->update([
            'prototipo_html' => $proto['html'],
            'prototipo_justificacion' => $proto['justificacion'],
            'fuente_ia' => $proto['source'] ?? $evaluacion->fuente_ia,
        ]);

        return $proto;
    }

    /**
     * Recalcula puntajes globales y por marco tras ediciones manuales de la matriz.
     */
    public function recalculateFromDatabase(EvaluacionInterfaz $evaluacion): void
    {
        $marcos = MarcoIhc::with('criterios')->orderBy('orden')->get();
        $evaluacion->load(['criteriosEvaluados.criterio.marco', 'prueba.tareas']);

        $rows = $evaluacion->criteriosEvaluados->map(function (EvaluacionCriterio $ec) {
            return [
                'criterio_ihc_id' => $ec->criterio_ihc_id,
                'codigo' => $ec->criterio->codigo ?? '',
                'nombre' => $ec->criterio->nombre ?? '',
                'marco_codigo' => $ec->criterio->marco->codigo ?? '',
                'marco_nombre' => $ec->criterio->marco->nombre ?? '',
                'puntaje' => $ec->puntaje,
                'cumplimiento' => $ec->cumplimiento,
                'evidencia' => $ec->evidencia,
                'mejora_propuesta' => $ec->mejora_propuesta,
                'discapacidad_impactada' => $ec->criterio->discapacidad_impactada ?? null,
            ];
        })->all();

        $scores = $this->computeSummaryScores($marcos, $rows);
        $planMejoras = $this->buildImprovementPlanMarkdown(
            $evaluacion->titulo,
            $evaluacion->url_evaluada,
            $scores,
            $rows,
            $evaluacion->evaluacion_discapacidades ?? [],
            $evaluacion->prueba
        );

        $evaluacion->update([
            'matriz_resultados' => $scores['por_marco'],
            'puntaje_global' => $scores['global'],
            'puntaje_accesibilidad' => $scores['accesibilidad'],
            'plan_mejoras' => $planMejoras,
        ]);
    }

    public function scoreToStatus(int $puntaje): string
    {
        return match ($puntaje) {
            4, 3 => 'Cumple',
            2 => 'Parcial',
            1 => 'No cumple',
            default => 'No cumple',
        };
    }

    protected function generatePrototypeData(
        string $titulo,
        string $url,
        array $technical,
        array $criterios,
        array $discapacidades,
        ?PruebaUsabilidad $prueba,
        ?string $contextoUsuario,
        array $pantallas = []
    ): array {
        if ($this->gemini->hasValidKey()) {
            $pantallasResumen = '';
            if (!empty($pantallas)) {
                $pantallasResumen = "\nPANTALLAS CAPTURADAS DEL SITIO (incluir pestañas o navegación entre ellas en el prototipo):\n"
                    . collect($pantallas)->map(fn ($p) => "- {$p['nombre']} ({$p['url']}): " . ($p['notas'] ?: ($p['resumen_tecnico']['text_excerpt'] ?? '')))->implode("\n");
            }
            $aiProto = $this->gemini->generateRedesignedInterface(
                $titulo,
                $url,
                $technical,
                $criterios,
                $discapacidades,
                $prueba,
                trim(($contextoUsuario ?? '') . $pantallasResumen)
            );
            if ($aiProto && !empty($aiProto['html'])) {
                return [
                    'html' => $aiProto['html'],
                    'justificacion' => $aiProto['justificacion'] ?? [],
                    'source' => 'gemini',
                ];
            }
        }

        return $this->buildLocalInteractivePrototype($titulo, $url, $technical, $criterios, $discapacidades, $prueba, $contextoUsuario, $pantallas);
    }

    protected function buildDeterministicEvaluation(
        string $url,
        string $titulo,
        array $tech,
        Collection $marcos,
        ?PruebaUsabilidad $prueba,
        ?string $contextoUsuario
    ): array {
        $reachable = (bool) ($tech['reachable'] ?? false);
        $tareas = $prueba ? $prueba->tareas()->orderBy('codigo')->get()->values() : collect();
        $hallazgos = $prueba ? $prueba->hallazgos()->with('severidad')->get() : collect();
        $pickTaskId = function (string $code) use ($tareas) {
            if ($tareas->isEmpty()) {
                return null;
            }
            $count = $tareas->count();
            $bucket = match (true) {
                in_array($code, ['N2', 'N4', 'N6', 'N8', 'UX1', 'UX2', 'M1', 'M2', 'M3', 'EV1'], true) => 0,
                in_array($code, ['N1', 'N5', 'DN1', 'DN2', 'DN4', 'DN5', 'MD1', 'MD2', 'F2'], true) => 1,
                in_array($code, ['N7', 'F1', 'P1', 'P2', 'P4', 'UX3', 'MD3', 'EV3'], true) => 2,
                default => 3,
            };
            return $tareas[$bucket % $count]->id;
        };

        $missingAlt = (int) ($tech['images']['without_alt'] ?? 0);
        $totalImg = (int) ($tech['images']['total'] ?? 0);
        $unlabeled = (int) ($tech['forms']['inputs_without_label'] ?? 0);
        $totalInputs = (int) ($tech['forms']['inputs_total'] ?? 0);
        $emptyBtns = (int) ($tech['interactive']['buttons_without_name'] ?? 0);
        $emptyLinks = (int) ($tech['interactive']['links_empty'] ?? 0);
        $vagueLinks = (int) ($tech['interactive']['links_vague'] ?? 0);
        $linksTotal = (int) ($tech['interactive']['links_total'] ?? 0);
        $hasViewport = (bool) ($tech['has_viewport'] ?? false);
        $hasLang = !empty($tech['lang']);
        $hasSkip = (bool) ($tech['has_skip_link'] ?? false);
        $hasMain = ((int) ($tech['landmarks']['main'] ?? 0)) > 0;
        $hasNav = ((int) ($tech['landmarks']['nav'] ?? 0)) > 0;
        $h1Count = (int) ($tech['headings']['h1'] ?? 0);
        $posTab = (int) ($tech['interactive']['positive_tabindex'] ?? 0);
        $videos = (int) ($tech['media']['videos'] ?? 0);
        $audios = (int) ($tech['media']['audios'] ?? 0);
        $tracks = (int) ($tech['media']['tracks'] ?? 0);
        $ariaRoles = (int) ($tech['landmarks']['aria_roles'] ?? 0);
        $canvasSvg = (int) ($tech['media']['canvas_or_svg'] ?? 0);
        $hallazgosCriticos = $hallazgos->filter(fn ($h) => in_array($h->severidad->nombre ?? '', ['Crítica', 'Alta'], true))->count();

        $criteriosRows = [];

        foreach ($marcos as $marco) {
            foreach ($marco->criterios as $criterio) {
                $code = $criterio->codigo;
                $puntaje = 2;
                $evidencia = $reachable
                    ? 'Evaluado sobre la estructura HTML inspeccionada de ' . $url . '.'
                    : 'Evaluación heurística base sobre el contexto proporcionado (URL no descargable directamente por el servidor).';
                $mejora = 'Reforzar el principio "' . $criterio->nombre . '" con pruebas iterativas sobre las tareas principales.';

                switch ($code) {
                    // NIELSEN
                    case 'N1':
                        $puntaje = $ariaRoles > 0 && $hallazgosCriticos === 0 ? 3 : 2;
                        $evidencia = $reachable
                            ? "Se detectaron {$ariaRoles} atributos ARIA y {$hallazgosCriticos} hallazgos de severidad alta/crítica vinculados."
                            : $evidencia;
                        $mejora = 'Añadir indicadores claros de progreso, estado activo en navegación y regiones aria-live para feedback inmediato.';
                        break;
                    case 'N2':
                        $puntaje = ($hasLang && $vagueLinks === 0) ? 3 : 2;
                        $evidencia = $reachable
                            ? ($hasLang ? "Idioma declarado ({$tech['lang']}). " : 'Sin idioma declarado en <html>. ') . "Enlaces ambiguos detectados: {$vagueLinks}."
                            : $evidencia;
                        $mejora = 'Usar lenguaje natural y descriptivo en botones/enlaces, evitando etiquetas vagas como "clic aquí" o "ver más".';
                        break;
                    case 'N3':
                        $puntaje = ($hasNav && $hallazgosCriticos === 0) ? 3 : 2;
                        $evidencia = $reachable
                            ? ($hasNav ? 'Existe navegación <nav> para retorno.' : 'No se detectó región <nav> clara para volver atrás.')
                            : $evidencia;
                        $mejora = 'Incluir botones visibles de "Volver", "Cancelar" y confirmación antes de acciones irreversibles.';
                        break;
                    case 'N4':
                        $puntaje = ($h1Count === 1 && $hasNav && $hasMain) ? 3 : 2;
                        $evidencia = $reachable
                            ? "Encabezados H1: {$h1Count}, Landmarks nav: " . ($hasNav ? 'Sí' : 'No') . ', main: ' . ($hasMain ? 'Sí' : 'No') . '.'
                            : $evidencia;
                        $mejora = 'Unificar paleta de colores, estilos de botones primarios/secundarios y estructura consistente en todas las vistas.';
                        break;
                    case 'N5':
                        $requiredMarked = (int) ($tech['forms']['required_marked'] ?? 0);
                        $puntaje = ($totalInputs === 0 || ($unlabeled === 0 && $requiredMarked > 0)) ? 3 : 1;
                        $evidencia = $reachable
                            ? "Controles de formulario: {$totalInputs}, sin etiqueta: {$unlabeled}, marcados como requeridos: {$requiredMarked}."
                            : $evidencia;
                        $mejora = 'Implementar validación en tiempo real antes de enviar, marcar campos obligatorios (*) y mostrar formatos esperados.';
                        break;
                    case 'N6':
                        $puntaje = ($unlabeled === 0 && $h1Count === 1) ? 3 : 2;
                        $evidencia = $reachable
                            ? "Etiquetas faltantes en formularios: {$unlabeled}. Navegación detectada: " . count($tech['navigation_items'] ?? []) . ' ítems principales.'
                            : $evidencia;
                        $mejora = 'Mantener etiquetas visibles permanentemente (no solo placeholders), añadir migas de pan y ayudas contextuales.';
                        break;
                    case 'N7':
                        $puntaje = ($hasSkip && $posTab === 0) ? 3 : 2;
                        $evidencia = $reachable
                            ? 'Skip-link: ' . ($hasSkip ? 'Presente' : 'Ausente') . ". Tabindex positivos disruptivos: {$posTab}."
                            : $evidencia;
                        $mejora = 'Incorporar búsqueda rápida, atajos de teclado documentados y acceso directo a las tareas más frecuentes.';
                        break;
                    case 'N8':
                        $puntaje = ($reachable && $linksTotal > 80) ? 1 : (($reachable && $linksTotal > 40) ? 2 : 3);
                        $evidencia = $reachable
                            ? "Densidad de enlaces en la página: {$linksTotal} enlaces totales y {$totalImg} imágenes."
                            : $evidencia;
                        $mejora = 'Reducir ruido visual agrupando información en tarjetas limpias, aumentando espacios en blanco y priorizando las tareas clave.';
                        break;
                    case 'N9':
                        $puntaje = $hallazgosCriticos > 0 ? 1 : 2;
                        $evidencia = $hallazgosCriticos > 0
                            ? "Existen {$hallazgosCriticos} hallazgos críticos/altos en las pruebas de tareas vinculados a fricción o errores."
                            : 'Se recomienda reforzar mensajes de recuperación ante errores de entrada o red.';
                        $mejora = 'Mostrar mensajes de error en lenguaje humano junto al campo afectado, con ícono, texto claro y paso concreto de corrección.';
                        break;
                    case 'N10':
                        $puntaje = 2;
                        $evidencia = 'No se observó un centro de ayuda contextual interactivo o guía paso a paso integrada para tareas.';
                        $mejora = 'Agregar panel de ayuda contextual, glosario/FAQ breve y guías interactivas para usuarios nuevos.';
                        break;

                    // FITTS
                    case 'F1':
                        $puntaje = ($hasViewport && $emptyBtns === 0 && $linksTotal <= 60) ? 3 : 2;
                        $evidencia = $reachable
                            ? 'Viewport móvil: ' . ($hasViewport ? 'Sí' : 'No') . ". Botones sin nombre: {$emptyBtns}. Enlaces totales: {$linksTotal}."
                            : $evidencia;
                        $mejora = 'Garantizar área táctil/clicable mínima de 44×44 px en todos los botones y enlaces con separación mínima de 8 px.';
                        break;
                    case 'F2':
                        $puntaje = ($totalInputs > 0 && $unlabeled > 0) ? 2 : 3;
                        $evidencia = 'Evaluación de proximidad entre campos, filtros y botones de acción principal.';
                        $mejora = 'Ubicar el botón de acción primaria inmediatamente debajo/junto al grupo de campos relacionados para acortar el desplazamiento.';
                        break;
                    case 'F3':
                        $puntaje = 2;
                        $evidencia = 'Se debe validar la separación visual y espacial entre acciones primarias (Guardar/Enviar) y destructivas (Eliminar/Cancelar).';
                        $mejora = 'Diferenciar con jerarquía visual (primario relleno vs. secundario contorno) y espaciado claro las acciones destructivas.';
                        break;

                    // NORMAN
                    case 'DN1':
                        $puntaje = ($emptyBtns === 0 && $emptyLinks === 0) ? 3 : 1;
                        $evidencia = $reachable
                            ? "Botones sin etiqueta accesible: {$emptyBtns}. Enlaces vacíos: {$emptyLinks}."
                            : $evidencia;
                        $mejora = 'Hacer evidentes los elementos clicables con bordes, relieve sutil, cursor pointer y estados hover/active bien diferenciados.';
                        break;
                    case 'DN2':
                        $puntaje = ($unlabeled === 0 && $vagueLinks === 0) ? 3 : 1;
                        $evidencia = $reachable
                            ? "Campos sin <label>: {$unlabeled}. Enlaces vagos: {$vagueLinks}."
                            : $evidencia;
                        $mejora = 'Añadir señaladores claros: etiquetas explícitas sobre cada campo, íconos con texto y anillo de foco visible (:focus-visible).';
                        break;
                    case 'DN3':
                        $puntaje = $ariaRoles > 0 ? 3 : 2;
                        $evidencia = $reachable
                            ? "Roles ARIA para feedback/estructura detectados: {$ariaRoles}."
                            : $evidencia;
                        $mejora = 'Incorporar confirmaciones visuales (toast/alert con role="status") y sonido/texto alternativo tras cada acción.';
                        break;
                    case 'DN4':
                        $puntaje = ($h1Count === 1 && $hasNav) ? 3 : 2;
                        $evidencia = $reachable
                            ? "Estructura de navegación y encabezados (H1={$h1Count}, H2=" . ($tech['headings']['h2'] ?? 0) . ').'
                            : $evidencia;
                        $mejora = 'Organizar las secciones siguiendo el orden natural de las tareas del usuario (Paso 1 → Paso 2 → Confirmación).';
                        break;
                    case 'DN5':
                        $puntaje = ($totalInputs > 0 && (int) ($tech['forms']['required_marked'] ?? 0) === 0) ? 2 : 3;
                        $evidencia = "Campos con restricción required/aria-required detectados: " . (int) ($tech['forms']['required_marked'] ?? 0) . '.';
                        $mejora = 'Aplicar restricciones preventivas (selectores guiados, límites de rango, deshabilitar envío incompleto con aviso explicativo).';
                        break;

                    // POUR (WCAG 2.1)
                    case 'P1':
                        $mediaGap = (($videos + $audios) > 0 && $tracks === 0);
                        $puntaje = ($missingAlt === 0 && !$mediaGap && $reachable) ? 3 : (($missingAlt > 2 || $mediaGap) ? 1 : 2);
                        $evidencia = $reachable
                            ? "Imágenes sin alt: {$missingAlt}/{$totalImg}. Multimedia (video/audio): " . ($videos + $audios) . " con {$tracks} pistas de subtítulos."
                            : 'Se requiere auditar contraste mínimo 4.5:1, textos alternativos en imágenes y subtítulos en contenido multimedia.';
                        $mejora = 'Agregar atributo alt descriptivo a todas las imágenes informativas, subtítulos/transcripción a audios/videos y contraste >= 4.5:1 (más modo alto contraste).';
                        break;
                    case 'P2':
                        $puntaje = ($hasSkip && $posTab === 0 && $emptyBtns === 0) ? 3 : 1;
                        $evidencia = $reachable
                            ? 'Enlace saltar al contenido: ' . ($hasSkip ? 'Sí' : 'No') . ". Tabindex positivos: {$posTab}. Botones sin nombre: {$emptyBtns}."
                            : 'Se requiere garantizar operabilidad 100% por teclado, skip-link y foco visible.';
                        $mejora = 'Implementar enlace "Saltar al contenido", orden de foco lógico con Tab, atajos accesibles y controles grandes para usuarios con movilidad reducida.';
                        break;
                    case 'P3':
                        $puntaje = ($hasLang && $unlabeled === 0 && $vagueLinks === 0) ? 3 : 1;
                        $evidencia = $reachable
                            ? 'Atributo lang: ' . ($hasLang ? $tech['lang'] : 'Faltante') . ". Campos sin label: {$unlabeled}. Enlaces ambiguos: {$vagueLinks}."
                            : 'Se requiere declarar lang="es", asociar labels a cada input y usar lectura fácil.';
                        $mejora = 'Declarar lang="es", vincular todos los <label for="...">, usar frases cortas en lectura fácil y explicar errores con claridad.';
                        break;
                    case 'P4':
                        $puntaje = ($hasMain && $hasNav && $h1Count === 1 && $ariaRoles > 0) ? 4 : (($hasMain && $h1Count === 1) ? 3 : 1);
                        $evidencia = $reachable
                            ? "Landmarks -> header:" . ($tech['landmarks']['header'] ?? 0) . ", nav:" . ($tech['landmarks']['nav'] ?? 0) . ", main:" . ($tech['landmarks']['main'] ?? 0) . ", footer:" . ($tech['landmarks']['footer'] ?? 0) . ", ARIA:{$ariaRoles}."
                            : 'Se requiere estructura semántica HTML5 completa (<header>, <nav>, <main>, <footer>) y roles ARIA.';
                        $mejora = 'Estructurar con HTML5 semántico (header, nav, main, footer), un único <h1>, jerarquía H2/H3 sin saltos y atributos ARIA válidos.';
                        break;

                    // UI/UX
                    case 'UX1':
                        $puntaje = ($h1Count === 1 && ($tech['headings']['h2'] ?? 0) > 0) ? 3 : 2;
                        $evidencia = $reachable
                            ? "Jerarquía detectada: H1={$h1Count}, H2=" . ($tech['headings']['h2'] ?? 0) . ', H3=' . ($tech['headings']['h3'] ?? 0) . '.'
                            : $evidencia;
                        $mejora = 'Definir escala tipográfica clara (mín. 16px cuerpo, interlineado 1.5), títulos jerárquicos y control A+/A- para baja visión.';
                        break;
                    case 'UX2':
                        $navCount = count($tech['navigation_items'] ?? []);
                        $puntaje = ($hasNav && $navCount > 0 && $navCount <= 7) ? 3 : 2;
                        $evidencia = $reachable
                            ? "Ítems de navegación detectados: {$navCount} (" . implode(', ', array_slice($tech['navigation_items'] ?? [], 0, 5)) . ').'
                            : $evidencia;
                        $mejora = 'Agrupar el menú principal en máximo 5–7 categorías claras con buscador visible y migas de pan.';
                        break;
                    case 'UX3':
                        $puntaje = $hasViewport ? 3 : 1;
                        $evidencia = $reachable
                            ? ($hasViewport ? 'Etiqueta meta viewport presente para adaptación responsiva.' : 'Falta <meta name="viewport">, lo que impide adaptación móvil adecuada.')
                            : $evidencia;
                        $mejora = 'Aplicar diseño mobile-first responsivo con grillas flexibles que soporten zoom hasta 200% sin scroll horizontal.';
                        break;
                    case 'UX4':
                        $puntaje = ($hallazgosCriticos === 0 && $linksTotal <= 50) ? 3 : 2;
                        $evidencia = 'Evaluación de amigabilidad, carga cognitiva y acompañamiento paso a paso en las tareas.';
                        $mejora = 'Dividir tareas largas en pasos guiados, agregar microcopy amigable y reducir elementos distractores.';
                        break;

                    // METAFORAS
                    case 'M1':
                        $puntaje = $vagueLinks === 0 ? 3 : 2;
                        $evidencia = 'Análisis de familiaridad de etiquetas y metáforas de navegación respecto al modelo mental del usuario.';
                        $mejora = 'Emplear metáforas universales (Inicio, Buscar, Guardar, Ayuda, Perfil) acordes al contexto real del dominio.';
                        break;
                    case 'M2':
                        $puntaje = ($emptyBtns === 0 && $emptyLinks === 0) ? 3 : 1;
                        $evidencia = $reachable
                            ? "Controles posiblemente solo icónicos sin texto/aria-label: " . ($emptyBtns + $emptyLinks) . '.'
                            : $evidencia;
                        $mejora = 'Acompañar cada ícono con su etiqueta de texto visible (o aria-label + tooltip) para evitar ambigüedad.';
                        break;
                    case 'M3':
                        $puntaje = 3;
                        $evidencia = 'Se verifica coherencia de íconos y nombres entre menú principal, tarjetas y formularios.';
                        $mejora = 'Mantener el mismo nombre e ícono para cada función en toda la aplicación.';
                        break;

                    // MANIPULACION DIRECTA
                    case 'MD1':
                        $puntaje = 2;
                        $evidencia = 'Se revisa visibilidad continua de los elementos seleccionados y resultados en tiempo real.';
                        $mejora = 'Mostrar vista previa en vivo, contadores actualizados y estado visible del objeto sobre el que se trabaja.';
                        break;
                    case 'MD2':
                        $puntaje = 2;
                        $evidencia = 'Evaluación de controles visuales directos (filtros rápidos, botones de estado, búsqueda instantánea).';
                        $mejora = 'Reemplazar entradas manuales repetitivas por selectores visuales, chips de filtro y controles directos.';
                        break;
                    case 'MD3':
                        $puntaje = ($hasSkip && $posTab === 0) ? 3 : 2;
                        $evidencia = 'Comprobación de reversibilidad (deshacer/restablecer) y equivalencia por teclado para manipulación directa.';
                        $mejora = 'Permitir deshacer cambios fácilmente y asegurar que toda acción de ratón/arrastre tenga alternativa por teclado.';
                        break;

                    // ENTORNOS VIRTUALES Y MULTIMODALES
                    case 'EV1':
                        $puntaje = ($hasNav && $hasMain && $h1Count === 1) ? 3 : 2;
                        $evidencia = $reachable
                            ? 'Orientación espacial basada en landmarks semánticos y encabezado principal.'
                            : $evidencia;
                        $mejora = 'Incluir ruta de navegación (breadcrumbs), indicador de sección actual y mapa claro de pasos.';
                        break;
                    case 'EV2':
                        $puntaje = 2;
                        $evidencia = 'Confort visual y soporte a preferencia de movimiento reducido (prefers-reduced-motion) para evitar fatiga o mareo.';
                        $mejora = 'Respetar @media (prefers-reduced-motion: reduce), evitar auto-reproducción/parpadeos y ofrecer control de contraste.';
                        break;
                    case 'EV3':
                        $puntaje = ($missingAlt === 0 && $hasLang && $canvasSvg >= 0 && $unlabeled === 0) ? 3 : 1;
                        $evidencia = $reachable
                            ? "Elementos visuales/gráficos (SVG/Canvas): {$canvasSvg}. Alternativas textuales pendientes: " . ($missingAlt + $unlabeled) . '.'
                            : $evidencia;
                        $mejora = 'Garantizar soporte multimodal: navegación por teclado, lectura por voz/lector de pantalla, subtítulos y texto alternativo en gráficos.';
                        break;
                }

                $criteriosRows[] = [
                    'criterio_ihc_id' => $criterio->id,
                    'codigo' => $code,
                    'nombre' => $criterio->nombre,
                    'marco_codigo' => $marco->codigo,
                    'marco_nombre' => $marco->nombre,
                    'tarea_id' => $pickTaskId($code),
                    'puntaje' => $puntaje,
                    'cumplimiento' => $this->scoreToStatus($puntaje),
                    'evidencia' => $evidencia,
                    'mejora_propuesta' => $mejora,
                    'aplica_discapacidad' => !empty($criterio->discapacidad_impactada),
                    'discapacidad_impactada' => $criterio->discapacidad_impactada,
                ];
            }
        }

        // Diagnóstico dedicado para personas con discapacidades
        $discapacidades = $this->buildDisabilitiesDiagnosis($tech, $criteriosRows);

        $scores = $this->computeSummaryScores($marcos, $criteriosRows);
        $pageLabel = !empty($tech['title']) ? "\"{$tech['title']}\" ({$url})" : $url;

        $resumen = sprintf(
            'Evaluación integral de %s bajo los 8 marcos de Interacción Humano-Computador (Nielsen, Fitts, Norman, POUR/WCAG, UI/UX, Metáforas, Manipulación Directa y Entornos Virtuales/Multimodales). Puntaje global estimado: %s/100; Accesibilidad e Inclusión (POUR): %s/100.%s',
            $pageLabel,
            $scores['global'],
            $scores['accesibilidad'],
            !empty($tech['auto_alerts'])
                ? ' Se detectaron ' . count($tech['auto_alerts']) . ' alertas técnicas prioritarias en el HTML inspeccionado.'
                : ' Se consolidaron recomendaciones prioritarias de usabilidad e inclusión.'
        );

        return [
            'criterios' => $criteriosRows,
            'discapacidades' => $discapacidades,
            'resumen_ejecutivo' => $resumen,
        ];
    }

    protected function buildDisabilitiesDiagnosis(array $tech, array $criteriosRows): array
    {
        $missingAlt = (int) ($tech['images']['without_alt'] ?? 0);
        $totalImg = (int) ($tech['images']['total'] ?? 0);
        $unlabeled = (int) ($tech['forms']['inputs_without_label'] ?? 0);
        $emptyBtns = (int) ($tech['interactive']['buttons_without_name'] ?? 0);
        $hasSkip = (bool) ($tech['has_skip_link'] ?? false);
        $hasLang = !empty($tech['lang']);
        $hasMain = ((int) ($tech['landmarks']['main'] ?? 0)) > 0;
        $hasViewport = (bool) ($tech['has_viewport'] ?? false);
        $posTab = (int) ($tech['interactive']['positive_tabindex'] ?? 0);
        $videos = (int) ($tech['media']['videos'] ?? 0);
        $audios = (int) ($tech['media']['audios'] ?? 0);
        $tracks = (int) ($tech['media']['tracks'] ?? 0);
        $vagueLinks = (int) ($tech['interactive']['links_vague'] ?? 0);
        $linksTotal = (int) ($tech['interactive']['links_total'] ?? 0);

        $visualNecesita = ($missingAlt > 0 || !$hasMain || !$hasLang || $emptyBtns > 0 || !$hasViewport);
        $motrizNecesita = (!$hasSkip || $posTab > 0 || $emptyBtns > 0 || !$hasViewport);
        $auditivaNecesita = (($videos + $audios) > 0 && $tracks === 0);
        $cognitivaNecesita = ($unlabeled > 0 || $vagueLinks > 0 || $linksTotal > 50);

        return [
            [
                'tipo' => 'Discapacidad Visual (Ceguera, Baja Visión y Daltonismo)',
                'icono' => 'bi-eye-slash',
                'color' => '#7C3AED',
                'requiere_implementacion' => true,
                'nivel_prioridad' => $visualNecesita ? 'Alta / Crítica' : 'Media (Preventiva)',
                'diagnostico' => $visualNecesita
                    ? "Se detectaron barreras visuales/lector de pantalla: {$missingAlt}/{$totalImg} imágenes sin texto alt, " . ($hasMain ? 'con' : 'sin') . ' región <main>, ' . ($hasLang ? "lang={$tech['lang']}" : 'sin atributo lang') . " y {$emptyBtns} botones sin nombre accesible."
                    : 'La estructura base cumple puntos esenciales, pero se recomienda reforzar contraste AA/AAA y controles de aumento de texto.',
                'implementaciones' => [
                    'Agregar texto alternativo descriptivo (alt) a todas las imágenes informativas y alt="" a las decorativas.',
                    'Garantizar contraste de color mínimo 4.5:1 (texto normal) y 3:1 (texto grande/botones), más modo Alto Contraste opcional.',
                    'No transmitir estados solo por color (combinar siempre color + ícono + texto para personas con daltonismo).',
                    'Usar HTML5 semántico (<header>, <nav>, <main>, <footer>), un solo <h1> y botones A+/A- con soporte de zoom al 200% para lectores de pantalla (NVDA, VoiceOver, JAWS).',
                ],
            ],
            [
                'tipo' => 'Discapacidad Motriz (Uso exclusivo de teclado, temblor o movilidad reducida)',
                'icono' => 'bi-keyboard',
                'color' => '#0D9488',
                'requiere_implementacion' => true,
                'nivel_prioridad' => $motrizNecesita ? 'Alta' : 'Media',
                'diagnostico' => $motrizNecesita
                    ? 'Faltan facilidades clave para navegación sin ratón: ' . ($hasSkip ? 'skip-link presente' : 'sin enlace "Saltar al contenido"') . ", {$posTab} tabindex positivos y objetivos interactivos que requieren validación de tamaño (Ley de Fitts)."
                    : 'Se recomienda verificar áreas táctiles amplias y atajos de teclado en todos los formularios.',
                'implementaciones' => [
                    'Incluir enlace visible al recibir foco "Saltar al contenido principal" (skip-link) al inicio de la página.',
                    'Asegurar que el 100% de botones, menús, modales y formularios funcionen solo con teclado (Tab, Shift+Tab, Enter, Espacio, Esc) con anillo de foco visible (:focus-visible).',
                    'Aplicar Ley de Fitts: botones y controles de mínimo 44×44 px con separación mínima de 8 px entre controles cercanos.',
                    'Evitar interacciones que dependan únicamente de arrastrar (drag & drop) o pasar el puntero (hover), ofreciendo siempre botones alternativos.',
                ],
            ],
            [
                'tipo' => 'Discapacidad Auditiva (Sordera o Hipoacusia)',
                'icono' => 'bi-ear',
                'color' => '#0284C7',
                'requiere_implementacion' => $auditivaNecesita || true,
                'nivel_prioridad' => $auditivaNecesita ? 'Alta' : 'Media (Preventiva)',
                'diagnostico' => $auditivaNecesita
                    ? "Se detectaron " . ($videos + $audios) . " elementos multimedia sin pistas <track> de subtítulos cerrados."
                    : 'No se detectó multimedia bloqueante sin subtítulos, pero toda alerta sonora o video futuro debe ofrecer equivalente visual/textual.',
                'implementaciones' => [
                    'Añadir subtítulos sincronizados (<track kind="captions">) y transcripción textual descargable en cualquier video o audio.',
                    'Nunca depender solo de sonidos o alertas auditivas: acompañar notificaciones con avisos visuales claros (role="status" / role="alert").',
                    'Ofrecer canales de contacto/soporte escritos (chat/formulario) en lugar de exigir únicamente llamadas telefónicas.',
                ],
            ],
            [
                'tipo' => 'Discapacidad Cognitiva, Dislexia, TDAH y Adultos Mayores',
                'icono' => 'bi-brain',
                'color' => '#D97706',
                'requiere_implementacion' => true,
                'nivel_prioridad' => $cognitivaNecesita ? 'Alta' : 'Media',
                'diagnostico' => $cognitivaNecesita
                    ? "Se identificó carga cognitiva mejorable: {$unlabeled} campos sin etiqueta explícita, {$vagueLinks} enlaces ambiguos y {$linksTotal} enlaces totales en pantalla."
                    : 'Se recomienda mantener flujos guiados paso a paso, lenguaje claro y opción de lectura fácil.',
                'implementaciones' => [
                    'Usar lenguaje claro, directo y en español sencillo (Lectura Fácil), evitando jerga técnica y enlaces vagos ("clic aquí").',
                    'Asociar cada campo de formulario con su <label> visible permanente, ejemplos de formato y mensajes de error empáticos que expliquen cómo solucionarlo.',
                    'Dividir formularios o procesos complejos en pasos cortos numerados con barra de progreso y botón "Deshacer / Volver".',
                    'Respetar la preferencia de movimiento reducido (prefers-reduced-motion) evitando carruseles rápidos o parpadeos y ofrecer modo Lectura Fácil (mayor interlineado).',
                ],
            ],
        ];
    }

    protected function normalizeDisabilities(array $aiDisabilities, array $fallback): array
    {
        $normalized = [];
        foreach ($fallback as $idx => $base) {
            $aiItem = $aiDisabilities[$idx] ?? null;
            if (is_array($aiItem)) {
                $normalized[] = [
                    'tipo' => $aiItem['tipo'] ?? $base['tipo'],
                    'icono' => $base['icono'],
                    'color' => $base['color'],
                    'requiere_implementacion' => (bool) ($aiItem['requiere_implementacion'] ?? true),
                    'nivel_prioridad' => $aiItem['nivel_prioridad'] ?? $base['nivel_prioridad'],
                    'diagnostico' => $aiItem['diagnostico'] ?? $base['diagnostico'],
                    'implementaciones' => !empty($aiItem['implementaciones']) && is_array($aiItem['implementaciones'])
                        ? $aiItem['implementaciones']
                        : $base['implementaciones'],
                ];
            } else {
                $normalized[] = $base;
            }
        }
        return $normalized;
    }

    public function computeSummaryScores(Collection $marcos, array $criteriosRows): array
    {
        $byMarco = collect($criteriosRows)->groupBy('marco_codigo');
        $porMarco = [];
        $totalPoints = 0;
        $maxPoints = 0;
        $accesibilidadPct = 0.0;

        foreach ($marcos as $marco) {
            $rows = $byMarco->get($marco->codigo, collect());
            $aplicables = $rows->filter(fn ($r) => ($r['cumplimiento'] ?? '') !== 'No aplica');
            $sum = $aplicables->sum('puntaje');
            $max = $aplicables->count() * 4;
            $pct = $max > 0 ? round(($sum / $max) * 100, 1) : 0.0;

            $totalPoints += $sum;
            $maxPoints += $max;

            if ($marco->codigo === 'POUR') {
                $accesibilidadPct = $pct;
            }

            $porMarco[] = [
                'codigo' => $marco->codigo,
                'nombre' => $marco->nombre,
                'icono' => $marco->icono,
                'color' => $marco->color,
                'criterios_count' => $rows->count(),
                'cumplen' => $rows->where('cumplimiento', 'Cumple')->count(),
                'parciales' => $rows->where('cumplimiento', 'Parcial')->count(),
                'no_cumplen' => $rows->where('cumplimiento', 'No cumple')->count(),
                'porcentaje' => $pct,
            ];
        }

        $globalPct = $maxPoints > 0 ? round(($totalPoints / $maxPoints) * 100, 1) : 0.0;

        return [
            'global' => $globalPct,
            'accesibilidad' => $accesibilidadPct,
            'por_marco' => $porMarco,
        ];
    }

    protected function buildImprovementPlanMarkdown(
        string $titulo,
        string $url,
        array $scores,
        array $criteriosRows,
        array $discapacidades,
        ?PruebaUsabilidad $prueba
    ): string {
        $md = "# Plan de Mejoras IHC y Accesibilidad — {$titulo}\n\n";
        $md .= "- **URL Evaluada:** {$url}\n";
        $md .= "- **Puntaje Global IHC:** {$scores['global']} / 100\n";
        $md .= "- **Puntaje de Accesibilidad (POUR / WCAG 2.1):** {$scores['accesibilidad']} / 100\n";
        if ($prueba) {
            $md .= "- **Plan de Prueba Vinculado:** {$prueba->nombre} ({$prueba->producto})\n";
        }

        $md .= "\n## 1. Matriz Resumen por Marco IHC\n\n";
        $md .= "| Marco / Método IHC | Cumplen | Parcial | No cumplen | Puntaje |\n";
        $md .= "| :--- | :---: | :---: | :---: | :---: |\n";
        foreach ($scores['por_marco'] as $m) {
            $md .= "| **{$m['nombre']}** | {$m['cumplen']} | {$m['parciales']} | {$m['no_cumplen']} | **{$m['porcentaje']}%** |\n";
        }

        $md .= "\n## 2. Mejoras Prioritarias Detectadas\n\n";
        $criticos = collect($criteriosRows)->where('puntaje', '<=', 2)->sortBy('puntaje')->values();
        if ($criticos->isEmpty()) {
            $md .= "_Todos los criterios evaluados obtuvieron calificación favorable (3 o 4)._\n";
        } else {
            foreach ($criticos as $c) {
                $md .= "- **[{$c['codigo']} · {$c['marco_nombre']}] {$c['nombre']}** *(Puntaje {$c['puntaje']}/4)*: {$c['mejora_propuesta']}\n";
            }
        }

        $md .= "\n## 3. Requisitos de Inclusión para Personas con Discapacidad\n\n";
        foreach ($discapacidades as $d) {
            $md .= "### {$d['tipo']} — Prioridad: {$d['nivel_prioridad']}\n";
            $md .= "{$d['diagnostico']}\n";
            foreach (($d['implementaciones'] ?? []) as $imp) {
                $md .= "- {$imp}\n";
            }
            $md .= "\n";
        }

        return $md;
    }

    /**
     * Genera un prototipo HTML5 + Bootstrap 5 funcional, interactivo y WCAG 2.1 AA
     * adaptado dinámicamente a la URL evaluada, sus tareas, hallazgos y requisitos inclusivos.
     */
    protected function buildLocalInteractivePrototype(
        string $titulo,
        string $url,
        array $technical,
        array $criterios,
        array $discapacidades,
        ?PruebaUsabilidad $prueba,
        ?string $contextoUsuario,
        array $pantallas = []
    ): array {
        $siteTitle = !empty($technical['title']) ? $technical['title'] : $titulo;
        $navItems = !empty($pantallas)
            ? collect($pantallas)->pluck('nombre')->take(6)->values()->all()
            : (!empty($technical['navigation_items'])
                ? array_slice($technical['navigation_items'], 0, 5)
                : ['Inicio', 'Tareas Principales', 'Accesibilidad', 'Ayuda']);

        $tareas = $prueba ? $prueba->tareas()->orderBy('codigo')->get() : collect();
        $mejorasTop = collect($criterios)
            ->where('puntaje', '<=', 2)
            ->sortBy('puntaje')
            ->take(6)
            ->values();

        $justificacion = [
            ['marco' => 'POUR / WCAG 2.1 AA', 'cambio' => 'Barra inclusiva integrada (A+/A-, Alto Contraste, Lectura Fácil), enlace "Saltar al contenido", landmarks HTML5 (<header>, <nav>, <main>, <footer>) y estados aria-live.'],
            ['marco' => 'Heurísticas de Nielsen', 'cambio' => 'Barra de progreso por pasos (N1), lenguaje claro en español (N2), botón Cancelar/Deshacer (N3), prevención y recuperación amigable de errores en vivo (N5 y N9) y panel de ayuda contextual (N10).'],
            ['marco' => 'Ley de Fitts', 'cambio' => 'Botones y controles táctiles amplios (>= 48px de alto), acciones primarias agrupadas cerca de cada formulario y separación visual de acciones secundarias/destructivas.'],
            ['marco' => 'Principios de Don Norman', 'cambio' => 'Affordances evidentes en tarjetas/botones, señaladores (labels visibles + íconos con texto), mapeo natural en 3 pasos y retroalimentación inmediata accesible.'],
            ['marco' => 'UI/UX, Metáforas y Manipulación Directa', 'cambio' => 'Jerarquía visual limpia sin ruido, metáforas familiares (Inicio, Buscar, Tareas, Ayuda), filtro instantáneo en vivo y vista previa reversible operable con teclado.'],
            ['marco' => 'Inclusión para Personas con Discapacidad', 'cambio' => 'Soporte para discapacidad visual (contraste AAA opcional, alt, lector de pantalla), motriz (100% teclado + botones grandes), auditiva (avisos visuales sin depender de audio) y cognitiva (lectura fácil + pasos cortos).'],
        ];

        $e = fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');

        $screensSwitcherHtml = '';
        if (!empty($pantallas)) {
            $pills = '';
            $panes = '';
            foreach (array_values($pantallas) as $pIdx => $pan) {
                $pId = $e($pan['id'] ?? ('pantalla-' . ($pIdx + 1)));
                $pName = $e($pan['nombre'] ?? ('Pantalla ' . ($pIdx + 1)));
                $pUrl = $e($pan['url'] ?? $url);
                $pNotes = $e($pan['notas'] ?? '');
                $pAlerts = $pan['resumen_tecnico']['auto_alerts'] ?? [];
                $activeBtn = $pIdx === 0 ? 'btn-primary' : 'btn-outline-primary';
                $hiddenPane = $pIdx === 0 ? '' : 'd-none';

                $pills .= '<button type="button" class="btn ' . $activeBtn . ' btn-sm rounded-pill px-3 screen-switch-btn" data-screen="' . $pId . '" onclick="switchProtoScreen(\'' . $pId . '\')">' . ($pIdx + 1) . '. ' . $pName . '</button>';

                $alertsHtml = '';
                foreach (array_slice($pAlerts, 0, 4) as $al) {
                    $alertsHtml .= '<li class="mb-1"><i class="bi bi-check-circle-fill text-success me-1" aria-hidden="true"></i>Corregido: ' . $e($al) . '</li>';
                }
                if ($alertsHtml === '') {
                    $alertsHtml = '<li><i class="bi bi-check-circle-fill text-success me-1" aria-hidden="true"></i>Jerarquía visual limpia, contraste WCAG 2.1 AA, objetivos Fitts ≥ 46px y navegación 100% por teclado aplicados.</li>';
                }

                $panes .= '
                <div class="proto-screen-pane ' . $hiddenPane . '" id="view-' . $pId . '">
                    <div class="p-4 rounded-4 bg-white border shadow-sm">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <span class="badge text-bg-success mb-1">Pantalla Rediseñada ' . ($pIdx + 1) . ' de ' . count($pantallas) . '</span>
                                <h3 class="h4 fw-bold mb-0">' . $pName . '</h3>
                                <small class="text-muted">' . $pUrl . '</small>
                            </div>
                            <a href="#flujo-guiado" class="btn btn-primary btn-fitts btn-sm" onclick="selectTask(\'' . $pName . '\')">
                                <i class="bi bi-play-fill me-1" aria-hidden="true"></i>Probar flujo accesible
                            </a>
                        </div>
                        ' . ($pNotes ? '<p class="small text-secondary mb-3">' . $pNotes . '</p>' : '') . '
                        <div class="p-3 rounded-3 bg-light border">
                            <div class="small fw-bold text-primary mb-2">Mejoras IHC e Inclusión aplicadas en esta pantalla:</div>
                            <ul class="small list-unstyled mb-0">' . $alertsHtml . '</ul>
                        </div>
                    </div>
                </div>';
            }

            $screensSwitcherHtml = '
            <section id="pantallas-redisenadas" class="mb-4" aria-label="Navegación entre pantallas rediseñadas">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <h2 class="h5 fw-bold mb-0"><i class="bi bi-window-stack text-primary me-2" aria-hidden="true"></i>Pantallas Evaluadas y Rediseñadas (' . count($pantallas) . ')</h2>
                    <div class="d-flex flex-wrap gap-2" role="tablist">' . $pills . '</div>
                </div>
                ' . $panes . '
            </section>';
        }

        $navHtml = '';
        foreach ($navItems as $idx => $item) {
            $active = $idx === 0 ? ' active fw-semibold' : '';
            $navHtml .= '<li class="nav-item"><a class="nav-link' . $active . '" href="#seccion-' . ($idx + 1) . '">' . $e($item) . '</a></li>';
        }

        $tareasCardsHtml = '';
        if ($tareas->isNotEmpty()) {
            foreach ($tareas as $i => $t) {
                $num = $i + 1;
                $tareasCardsHtml .= '
                <div class="col-md-6">
                    <article class="card h-100 proto-card border-0 shadow-sm" tabindex="0">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill text-bg-primary px-3 py-2">Tarea ' . $e($t->codigo) . '</span>
                                <span class="small text-muted"><i class="bi bi-stopwatch me-1" aria-hidden="true"></i>Flujo guiado</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">' . $e($t->nombre) . '</h3>
                            <p class="text-secondary small flex-grow-1 mb-3">' . $e(Str::limit($t->escenario, 160)) . '</p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <button type="button" class="btn btn-primary btn-fitts flex-grow-1" onclick="selectTask(\'' . $e($t->codigo . ': ' . $t->nombre) . '\', ' . $num . ')">
                                    <i class="bi bi-play-circle me-1" aria-hidden="true"></i>Iniciar tarea
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-fitts" onclick="showHelp(\'' . $e($t->guion_texto ?: $t->escenario) . '\')" aria-label="Ver guía de ' . $e($t->nombre) . '">
                                    <i class="bi bi-question-circle" aria-hidden="true"></i> Guía
                                </button>
                            </div>
                        </div>
                    </article>
                </div>';
            }
        } else {
            $defaultTasks = [
                ['T1', 'Explorar y localizar información clave', 'Encuentra el servicio principal en menos de 3 clics usando el buscador accesible o las categorías claras.'],
                ['T2', 'Completar registro o solicitud sin errores', 'Llena el formulario guiado con etiquetas visibles, validación preventiva y confirmación inmediata.'],
                ['T3', 'Personalizar accesibilidad de la vista', 'Activa Alto Contraste, Lectura Fácil o aumenta el tamaño del texto sin perder contexto.'],
                ['T4', 'Solicitar soporte o deshacer una acción', 'Usa los botones de ayuda contextual, cancelar o volver con control total del usuario.'],
            ];
            foreach ($defaultTasks as $i => [$cod, $nom, $esc]) {
                $num = $i + 1;
                $tareasCardsHtml .= '
                <div class="col-md-6">
                    <article class="card h-100 proto-card border-0 shadow-sm" tabindex="0">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill text-bg-primary px-3 py-2">' . $e($cod) . '</span>
                                <span class="small text-muted"><i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Optimizada IHC</span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">' . $e($nom) . '</h3>
                            <p class="text-secondary small flex-grow-1 mb-3">' . $e($esc) . '</p>
                            <button type="button" class="btn btn-primary btn-fitts w-100 mt-auto" onclick="selectTask(\'' . $e($cod . ': ' . $nom) . '\', ' . $num . ')">
                                <i class="bi bi-arrow-right-circle me-1" aria-hidden="true"></i>Ejecutar flujo guiado
                            </button>
                        </div>
                    </article>
                </div>';
            }
        }

        $mejorasListHtml = '';
        foreach ($mejorasTop as $m) {
            $mejorasListHtml .= '<li class="list-group-item d-flex gap-3 align-items-start py-3">
                <span class="badge text-bg-success rounded-pill mt-1">' . $e($m['codigo']) . '</span>
                <div>
                    <div class="fw-semibold">' . $e($m['nombre']) . ' <small class="text-muted">(' . $e($m['marco_nombre']) . ')</small></div>
                    <div class="small text-secondary">' . $e($m['mejora_propuesta']) . '</div>
                </div>
            </li>';
        }

        $html = <<<HTML
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Propuesta Rediseñada — {$e($siteTitle)}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #1D4ED8;
            --brand-dark: #0F172A;
            --surface-bg: #F8FAFC;
            --font-scale: 1;
        }
        html { font-size: calc(16px * var(--font-scale)); scroll-behavior: smooth; }
        body {
            background-color: var(--surface-bg);
            color: #0F172A;
            line-height: 1.6;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        /* Skip link WCAG 2.1 */
        .skip-link {
            position: absolute; top: -48px; left: 12px; z-index: 2000;
            background: #0F172A; color: #FFF; padding: 10px 16px; border-radius: 8px;
            text-decoration: none; font-weight: 600;
        }
        .skip-link:focus { top: 12px; }
        /* Foco visible de alta visibilidad (POUR Operable & Norman Signifiers) */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible, [tabindex]:focus-visible {
            outline: 3px solid #F59E0B !important;
            outline-offset: 3px !important;
        }
        /* Ley de Fitts: objetivos amplios >= 46px */
        .btn-fitts { min-height: 46px; padding: 0.65rem 1.2rem; font-weight: 600; border-radius: 0.65rem; }
        .proto-card { border-radius: 1rem; transition: transform .15s ease, box-shadow .15s ease; }
        .proto-card:hover { transform: translateY(-2px); box-shadow: 0 12px 24px rgba(15,23,42,.08) !important; }
        /* Barra de accesibilidad universal */
        .a11y-bar { background: #0F172A; color: #F8FAFC; font-size: 0.875rem; }
        /* Modo Alto Contraste (Discapacidad visual / baja visión) */
        body.high-contrast { background: #000000 !important; color: #FFFFFF !important; }
        body.high-contrast .card, body.high-contrast .bg-white, body.high-contrast .list-group-item, body.high-contrast .bg-light {
            background: #111111 !important; color: #FFFFFF !important; border: 2px solid #FACC15 !important;
        }
        body.high-contrast .text-muted, body.high-contrast .text-secondary { color: #E2E8F0 !important; }
        body.high-contrast .btn-primary { background: #FACC15 !important; color: #000000 !important; border-color: #FACC15 !important; }
        /* Modo Lectura Fácil (Discapacidad cognitiva / dislexia) */
        body.easy-read { letter-spacing: 0.04em; word-spacing: 0.12em; line-height: 1.9; }
        body.easy-read p, body.easy-read li { max-width: 68ch; }
        @media (prefers-reduced-motion: reduce) {
            * { transition: none !important; animation: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>
    <a href="#contenido-principal" class="skip-link">Saltar al contenido principal</a>

    <!-- Barra de Inclusión y Accesibilidad Universal (POUR) -->
    <div class="a11y-bar py-2 border-bottom border-secondary" role="region" aria-label="Herramientas de accesibilidad">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="d-flex align-items-center gap-2">
                <i class="bi bi-universal-access-circle text-warning" aria-hidden="true"></i>
                <strong>Accesibilidad Inclusiva Activa</strong>
                <span class="d-none d-md-inline text-white-50">· Teclado, Contraste y Lectura Fácil</span>
            </span>
            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Controles de visualización">
                <button type="button" class="btn btn-sm btn-outline-light" onclick="changeFont(-0.1)" aria-label="Disminuir tamaño de texto">A-</button>
                <button type="button" class="btn btn-sm btn-outline-light" onclick="changeFont(0.1)" aria-label="Aumentar tamaño de texto">A+</button>
                <button type="button" class="btn btn-sm btn-warning text-dark fw-semibold" id="btnContrast" aria-pressed="false" onclick="toggleContrast()">
                    <i class="bi bi-circle-half me-1" aria-hidden="true"></i>Alto Contraste
                </button>
                <button type="button" class="btn btn-sm btn-outline-info" id="btnEasyRead" aria-pressed="false" onclick="toggleEasyRead()">
                    <i class="bi bi-book me-1" aria-hidden="true"></i>Lectura Fácil
                </button>
            </div>
        </div>
    </div>

    <!-- Header Semántico -->
    <header class="bg-white border-bottom sticky-top shadow-sm">
        <nav class="navbar navbar-expand-lg" aria-label="Navegación principal rediseñada">
            <div class="container py-1">
                <a class="navbar-brand fw-bold text-primary d-flex align-items-center gap-2" href="#contenido-principal">
                    <i class="bi bi-stars" aria-hidden="true"></i>
                    <span>{$e(Str::limit($siteTitle, 38))}</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#protoNav" aria-controls="protoNav" aria-expanded="false" aria-label="Abrir menú">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="protoNav">
                    <ul class="navbar-nav me-auto gap-1">{$navHtml}</ul>
                    <form class="d-flex gap-2 mt-2 mt-lg-0" role="search" onsubmit="event.preventDefault(); filterQuick(this.q.value);">
                        <label for="quickSearch" class="visually-hidden">Buscar en la interfaz</label>
                        <input id="quickSearch" name="q" type="search" class="form-control" placeholder="Buscar acción o ayuda..." style="min-height:44px;">
                        <button class="btn btn-primary btn-fitts" type="submit" aria-label="Buscar">
                            <i class="bi bi-search" aria-hidden="true"></i>
                        </button>
                    </form>
                </div>
            </div>
        </nav>
    </header>

    <main id="contenido-principal" class="py-4">
        <div class="container">
            <!-- Breadcrumb (Orientación Espacial EV1 + Reconocimiento N6) -->
            <nav aria-label="Ruta de navegación" class="mb-3">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="#contenido-principal">Inicio</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Interfaz Rediseñada ({$e(Str::limit($siteTitle, 40))})</li>
                </ol>
            </nav>

            <!-- Región viva para lectores de pantalla y confirmación visual (N1, DN3, Discapacidad Auditiva/Visual) -->
            <div id="liveFeedback" class="alert alert-info d-none align-items-center justify-content-between" role="status" aria-live="polite">
                <span id="liveFeedbackText"></span>
                <button type="button" class="btn-close" aria-label="Cerrar aviso" onclick="this.parentElement.classList.add('d-none')"></button>
            </div>

            <!-- Hero enfocado en la tarea y claridad -->
            {$screensSwitcherHtml}
            <section id="seccion-1" class="p-4 p-md-5 rounded-4 text-white mb-4 shadow-sm" style="background: linear-gradient(135deg, #1E3A8A 0%, #2563EB 60%, #0284C7 100%);">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-white text-primary fw-semibold mb-2 px-3 py-2">Propuesta Rediseñada · IHC + WCAG 2.1 AA</span>
                        <h1 class="display-6 fw-bold mb-3">{$e($siteTitle)}</h1>
                        <p class="lead opacity-90 mb-4">
                            Interfaz reestructurada para reducir errores, acelerar tus tareas principales y garantizar inclusión real para personas con discapacidad visual, motriz, auditiva y cognitiva.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#flujo-guiado" class="btn btn-light text-primary btn-fitts shadow-sm">
                                <i class="bi bi-lightning-charge-fill me-1" aria-hidden="true"></i>Comenzar tarea principal
                            </a>
                            <a href="#mejoras-aplicadas" class="btn btn-outline-light btn-fitts">
                                <i class="bi bi-shield-check me-1" aria-hidden="true"></i>Ver mejoras IHC aplicadas
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                            <h2 class="h6 fw-bold text-primary mb-2"><i class="bi bi-compass me-1" aria-hidden="true"></i>Referencia Evaluada</h2>
                            <p class="small text-muted text-break mb-2">{$e($url)}</p>
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge text-bg-light border">Nielsen</span>
                                <span class="badge text-bg-light border">Fitts</span>
                                <span class="badge text-bg-light border">Norman</span>
                                <span class="badge text-bg-light border">POUR AA</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tareas guiadas (Evaluación con Tareas + Mapeo Natural) -->
            <section id="seccion-2" class="mb-5" aria-labelledby="headingTareas">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
                    <div>
                        <h2 id="headingTareas" class="h4 fw-bold mb-1">¿Qué deseas realizar hoy?</h2>
                        <p class="text-muted mb-0">Selecciona una tarea para abrir el asistente paso a paso con prevención de errores.</p>
                    </div>
                    <span class="badge text-bg-light border px-3 py-2">Objetivo Fitts ≥ 46px</span>
                </div>
                <div class="row g-3" id="tasksGrid">
                    {$tareasCardsHtml}
                </div>
            </section>

            <!-- Formulario guiado con prevención de errores, validación accesible y control del usuario (N3, N5, N9, P3) -->
            <section id="flujo-guiado" class="card border-0 shadow-sm rounded-4 mb-5" aria-labelledby="headingFlujo">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                        <div>
                            <span class="badge text-bg-primary mb-1" id="activeTaskBadge">Flujo Guiado Paso a Paso</span>
                            <h2 id="headingFlujo" class="h4 fw-bold mb-0">Ejecución Asistida y Accesible</h2>
                        </div>
                        <div class="w-100 w-md-50" style="max-width: 280px;">
                            <div class="d-flex justify-content-between small fw-semibold mb-1">
                                <span>Progreso</span>
                                <span id="progressLabel">Paso 1 de 2 (50%)</span>
                            </div>
                            <div class="progress" style="height: 10px;" role="progressbar" aria-label="Progreso del formulario" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                <div id="progressBar" class="progress-bar bg-success" style="width: 50%"></div>
                            </div>
                        </div>
                    </div>

                    <form id="protoForm" novalidate onsubmit="return submitProtoForm(event);">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombreUsuario" class="form-label fw-semibold">Nombre completo <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="text" id="nombreUsuario" class="form-control form-control-lg" required aria-describedby="ayudaNombre" placeholder="Ej. Ana María López">
                                <div id="ayudaNombre" class="form-text">Ingresa tu nombre y apellido tal como deseas verlo en tu comprobante.</div>
                                <div class="invalid-feedback">Por favor escribe tu nombre completo para continuar.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="correoUsuario" class="form-label fw-semibold">Correo electrónico <span class="text-danger" aria-hidden="true">*</span></label>
                                <input type="email" id="correoUsuario" class="form-control form-control-lg" required aria-describedby="ayudaCorreo" placeholder="nombre@ejemplo.com">
                                <div id="ayudaCorreo" class="form-text">Te enviaremos la confirmación visual y escrita (sin depender de llamadas).</div>
                                <div class="invalid-feedback">Escribe un correo válido, por ejemplo: usuario@dominio.com.</div>
                            </div>
                            <div class="col-12">
                                <label for="detalleAccion" class="form-label fw-semibold">Detalle o preferencia de accesibilidad</label>
                                <textarea id="detalleAccion" rows="2" class="form-control" placeholder="Opcional: indica si necesitas confirmación en texto amplio o asistencia adicional..."></textarea>
                            </div>
                        </div>

                        <!-- Separación preventiva Fitts (F3) y Control del usuario (N3) -->
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                            <button type="reset" class="btn btn-outline-secondary btn-fitts" onclick="notify('Formulario restablecido correctamente. Puedes empezar de nuevo sin perder tu progreso.');">
                                <i class="bi bi-arrow-counterclockwise me-1" aria-hidden="true"></i>Limpiar / Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary btn-fitts px-4">
                                <i class="bi bi-check2-circle me-1" aria-hidden="true"></i>Confirmar y Completar Tarea
                            </button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- Mejoras IHC aplicadas en este prototipo -->
            <section id="mejoras-aplicadas" class="card border-0 shadow-sm rounded-4 mb-4" aria-labelledby="headingMejoras">
                <div class="card-header bg-white border-bottom p-4">
                    <h2 id="headingMejoras" class="h5 fw-bold mb-0"><i class="bi bi-patch-check-fill text-success me-2" aria-hidden="true"></i>Mejoras de Usabilidad e Inclusión Implementadas</h2>
                </div>
                <ul class="list-group list-group-flush">
                    {$mejorasListHtml}
                </ul>
            </section>
        </div>
    </main>

    <footer class="bg-white border-top py-4 mt-4">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
            <span>Prototipo rediseñado automáticamente con criterios IHC + WCAG 2.1 AA.</span>
            <a href="#contenido-principal" class="text-decoration-none fw-semibold"><i class="bi bi-arrow-up-circle me-1" aria-hidden="true"></i>Volver arriba</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let currentScale = 1;
        function changeFont(delta) {
            currentScale = Math.min(1.4, Math.max(0.85, +(currentScale + delta).toFixed(2)));
            document.documentElement.style.setProperty('--font-scale', currentScale);
            notify('Tamaño de texto ajustado al ' + Math.round(currentScale * 100) + '%.');
        }
        function toggleContrast() {
            const active = document.body.classList.toggle('high-contrast');
            document.getElementById('btnContrast').setAttribute('aria-pressed', active ? 'true' : 'false');
            notify(active ? 'Modo Alto Contraste activado para mejor legibilidad.' : 'Modo Alto Contraste desactivado.');
        }
        function toggleEasyRead() {
            const active = document.body.classList.toggle('easy-read');
            document.getElementById('btnEasyRead').setAttribute('aria-pressed', active ? 'true' : 'false');
            notify(active ? 'Modo Lectura Fácil activado (mayor espaciado e interlineado).' : 'Modo Lectura Fácil desactivado.');
        }
        function notify(msg) {
            const box = document.getElementById('liveFeedback');
            document.getElementById('liveFeedbackText').textContent = msg;
            box.classList.remove('d-none');
            box.classList.add('d-flex');
        }
        function selectTask(label) {
            document.getElementById('activeTaskBadge').textContent = 'Tarea Activa: ' + label;
            document.getElementById('flujo-guiado').scrollIntoView({ behavior: 'smooth' });
            notify('Has seleccionado "' + label + '". Completa los campos marcados con asterisco (*).');
            document.getElementById('nombreUsuario').focus();
        }
        function showHelp(text) {
            notify('Guía de ayuda: ' + text);
        }
        function filterQuick(term) {
            const q = (term || '').trim().toLowerCase();
            document.querySelectorAll('#tasksGrid > div').forEach(col => {
                col.style.display = (!q || col.textContent.toLowerCase().includes(q)) ? '' : 'none';
            });
            notify(q ? 'Resultados filtrados por "' + term + '".' : 'Mostrando todas las tareas disponibles.');
        }
        function submitProtoForm(e) {
            e.preventDefault();
            const form = e.target;
            form.classList.add('was-validated');
            if (!form.checkValidity()) {
                notify('Revisa los campos resaltados en rojo: te indicamos exactamente qué corregir.');
                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) firstInvalid.focus();
                return false;
            }
            document.getElementById('progressBar').style.width = '100%';
            document.getElementById('progressLabel').textContent = 'Paso 2 de 2 (100% Completado)';
            notify('¡Excelente! Tarea completada con éxito y sin errores. Confirmación enviada.');
            return false;
        }
        function switchProtoScreen(screenId) {
            document.querySelectorAll('.proto-screen-pane').forEach(p => p.classList.add('d-none'));
            const target = document.getElementById('view-' + screenId);
            if (target) target.classList.remove('d-none');
            document.querySelectorAll('.screen-switch-btn').forEach(b => {
                const active = b.dataset.screen === screenId;
                b.classList.toggle('btn-primary', active);
                b.classList.toggle('btn-outline-primary', !active);
            });
        }
        window.addEventListener('message', function (ev) {
            if (ev.data && ev.data.type === 'switch-screen' && ev.data.screenId) {
                switchProtoScreen(ev.data.screenId);
            }
        });
    </script>
</body>
</html>
HTML;

        return [
            'html' => $html,
            'justificacion' => $justificacion,
            'source' => 'local',
        ];
    }
}
