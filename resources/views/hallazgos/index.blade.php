@extends('layouts.app')

@section('title', 'Hallazgos de Usabilidad - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #F43F5E;">
        <div>
            <span class="section-pill bg-rose-soft mb-2"><i class="bi bi-bug" aria-hidden="true"></i>Paso 3 · Diagnóstico y Mejoras</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Hallazgos de Usabilidad</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Documentas cada problema detectado en las pruebas o en el Evaluador IHC, indicas su severidad, prioridad, qué principio de clase infringió (Nielsen, Fitts, Norman, POUR...) y cómo debe solucionarse.
            </p>
        </div>
        <a href="{{ route('hallazgos.create', request()->only('prueba_id')) }}" class="btn btn-hci">
            <i class="bi bi-bug me-1" aria-hidden="true"></i>Nuevo Hallazgo
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('hallazgos.index') }}" class="row g-3 align-items-end">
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
                <div class="col-md-2">
                    <label for="prioridad_id" class="form-label small fw-semibold">Prioridad</label>
                    <select id="prioridad_id" name="prioridad_id" class="form-select">
                        <option value="">Todas</option>
                        @foreach ($prioridades as $pri)
                            <option value="{{ $pri->id }}" {{ (string) request('prioridad_id') === (string) $pri->id ? 'selected' : '' }}>
                                {{ $pri->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="estado_id" class="form-label small fw-semibold">Estado</label>
                    <select id="estado_id" name="estado_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($estados as $est)
                            <option value="{{ $est->id }}" {{ (string) request('estado_id') === (string) $est->id ? 'selected' : '' }}>
                                {{ $est->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar problema...">
                    <button type="submit" class="btn btn-hci">Filtrar</button>
                    <a href="{{ route('hallazgos.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($hallazgos->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="bi bi-check2-circle fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">No se encontraron hallazgos con los criterios seleccionados.</p>
                    <a href="{{ route('hallazgos.create') }}" class="btn btn-hci">
                        <i class="bi bi-plus-circle me-1"></i>Registrar hallazgo
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Problema Detectado</th>
                                <th>Plan de Prueba</th>
                                <th>Severidad</th>
                                <th>Prioridad</th>
                                <th>Frecuencia</th>
                                <th style="width: 170px;">Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hallazgos as $hallazgo)
                                @php
                                    $sev = $hallazgo->severidad->nombre ?? '-';
                                    $sevClass = match($sev) {
                                        'Crítica', 'Alta' => 'text-bg-danger',
                                        'Media' => 'text-bg-warning',
                                        default => 'text-bg-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('hallazgos.show', $hallazgo) }}" class="fw-semibold text-decoration-none">
                                            {{ \Illuminate\Support\Str::limit($hallazgo->problema, 75) }}
                                        </a>
                                    </td>
                                    <td class="small">{{ $hallazgo->prueba->nombre ?? '-' }}</td>
                                    <td><span class="badge {{ $sevClass }}">{{ $sev }}</span></td>
                                    <td><span class="badge text-bg-light border">{{ $hallazgo->prioridad->nombre ?? '-' }}</span></td>
                                    <td class="small text-muted">{{ $hallazgo->frecuencia ?? '-' }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('hallazgos.cambiar-estado', $hallazgo) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="estado_id" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Cambiar estado del hallazgo">
                                                @foreach ($estados as $est)
                                                    <option value="{{ $est->id }}" {{ $hallazgo->estado_id === $est->id ? 'selected' : '' }}>
                                                        {{ $est->nombre }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    </td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('hallazgos.show', $hallazgo) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('hallazgos.edit', $hallazgo) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('hallazgos.destroy', $hallazgo) }}" class="d-inline" onsubmit="return confirm('¿Eliminar este hallazgo?');">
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
        @if ($hallazgos->hasPages())
            <div class="card-footer bg-white">
                {{ $hallazgos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
