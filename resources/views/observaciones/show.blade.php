@extends('layouts.app')

@section('title', 'Detalle de Observación #' . $observacion->id)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('observaciones.index') }}">Observaciones</a></li>
            <li class="breadcrumb-item active" aria-current="page">Observación #{{ $observacion->id }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm mb-4">
        <div class="card-header card-header-hci d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h1 class="h5 mb-0">
                    Observación #{{ $observacion->id }} ·
                    {{ $observacion->sesion->participante->codigo ?? '-' }} ·
                    {{ $observacion->sesion->tarea->codigo ?? '-' }}
                </h1>
                <small class="opacity-75">
                    {{ $observacion->sesion->prueba->nombre ?? '-' }} | Aplicativo: {{ $observacion->sesion->aplicativo->nombre ?? '-' }}
                </small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('hallazgos.create', ['observacion_id' => $observacion->id]) }}" class="btn btn-sm btn-warning fw-semibold">
                    <i class="bi bi-bug me-1"></i>Promover a Hallazgo
                </a>
                <a href="{{ route('observaciones.edit', $observacion) }}" class="btn btn-sm btn-light">
                    <i class="bi bi-pencil me-1"></i>Editar
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3 mb-4 text-center">
                <div class="col-6 col-md-2">
                    <div class="p-3 rounded border bg-light">
                        <div class="small text-muted">Éxito</div>
                        <div class="fw-bold small mt-1">{{ $observacion->exito }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="p-3 rounded border bg-light">
                        <div class="small text-muted">Eficacia</div>
                        <div class="h4 fw-bold mb-0">{{ $observacion->eficacia }} / 3</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="p-3 rounded border bg-light">
                        <div class="small text-muted">Eficiencia</div>
                        <div class="h4 fw-bold mb-0">{{ $observacion->eficiencia ?? '-' }} / 4</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="p-3 rounded border bg-light">
                        <div class="small text-muted">Satisfacción</div>
                        <div class="h4 fw-bold mb-0 text-success">{{ $observacion->satisfaccion ?? '-' }} / 5</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="p-3 rounded border bg-light">
                        <div class="small text-muted">Tiempo</div>
                        <div class="h4 fw-bold mb-0 text-info">{{ $observacion->tiempo_seg ?? '-' }} s</div>
                    </div>
                </div>
                <div class="col-6 col-md-2">
                    <div class="p-3 rounded border bg-light">
                        <div class="small text-muted">Errores</div>
                        <div class="h4 fw-bold mb-0 text-danger">{{ $observacion->errores }}</div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <h2 class="h6 fw-bold text-uppercase text-muted">Comentarios</h2>
                    <p class="mb-0">{{ $observacion->comentarios ?: 'Sin comentarios registrados.' }}</p>
                </div>
                <div class="col-md-4">
                    <h2 class="h6 fw-bold text-uppercase text-danger">Problema Detectado</h2>
                    <p class="mb-0">{{ $observacion->problema_detectado ?: 'Ningún problema registrado.' }}</p>
                </div>
                <div class="col-md-4">
                    <h2 class="h6 fw-bold text-uppercase text-success">Mejora Propuesta</h2>
                    <p class="mb-0">{{ $observacion->mejora_propuesta ?: 'Sin mejora propuesta.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
