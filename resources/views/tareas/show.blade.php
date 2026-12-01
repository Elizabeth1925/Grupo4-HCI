@extends('layouts.app')

@section('title', $tarea->codigo . ' - ' . $tarea->nombre)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tareas.index') }}">Tareas</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $tarea->codigo }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="badge bg-light text-dark me-2">{{ $tarea->codigo }}</span>
                <span class="h5 mb-0 align-middle">{{ $tarea->nombre }}</span>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('tareas.edit', $tarea) }}" class="btn btn-sm btn-light">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
                @if ($tarea->prueba)
                    <a href="{{ route('pruebas.show', $tarea->prueba) }}" class="btn btn-sm btn-outline-light">
                        Ir al Plan
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="small text-muted">Plan de Prueba</div>
                    <div class="fw-semibold">{{ $tarea->prueba->nombre ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Métrica Principal</div>
                    <div class="fw-semibold">{{ $tarea->metrica_principal ?? 'No definida' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="small text-muted">Criterio de Éxito</div>
                    <div class="fw-semibold">{{ $tarea->criterio_exito ?? 'No definido' }}</div>
                </div>
            </div>

            <div class="mb-4">
                <h2 class="h6 fw-bold text-uppercase text-muted">Escenario para el Participante</h2>
                <p class="mb-0">{{ $tarea->escenario }}</p>
            </div>

            @if ($tarea->resultado_esperado)
                <div class="mb-4">
                    <h2 class="h6 fw-bold text-uppercase text-muted">Resultado Esperado</h2>
                    <p class="mb-0">{{ $tarea->resultado_esperado }}</p>
                </div>
            @endif

            @if ($tarea->guion_texto)
                <div class="p-3 rounded-3 border mb-4" style="background-color: #EEF2FF; border-left: 4px solid #4F46E5 !important;">
                    <h2 class="h6 fw-bold mb-2 text-indigo"><i class="bi bi-chat-quote me-2" aria-hidden="true"></i>Guion del Moderador</h2>
                    <p class="mb-0 fst-italic">{{ $tarea->guion_texto }}</p>
                </div>
            @endif

            @if ($tarea->pregunta_seguimiento)
                <div>
                    <h2 class="h6 fw-bold text-uppercase text-muted">Pregunta de Seguimiento</h2>
                    <p class="mb-0">{{ $tarea->pregunta_seguimiento }}</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
