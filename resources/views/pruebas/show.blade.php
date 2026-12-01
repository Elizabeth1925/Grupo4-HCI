@extends('layouts.app')

@section('title', $prueba->nombre . ' - Plan de Prueba')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pruebas.index') }}">Pruebas de Usabilidad</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $prueba->nombre }}</li>
        </ol>
    </nav>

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

    <div class="card shadow-sm mb-4">
        <div class="card-header card-header-hci d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="h5 mb-0">{{ $prueba->nombre }}</h1>
                <small class="opacity-75">{{ $prueba->producto }} @if($prueba->modulo) · {{ $prueba->modulo }} @endif</small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span>
                <a href="{{ route('pruebas.edit', $prueba) }}" class="btn btn-sm btn-light">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-3">
                    <div class="small text-muted">Método de Evaluación</div>
                    <div class="fw-semibold">{{ $prueba->metodo->nombre ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Fecha Programada</div>
                    <div class="fw-semibold">{{ $prueba->fecha ? $prueba->fecha->format('d/m/Y') : 'No definida' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Lugar / Modalidad</div>
                    <div class="fw-semibold">{{ $prueba->lugar ?? 'No especificado' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="small text-muted">Duración Estimada</div>
                    <div class="fw-semibold">{{ $prueba->duracion ?? 'No especificada' }}</div>
                </div>
            </div>

            <div class="mb-3">
                <div class="small text-muted fw-semibold">Objetivo</div>
                <p class="mb-0">{{ $prueba->objetivo }}</p>
            </div>

            @if ($prueba->perfil_usuarios)
                <div>
                    <div class="small text-muted fw-semibold">Perfil de los Participantes</div>
                    <p class="mb-0">{{ $prueba->perfil_usuarios }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Tareas vinculadas -->
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-list-task me-2 text-primary"></i>Tareas del Plan ({{ $prueba->tareas->count() }})</h2>
                    <a href="{{ route('tareas.create', ['prueba_id' => $prueba->id]) }}" class="btn btn-sm btn-hci">
                        <i class="bi bi-plus-lg me-1"></i>Agregar Tarea
                    </a>
                </div>
                <div class="card-body p-0">
                    @if ($prueba->tareas->isEmpty())
                        <div class="text-center py-4 px-3 text-muted">
                            Aún no hay tareas definidas para este plan de prueba.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Nombre</th>
                                        <th>Métrica</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($prueba->tareas as $tarea)
                                        <tr>
                                            <td><span class="badge text-bg-primary">{{ $tarea->codigo }}</span></td>
                                            <td>
                                                <a href="{{ route('tareas.show', $tarea) }}" class="fw-semibold text-decoration-none">
                                                    {{ $tarea->nombre }}
                                                </a>
                                            </td>
                                            <td class="small text-muted">{{ $tarea->metrica_principal ?? '-' }}</td>
                                            <td class="text-end text-nowrap">
                                                <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-sm btn-outline-primary" title="Ver guión">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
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

        <!-- Participantes vinculados -->
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-people me-2 text-warning"></i>Participantes ({{ $prueba->participantes->count() }})</h2>
                    <a href="{{ route('participantes.create', ['prueba_id' => $prueba->id]) }}" class="btn btn-sm btn-hci">
                        <i class="bi bi-person-plus me-1"></i>Agregar Participante
                    </a>
                </div>
                <div class="card-body p-0">
                    @if ($prueba->participantes->isEmpty())
                        <div class="text-center py-4 px-3 text-muted">
                            Aún no hay participantes registrados en esta prueba.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Perfil</th>
                                        <th>Edad</th>
                                        <th class="text-end">Editar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($prueba->participantes as $participante)
                                        <tr>
                                            <td><span class="badge text-bg-warning">{{ $participante->codigo }}</span></td>
                                            <td>
                                                <div class="fw-semibold">{{ $participante->perfil }}</div>
                                                @if ($participante->experiencia)
                                                    <small class="text-muted">{{ $participante->experiencia }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $participante->edad ?? '-' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('participantes.edit', $participante) }}" class="btn btn-sm btn-outline-secondary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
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
    </div>
</div>
@endsection
