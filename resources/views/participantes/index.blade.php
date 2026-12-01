@extends('layouts.app')

@section('title', 'Participantes - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #06B6D4;">
        <div>
            <span class="section-pill bg-cyan-soft mb-2"><i class="bi bi-people" aria-hidden="true"></i>Paso 1 · Planificación</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Participantes de Pruebas</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Registras a las personas que probarán la interfaz (código <em>P1, P2...</em>, perfil, edad y experiencia tecnológica) para medir después el porcentaje de éxito individual en la matriz.
            </p>
        </div>
        <a href="{{ route('participantes.create', request()->only('prueba_id')) }}" class="btn btn-hci">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Nuevo Participante
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('participantes.index') }}" class="row g-3 align-items-end">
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
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Código (P1), perfil o experiencia...">
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-hci flex-grow-1">Filtrar</button>
                    <a href="{{ route('participantes.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            @if ($participantes->isEmpty())
                <div class="text-center py-5 px-3">
                    <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">No hay participantes registrados todavía.</p>
                    <a href="{{ route('participantes.create') }}" class="btn btn-hci">
                        <i class="bi bi-person-plus me-1"></i>Registrar primer participante
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Código</th>
                                <th>Perfil de Usuario</th>
                                <th>Plan de Prueba</th>
                                <th>Experiencia Previa</th>
                                <th class="text-center">Edad</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($participantes as $participante)
                                <tr>
                                    <td><span class="badge text-bg-warning">{{ $participante->codigo }}</span></td>
                                    <td class="fw-semibold">{{ $participante->perfil }}</td>
                                    <td>
                                        @if ($participante->prueba)
                                            <a href="{{ route('pruebas.show', $participante->prueba) }}" class="text-decoration-none">
                                                {{ $participante->prueba->nombre }}
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $participante->experiencia ?? '-' }}</td>
                                    <td class="text-center">{{ $participante->edad ?? '-' }}</td>
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route('participantes.edit', $participante) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('participantes.destroy', $participante) }}" class="d-inline" onsubmit="return confirm('¿Eliminar al participante {{ addslashes($participante->codigo) }}?');">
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
        @if ($participantes->hasPages())
            <div class="card-footer bg-white">
                {{ $participantes->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
