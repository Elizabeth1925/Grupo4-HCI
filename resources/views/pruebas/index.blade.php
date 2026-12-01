@extends('layouts.app')

@section('title', 'Pruebas de Usabilidad - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #4F46E5;">
        <div>
            <span class="section-pill mb-2"><i class="bi bi-journal-check" aria-hidden="true"></i>Paso 1 · Planificación</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Planes de Pruebas de Usabilidad</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Creas el proyecto o estudio de evaluación: defines qué página o aplicativo vas a evaluar, el objetivo, la fecha y el método. Dentro de cada plan luego agregas sus <em>Tareas</em> y <em>Participantes</em>.
            </p>
        </div>
        <a href="{{ route('pruebas.create') }}" class="btn btn-hci">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nuevo Plan de Prueba
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('pruebas.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="q" class="form-label small fw-semibold">Buscar</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nombre, producto o módulo...">
                </div>
                <div class="col-md-3">
                    <label for="metodo_id" class="form-label small fw-semibold">Método</label>
                    <select id="metodo_id" name="metodo_id" class="form-select">
                        <option value="">Todos los métodos</option>
                        @foreach ($metodos as $metodo)
                            <option value="{{ $metodo->id }}" {{ (string) request('metodo_id') === (string) $metodo->id ? 'selected' : '' }}>
                                {{ $metodo->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="estado_id" class="form-label small fw-semibold">Estado</label>
                    <select id="estado_id" name="estado_id" class="form-select">
                        <option value="">Todos los estados</option>
                        @foreach ($estados as $estado)
                            <option value="{{ $estado->id }}" {{ (string) request('estado_id') === (string) $estado->id ? 'selected' : '' }}>
                                {{ $estado->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-hci flex-grow-1">Filtrar</button>
                    <a href="{{ route('pruebas.index') }}" class="btn btn-outline-secondary" title="Limpiar filtros">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla -->
    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($pruebas->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="bi bi-journal-x fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">No se encontraron planes de prueba con los criterios actuales.</p>
                    <a href="{{ route('pruebas.create') }}" class="btn btn-hci">
                        <i class="bi bi-plus-circle me-1"></i>Crear Plan de Prueba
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
                                <th>Fecha</th>
                                <th class="text-center">Tareas</th>
                                <th class="text-center">Participantes</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pruebas as $prueba)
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
                                        <small class="text-muted d-block">Responsable: {{ $prueba->user->name ?? 'N/A' }}</small>
                                    </td>
                                    <td>
                                        {{ $prueba->producto }}
                                        @if ($prueba->modulo)
                                            <small class="text-muted d-block">{{ $prueba->modulo }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $prueba->metodo->nombre ?? '-' }}</td>
                                    <td><span class="badge {{ $badgeClass }}">{{ $estadoNombre }}</span></td>
                                    <td>{{ $prueba->fecha ? $prueba->fecha->format('d/m/Y') : 'Sin fecha' }}</td>
                                    <td class="text-center">
                                        <span class="badge text-bg-light border">{{ $prueba->tareas_count }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge text-bg-light border">{{ $prueba->participantes_count }}</span>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('pruebas.show', $prueba) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('pruebas.edit', $prueba) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('pruebas.destroy', $prueba) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este plan de prueba y sus tareas/participantes asociados?');">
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
        @if ($pruebas->hasPages())
            <div class="card-footer bg-white">
                {{ $pruebas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
