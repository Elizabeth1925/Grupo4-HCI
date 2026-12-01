@extends('layouts.app')

@section('title', 'Panel Analítico - Usability Test Dashboard')

@section('content')
<div class="container">
    <!-- Encabezado y filtro global -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #193566;">Panel Analítico de Usabilidad</h1>
            <p class="text-muted mb-0">Bienvenido, {{ Auth::user()->name }}. Visualiza métricas comparativas, hallazgos y genera tu Sprint Backlog con IA.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <form method="GET" action="{{ route('home') }}" class="d-flex align-items-center gap-2">
                <label for="dashboard_prueba_id" class="visually-hidden">Filtrar panel por plan de prueba</label>
                <select id="dashboard_prueba_id" name="prueba_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Todos los planes de prueba</option>
                    @foreach ($pruebasListado as $pl)
                        <option value="{{ $pl->id }}" {{ (int) $pruebaId === $pl->id ? 'selected' : '' }}>
                            {{ $pl->nombre }} ({{ $pl->producto }})
                        </option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('pruebas.create') }}" class="btn btn-sm btn-hci">
                <i class="bi bi-plus-lg me-1"></i>Nueva Prueba
            </a>
            <a href="{{ route('ai.index') }}" class="btn btn-sm btn-warning fw-semibold">
                <i class="bi bi-stars me-1"></i>Asistente IA Backlog
            </a>
        </div>
    </div>

    <!-- KPIs Analíticos -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Pruebas</div>
                    <div class="h3 fw-bold my-1" style="color: #193566;">{{ $stats['pruebas'] }}</div>
                    <a href="{{ route('pruebas.index') }}" class="small text-decoration-none stretched-link">Planes &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #16A34A;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Tareas Exitosas</div>
                    <div class="h3 fw-bold my-1 text-success">{{ $stats['tareas_exitosas'] }} <small class="fs-6 text-muted">/ {{ $stats['observaciones'] }}</small></div>
                    <a href="{{ route('observaciones.index') }}" class="small text-decoration-none stretched-link">Observaciones &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #0284C7;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Tiempo Prom.</div>
                    <div class="h3 fw-bold my-1 text-info">{{ $stats['tiempo_promedio'] }}<small class="fs-6">s</small></div>
                    <span class="small text-muted">Media por tarea</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #DC2626;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Total Errores</div>
                    <div class="h3 fw-bold my-1 text-danger">{{ $stats['total_errores'] }}</div>
                    <span class="small text-muted">Clics fallidos</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #D97706;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Satisfacción</div>
                    <div class="h3 fw-bold my-1 text-warning">{{ $stats['satisfaccion_promedio'] }}<small class="fs-6 text-muted">/5</small></div>
                    <span class="small text-muted">Escala Likert</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #6366F1;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Hallazgos</div>
                    <div class="h3 fw-bold my-1" style="color: #4F46E5;">{{ $stats['hallazgos'] }}</div>
                    <a href="{{ route('hallazgos.index') }}" class="small text-decoration-none stretched-link">Ver hallazgos &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos Analíticos Chart.js -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-bar-chart-fill me-2 text-primary"></i>Eficiencia: Errores por Tarea y Aplicativo
                </div>
                <div class="card-body">
                    <canvas id="chartErroresTareas" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-check-circle-fill me-2 text-success"></i>Eficacia: % de Éxito Sin Ayuda por Aplicativo
                </div>
                <div class="card-body">
                    <canvas id="chartTasaExito" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-stopwatch-fill me-2 text-info"></i>Rendimiento: Tiempo Promedio (s) por Aplicativo
                </div>
                <div class="card-body">
                    <canvas id="chartTiempoApp" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-pie-chart-fill me-2 text-danger"></i>Hallazgos por Severidad
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="max-width: 280px; width: 100%;">
                        <canvas id="chartSeveridad"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Matriz Resultados por Participante x Tarea -->
    @if ($matriz['prueba'] && $matriz['participantes']->isNotEmpty() && $matriz['tareas']->isNotEmpty())
        <div class="card shadow-sm mb-4">
            <div class="card-header card-header-hci d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">
                    <i class="bi bi-grid-3x3-gap me-2"></i>Matriz de Resultados por Participante — {{ $matriz['prueba']->nombre }}
                </h2>
                <a href="{{ route('pruebas.show', $matriz['prueba']) }}" class="btn btn-sm btn-light">Ver Plan</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start">Participante</th>
                                @foreach ($matriz['tareas'] as $t)
                                    <th>{{ $t->codigo }}</th>
                                @endforeach
                                <th>% Éxito</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($matriz['participantes'] as $p)
                                <tr>
                                    <td class="text-start fw-semibold">
                                        <span class="badge text-bg-warning me-1">{{ $p->codigo }}</span> {{ $p->perfil }}
                                    </td>
                                    @foreach ($matriz['tareas'] as $t)
                                        @php $entries = $matriz['celdas'][$p->id][$t->id] ?? []; @endphp
                                        <td>
                                            @forelse ($entries as $entry)
                                                @php
                                                    $cls = match($entry['exito']) {
                                                        'Sí, sin ayuda' => 'text-bg-success',
                                                        'No completó' => 'text-bg-danger',
                                                        default => 'text-bg-warning',
                                                    };
                                                @endphp
                                                <div class="mb-1">
                                                    <span class="badge {{ $cls }}" title="{{ $entry['app'] }}: {{ $entry['tiempo'] ?? '-' }}s, {{ $entry['errores'] }} err.">
                                                        {{ \Illuminate\Support\Str::limit($entry['app'], 12) }} · {{ $entry['exito'] }}
                                                    </span>
                                                </div>
                                            @empty
                                                <span class="text-muted small">—</span>
                                            @endforelse
                                        </td>
                                    @endforeach
                                    <td>
                                        @if ($matriz['porcentajes'][$p->id] !== null)
                                            <span class="badge text-bg-primary">{{ $matriz['porcentajes'][$p->id] }}%</span>
                                        @else
                                            <span class="text-muted small">Sin datos</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    <!-- Planes recientes y Hallazgos recientes -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header card-header-hci d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0"><i class="bi bi-clock-history me-2"></i>Planes de Prueba Recientes</h2>
                    <a href="{{ route('pruebas.index') }}" class="btn btn-sm btn-light">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    @if ($pruebasRecientes->isEmpty())
                        <div class="text-center py-5 px-3">
                            <p class="text-muted mb-3">Aún no se han registrado planes de prueba de usabilidad.</p>
                            <a href="{{ route('pruebas.create') }}" class="btn btn-hci">Crear mi primer plan</a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Plan de Prueba</th>
                                        <th>Estado</th>
                                        <th class="text-center">Sesiones</th>
                                        <th class="text-center">Hallazgos</th>
                                        <th class="text-end">Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($pruebasRecientes as $prueba)
                                        @php
                                            $estadoNombre = $prueba->estado->nombre ?? 'Sin estado';
                                            $badgeClass = match($estadoNombre) {
                                                'Planificada' => 'text-bg-info',
                                                'En curso' => 'text-bg-warning',
                                                'Completada' => 'text-bg-success',
                                                'Cancelada' => 'text-bg-danger',
                                                default => 'text-bg-secondary',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('pruebas.show', $prueba) }}" class="fw-semibold text-decoration-none">{{ $prueba->nombre }}</a>
                                                <small class="text-muted d-block">{{ $prueba->producto }}</small>
                                            </td>
                                            <td><span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span></td>
                                            <td class="text-center"><span class="badge text-bg-light border">{{ $prueba->sesiones_count }}</span></td>
                                            <td class="text-center"><span class="badge text-bg-light border">{{ $prueba->hallazgos_count }}</span></td>
                                            <td class="text-end">
                                                <a href="{{ route('pruebas.show', $prueba) }}" class="btn btn-sm btn-outline-primary">Abrir</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-bug text-danger me-2"></i>Últimos Hallazgos</h2>
                    <a href="{{ route('hallazgos.index') }}" class="btn btn-sm btn-outline-secondary">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    @if ($hallazgosRecientes->isEmpty())
                        <div class="text-center py-5 px-3 text-muted">No hay hallazgos registrados todavía.</div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($hallazgosRecientes as $h)
                                @php
                                    $sevNombre = $h->severidad->nombre ?? 'Media';
                                    $sevBadge = match($sevNombre) {
                                        'Crítica', 'Alta' => 'text-bg-danger',
                                        'Media' => 'text-bg-warning',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <a href="{{ route('hallazgos.show', $h) }}" class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                        <span class="fw-semibold small">{{ \Illuminate\Support\Str::limit($h->problema, 70) }}</span>
                                        <span class="badge {{ $sevBadge }}">{{ $sevNombre }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between small text-muted">
                                        <span>{{ $h->prueba->nombre ?? '-' }}</span>
                                        <span class="badge text-bg-light border">{{ $h->estado->nombre ?? '-' }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const chartsData = @json($charts);

    const ctxErr = document.getElementById('chartErroresTareas');
    if (ctxErr) {
        new Chart(ctxErr, {
            type: 'bar',
            data: {
                labels: chartsData.erroresPorTarea.labels.length ? chartsData.erroresPorTarea.labels : ['Sin tareas'],
                datasets: chartsData.erroresPorTarea.datasets
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }

    const ctxExito = document.getElementById('chartTasaExito');
    if (ctxExito) {
        new Chart(ctxExito, {
            type: 'bar',
            data: {
                labels: chartsData.tasaExito.labels,
                datasets: [{
                    label: 'Tasa de Éxito sin ayuda (%)',
                    data: chartsData.tasaExito.data,
                    backgroundColor: chartsData.tasaExito.colors
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });
    }

    const ctxTiempo = document.getElementById('chartTiempoApp');
    if (ctxTiempo) {
        new Chart(ctxTiempo, {
            type: 'bar',
            data: {
                labels: chartsData.tiempoPorAplicativo.labels,
                datasets: [{
                    label: 'Tiempo Promedio (segundos)',
                    data: chartsData.tiempoPorAplicativo.data,
                    backgroundColor: chartsData.tiempoPorAplicativo.colors
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const ctxSev = document.getElementById('chartSeveridad');
    if (ctxSev) {
        new Chart(ctxSev, {
            type: 'doughnut',
            data: {
                labels: chartsData.hallazgosPorSeveridad.labels,
                datasets: [{
                    data: chartsData.hallazgosPorSeveridad.data,
                    backgroundColor: chartsData.hallazgosPorSeveridad.colors
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
})();
</script>
@endpush
