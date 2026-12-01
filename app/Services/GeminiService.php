<?php

namespace App\Services;

use App\Models\PruebaUsabilidad;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeminiService
{
    protected $apiKey;

    protected $models = [
        'gemini-2.5-flash',
        'gemini-1.5-flash',
    ];

    public function __construct()
    {
        $this->apiKey = env('GEMINI_API_KEY');
    }

    public function hasValidKey(): bool
    {
        return !empty($this->apiKey) && $this->apiKey !== 'tu_clave_aqui';
    }

    public function analyzeObservations($text)
    {
        if (!$this->hasValidKey()) {
            return $this->getMockResponse($text);
        }

        $data = $this->callGeminiJson($this->buildPrompt($text));
        if ($data && isset($data['summary'])) {
            return $data;
        }

        return $this->getMockResponse($text);
    }

    /**
     * Genera un Sprint Backlog estructurado a partir de las pruebas, tareas y hallazgos reales en BD.
     */
    public function generateSprintBacklog(Collection $pruebas, string $nombreAplicativo): array
    {
        $consolidado = $pruebas->map(function ($prueba) {
            $plan = "Plan: {$prueba->nombre} (Producto: {$prueba->producto})\n";
            $tareas = $prueba->tareas && $prueba->tareas->isNotEmpty()
                ? $prueba->tareas->map(fn ($t) => "- Tarea {$t->codigo}: {$t->nombre} | Escenario: {$t->escenario}")->implode("\n")
                : '- Sin tareas registradas';
            $hallazgos = $prueba->hallazgos && $prueba->hallazgos->isNotEmpty()
                ? $prueba->hallazgos->map(function ($h) {
                    $sev = $h->severidad->nombre ?? 'Media';
                    $pri = $h->prioridad->nombre ?? 'Media';
                    return "- Hallazgo [{$sev} / Prioridad {$pri}]: {$h->problema} -> Recomendación: {$h->recomendacion}";
                })->implode("\n")
                : '- Sin hallazgos registrados';

            return "{$plan}{$tareas}\n{$hallazgos}";
        })->implode("\n---\n");

        if ($this->hasValidKey()) {
            $prompt = $this->buildSprintPlannerInstructions()
                . "\n\nDatos de entrada para el aplicativo \"{$nombreAplicativo}\":\n"
                . $consolidado
                . "\n\nTarea: Genera el Sprint Backlog completo con Épicas, Story Points, criterios de aceptación y síntesis estratégica.";

            $data = $this->callGeminiJson($prompt);
            if ($data && isset($data['markdown'])) {
                $data['source'] = 'gemini';
                return $this->enrichBacklogResult($data);
            }
        }

        return $this->enrichBacklogResult(
            $this->buildLocalBacklogFallback($pruebas, $nombreAplicativo)
        );
    }

    /**
     * Evalúa una interfaz web bajo los 8 marcos de IHC (Nielsen, Fitts, Norman, POUR,
     * UI/UX, Metáforas, Manipulación Directa y Entornos Virtuales) y analiza necesidades
     * para personas con discapacidad usando Google Gemini.
     */
    public function evaluateInterfaceComprehensive(
        string $url,
        string $titulo,
        array $technical,
        Collection $marcos,
        ?PruebaUsabilidad $prueba = null,
        ?string $contextoUsuario = null
    ): ?array {
        if (!$this->hasValidKey()) {
            return null;
        }

        $criteriosLista = [];
        foreach ($marcos as $m) {
            foreach ($m->criterios as $c) {
                $criteriosLista[] = "{$c->codigo} ({$m->nombre}): {$c->nombre}";
            }
        }

        $tareasText = 'Sin tareas vinculadas.';
        if ($prueba) {
            $prueba->loadMissing(['tareas', 'hallazgos.severidad']);
            if ($prueba->tareas->isNotEmpty()) {
                $tareasText = $prueba->tareas
                    ->map(fn ($t) => "- {$t->codigo}: {$t->nombre} (Escenario: {$t->escenario})")
                    ->implode("\n");
            }
        }

        $techSummary = json_encode([
            'reachable' => $technical['reachable'] ?? false,
            'title' => $technical['title'] ?? null,
            'lang' => $technical['lang'] ?? null,
            'has_viewport' => $technical['has_viewport'] ?? false,
            'headings' => $technical['headings'] ?? [],
            'landmarks' => $technical['landmarks'] ?? [],
            'has_skip_link' => $technical['has_skip_link'] ?? false,
            'images' => $technical['images'] ?? [],
            'forms' => $technical['forms'] ?? [],
            'interactive' => $technical['interactive'] ?? [],
            'media' => $technical['media'] ?? [],
            'navigation_items' => $technical['navigation_items'] ?? [],
            'auto_alerts' => $technical['auto_alerts'] ?? [],
            'text_excerpt' => mb_substr((string) ($technical['text_excerpt'] ?? ''), 0, 700),
        ], JSON_UNESCAPED_UNICODE);

        $prompt = "Eres un profesor experto en Interacción Humano-Computador (IHC), UI/UX y Accesibilidad WCAG 2.1 AA.\n"
            . "Evalúa la interfaz web \"{$titulo}\" ({$url}) usando los datos reales de auditoría HTML, el contexto del evaluador y las tareas.\n"
            . "CONTEXTO DEL EVALUADOR: " . ($contextoUsuario ?: 'Evaluación integral de usabilidad e inclusión.') . "\n"
            . "TAREAS DE USABILIDAD:\n{$tareasText}\n"
            . "AUDITORÍA TÉCNICA HTML/DOM:\n{$techSummary}\n\n"
            . "CRITERIOS A EVALUAR (puntaje entero de 0 a 4 donde 1=No cumple, 2=Parcial, 3=Bueno, 4=Excelente):\n"
            . implode("\n", $criteriosLista) . "\n\n"
            . "RESPONDE ÚNICAMENTE CON UN JSON VÁLIDO EN ESPAÑOL CON ESTA ESTRUCTURA EXACTA:\n"
            . "{\n"
            . "  \"resumen_ejecutivo\": \"Resumen claro y amigable del estado de la interfaz y sus mayores oportunidades de mejora\",\n"
            . "  \"criterios\": [\n"
            . "    { \"codigo\": \"N1\", \"puntaje\": 2, \"evidencia\": \"Hallazgo concreto observado\", \"mejora_propuesta\": \"Mejora accionable específica\" }\n"
            . "  ],\n"
            . "  \"discapacidades\": [\n"
            . "    {\n"
            . "      \"tipo\": \"Discapacidad Visual (Ceguera, Baja Visión y Daltonismo)\",\n"
            . "      \"requiere_implementacion\": true,\n"
            . "      \"nivel_prioridad\": \"Alta | Media\",\n"
            . "      \"diagnostico\": \"Qué falla o qué falta para personas con esta discapacidad\",\n"
            . "      \"implementaciones\": [\"Implementación concreta 1\", \"Implementación concreta 2\"]\n"
            . "    }\n"
            . "  ]\n"
            . "}\n"
            . "Incluye exactamente 4 bloques en discapacidades: Visual, Motriz, Auditiva y Cognitiva.";

        return $this->callGeminiJson($prompt);
    }

    /**
     * Genera con Google Gemini un prototipo completo HTML5 + Bootstrap 5 rediseñado
     * a partir de la evaluación IHC, tareas y necesidades de personas con discapacidad.
     */
    public function generateRedesignedInterface(
        string $titulo,
        string $url,
        array $technical,
        array $criterios,
        array $discapacidades,
        ?PruebaUsabilidad $prueba = null,
        ?string $contextoUsuario = null
    ): ?array {
        if (!$this->hasValidKey()) {
            return null;
        }

        $mejoras = collect($criterios)
            ->where('puntaje', '<=', 2)
            ->sortBy('puntaje')
            ->take(12)
            ->map(fn ($c) => "- [{$c['codigo']} {$c['marco_nombre']}] {$c['nombre']}: {$c['mejora_propuesta']}")
            ->implode("\n");

        $tareasText = 'Diseñar un flujo principal claro orientado a las acciones típicas del sitio.';
        if ($prueba) {
            $prueba->loadMissing('tareas');
            if ($prueba->tareas->isNotEmpty()) {
                $tareasText = $prueba->tareas
                    ->map(fn ($t) => "- {$t->codigo}: {$t->nombre} ({$t->escenario})")
                    ->implode("\n");
            }
        }

        $navItems = implode(', ', $technical['navigation_items'] ?? []);
        $pageExcerpt = mb_substr((string) ($technical['text_excerpt'] ?? ''), 0, 500);

        $prompt = "Eres un Diseñador UI/UX Senior y Desarrollador Frontend especialista en IHC y Accesibilidad WCAG 2.1 AA.\n"
            . "Construye una INTERFAZ WEB REDISEÑADA completa en un solo documento HTML5 autocontenido (usando Bootstrap 5.3 CDN y Bootstrap Icons CDN) que mejore radicalmente la página evaluada.\n"
            . "SITIO EVALUADO: {$titulo} ({$url})\n"
            . "NAVEGACIÓN DETECTADA: {$navItems}\n"
            . "EXTRACTO DEL SITIO ORIGINAL: {$pageExcerpt}\n"
            . "INSTRUCCIONES / CONTEXTO ADICIONAL: " . ($contextoUsuario ?: 'Ninguna adicional') . "\n"
            . "TAREAS QUE EL USUARIO DEBE COMPLETAR EN ESTA INTERFAZ:\n{$tareasText}\n"
            . "MEJORAS IHC PRIORITARIAS A RESOLVER:\n{$mejoras}\n\n"
            . "REQUISITOS OBLIGATORIOS DE LA INTERFAZ GENERADA:\n"
            . "1. Diseño moderno, amigable, limpio, responsivo y en español.\n"
            . "2. Aplicar Heurísticas de Nielsen, Ley de Fitts (botones >=46px), Principios de Norman (signifiers, feedback), Metáforas claras y Manipulación Directa.\n"
            . "3. Accesibilidad inclusiva (POUR): barra superior con botones funcionales A-/A+, Alto Contraste y Lectura Fácil; skip-link; landmarks <header><nav><main><footer>; foco visible; aria-live; labels en todos los inputs.\n"
            . "4. Interactividad real en JavaScript (validación amigable de formularios, filtro/búsqueda o pasos interactivos).\n\n"
            . "RESPONDE ÚNICAMENTE CON UN OBJETO JSON VÁLIDO:\n"
            . "{\n"
            . "  \"html\": \"<!doctype html><html lang=\\\"es\\\">...documento HTML completo...</html>\",\n"
            . "  \"justificacion\": [\n"
            . "    { \"marco\": \"Nombre del marco IHC o Discapacidad\", \"cambio\": \"Explicación clara de qué se construyó en la interfaz para resolver el hallazgo\" }\n"
            . "  ]\n"
            . "}";

        $data = $this->callGeminiJson($prompt);
        if (is_array($data) && !empty($data['html']) && stripos($data['html'], '<html') !== false) {
            return $data;
        }

        return null;
    }

    /**
     * Sugiere un borrador editable de Plan de Prueba y Tareas concretas para una URL inspeccionada.
     */
    public function suggestStudyPlanForUrl(string $url, array $technical, ?string $contexto = null): ?array
    {
        if (!$this->hasValidKey()) {
            return null;
        }

        $navItems = implode(', ', $technical['navigation_items'] ?? []);
        $title = $technical['title'] ?? $url;
        $excerpt = mb_substr((string) ($technical['text_excerpt'] ?? ''), 0, 600);
        $formsCount = (int) ($technical['forms']['forms_count'] ?? 0);

        $prompt = "Eres un especialista en IHC y diseño de pruebas de usabilidad.\n"
            . "A partir de esta página web, propón un borrador editable de Plan de Prueba y exactamente 4 tareas realistas y concretas para evaluar con usuarios.\n"
            . "URL: {$url}\n"
            . "TÍTULO DETECTADO: {$title}\n"
            . "NAVEGACIÓN DETECTADA: {$navItems}\n"
            . "FORMULARIOS DETECTADOS: {$formsCount}\n"
            . "EXTRACTO DEL SITIO: {$excerpt}\n"
            . "CONTEXTO DEL EVALUADOR: " . ($contexto ?: 'Evaluación integral IHC y accesibilidad') . "\n\n"
            . "RESPONDE ÚNICAMENTE CON UN JSON VÁLIDO EN ESPAÑOL:\n"
            . "{\n"
            . "  \"titulo\": \"Evaluación IHC — Nombre corto del sitio\",\n"
            . "  \"producto\": \"Nombre del sitio o aplicativo\",\n"
            . "  \"objetivo\": \"Objetivo claro de la evaluación de usabilidad e inclusión (máx. 220 caracteres)\",\n"
            . "  \"tareas\": [\n"
            . "    {\n"
            . "      \"codigo\": \"T1\",\n"
            . "      \"nombre\": \"Nombre breve de la tarea\",\n"
            . "      \"escenario\": \"Escenario realista que el usuario intentará completar\",\n"
            . "      \"resultado_esperado\": \"Qué confirma que completó la tarea\",\n"
            . "      \"criterio_exito\": \"Ej. Completar en menos de 60s con <= 1 error\",\n"
            . "      \"guion_texto\": \"Indicación amigable en segunda persona que leerá el moderador\"\n"
            . "    }\n"
            . "  ]\n"
            . "}";

        $data = $this->callGeminiJson($prompt);
        if (is_array($data) && !empty($data['tareas']) && is_array($data['tareas'])) {
            return $data;
        }

        return null;
    }

    public function buildStrategicDashboard(array $items): string
    {
        $totalSP = collect($items)->sum('story_points');
        $userStories = collect($items)->where('type', 'User Story')->count();
        $techTasks = collect($items)->where('type', 'Technical Task')->count();
        $priorities = collect($items)->pluck('priority')->unique();

        $mainPriority = $priorities->contains('Critical')
            ? 'Crítica'
            : ($priorities->contains('High') ? 'Alta' : 'Media');

        $valueScore = $this->calculateSprintValue($items);

        $markdown = "## DASHBOARD ESTRATÉGICO DEL SPRINT\n\n";
        $markdown .= "| Métrica | Detalle |\n";
        $markdown .= "| :--- | :--- |\n";
        $markdown .= "| **Resumen del Sprint** | {$userStories} Historias de Usuario / {$techTasks} Tareas Técnicas |\n";
        $markdown .= "| **Puntos de Historia (SP)** | Total estimado: **{$totalSP} SP** |\n";
        $markdown .= "| **Prioridad General** | {$mainPriority} |\n";
        $markdown .= "| **Valor del Sprint** | **{$valueScore} / 10** |\n\n";
        $markdown .= "### Objetivo del Sprint\n";
        $markdown .= 'Resolver los ' . count($items) . " ítems priorizados a partir de las pruebas de usabilidad para reducir errores y mejorar la experiencia del usuario.\n";

        return $markdown;
    }

    public function calculateSprintValue(array $items): float
    {
        if (empty($items)) {
            return 0.0;
        }

        $score = 0;
        foreach ($items as $item) {
            $multiplier = match ($item['priority'] ?? 'Medium') {
                'Critical' => 10,
                'High' => 8,
                'Medium' => 5,
                'Low' => 3,
                default => 5,
            };
            $score += $multiplier;
        }

        return round(($score / (count($items) * 10)) * 10, 1);
    }

    protected function enrichBacklogResult(array $result): array
    {
        $items = is_array($result['items'] ?? null) ? $result['items'] : [];
        $markdown = (string) ($result['markdown'] ?? '');
        $synthesis = $result['synthesis'] ?? null;

        if (!empty($items) && !str_contains($markdown, 'DASHBOARD ESTRATÉGICO')) {
            $markdown = $this->buildStrategicDashboard($items) . "\n---\n\n" . $markdown;
        }

        if ($synthesis && !str_contains($markdown, 'SÍNTESIS Y RETROALIMENTACIÓN ESTRATÉGICA')) {
            $markdown .= "\n\n---\n\n## SÍNTESIS Y RETROALIMENTACIÓN ESTRATÉGICA\n\n" . $synthesis;
        }

        return [
            'markdown' => $markdown,
            'synthesis' => $synthesis,
            'items' => $items,
            'source' => $result['source'] ?? 'local',
        ];
    }

    protected function callGeminiJson(string $promptText): ?array
    {
        foreach ($this->models as $model) {
            $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$this->apiKey}";

            try {
                $payload = [
                    'contents' => [
                        ['parts' => [['text' => $promptText]]],
                    ],
                    'generationConfig' => [
                        'temperature' => 0.2,
                    ],
                ];

                if ($model !== 'gemini-2.5-flash') {
                    $payload['generationConfig']['response_mime_type'] = 'application/json';
                }

                $response = Http::withHeaders(['Content-Type' => 'application/json'])
                    ->timeout(45)
                    ->post($url, $payload);

                if ($response->successful()) {
                    $rawText = (string) ($response->json('candidates.0.content.parts.0.text') ?? '');
                    $cleanJson = trim($rawText, " `\n\r");
                    if (preg_match('/\{.*\}/s', $cleanJson, $matches)) {
                        $cleanJson = $matches[0];
                    }
                    $decoded = json_decode($cleanJson, true);
                    if (is_array($decoded)) {
                        return $decoded;
                    }
                } else {
                    Log::warning("Gemini API ({$model}) error {$response->status()}: " . $response->body());
                }
            } catch (\Throwable $e) {
                Log::error("Gemini Exception ({$model}): " . $e->getMessage());
            }
        }

        return null;
    }

    protected function buildSprintPlannerInstructions(): string
    {
        return "Actúa como Scrum Master e IHC Senior. Transforma reportes de usabilidad en un Sprint Backlog conciso.\n"
            . "REGLAS DE CONTENIDO: Por cada ítem explica qué falla, qué impacto tiene en el usuario y cómo solucionarlo técnicamente.\n"
            . "RETROALIMENTACIÓN ESTRATÉGICA: Incluye una síntesis indicando con qué tarea empezar, por qué se elige esa primero y qué mejora de usabilidad se logra.\n"
            . "IMPORTANTE: RESPONDE ÚNICAMENTE CON UN OBJETO JSON VÁLIDO, SIN TEXTO ADICIONAL.\n"
            . "ESTRUCTURA JSON:\n"
            . "{\n"
            . "  \"markdown\": \"Backlog completo en Markdown con Historias de Usuario, Tareas Técnicas y Criterios de Aceptación\",\n"
            . "  \"synthesis\": \"Retroalimentación estratégica: qué hacer primero, por qué y beneficios\",\n"
            . "  \"items\": [\n"
            . "    {\n"
            . "      \"type\": \"User Story\",\n"
            . "      \"title\": \"Título específico del problema\",\n"
            . "      \"description\": \"Descripción detallada\",\n"
            . "      \"priority\": \"Critical | High | Medium | Low\",\n"
            . "      \"story_points\": 5,\n"
            . "      \"epic\": \"Nombre de la Épica\"\n"
            . "    }\n"
            . "  ]\n"
            . "}";
    }

    protected function buildLocalBacklogFallback(Collection $pruebas, string $nombreAplicativo): array
    {
        $items = [];
        $markdown = "# Sprint Backlog — {$nombreAplicativo}\n\n";
        $markdown .= "_Generado mediante motor analítico local a partir de los registros reales de la base de datos._\n\n";

        $idx = 1;
        foreach ($pruebas as $prueba) {
            if ($prueba->hallazgos && $prueba->hallazgos->isNotEmpty()) {
                foreach ($prueba->hallazgos as $hallazgo) {
                    $sev = $hallazgo->severidad->nombre ?? 'Media';
                    $priority = match ($sev) {
                        'Crítica' => 'Critical',
                        'Alta' => 'High',
                        'Baja' => 'Low',
                        default => 'Medium',
                    };
                    $sp = match ($priority) {
                        'Critical' => 8,
                        'High' => 5,
                        'Medium' => 3,
                        default => 2,
                    };

                    $title = mb_substr($hallazgo->problema, 0, 90);
                    $items[] = [
                        'type' => 'User Story',
                        'title' => $title,
                        'description' => $hallazgo->recomendacion,
                        'priority' => $priority,
                        'story_points' => $sp,
                        'epic' => $prueba->modulo ?: $prueba->producto,
                    ];

                    $markdown .= "### HU-{$idx}: {$title}\n";
                    $markdown .= "- **Plan origen:** {$prueba->nombre}\n";
                    $markdown .= "- **Prioridad:** {$priority} | **Story Points:** {$sp} SP | **Severidad:** {$sev}\n";
                    $markdown .= "- **Problema detectado:** {$hallazgo->problema}\n";
                    if ($hallazgo->evidencia) {
                        $markdown .= "- **Evidencia:** {$hallazgo->evidencia}\n";
                    }
                    $markdown .= "- **Recomendación técnica:** {$hallazgo->recomendacion}\n";
                    $markdown .= "- **Criterios de aceptación:**\n";
                    $markdown .= "  - Validar la mejora con al menos 3 participantes sin errores críticos.\n";
                    $markdown .= "  - Cumplir contraste y accesibilidad WCAG 2.1 AA en el flujo corregido.\n\n";
                    $idx++;
                }
            }
        }

        if (empty($items)) {
            $firstPrueba = $pruebas->first();
            $epic = $firstPrueba ? ($firstPrueba->modulo ?: $firstPrueba->producto) : $nombreAplicativo;
            $items[] = [
                'type' => 'Technical Task',
                'title' => "Consolidar observaciones y validar flujo principal de {$nombreAplicativo}",
                'description' => 'Registrar hallazgos priorizados y aplicar mejoras de usabilidad detectadas en sesiones.',
                'priority' => 'Medium',
                'story_points' => 3,
                'epic' => $epic,
            ];
            $markdown .= "### TAREA-1: Consolidar observaciones en {$nombreAplicativo}\n";
            $markdown .= "- **Prioridad:** Medium | **Story Points:** 3 SP\n";
            $markdown .= "- **Descripción:** Registrar hallazgos consolidados de las pruebas vinculadas para refinar el backlog.\n\n";
        }

        $firstItem = $items[0];
        $synthesis = "Se recomienda iniciar el sprint con **\"{$firstItem['title']}\"** (Prioridad {$firstItem['priority']}, {$firstItem['story_points']} SP), ya que impacta directamente la eficacia del flujo principal de {$nombreAplicativo} y reduce la fricción observada en las sesiones de usabilidad.";

        return [
            'markdown' => $markdown,
            'synthesis' => $synthesis,
            'items' => $items,
            'source' => 'local',
        ];
    }

    private function buildPrompt($text)
    {
        return "Eres un asistente analítico experto en UX/UI y metodologías SCRUM. Analiza estas observaciones de pruebas de usabilidad y devuelve un JSON estricto con el siguiente formato, sin texto adicional:\n"
            . "{\n"
            . "  \"summary\": \"Resumen ejecutivo breve\",\n"
            . "  \"findings\": [\n"
            . "    {\n"
            . "      \"category\": \"Categoría del problema\",\n"
            . "      \"severity\": \"CRITICAL | MAJOR | MINOR\",\n"
            . "      \"description\": \"Descripción breve\",\n"
            . "      \"heuristic\": \"Heurística de Nielsen infringida\",\n"
            . "      \"suggestedUserStory\": {\n"
            . "        \"title\": \"Título de la historia\",\n"
            . "        \"asA\": \"evaluador / usuario\",\n"
            . "        \"iWant\": \"quiero hacer esto\",\n"
            . "        \"soThat\": \"para lograr esto\",\n"
            . "        \"acceptanceCriteria\": [\"Criterio 1\", \"Criterio 2\"]\n"
            . "      }\n"
            . "    }\n"
            . "  ]\n"
            . "}\n\n"
            . "Observaciones a analizar:\n" . $text;
    }

    private function getMockResponse($text)
    {
        $severity = str_contains(strtolower($text), 'error') || str_contains(strtolower($text), 'roto') ? 'CRITICAL' : 'MAJOR';

        return [
            'summary' => 'Resumen generado por Fallback Local (Modo Mock). Se detectaron fricciones en la interacción basándonos en palabras clave.',
            'findings' => [
                [
                    'category' => 'Navegación / Formularios',
                    'severity' => $severity,
                    'description' => 'Fricción recurrente durante la tarea reportada.',
                    'heuristic' => 'H5: Prevención de errores',
                    'suggestedUserStory' => [
                        'title' => 'Simplificar flujo o validación',
                        'asA' => 'usuario final',
                        'iWant' => 'tener instrucciones claras',
                        'soThat' => 'pueda completar la tarea sin errores',
                        'acceptanceCriteria' => [
                            'Mostrar mensajes de error en rojo',
                            'Añadir tooltip de ayuda',
                        ],
                    ],
                ],
            ],
        ];
    }
}
