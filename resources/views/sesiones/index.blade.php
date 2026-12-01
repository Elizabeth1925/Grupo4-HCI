@extends('layouts.app')

@section('title', 'Sesiones de Prueba - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #10B981;">
        <div>
            <span class="section-pill bg-emerald-soft mb-2"><i class="bi bi-calendar-event" aria-hidden="true"></i>Paso 2 · Ejecución</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Sesiones de Evaluación</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Emparejas un <strong>Participante + Tarea + Aplicativo</strong> (por ejemplo <em>P1 haciendo T1 en el Sistema Original</em>) para iniciar una prueba y pasar directo a capturar sus métricas en Observaciones.
            </p>
        </div>
        <a href="{{ route('sesiones.create', request()->only('prueba_id')) }}" class="btn btn-hci">
            <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>Nueva Sesión
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('sesiones.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="prueba_id" class="form-label small fw-semibold">Plan de Prueba</label>
                    <select id="prueba_id" name="prueba_id" class="form-select">
                        <option value="">Todos los planes</option>
                        @foreach ($pruebas as $p)
                            <option value="{{ $p->id }}" {{ (string) request('prueba_id') === (string) $p->id ? 'selected' : '' }}>
                                {{ $p->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="aplicativo_id" class="form-label small fw-semibold">Aplicativo</label>
                    <select id="aplicativo_id" name="aplicativo_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($aplicativos as $app)
                            <option value="{{ $app->id }}" {{ (string) request('aplicativo_id') === (string) $app->id ? 'selected' : '' }}>
                                {{ $app->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="participante_id" class="form-label small fw-semibold">Participante</label>
                    <select id="participante_id" name="participante_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($participantes as $part)
                            <option value="{{ $part->id }}" {{ (string) request('participante_id') === (string) $part->id ? 'selected' : '' }}>
                                {{ $part->codigo }} ({{ \Illuminate\Support\Str::limit($part->prueba->nombre ?? '', 18) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="estado_obs" class="form-label small fw-semibold">Observación</label>
                    <select id="estado_obs" name="estado_obs" class="form-select">
                        <option value="">Todas las sesiones</option>
                        <option value="con" {{ request('estado_obs') === 'con' ? 'selected' : '' }}>Con observación registrada</option>
                        <option value="sin" {{ request('estado_obs') === 'sin' ? 'selected' : '' }}>Pendientes de observación</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-hci flex-grow-1">Filtrar</button>
                    <a href="{{ route('sesiones.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($sesiones->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="bi bi-calendar-x fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">No hay sesiones registradas con los filtros actuales.</p>
                    <a href="{{ route('sesiones.create') }}" class="btn btn-hci">
                        <i class="bi bi-plus-circle me-1"></i>Registrar primera sesión
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Plan de Prueba</th>
                                <th>Participante</th>
                                <th>Tarea</th>
                                <th>Aplicativo</th>
                                <th>Fecha y Moderador</th>
                                <th>Observación</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($sesiones as $sesion)
                                <tr>
                                    <td>
                                        @if ($sesion->prueba)
                                            <a href="{{ route('pruebas.show', $sesion->prueba) }}" class="fw-semibold text-decoration-none">
                                                {{ $sesion->prueba->nombre }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td><span class="badge text-bg-warning">{{ $sesion->participante->codigo ?? '-' }}</span></td>
                                    <td>
                                        <span class="badge text-bg-primary">{{ $sesion->tarea->codigo ?? '-' }}</span>
                                        <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($sesion->tarea->nombre ?? '', 28) }}</small>
                                    </td>
                                    <td><span class="badge text-bg-light border">{{ $sesion->aplicativo->nombre ?? '-' }}</span></td>
                                    <td class="small">
                                        <div>{{ $sesion->fecha_sesion ? $sesion->fecha_sesion->format('d/m/Y H:i') : 'Sin fecha' }}</div>
                                        <span class="text-muted">{{ $sesion->moderador ?? 'Sin moderador' }}</span>
                                    </td>
                                    <td>
                                        @if ($sesion->observacion)
                                            <a href="{{ route('observaciones.show', $sesion->observacion) }}" class="badge text-bg-success text-decoration-none">
                                                {{ $sesion->observacion->exito }}
                                            </a>
                                        @else
                                            <a href="{{ route('observaciones.create', ['sesion_id' => $sesion->id]) }}" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-clipboard-plus me-1"></i>Capturar
                                            </a>
                                        @endif
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('sesiones.edit', $sesion) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('sesiones.destroy', $sesion) }}" class="d-inline" onsubmit="return confirm('¿Eliminar esta sesión y su observación asociada?');">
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
        @if ($sesiones->hasPages())
            <div class="card-footer bg-white">
                {{ $sesiones->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
