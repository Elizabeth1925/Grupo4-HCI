@extends('layouts.app')

@section('title', 'Panel Principal - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #193566;">Panel de Gestión de Usabilidad</h1>
            <p class="text-muted mb-0">Bienvenido, {{ Auth::user()->name }}. Administra el ciclo completo: Planificación, Ejecución, Hallazgos y Asistente IA.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('pruebas.create') }}" class="btn btn-hci">
                <i class="bi bi-plus-lg me-1"></i>Nueva Prueba
            </a>
            <a href="{{ route('sesiones.create') }}" class="btn btn-outline-primary">
                <i class="bi bi-calendar-plus me-1"></i>Nueva Sesión
            </a>
            <a href="{{ route('hallazgos.create') }}" class="btn btn-outline-danger">
                <i class="bi bi-bug me-1"></i>Nuevo Hallazgo
            </a>
        </div>
    </div>

    <!-- Tarjetas KPI -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Pruebas</div>
                    <div class="h2 fw-bold my-1" style="color: #193566;">{{ $stats['pruebas'] }}</div>
                    <a href="{{ route('pruebas.index') }}" class="small text-decoration-none stretched-link">Gestionar &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #0D9488;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Tareas</div>
                    <div class="h2 fw-bold my-1 text-success">{{ $stats['tareas'] }}</div>
                    <a href="{{ route('tareas.index') }}" class="small text-decoration-none stretched-link">Ver tareas &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #D97706;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Participantes</div>
                    <div class="h2 fw-bold my-1 text-warning">{{ $stats['participantes'] }}</div>
                    <a href="{{ route('participantes.index') }}" class="small text-decoration-none stretched-link">Ver sujetos &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #0284C7;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Sesiones</div>
                    <div class="h2 fw-bold my-1 text-info">{{ $stats['sesiones'] }}</div>
                    <a href="{{ route('sesiones.index') }}" class="small text-decoration-none stretched-link">Ver sesiones &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #6366F1;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Observaciones</div>
                    <div class="h2 fw-bold my-1" style="color: #4F46E5;">{{ $stats['observaciones'] }}</div>
                    <a href="{{ route('observaciones.index') }}" class="small text-decoration-none stretched-link">Ver métricas &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #DC2626;">
                <div class="card-body p-3">
                    <div class="text-muted small fw-semibold text-uppercase">Hallazgos</div>
                    <div class="h2 fw-bold my-1 text-danger">{{ $stats['hallazgos'] }}</div>
                    <a href="{{ route('hallazgos.index') }}" class="small text-decoration-none stretched-link">Ver hallazgos &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Pruebas recientes -->
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header card-header-hci d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0"><i class="bi bi-clock-history me-2"></i>Planes de Prueba Recientes</h2>
                    <a href="{{ route('pruebas.index') }}" class="btn btn-sm btn-light">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    @if ($pruebasRecientes->isEmpty())
                        <div class="text-center py-5 px-3">
                            <i class="bi bi-journal-plus fs-1 text-muted d-block mb-2"></i>
                            <p class="text-muted mb-3">Aún no se han registrado planes de prueba de usabilidad.</p>
                            <a href="{{ route('pruebas.create') }}" class="btn btn-hci">
                                <i class="bi bi-plus-circle me-1"></i>Crear mi primer plan
                            </a>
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
                                                <a href="{{ route('pruebas.show', $prueba) }}" class="fw-semibold text-decoration-none">
                                                    {{ $prueba->nombre }}
                                                </a>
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

        <!-- Hallazgos recientes -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-bug text-danger me-2"></i>Últimos Hallazgos</h2>
                    <a href="{{ route('hallazgos.index') }}" class="btn btn-sm btn-outline-secondary">Ver todos</a>
                </div>
                <div class="card-body p-0">
                    @if ($hallazgosRecientes->isEmpty())
                        <div class="text-center py-5 px-3 text-muted">
                            <i class="bi bi-check2-circle fs-1 d-block mb-2"></i>
                            <p class="mb-0">No hay hallazgos registrados todavía.</p>
                        </div>
                    @else
                        <div class="list-group list-group-flush">
                            @foreach ($hallazgosRecientes as $h)
                                @php
                                    $sevNombre = $h->severidad->nombre ?? 'Media';
                                    $sevBadge = match($sevNombre) {
                                        'Crítica' => 'text-bg-danger',
                                        'Alta' => 'text-bg-danger',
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
