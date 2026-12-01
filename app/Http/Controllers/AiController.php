<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use App\Models\SprintBacklogHistory;
use App\Services\GeminiService;
use App\Services\MondayService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AiController extends Controller
{
    protected $geminiService;

    public function __construct(GeminiService $geminiService)
    {
        $this->middleware('auth');
        $this->geminiService = $geminiService;
    }

    public function index(Request $request, MondayService $monday)
    {
        $aplicativos = CatAplicativo::orderBy('nombre')->get();
        $pruebas = PruebaUsabilidad::orderByDesc('id')->get(['id', 'nombre', 'producto']);
        $historiales = SprintBacklogHistory::with('aplicativo')->latest()->take(20)->get();
        $mondayConfigured = $monday->isConfigured();
        $geminiConfigured = $this->geminiService->hasValidKey();

        return view('ai.assistant', compact(
            'aplicativos',
            'pruebas',
            'historiales',
            'mondayConfigured',
            'geminiConfigured'
        ));
    }

    public function analyze(Request $request)
    {
        $request->validate([
            'observations' => 'required|string|min:10',
        ]);

        $result = $this->geminiService->analyzeObservations($request->observations);

        return response()->json($result);
    }

    public function generateBacklog(Request $request)
    {
        $validated = $request->validate([
            'aplicativo_id' => ['required', 'integer', 'exists:cat_aplicativos,id'],
            'prueba_id' => ['nullable', 'integer', 'exists:pruebas_usabilidad,id'],
        ], [
            'aplicativo_id.required' => 'Selecciona un aplicativo del catálogo.',
        ]);

        $aplicativo = CatAplicativo::findOrFail($validated['aplicativo_id']);

        if (!empty($validated['prueba_id'])) {
            $pruebas = PruebaUsabilidad::where('id', $validated['prueba_id'])
                ->with(['tareas', 'hallazgos.severidad', 'hallazgos.prioridad'])
                ->get();
        } else {
            $pruebasIds = Sesion::where('aplicativo_id', $aplicativo->id)
                ->pluck('prueba_id')
                ->filter()
                ->unique();

            $pruebas = PruebaUsabilidad::whereIn('id', $pruebasIds)
                ->with(['tareas', 'hallazgos.severidad', 'hallazgos.prioridad'])
                ->get();

            if ($pruebas->isEmpty()) {
                $pruebas = PruebaUsabilidad::with(['tareas', 'hallazgos.severidad', 'hallazgos.prioridad'])
                    ->latest()
                    ->take(5)
                    ->get();
            }
        }

        if ($pruebas->isEmpty()) {
            return response()->json([
                'message' => 'No existen pruebas de usabilidad registradas todavía para generar un Sprint Backlog.',
            ], 422);
        }

        $result = $this->geminiService->generateSprintBacklog($pruebas, $aplicativo->nombre);

        return response()->json([
            'aplicativo' => $aplicativo->nombre,
            'pruebas_count' => $pruebas->count(),
            'markdown' => $result['markdown'],
            'synthesis' => $result['synthesis'],
            'items' => $result['items'],
            'source' => $result['source'],
        ]);
    }

    public function saveHistory(Request $request)
    {
        $validated = $request->validate([
            'aplicativo_id' => ['required', 'integer', 'exists:cat_aplicativos,id'],
            'content' => ['required', 'string', 'min:10'],
            'version_name' => ['nullable', 'string', 'max:255'],
            'synthesis' => ['nullable', 'string'],
            'json_data' => ['nullable', 'array'],
        ]);

        $history = SprintBacklogHistory::create([
            'aplicativo_id' => $validated['aplicativo_id'],
            'content' => $validated['content'],
            'json_data' => $validated['json_data'] ?? [],
            'synthesis' => $validated['synthesis'] ?? null,
            'version_name' => $validated['version_name'] ?: ('Backlog ' . now()->format('d/m/Y H:i')),
        ]);

        $history->load('aplicativo');

        return response()->json([
            'message' => 'Versión guardada correctamente en el historial.',
            'history' => [
                'id' => $history->id,
                'aplicativo_id' => $history->aplicativo_id,
                'aplicativo' => $history->aplicativo->nombre ?? '',
                'version_name' => $history->version_name,
                'created_at' => $history->created_at->format('d/m/Y H:i'),
            ],
        ], 201);
    }

    public function loadHistory(SprintBacklogHistory $history)
    {
        $history->load('aplicativo');

        return response()->json([
            'id' => $history->id,
            'aplicativo_id' => $history->aplicativo_id,
            'aplicativo' => $history->aplicativo->nombre ?? '',
            'version_name' => $history->version_name,
            'markdown' => $history->content,
            'synthesis' => $history->synthesis,
            'items' => $history->json_data ?? [],
        ]);
    }

    public function deleteHistory(SprintBacklogHistory $history)
    {
        $history->delete();

        return redirect()
            ->route('ai.index')
            ->with('success', 'Versión eliminada del historial de Sprint Backlog.');
    }

    public function exportMarkdown(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
            'aplicativo_id' => ['nullable', 'integer', 'exists:cat_aplicativos,id'],
        ]);

        $aplicativoNombre = !empty($validated['aplicativo_id'])
            ? (CatAplicativo::find($validated['aplicativo_id'])->nombre ?? 'backlog')
            : 'backlog';

        $filename = 'Sprint-Backlog-' . Str::slug($aplicativoNombre) . '-' . now()->format('Ymd') . '.md';

        return response()->streamDownload(function () use ($validated) {
            echo $validated['content'];
        }, $filename, [
            'Content-Type' => 'text/markdown; charset=UTF-8',
        ]);
    }

    public function previewPdf(Request $request)
    {
        $validated = $request->validate([
            'content' => ['required', 'string'],
            'aplicativo_id' => ['nullable', 'integer', 'exists:cat_aplicativos,id'],
        ]);

        $aplicativo = !empty($validated['aplicativo_id'])
            ? (CatAplicativo::find($validated['aplicativo_id'])->nombre ?? 'Proyecto UX')
            : 'Proyecto UX';

        $htmlContent = Str::markdown($validated['content']);

        return view('ai.pdf', [
            'aplicativo' => $aplicativo,
            'content' => $htmlContent,
        ]);
    }

    public function publishMonday(Request $request, MondayService $monday)
    {
        if (!$monday->isConfigured()) {
            return response()->json([
                'message' => 'Monday.com no está configurado. Agrega MONDAY_API_TOKEN y MONDAY_BOARD_ID en tu archivo .env para habilitar la sincronización.',
            ], 422);
        }

        $validated = $request->validate([
            'aplicativo_id' => ['required', 'integer', 'exists:cat_aplicativos,id'],
            'items' => ['required', 'array', 'min:1'],
        ]);

        try {
            $aplicativo = CatAplicativo::findOrFail($validated['aplicativo_id']);
            $sprintName = 'Sprint ' . now()->format('d/m/Y') . ' - ' . $aplicativo->nombre;
            $count = $monday->syncBacklog($sprintName, $validated['items']);

            return response()->json([
                'message' => "Sincronización exitosa: se crearon {$count} ítems en el tablero de Monday.com.",
                'count' => $count,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
