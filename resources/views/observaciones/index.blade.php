@extends('layouts.app')

@section('title', 'Observaciones de Usabilidad - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #F59E0B;">
        <div>
            <span class="section-pill bg-amber-soft mb-2"><i class="bi bi-clipboard2-data" aria-hidden="true"></i>Paso 2 · Ejecución</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Observaciones y Métricas por Sesión</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Anotas los resultados medibles de cada sesión: si el usuario completó la tarea (con o sin ayuda), cuántos segundos tardó, cuántos errores cometió, su satisfacción (1–5) y puedes convertir el problema en un <em>Hallazgo</em> en 1 clic.
            </p>
        </div>
        <a href="{{ route('observaciones.create') }}" class="btn btn-hci">
            <i class="bi bi-clipboard-plus me-1" aria-hidden="true"></i>Nueva Observación
        </a>
    </div>

    <!-- Resumen de métricas filtradas -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card shadow-sm kpi-card">
                <div class="card-body py-2 px-3">
                    <div class="small text-muted">Observaciones</div>
                    <div class="h4 fw-bold mb-0 text-indigo">{{ $resumen['total'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm kpi-card" style="border-left-color: #0284C7;">
                <div class="card-body py-2 px-3">
                    <div class="small text-muted">Tiempo Promedio</div>
                    <div class="h4 fw-bold mb-0 text-info">{{ $resumen['tiempo_promedio'] }} s</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm kpi-card" style="border-left-color: #DC2626;">
                <div class="card-body py-2 px-3">
                    <div class="small text-muted">Errores Totales</div>
                    <div class="h4 fw-bold mb-0 text-danger">{{ $resumen['errores_totales'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card shadow-sm kpi-card" style="border-left-color: #16A34A;">
                <div class="card-body py-2 px-3">
                    <div class="small text-muted">Satisfacción Prom.</div>
                    <div class="h4 fw-bold mb-0 text-success">{{ $resumen['satisfaccion_promedio'] }} / 5</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('observaciones.index') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="prueba_id" class="form-label small fw-semibold">Plan de Prueba</label>
                    <select id="prueba_id" name="prueba_id" class="form-select">
                        <option value="">Todos</option>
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
                    <label for="severidad_id" class="form-label small fw-semibold">Severidad</label>
                    <select id="severidad_id" name="severidad_id" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($severidades as $sev)
                            <option value="{{ $sev->id }}" {{ (string) request('severidad_id') === (string) $sev->id ? 'selected' : '' }}>
                                {{ $sev->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="exito" class="form-label small fw-semibold">Resultado de Éxito</label>
                    <select id="exito" name="exito" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($exitoOptions as $opt)
                            <option value="{{ $opt }}" {{ request('exito') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-hci flex-grow-1">Filtrar</button>
                    <a href="{{ route('observaciones.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($observaciones->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="bi bi-clipboard2-x fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">No se encontraron observaciones registradas.</p>
                    <a href="{{ route('observaciones.create') }}" class="btn btn-hci">
                        <i class="bi bi-plus-circle me-1"></i>Registrar observación
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sujeto / Tarea</th>
                                <th>Aplicativo</th>
                                <th>Éxito</th>
                                <th>Severidad</th>
                                <th class="text-center">Tiempo (s)</th>
                                <th class="text-center">Errores</th>
                                <th class="text-center">Satisf.</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($observaciones as $obs)
                                @php
                                    $exitoClass = match($obs->exito) {
                                        'Sí, sin ayuda' => 'text-bg-success',
                                        'No completó' => 'text-bg-danger',
                                        default => 'text-bg-warning',
                                    };
                                    $sevNombre = $obs->severidad->nombre ?? 'Sin asignar';
                                    $sevClass = match($sevNombre) {
                                        'Crítica', 'Alta' => 'text-bg-danger',
                                        'Media' => 'text-bg-warning',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <span class="badge text-bg-warning">{{ $obs->sesion->participante->codigo ?? '-' }}</span>
                                        <span class="badge text-bg-primary">{{ $obs->sesion->tarea->codigo ?? '-' }}</span>
                                        <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($obs->sesion->prueba->nombre ?? '', 30) }}</small>
                                    </td>
                                    <td>{{ $obs->sesion->aplicativo->nombre ?? '-' }}</td>
                                    <td><span class="badge {{ $exitoClass }}">{{ $obs->exito }}</span></td>
                                    <td><span class="badge {{ $sevClass }}">{{ $sevNombre }}</span></td>
                                    <td class="text-center">{{ $obs->tiempo_seg ?? '-' }}</td>
                                    <td class="text-center fw-semibold text-danger">{{ $obs->errores }}</td>
                                    <td class="text-center">{{ $obs->satisfaccion ?? '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('observaciones.show', $obs) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('observaciones.edit', $obs) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('observaciones.destroy', $obs) }}" class="d-inline" onsubmit="return confirm('¿Eliminar esta observación?');">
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
        @if ($observaciones->hasPages())
            <div class="card-footer bg-white">
                {{ $observaciones->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
