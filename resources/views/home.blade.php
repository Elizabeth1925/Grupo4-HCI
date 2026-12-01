@extends('layouts.app')

@section('title', 'Panel Principal - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="h3 fw-bold mb-1" style="color: #193566;">Panel de Gestión de Usabilidad</h1>
            <p class="text-muted mb-0">Bienvenido, {{ Auth::user()->name }}. Aquí puedes administrar los planes de prueba, tareas, participantes y catálogos del proyecto.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('pruebas.create') }}" class="btn btn-hci">
                <i class="bi bi-plus-lg me-1"></i>Nueva Prueba
            </a>
            <a href="{{ route('ai.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-stars me-1"></i>Asistente IA
            </a>
        </div>
    </div>

    <!-- Tarjetas KPI -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm kpi-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Pruebas de Usabilidad</div>
                            <div class="display-6 fw-bold" style="color: #193566;">{{ $stats['pruebas'] }}</div>
                        </div>
                        <i class="bi bi-journal-check fs-1 text-primary opacity-75"></i>
                    </div>
                    <a href="{{ route('pruebas.index') }}" class="small text-decoration-none stretched-link">Administrar pruebas &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #0D9488;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Tareas Definidas</div>
                            <div class="display-6 fw-bold text-success">{{ $stats['tareas'] }}</div>
                        </div>
                        <i class="bi bi-list-task fs-1 text-success opacity-75"></i>
                    </div>
                    <a href="{{ route('tareas.index') }}" class="small text-decoration-none stretched-link">Gestionar tareas &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #D97706;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Participantes</div>
                            <div class="display-6 fw-bold text-warning">{{ $stats['participantes'] }}</div>
                        </div>
                        <i class="bi bi-people fs-1 text-warning opacity-75"></i>
                    </div>
                    <a href="{{ route('participantes.index') }}" class="small text-decoration-none stretched-link">Ver participantes &rarr;</a>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card shadow-sm kpi-card h-100" style="border-left-color: #6366F1;">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small fw-semibold text-uppercase">Aplicativos en Catálogo</div>
                            <div class="display-6 fw-bold" style="color: #4F46E5;">{{ $stats['aplicativos'] }}</div>
                        </div>
                        <i class="bi bi-collection fs-1 opacity-75" style="color: #4F46E5;"></i>
                    </div>
                    <a href="{{ route('catalogos.index') }}" class="small text-decoration-none stretched-link">Configurar catálogos &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Pruebas recientes -->
    <div class="card shadow-sm">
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
                        <i class="bi bi-plus-circle me-1"></i>Crear mi primer plan de prueba
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Plan de Prueba</th>
                                <th>Producto / Módulo</th>
                                <th>Método</th>
                                <th>Estado</th>
                                <th class="text-center">Tareas</th>
                                <th class="text-center">Participantes</th>
                                <th class="text-end">Acciones</th>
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
                                    <td class="fw-semibold">
                                        <a href="{{ route('pruebas.show', $prueba) }}" class="text-decoration-none">
                                            {{ $prueba->nombre }}
                                        </a>
                                    </td>
                                    <td>
                                        {{ $prueba->producto }}
                                        @if ($prueba->modulo)
                                            <small class="text-muted d-block">{{ $prueba->modulo }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $prueba->metodo->nombre ?? '-' }}</td>
                                    <td><span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span></td>
                                    <td class="text-center"><span class="badge text-bg-light border">{{ $prueba->tareas_count }}</span></td>
                                    <td class="text-center"><span class="badge text-bg-light border">{{ $prueba->participantes_count }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('pruebas.show', $prueba) }}" class="btn btn-sm btn-outline-primary">Detalle</a>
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
@endsection
