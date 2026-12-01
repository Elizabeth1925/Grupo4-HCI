@extends('layouts.app')

@section('title', 'Evaluador Integral IHC + IA - Usability Test Dashboard')

@section('content')
<div class="container">
    <!-- Hero amigable de inicio rápido -->
    <div class="hero-banner-hci p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill">
                        <i class="bi bi-magic me-1" aria-hidden="true"></i>8 Métodos IHC + Inclusión + Prototipo IA
                    </span>
                    <span class="badge {{ $geminiConfigured ? 'text-bg-success' : 'text-bg-light text-dark' }} px-3 py-2 rounded-pill">
                        <i class="bi bi-cpu me-1" aria-hidden="true"></i>IA: {{ $geminiConfigured ? 'Google Gemini Activa' : 'Motor Analítico Local + DOM' }}
                    </span>
                </div>
                <h1 class="h2 fw-bold mb-2">Evaluador Integral de Interfaces Web</h1>
                <p class="opacity-90 mb-3">
                    Pega el enlace de cualquier página a evaluar para inspeccionar su interfaz bajo <strong>Nielsen, Fitts, Norman, POUR (WCAG), UI/UX, Metáforas, Manipulación Directa y Entornos Virtuales</strong>, recibir qué debe implementar para <strong>personas con discapacidad</strong> y generar con IA una <strong>interfaz rediseñada</strong>.
                </p>
                <form method="GET" action="{{ route('evaluador.create') }}" class="row g-2 align-items-center">
                    <div class="col-md-8">
                        <label for="quick_url" class="visually-hidden">URL de la página a evaluar</label>
                        <input id="quick_url" type="url" name="url" class="form-control border-0 shadow-sm"
                               placeholder="https://ejemplo.com/pagina-a-evaluar">
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-emerald w-100 fw-bold shadow-sm" style="min-height: 44px;">
                            <i class="bi bi-rocket-takeoff" aria-hidden="true"></i>Evaluar Link
                        </button>
                    </div>
                </form>
            </div>
            <div class="col-lg-4">
                <div class="bg-white text-dark rounded-4 p-3 shadow-sm">
                    <h2 class="h6 fw-bold text-primary mb-2"><i class="bi bi-check2-all me-1" aria-hidden="true"></i>Marcos Incluidos ({{ $marcos->count() }})</h2>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach ($marcos as $m)
                            <span class="badge rounded-pill text-bg-light border small" style="border-color: {{ $m->color }} !important; color: #0F172A;">
                                <i class="bi {{ $m->icono }} me-1" style="color: {{ $m->color }};" aria-hidden="true"></i>{{ $m->nombre }} ({{ $m->criterios_count }})
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Listado de Evaluaciones -->
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2" aria-hidden="true"></i>Evaluaciones Realizadas</h2>
            <a href="{{ route('evaluador.create') }}" class="btn btn-hci">
                <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Nueva Evaluación IHC
            </a>
        </div>
        <div class="card-body p-0">
            @if ($evaluaciones->isEmpty())
                <div class="text-center py-5 px-3">
                    <div class="icon-pill bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width:56px;height:56px;font-size:1.5rem;">
                        <i class="bi bi-globe2" aria-hidden="true"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2">Aún no has evaluado ninguna interfaz</h3>
                    <p class="text-muted mx-auto mb-4" style="max-width: 560px;">
                        Ingresa el link de la aplicación que te asignaron en clase, vincúlalo opcionalmente a un plan con tareas y obtén matrices, recomendaciones para personas con discapacidad y una propuesta de interfaz rediseñada.
                    </p>
                    <a href="{{ route('evaluador.create') }}" class="btn btn-hci btn-lg">
                        <i class="bi bi-magic me-2" aria-hidden="true"></i>Crear Primera Evaluación
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Interfaz Evaluada</th>
                                <th>Plan / Tareas</th>
                                <th class="text-center">Puntaje IHC</th>
                                <th class="text-center">Accesibilidad POUR</th>
                                <th class="text-center">Prototipo IA</th>
                                <th>Fecha</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($evaluaciones as $ev)
                                @php
                                    $ihcColor = $ev->puntaje_global >= 75 ? 'text-bg-success' : ($ev->puntaje_global >= 50 ? 'text-bg-warning' : 'text-bg-danger');
                                    $a11yColor = $ev->puntaje_accesibilidad >= 75 ? 'text-bg-success' : ($ev->puntaje_accesibilidad >= 50 ? 'text-bg-warning' : 'text-bg-danger');
                                @endphp
                                <tr>
                                    <td>
                                        <a href="{{ route('evaluador.show', $ev) }}" class="fw-bold text-decoration-none d-block">{{ $ev->titulo }}</a>
                                        <a href="{{ $ev->url_evaluada }}" target="_blank" rel="noopener" class="small text-muted text-decoration-none">
                                            <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>{{ \Illuminate\Support\Str::limit($ev->url_evaluada, 55) }}
                                        </a>
                                    </td>
                                    <td class="small">
                                        @if ($ev->prueba)
                                            <a href="{{ route('pruebas.show', $ev->prueba) }}" class="text-decoration-none">{{ $ev->prueba->nombre }}</a>
                                        @else
                                            <span class="text-muted">Evaluación independiente</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $ihcColor }}">{{ number_format($ev->puntaje_global, 1) }}%</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge {{ $a11yColor }}">{{ number_format($ev->puntaje_accesibilidad, 1) }}%</span>
                                    </td>
                                    <td class="text-center">
                                        @if ($ev->prototipo_html)
                                            <span class="badge text-bg-primary"><i class="bi bi-check-circle me-1" aria-hidden="true"></i>Generado</span>
                                        @else
                                            <span class="badge text-bg-light border">Pendiente</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">{{ $ev->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="{{ route('evaluador.show', $ev) }}" class="btn btn-sm btn-hci">Abrir</a>
                                            <a href="{{ route('evaluador.reporte', $ev) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Reporte imprimible">
                                                <i class="bi bi-printer" aria-hidden="true"></i>
                                            </a>
                                            <form method="POST" action="{{ route('evaluador.destroy', $ev) }}" onsubmit="return confirm('¿Eliminar esta evaluación?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-3">
                    {{ $evaluaciones->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
