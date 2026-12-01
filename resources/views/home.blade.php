@extends('layouts.app')

@section('title', 'Panel Analítico - UXLab HCI')

@section('content')
<div class="container">
    <!-- Encabezado moderno y filtro global -->
    <div class="hero-banner-hci p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-white bg-opacity-25 text-white fw-semibold mb-2 px-3 py-1 rounded-pill">
                    <i class="bi bi-stars me-1" aria-hidden="true"></i>Espacio de Trabajo · Grupo 4 HCI
                </span>
                <h1 class="h3 fw-bold mb-1">Panel Analítico de Usabilidad</h1>
                <p class="opacity-90 mb-0">Hola, {{ Auth::user()->name }}. Desde aquí puedes ver el estado de tus evaluaciones, entender qué hace cada apartado y lanzar auditorías con IA.</p>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="GET" action="{{ route('home') }}" class="d-flex align-items-center gap-2">
                    <label for="dashboard_prueba_id" class="visually-hidden">Filtrar panel por plan de prueba</label>
                    <select id="dashboard_prueba_id" name="prueba_id" class="form-select form-select-sm bg-white text-dark border-0 shadow-sm" onchange="this.form.submit()">
                        <option value="">Todos los planes de prueba</option>
                        @foreach ($pruebasListado as $pl)
                            <option value="{{ $pl->id }}" {{ (int) $pruebaId === $pl->id ? 'selected' : '' }}>
                                {{ $pl->nombre }} ({{ $pl->producto }})
                            </option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('evaluador.create') }}" class="btn btn-sm btn-emerald fw-bold px-3">
                    <i class="bi bi-magic me-1" aria-hidden="true"></i>Evaluar URL (IHC + IA)
                </a>
                <a href="{{ route('pruebas.create') }}" class="btn btn-sm btn-light text-indigo fw-semibold">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva Prueba
                </a>
                <button type="button" class="btn btn-sm btn-outline-light fw-semibold"
                        data-bs-toggle="collapse" data-bs-target="#guiaApartadosCollapse"
                        aria-expanded="false" aria-controls="guiaApartadosCollapse">
                    <i class="bi bi-question-circle me-1" aria-hidden="true"></i>¿Qué hace cada apartado?
                </button>
            </div>
        </div>
    </div>

    <!-- Guía desplegable (oculta por defecto hasta hacer clic en "¿Qué hace cada apartado?") -->
    <div class="collapse mb-4" id="guiaApartadosCollapse">
        <div class="card border-0 shadow-sm p-3 p-md-4 bg-white">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h2 class="h5 fw-bold mb-0 page-title-hci">¿Qué se hace en cada apartado?</h2>
                    <small class="text-muted">Haz clic en cualquier tarjeta para ir directo al módulo que necesites.</small>
                </div>
                <button type="button" class="btn-close" data-bs-toggle="collapse" data-bs-target="#guiaApartadosCollapse" aria-label="Ocultar guía"></button>
            </div>
            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('evaluador.index') }}" class="guide-step-card d-block p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-pill bg-indigo-soft"><i class="bi bi-magic" aria-hidden="true"></i></div>
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold small">1. Evaluador IHC + IA (URL)</span>
                                    <span class="badge bg-indigo-soft" style="font-size:0.68rem;">Principal</span>
                                </div>
                                <p class="small text-muted mb-0">Pega el link de una página para evaluarla con los <strong>8 métodos IHC</strong>, ver qué requiere para <strong>personas con discapacidad</strong> y generar con IA una <strong>interfaz rediseñada</strong>.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('pruebas.index') }}" class="guide-step-card d-block p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-pill bg-violet-soft"><i class="bi bi-journal-check" aria-hidden="true"></i></div>
                            <div>
                                <div class="fw-bold small mb-1">2. Planificación (Pruebas, Tareas y Participantes)</div>
                                <p class="small text-muted mb-0">Organiza tu estudio: crea el plan de prueba, redacta las <strong>tareas</strong> que intentarán los usuarios y registra los <strong>participantes</strong>.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('sesiones.index') }}" class="guide-step-card d-block p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-pill bg-emerald-soft"><i class="bi bi-activity" aria-hidden="true"></i></div>
                            <div>
                                <div class="fw-bold small mb-1">3. Ejecución (Sesiones y Observaciones)</div>
                                <p class="small text-muted mb-0">Une un participante con una tarea y una app, registra <strong>tiempo, errores, eficacia y satisfacción</strong> en cada prueba real.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('hallazgos.index') }}" class="guide-step-card d-block p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-pill bg-rose-soft"><i class="bi bi-bug" aria-hidden="true"></i></div>
                            <div>
                                <div class="fw-bold small mb-1">4. Hallazgos y Mejoras</div>
                                <p class="small text-muted mb-0">Consolida los problemas detectados con su <strong>severidad, prioridad, principio IHC, impacto en discapacidad</strong> y propuesta de solución.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('ai.index') }}" class="guide-step-card d-block p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-pill bg-amber-soft"><i class="bi bi-stars" aria-hidden="true"></i></div>
                            <div>
                                <div class="fw-bold small mb-1">5. Backlog IA (SCRUM)</div>
                                <p class="small text-muted mb-0">Transforma tus hallazgos de la base de datos en un <strong>Sprint Backlog</strong> con Historias de Usuario, Story Points y exportación a Markdown o PDF.</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 col-lg-4">
                    <a href="{{ route('catalogos.index') }}" class="guide-step-card d-block p-3 h-100">
                        <div class="d-flex align-items-start gap-3">
                            <div class="icon-pill bg-cyan-soft"><i class="bi bi-sliders2" aria-hidden="true"></i></div>
                            <div>
                                <div class="fw-bold small mb-1">6. Catálogos Base</div>
                                <p class="small text-muted mb-0">Administra las listas reutilizables del sistema: <strong>aplicativos y sus links</strong>, métodos de prueba, severidades, prioridades y estados.</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Acceso directo a Evaluaciones de Interfaces IHC recientes -->
    @if (isset($evaluacionesRecientes) && $evaluacionesRecientes->isNotEmpty())
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h6 fw-bold mb-0"><i class="bi bi-magic text-indigo me-2" aria-hidden="true"></i>Últimas Evaluaciones de Interfaces (URL + 8 Métodos IHC + Prototipo IA)</h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('evaluador.index') }}" class="btn btn-sm btn-outline-secondary">Ver todas ({{ $stats['evaluaciones_ihc'] ?? 0 }})</a>
                    <a href="{{ route('evaluador.create') }}" class="btn btn-sm btn-hci"><i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva URL</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($evaluacionesRecientes as $ev)
                        <div class="col-md-6 col-lg-3">
                            <div class="p-3 rounded-4 border h-100 d-flex flex-column justify-content-between bg-light bg-opacity-50">
                                <div>
                                    <div class="fw-bold small text-truncate" title="{{ $ev->titulo }}">{{ $ev->titulo }}</div>
                                    <div class="small text-muted text-truncate mb-2">{{ $ev->url_evaluada }}</div>
                                    <div class="d-flex gap-2 mb-2">
                                        <span class="badge bg-indigo-soft">IHC: {{ number_format($ev->puntaje_global, 0) }}%</span>
                                        <span class="badge bg-emerald-soft">POUR: {{ number_format($ev->puntaje_accesibilidad, 0) }}%</span>
                                    </div>
                                </div>
                                <a href="{{ route('evaluador.show', $ev) }}" class="btn btn-sm btn-outline-primary w-100 mt-2">Ver matrices y prototipo &rarr;</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- KPIs Analíticos -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card kpi-card h-100" style="border-top-color: #4F46E5;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold text-uppercase">Pruebas</span>
                        <i class="bi bi-journal-check text-indigo" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold my-1">{{ $stats['pruebas'] }}</div>
                    <a href="{{ route('pruebas.index') }}" class="small text-indigo text-decoration-none stretched-link fw-semibold">Ver planes &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card kpi-card h-100" style="border-top-color: #10B981;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold text-uppercase">Exitosas</span>
                        <i class="bi bi-check2-circle text-success" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold my-1 text-success">{{ $stats['tareas_exitosas'] }} <small class="fs-6 text-muted">/ {{ $stats['observaciones'] }}</small></div>
                    <a href="{{ route('observaciones.index') }}" class="small text-success text-decoration-none stretched-link fw-semibold">Observaciones &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card kpi-card h-100" style="border-top-color: #06B6D4;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold text-uppercase">Tiempo Prom.</span>
                        <i class="bi bi-stopwatch text-info" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold my-1" style="color: #0E7490;">{{ $stats['tiempo_promedio'] }}<small class="fs-6">s</small></div>
                    <span class="small text-muted">Media por tarea</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card kpi-card h-100" style="border-top-color: #F43F5E;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold text-uppercase">Errores</span>
                        <i class="bi bi-exclamation-octagon text-danger" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold my-1 text-danger">{{ $stats['total_errores'] }}</div>
                    <span class="small text-muted">Clics fallidos</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card kpi-card h-100" style="border-top-color: #F59E0B;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold text-uppercase">Satisfacción</span>
                        <i class="bi bi-emoji-smile text-warning" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold my-1 text-warning">{{ $stats['satisfaccion_promedio'] }}<small class="fs-6 text-muted">/5</small></div>
                    <span class="small text-muted">Escala Likert</span>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card kpi-card h-100" style="border-top-color: #7C3AED;">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="text-muted small fw-semibold text-uppercase">Hallazgos</span>
                        <i class="bi bi-bug" style="color:#7C3AED;" aria-hidden="true"></i>
                    </div>
                    <div class="h3 fw-bold my-1" style="color: #7C3AED;">{{ $stats['hallazgos'] }}</div>
                    <a href="{{ route('hallazgos.index') }}" class="small text-decoration-none stretched-link fw-semibold" style="color: #7C3AED;">Ver hallazgos &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Gráficos Analíticos Chart.js -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-bar-chart-fill me-2 text-indigo" aria-hidden="true"></i>Eficiencia: Errores por Tarea y Aplicativo
                </div>
                <div class="card-body">
                    <canvas id="chartErroresTareas" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-check-circle-fill me-2 text-success" aria-hidden="true"></i>Eficacia: % de Éxito Sin Ayuda por Aplicativo
                </div>
                <div class="card-body">
                    <canvas id="chartTasaExito" height="220"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-stopwatch-fill me-2 text-info" aria-hidden="true"></i>Rendimiento: Tiempo Promedio (s) por Aplicativo
                </div>
                <div class="card-body">
                    <canvas id="chartTiempoApp" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-header bg-white fw-bold">
                    <i class="bi bi-pie-chart-fill me-2 text-danger" aria-hidden="true"></i>Hallazgos por Severidad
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
        <div class="card mb-4">
            <div class="card-header card-header-hci d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h6 mb-0">
                    <i class="bi bi-grid-3x3-gap me-2" aria-hidden="true"></i>Matriz de Resultados por Participante — {{ $matriz['prueba']->nombre }}
                </h2>
                <div class="d-flex gap-2">
                    <a href="{{ route('home.matriz-csv', ['prueba_id' => $matriz['prueba']->id]) }}" class="btn btn-sm btn-emerald fw-semibold">
                        <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i>Exportar CSV (Excel)
                    </a>
                    <a href="{{ route('pruebas.show', $matriz['prueba']) }}" class="btn btn-sm btn-light text-indigo fw-semibold">Ver Plan</a>
                </div>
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
                                        <span class="badge bg-amber-soft me-1">{{ $p->codigo }}</span> {{ $p->perfil }}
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
                                            <span class="badge bg-indigo-soft fw-bold">{{ $matriz['porcentajes'][$p->id] }}%</span>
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
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history text-indigo me-2" aria-hidden="true"></i>Planes de Prueba Recientes</h2>
                    <a href="{{ route('pruebas.index') }}" class="btn btn-sm btn-outline-secondary">Ver todos</a>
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
                                                'Planificada' => 'bg-cyan-soft',
                                                'En curso' => 'bg-amber-soft',
                                                'Completada' => 'bg-emerald-soft',
                                                'Cancelada' => 'bg-rose-soft',
                                                default => 'text-bg-secondary',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('pruebas.show', $prueba) }}" class="fw-semibold text-decoration-none text-dark">{{ $prueba->nombre }}</a>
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
            <div class="card h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-bug text-danger me-2" aria-hidden="true"></i>Últimos Hallazgos</h2>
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
                                <a href="{{ route('hallazgos.show', $h) }}" class="list-group-item list-group-item-action py-3">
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
                borderRadius: 6,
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
                    backgroundColor: chartsData.tasaExito.colors,
                    borderRadius: 8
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
                    backgroundColor: chartsData.tiempoPorAplicativo.colors,
                    borderRadius: 8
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
                    backgroundColor: ['#E11D48', '#F97316', '#F59E0B', '#64748B']
                }]
            },
            options: {
                responsive: true,
                cutout: '62%',
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }
})();
</script>
@endpush
