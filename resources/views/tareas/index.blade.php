@extends('layouts.app')

@section('title', 'Tareas de Usabilidad - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #7C3AED;">
        <div>
            <span class="section-pill bg-violet-soft mb-2"><i class="bi bi-list-task" aria-hidden="true"></i>Paso 1 · Planificación</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Tareas y Guiones de Evaluación</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Redactas las actividades concretas que cada usuario deberá intentar en la interfaz (ej. <em>T1: Registrarse</em>, <em>T2: Buscar un trámite</em>), qué resultado esperas y el guion exacto que leerá el moderador.
            </p>
        </div>
        <a href="{{ route('tareas.create', request()->only('prueba_id')) }}" class="btn btn-hci">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva Tarea
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('tareas.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="prueba_id" class="form-label small fw-semibold">Plan de Prueba</label>
                    <select id="prueba_id" name="prueba_id" class="form-select">
                        <option value="">Todos los planes de prueba</option>
                        @foreach ($pruebas as $p)
                            <option value="{{ $p->id }}" {{ (string) request('prueba_id') === (string) $p->id ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label for="q" class="form-label small fw-semibold">Buscar</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Código (T1), nombre o escenario...">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-hci flex-grow-1">Filtrar</button>
                    <a href="{{ route('tareas.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($tareas->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="bi bi-list-check fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">No hay tareas registradas todavía.</p>
                    <a href="{{ route('tareas.create') }}" class="btn btn-hci">
                        <i class="bi bi-plus-circle me-1"></i>Registrar primera tarea
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Nombre de la Tarea</th>
                                <th>Plan de Prueba</th>
                                <th>Métrica Principal</th>
                                <th>Criterio de Éxito</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tareas as $tarea)
                                <tr>
                                    <td><span class="badge text-bg-primary">{{ $tarea->codigo }}</span></td>
                                    <td>
                                        <a href="{{ route('tareas.show', $tarea) }}" class="fw-semibold text-decoration-none">
                                            {{ $tarea->nombre }}
                                        </a>
                                    </td>
                                    <td>
                                        @if ($tarea->prueba)
                                            <a href="{{ route('pruebas.show', $tarea->prueba) }}" class="text-decoration-none">
                                                {{ $tarea->prueba->nombre }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $tarea->metrica_principal ?? '-' }}</td>
                                    <td class="small text-muted">{{ $tarea->criterio_exito ?? '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle y guión">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('tareas.destroy', $tarea) }}" class="d-inline" onsubmit="return confirm('¿Eliminar la tarea {{ addslashes($tarea->codigo) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
        @if ($tareas->hasPages())
            <div class="card-footer bg-white">
                {{ $tareas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
