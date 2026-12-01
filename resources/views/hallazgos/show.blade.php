@extends('layouts.app')

@section('title', 'Detalle de Hallazgo #' . $hallazgo->id)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('hallazgos.index') }}">Hallazgos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Hallazgo #{{ $hallazgo->id }}</li>
        </ol>
    </nav>

    @php
        $sev = $hallazgo->severidad->nombre ?? '-';
        $sevClass = match($sev) {
            'Crítica', 'Alta' => 'text-bg-danger',
            'Media' => 'text-bg-warning',
            default => 'text-bg-secondary',
        };
    @endphp

    <div class="card shadow-sm">
        <div class="card-header card-header-hci d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="h5 mb-0">Hallazgo #{{ $hallazgo->id }}</h1>
                <small class="opacity-75">Plan: {{ $hallazgo->prueba->nombre ?? '-' }}</small>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-2">
                <form method="POST" action="{{ route('hallazgos.cambiar-estado', $hallazgo) }}" class="d-flex align-items-center">
                    @csrf
                    @method('PATCH')
                    <select name="estado_id" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Estado del hallazgo">
                        @foreach ($estados as $est)
                            <option value="{{ $est->id }}" {{ $hallazgo->estado_id === $est->id ? 'selected' : '' }}>
                                {{ $est->nombre }}
                            </option>
                        @endforeach
                    </select>
                </form>
                <a href="{{ route('hallazgos.edit', $hallazgo) }}" class="btn btn-sm btn-light">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
                @if ($hallazgo->prueba)
                    <a href="{{ route('pruebas.show', $hallazgo->prueba) }}" class="btn btn-sm btn-outline-light">Ir al Plan</a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2 mb-4">
                <span class="badge {{ $sevClass }}">Severidad: {{ $sev }}</span>
                <span class="badge text-bg-light border">Prioridad: {{ $hallazgo->prioridad->nombre ?? '-' }}</span>
                <span class="badge bg-cyan-soft">Estado: {{ $hallazgo->estado->nombre ?? '-' }}</span>
                @if ($hallazgo->frecuencia)
                    <span class="badge text-bg-secondary">Frecuencia: {{ $hallazgo->frecuencia }}</span>
                @endif
                @if ($hallazgo->criterioIhc)
                    <span class="badge bg-indigo-soft">
                        <i class="bi bi-compass me-1" aria-hidden="true"></i>{{ $hallazgo->criterioIhc->marco->nombre ?? 'IHC' }} · {{ $hallazgo->criterioIhc->codigo }}: {{ $hallazgo->criterioIhc->nombre }}
                    </span>
                @endif
                @if ($hallazgo->impacto_accesibilidad)
                    <span class="badge bg-violet-soft">
                        <i class="bi bi-universal-access-circle me-1" aria-hidden="true"></i>Accesibilidad: {{ $hallazgo->impacto_accesibilidad }}
                    </span>
                @endif
            </div>

            <div class="mb-4">
                <h2 class="h6 fw-bold text-uppercase text-danger">Problema Detectado</h2>
                <p class="mb-0">{{ $hallazgo->problema }}</p>
            </div>

            @if ($hallazgo->evidencia)
                <div class="mb-4 p-3 rounded-3 border bg-indigo-soft bg-opacity-25">
                    <h2 class="h6 fw-bold text-uppercase text-muted">Evidencia / Soporte</h2>
                    <p class="mb-0">{{ $hallazgo->evidencia }}</p>
                </div>
            @endif

            <div>
                <h2 class="h6 fw-bold text-uppercase text-success">Recomendación de Mejora</h2>
                <p class="mb-0">{{ $hallazgo->recomendacion }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
