<?php

namespace App\Http\Controllers;

use App\Models\CatAplicativo;
use App\Models\CatSeveridad;
use App\Models\EvaluacionInterfaz;
use App\Models\Hallazgo;
use App\Models\Observacion;
use App\Models\Participante;
use App\Models\PruebaUsabilidad;
use App\Models\Sesion;
use App\Models\Tarea;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $pruebaId = $request->filled('prueba_id') ? (int) $request->query('prueba_id') : null;
        $pruebasListado = PruebaUsabilidad::orderByDesc('id')->get(['id', 'nombre', 'producto']);

        $obsQuery = Observacion::query();
        $hallazgoQuery = Hallazgo::query();
        $sesionQuery = Sesion::query();

        if ($pruebaId) {
            $obsQuery->whereHas('sesion', function ($q) use ($pruebaId) {
                $q->where('prueba_id', $pruebaId);
            });
            $hallazgoQuery->where('prueba_id', $pruebaId);
            $sesionQuery->where('prueba_id', $pruebaId);
        }

        $totalObservaciones = (clone $obsQuery)->count();
        $tareasExitosas = (clone $obsQuery)->where('exito', '!=', 'No completó')->count();

        $stats = [
            'pruebas' => PruebaUsabilidad::count(),
            'tareas' => $pruebaId ? Tarea::where('prueba_id', $pruebaId)->count() : Tarea::count(),
            'participantes' => $pruebaId ? Participante::where('prueba_id', $pruebaId)->count() : Participante::count(),
            'sesiones' => $sesionQuery->count(),
            'observaciones' => $totalObservaciones,
            'tareas_exitosas' => $tareasExitosas,
            'tiempo_promedio' => round((float) (clone $obsQuery)->avg('tiempo_seg'), 1),
            'total_errores' => (int) (clone $obsQuery)->sum('errores'),
            'satisfaccion_promedio' => round((float) (clone $obsQuery)->avg('satisfaccion'), 2),
            'hallazgos' => $hallazgoQuery->count(),
            'aplicativos' => CatAplicativo::count(),
            'evaluaciones_ihc' => EvaluacionInterfaz::count(),
        ];

        $charts = $this->buildChartsData($pruebaId);
        $matriz = $this->buildParticipantesMatriz($pruebaId);

        $pruebasRecientes = PruebaUsabilidad::with(['metodo', 'estado', 'user'])
            ->withCount(['tareas', 'participantes', 'sesiones', 'hallazgos'])
            ->latest()
            ->take(5)
            ->get();

        $hallazgosRecientes = (clone $hallazgoQuery)
            ->with(['prueba', 'severidad', 'prioridad', 'estado'])
            ->latest()
            ->take(5)
            ->get();

        $evaluacionesRecientes = EvaluacionInterfaz::with(['prueba', 'user'])
            ->latest()
            ->take(4)
            ->get();

        return view('home', compact(
            'stats',
            'charts',
            'matriz',
            'pruebasListado',
            'pruebaId',
            'pruebasRecientes',
            'hallazgosRecientes',
            'evaluacionesRecientes'
        ));
    }

    protected function buildChartsData(?int $pruebaId): array
    {
        $palette = ['#4F46E5', '#10B981', '#7C3AED', '#F59E0B', '#06B6D4', '#EC4899'];
        $aplicativos = CatAplicativo::orderBy('id')->get();

        // 1. Errores por Tarea y Aplicativo
        $tareasQuery = Tarea::orderBy('codigo');
        if ($pruebaId) {
            $tareasQuery->where('prueba_id', $pruebaId);
        }
        $tareas = $tareasQuery->get();
        $tareaLabels = $tareas->map(fn ($t) => $t->codigo)->values()->all();
        $tareaIds = $tareas->pluck('id')->all();

        $erroresDatasets = [];
        foreach ($aplicativos as $idx => $app) {
            $raw = DB::table('observaciones')
                ->join('sesiones', 'observaciones.sesion_id', '=', 'sesiones.id')
                ->where('sesiones.aplicativo_id', $app->id)
                ->when($pruebaId, fn ($q) => $q->where('sesiones.prueba_id', $pruebaId))
                ->groupBy('sesiones.tarea_id')
                ->select('sesiones.tarea_id', DB::raw('SUM(observaciones.errores) as total_errores'))
                ->pluck('total_errores', 'tarea_id')
                ->all();

            $values = [];
            foreach ($tareaIds as $tid) {
                $values[] = (int) ($raw[$tid] ?? 0);
            }

            $erroresDatasets[] = [
                'label' => $app->nombre,
                'data' => $values,
                'backgroundColor' => $palette[$idx % count($palette)],
            ];
        }

        // 2 & 3. Tasa de Éxito (%) y Tiempo Promedio (s) por Aplicativo
        $appLabels = [];
        $tasaExitoValues = [];
        $tiempoPromedioValues = [];
        $appColors = [];

        foreach ($aplicativos as $idx => $app) {
            $base = DB::table('observaciones')
                ->join('sesiones', 'observaciones.sesion_id', '=', 'sesiones.id')
                ->where('sesiones.aplicativo_id', $app->id)
                ->when($pruebaId, fn ($q) => $q->where('sesiones.prueba_id', $pruebaId));

            $total = (clone $base)->count();
            $sinAyuda = (clone $base)->where('observaciones.exito', 'Sí, sin ayuda')->count();
            $avgTime = (clone $base)->avg('observaciones.tiempo_seg');

            $appLabels[] = $app->nombre;
            $tasaExitoValues[] = $total > 0 ? round(($sinAyuda / $total) * 100, 1) : 0;
            $tiempoPromedioValues[] = round((float) $avgTime, 1);
            $appColors[] = $palette[$idx % count($palette)];
        }

        // 4. Hallazgos por Severidad
        $severidades = CatSeveridad::orderBy('id')->get();
        $hallazgosRaw = Hallazgo::query()
            ->when($pruebaId, fn ($q) => $q->where('prueba_id', $pruebaId))
            ->select('severidad_id', DB::raw('COUNT(*) as total'))
            ->groupBy('severidad_id')
            ->pluck('total', 'severidad_id')
            ->all();

        $sevLabels = [];
        $sevValues = [];
        $sevColors = [];
        foreach ($severidades as $sev) {
            $sevLabels[] = $sev->nombre;
            $sevValues[] = (int) ($hallazgosRaw[$sev->id] ?? 0);
            $sevColors[] = match ($sev->nombre) {
                'Crítica' => '#991B1B',
                'Alta' => '#DC2626',
                'Media' => '#D97706',
                default => '#64748B',
            };
        }

        return [
            'erroresPorTarea' => [
                'labels' => $tareaLabels,
                'datasets' => $erroresDatasets,
            ],
            'tasaExito' => [
                'labels' => $appLabels,
                'data' => $tasaExitoValues,
                'colors' => $appColors,
            ],
            'tiempoPorAplicativo' => [
                'labels' => $appLabels,
                'data' => $tiempoPromedioValues,
                'colors' => $appColors,
            ],
            'hallazgosPorSeveridad' => [
                'labels' => $sevLabels,
                'data' => $sevValues,
                'colors' => $sevColors,
            ],
        ];
    }

    protected function buildParticipantesMatriz(?int $pruebaId): array
    {
        $targetPruebaId = $pruebaId ?? PruebaUsabilidad::latest('id')->value('id');
        if (!$targetPruebaId) {
            return ['prueba' => null, 'tareas' => collect(), 'participantes' => collect(), 'celdas' => [], 'porcentajes' => []];
        }

        $prueba = PruebaUsabilidad::find($targetPruebaId);
        $tareas = Tarea::where('prueba_id', $targetPruebaId)->orderBy('codigo')->get();
        $participantes = Participante::where('prueba_id', $targetPruebaId)->orderBy('codigo')->get();

        $sesiones = Sesion::with(['observacion', 'aplicativo'])
            ->where('prueba_id', $targetPruebaId)
            ->get();

        $celdas = [];
        $conteos = [];

        foreach ($sesiones as $sesion) {
            if (!$sesion->observacion) {
                continue;
            }
            $pId = $sesion->participante_id;
            $tId = $sesion->tarea_id;

            $celdas[$pId][$tId][] = [
                'app' => $sesion->aplicativo->nombre ?? 'App',
                'exito' => $sesion->observacion->exito,
                'tiempo' => $sesion->observacion->tiempo_seg,
                'errores' => $sesion->observacion->errores,
            ];

            if (!isset($conteos[$pId])) {
                $conteos[$pId] = ['total' => 0, 'ok' => 0];
            }
            $conteos[$pId]['total']++;
            if ($sesion->observacion->exito !== 'No completó') {
                $conteos[$pId]['ok']++;
            }
        }

        $porcentajes = [];
        foreach ($participantes as $p) {
            $c = $conteos[$p->id] ?? ['total' => 0, 'ok' => 0];
            $porcentajes[$p->id] = $c['total'] > 0 ? round(($c['ok'] / $c['total']) * 100) : null;
        }

        return [
            'prueba' => $prueba,
            'tareas' => $tareas,
            'participantes' => $participantes,
            'celdas' => $celdas,
            'porcentajes' => $porcentajes,
        ];
    }

    public function exportMatrizCsv(Request $request)
    {
        $pruebaId = $request->filled('prueba_id') ? (int) $request->query('prueba_id') : null;
        $matriz = $this->buildParticipantesMatriz($pruebaId);

        $nombrePlan = $matriz['prueba'] ? \Illuminate\Support\Str::slug($matriz['prueba']->nombre) : 'sin-plan';
        $filename = 'Matriz-Participantes-Tareas-' . $nombrePlan . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($matriz) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            $headers = ['Participante', 'Perfil'];
            foreach ($matriz['tareas'] as $t) {
                $headers[] = $t->codigo . ' - ' . $t->nombre;
            }
            $headers[] = '% Éxito';
            fputcsv($out, $headers);

            foreach ($matriz['participantes'] as $p) {
                $row = [$p->codigo, $p->perfil];
                foreach ($matriz['tareas'] as $t) {
                    $entries = $matriz['celdas'][$p->id][$t->id] ?? [];
                    if (empty($entries)) {
                        $row[] = 'Sin registro';
                    } else {
                        $row[] = collect($entries)->map(fn ($e) => sprintf(
                            '%s: %s (%ss, %d err.)',
                            $e['app'],
                            $e['exito'],
                            $e['tiempo'] ?? '-',
                            $e['errores']
                        ))->implode(' | ');
                    }
                }
                $pct = $matriz['porcentajes'][$p->id] ?? null;
                $row[] = $pct !== null ? ($pct . '%') : 'Sin datos';
                fputcsv($out, $row);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
