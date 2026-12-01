@extends('layouts.app')

@section('title', $evaluacion->titulo . ' - Evaluador IHC + IA')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('evaluador.index') }}">Evaluador IHC + IA</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($evaluacion->titulo, 45) }}</li>
        </ol>
    </nav>

    <!-- Cabecera visual con puntajes y acciones -->
    <div class="hero-banner-hci p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-white text-primary fw-bold px-3 py-1 rounded-pill">
                        <i class="bi bi-cpu me-1" aria-hidden="true"></i>Fuente: {{ $evaluacion->fuente_ia === 'gemini' ? 'Google Gemini API' : 'Motor Analítico Local + DOM' }}
                    </span>
                    @if ($evaluacion->prueba)
                        <a href="{{ route('pruebas.show', $evaluacion->prueba) }}" class="badge text-bg-info text-decoration-none px-3 py-1 rounded-pill">
                            <i class="bi bi-journal-check me-1" aria-hidden="true"></i>Plan: {{ $evaluacion->prueba->nombre }}
                        </a>
                    @endif
                </div>
                <h1 class="h3 fw-bold mb-1">{{ $evaluacion->titulo }}</h1>
                <a href="{{ $evaluacion->url_evaluada }}" target="_blank" rel="noopener" class="text-white text-opacity-90 small text-break">
                    <i class="bi bi-box-arrow-up-right me-1" aria-hidden="true"></i>{{ $evaluacion->url_evaluada }}
                </a>
            </div>
            <div class="col-lg-5">
                <div class="row g-2 text-center">
                    <div class="col-6">
                        <div class="bg-white text-dark rounded-3 p-3 shadow-sm">
                            <div class="small text-muted fw-semibold text-uppercase">Puntaje IHC</div>
                            <div class="h3 fw-bold text-primary mb-0">{{ number_format($evaluacion->puntaje_global, 1) }}<small class="fs-6 text-muted">/100</small></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white text-dark rounded-3 p-3 shadow-sm">
                            <div class="small text-muted fw-semibold text-uppercase">Accesibilidad POUR</div>
                            <div class="h3 fw-bold text-success mb-0">{{ number_format($evaluacion->puntaje_accesibilidad, 1) }}<small class="fs-6 text-muted">/100</small></div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap justify-content-lg-end gap-2 mt-3">
                    <a href="{{ route('evaluador.exportar-csv', $evaluacion) }}" class="btn btn-sm btn-emerald fw-semibold">
                        <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i>Matriz .CSV (Excel)
                    </a>
                    <a href="{{ route('evaluador.reporte', $evaluacion) }}" target="_blank" class="btn btn-sm btn-light text-dark fw-semibold">
                        <i class="bi bi-file-earmark-pdf me-1 text-danger" aria-hidden="true"></i>Reporte PDF
                    </a>
                    <a href="{{ route('evaluador.prototipo.download', $evaluacion) }}" class="btn btn-sm btn-warning text-dark fw-bold">
                        <i class="bi bi-download me-1" aria-hidden="true"></i>Interfaz .HTML
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra Unificada de Avance del Estudio (Flujo completo paso a paso) -->
    @if (isset($avanceEstudio))
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
                    <span class="small fw-bold text-uppercase text-indigo">
                        <i class="bi bi-signpost-split me-1" aria-hidden="true"></i>Ruta Unificada del Estudio para esta Página
                    </span>
                    @if ($evaluacion->prueba)
                        <div class="d-flex flex-wrap gap-1">
                            <a href="{{ route('participantes.create', ['prueba_id' => $evaluacion->prueba_id]) }}" class="btn btn-sm btn-outline-primary py-0 px-2 small">
                                <i class="bi bi-person-plus me-1" aria-hidden="true"></i>+ Participante
                            </a>
                            <a href="{{ route('sesiones.create', ['prueba_id' => $evaluacion->prueba_id]) }}" class="btn btn-sm btn-outline-success py-0 px-2 small">
                                <i class="bi bi-calendar-plus me-1" aria-hidden="true"></i>+ Sesión Real
                            </a>
                            <a href="{{ route('observaciones.create') }}" class="btn btn-sm btn-outline-secondary py-0 px-2 small">
                                <i class="bi bi-clipboard-plus me-1" aria-hidden="true"></i>+ Observación
                            </a>
                        </div>
                    @endif
                </div>
                <div class="row g-2 small">
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-2 rounded-3 border h-100 {{ $avanceEstudio['tiene_plan'] ? 'bg-emerald-soft border-success-subtle' : 'bg-light' }}">
                            <div class="fw-bold"><i class="bi {{ $avanceEstudio['tiene_plan'] ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} me-1" aria-hidden="true"></i>1. Plan</div>
                            @if ($evaluacion->prueba)
                                <a href="{{ route('pruebas.show', $evaluacion->prueba) }}" class="text-decoration-none d-block text-truncate">{{ $evaluacion->prueba->nombre }}</a>
                            @else
                                <span class="text-muted">Modo rápido</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-2 rounded-3 border h-100 {{ $avanceEstudio['tareas_count'] > 0 ? 'bg-emerald-soft border-success-subtle' : 'bg-light' }}">
                            <div class="fw-bold"><i class="bi {{ $avanceEstudio['tareas_count'] > 0 ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }} me-1" aria-hidden="true"></i>2. Tareas</div>
                            @if ($evaluacion->prueba)
                                <a href="{{ route('tareas.index', ['prueba_id' => $evaluacion->prueba_id]) }}" class="text-decoration-none d-block">{{ $avanceEstudio['tareas_count'] }} tarea(s)</a>
                            @else
                                <span class="text-muted">0 vinculadas</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-2 rounded-3 border h-100 bg-emerald-soft border-success-subtle">
                            <div class="fw-bold"><i class="bi bi-check-circle-fill text-success me-1" aria-hidden="true"></i>3. 8 Métodos</div>
                            <a href="#pane-matriz" onclick="document.getElementById('tab-matriz')?.click()" class="text-decoration-none d-block">35 criterios · {{ number_format($evaluacion->puntaje_global, 0) }}%</a>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-2 rounded-3 border h-100 {{ $avanceEstudio['observaciones_count'] > 0 ? 'bg-emerald-soft border-success-subtle' : 'bg-amber-soft border-warning-subtle' }}">
                            <div class="fw-bold"><i class="bi {{ $avanceEstudio['observaciones_count'] > 0 ? 'bi-check-circle-fill text-success' : 'bi-people-fill text-warning' }} me-1" aria-hidden="true"></i>4. Usuarios</div>
                            @if ($evaluacion->prueba)
                                <a href="{{ route('sesiones.index', ['prueba_id' => $evaluacion->prueba_id]) }}" class="text-decoration-none d-block text-dark">
                                    {{ $avanceEstudio['participantes_count'] }}P · {{ $avanceEstudio['sesiones_count'] }}S · {{ $avanceEstudio['observaciones_count'] }}O
                                </a>
                            @else
                                <span class="text-muted">Opcional</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-2 rounded-3 border h-100 {{ $avanceEstudio['hallazgos_count'] > 0 ? 'bg-emerald-soft border-success-subtle' : 'bg-light' }}">
                            <div class="fw-bold"><i class="bi {{ $avanceEstudio['hallazgos_count'] > 0 ? 'bi-check-circle-fill text-success' : 'bi-bug text-muted' }} me-1" aria-hidden="true"></i>5. Hallazgos</div>
                            <a href="#pane-mejoras" onclick="document.getElementById('tab-mejoras')?.click()" class="text-decoration-none d-block">
                                {{ $avanceEstudio['hallazgos_count'] }} en plan · Backlog
                            </a>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="p-2 rounded-3 border h-100 {{ $avanceEstudio['tiene_prototipo'] ? 'bg-indigo-soft border-primary-subtle' : 'bg-light' }}">
                            <div class="fw-bold"><i class="bi {{ $avanceEstudio['tiene_prototipo'] ? 'bi-check-circle-fill text-indigo' : 'bi-window text-muted' }} me-1" aria-hidden="true"></i>6. UI IA</div>
                            <a href="#pane-prototipo" onclick="document.getElementById('tab-prototipo')?.click()" class="text-decoration-none d-block">
                                {{ $avanceEstudio['tiene_prototipo'] ? 'Prototipo listo' : 'Generar UI' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Navegación por pestañas -->
    <ul class="nav nav-tabs mb-4" id="evalTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="tab-resumen" data-bs-toggle="tab" data-bs-target="#pane-resumen" type="button" role="tab">
                <i class="bi bi-universal-access-circle me-1" aria-hidden="true"></i>Resumen e Inclusión (Discapacidades)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-matriz" data-bs-toggle="tab" data-bs-target="#pane-matriz" type="button" role="tab">
                <i class="bi bi-grid-3x3-gap me-1" aria-hidden="true"></i>Matriz 8 Métodos IHC ({{ $evaluacion->criteriosEvaluados->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-mejoras" data-bs-toggle="tab" data-bs-target="#pane-mejoras" type="button" role="tab">
                <i class="bi bi-list-task me-1" aria-hidden="true"></i>Tareas y Mejoras ({{ $mejorasPrioritarias->count() }})
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-prototipo" data-bs-toggle="tab" data-bs-target="#pane-prototipo" type="button" role="tab">
                <i class="bi bi-window-sidebar me-1" aria-hidden="true"></i>Interfaz Construida por IA
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tab-tecnico" data-bs-toggle="tab" data-bs-target="#pane-tecnico" type="button" role="tab">
                <i class="bi bi-code-slash me-1" aria-hidden="true"></i>Auditoría HTML/DOM
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- TAB 1: Resumen Ejecutivo + Radar 8 Métodos + Diagnóstico para Personas con Discapacidad -->
        <div class="tab-pane fade show active" id="pane-resumen" role="tabpanel">
            <div class="alert alert-light border shadow-sm rounded-4 p-4 mb-4">
                <h2 class="h6 fw-bold text-primary text-uppercase mb-2"><i class="bi bi-chat-left-quote me-2" aria-hidden="true"></i>Diagnóstico Ejecutivo</h2>
                <p class="mb-0">{{ $evaluacion->resumen_ejecutivo }}</p>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-radar me-2 text-primary" aria-hidden="true"></i>Perfil de Cumplimiento (8 Métodos IHC)
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="max-width: 380px; width: 100%;">
                                <canvas id="radarMarcosIhc"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-table me-2 text-primary" aria-hidden="true"></i>Matriz Resumen por Método de Clase
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Marco / Método IHC</th>
                                            <th class="text-center">Cumplen</th>
                                            <th class="text-center">Parcial</th>
                                            <th class="text-center">No cumplen</th>
                                            <th style="width: 28%;">Cumplimiento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach (($evaluacion->matriz_resultados ?? []) as $m)
                                            @php
                                                $pct = (float) ($m['porcentaje'] ?? 0);
                                                $bar = $pct >= 75 ? 'bg-success' : ($pct >= 50 ? 'bg-warning' : 'bg-danger');
                                            @endphp
                                            <tr>
                                                <td class="fw-semibold">
                                                    <i class="bi {{ $m['icono'] ?? 'bi-check2' }} me-1" style="color: {{ $m['color'] ?? '#2563EB' }};" aria-hidden="true"></i>
                                                    {{ $m['nombre'] }}
                                                </td>
                                                <td class="text-center"><span class="badge text-bg-success">{{ $m['cumplen'] }}</span></td>
                                                <td class="text-center"><span class="badge text-bg-warning">{{ $m['parciales'] }}</span></td>
                                                <td class="text-center"><span class="badge text-bg-danger">{{ $m['no_cumplen'] }}</span></td>
                                                <td>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <div class="progress flex-grow-1" style="height: 8px;">
                                                            <div class="progress-bar {{ $bar }}" style="width: {{ $pct }}%"></div>
                                                        </div>
                                                        <span class="fw-bold">{{ $pct }}%</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sección dedicada: Qué implementar para personas con discapacidades -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header card-header-hci d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h5 mb-0">
                        <i class="bi bi-universal-access-circle me-2" aria-hidden="true"></i>¿Qué debe implementar la interfaz evaluada para personas con discapacidad?
                    </h2>
                    <span class="badge bg-warning text-dark fw-bold">Guía Inclusiva WCAG 2.1 AA / POUR</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        @foreach (($evaluacion->evaluacion_discapacidades ?? []) as $disc)
                            @php
                                $prio = $disc['nivel_prioridad'] ?? 'Media';
                                $prioBadge = str_contains($prio, 'Alta') || str_contains($prio, 'Crítica') ? 'text-bg-danger' : 'text-bg-warning';
                            @endphp
                            <div class="col-lg-6">
                                <div class="card h-100 border shadow-sm">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="icon-pill text-white" style="background-color: {{ $disc['color'] ?? '#2563EB' }};">
                                                    <i class="bi {{ $disc['icono'] ?? 'bi-universal-access' }}" aria-hidden="true"></i>
                                                </span>
                                                <h3 class="h6 fw-bold mb-0">{{ $disc['tipo'] }}</h3>
                                            </div>
                                            <span class="badge {{ $prioBadge }}">Prioridad: {{ $prio }}</span>
                                        </div>
                                        <p class="small text-muted bg-light rounded-3 p-2 mb-3">{{ $disc['diagnostico'] }}</p>
                                        <div class="small fw-bold text-uppercase text-primary mb-2">Implementaciones recomendadas:</div>
                                        <ul class="small mb-0 ps-3">
                                            @foreach (($disc['implementaciones'] ?? []) as $imp)
                                                <li class="mb-1">{{ $imp }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 2: Matriz Editable de los 8 Métodos IHC -->
        <div class="tab-pane fade" id="pane-matriz" role="tabpanel">
            <form method="POST" action="{{ route('evaluador.criterios.update', $evaluacion) }}">
                @csrf
                @method('PATCH')

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0">Matriz Detallada por Marco y Criterio IHC</h2>
                        <small class="text-muted">Puedes ajustar puntajes (0–4), vincular una tarea específica y afinar las mejoras. Al guardar se recalculan los gráficos y el reporte.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('evaluador.exportar-csv', $evaluacion) }}" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-spreadsheet me-1" aria-hidden="true"></i>Exportar Matriz .CSV (Excel)
                        </a>
                        <button type="submit" class="btn btn-hci">
                            <i class="bi bi-save me-1" aria-hidden="true"></i>Guardar Cambios de la Matriz
                        </button>
                    </div>
                </div>

                <div class="accordion" id="accordionMarcos">
                    @foreach ($marcos as $idx => $marco)
                        @php
                            $items = $criteriosPorMarco->get($marco->codigo, collect());
                            $summaryRow = collect($evaluacion->matriz_resultados ?? [])->firstWhere('codigo', $marco->codigo);
                            $pctMarco = $summaryRow['porcentaje'] ?? 0;
                        @endphp
                        @if ($items->isNotEmpty())
                            <div class="accordion-item border rounded-3 mb-3 overflow-hidden shadow-sm">
                                <h3 class="accordion-header" id="heading-{{ $marco->codigo }}">
                                    <button class="accordion-button {{ $idx > 1 ? 'collapsed' : '' }} fw-bold bg-white" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-{{ $marco->codigo }}"
                                            aria-expanded="{{ $idx <= 1 ? 'true' : 'false' }}">
                                        <span class="me-2" style="color: {{ $marco->color }};">
                                            <i class="bi {{ $marco->icono }}" aria-hidden="true"></i>
                                        </span>
                                        <span class="me-auto">{{ $marco->nombre }} <small class="text-muted fw-normal">({{ $items->count() }} criterios)</small></span>
                                        <span class="badge {{ $pctMarco >= 75 ? 'text-bg-success' : ($pctMarco >= 50 ? 'text-bg-warning' : 'text-bg-danger') }} me-3">
                                            {{ $pctMarco }}%
                                        </span>
                                    </button>
                                </h3>
                                <div id="collapse-{{ $marco->codigo }}" class="accordion-collapse collapse {{ $idx <= 1 ? 'show' : '' }}">
                                    <div class="accordion-body p-0">
                                        <div class="table-responsive">
                                            <table class="table table-bordered align-middle mb-0 small">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th style="width: 22%;">Criterio e Impacto Inclusivo</th>
                                                        <th style="width: 11%;">Puntaje (0-4)</th>
                                                        <th style="width: 13%;">Estado</th>
                                                        @if ($tareas->isNotEmpty())
                                                            <th style="width: 12%;">Tarea</th>
                                                        @endif
                                                        <th style="width: 21%;">Evidencia Observada</th>
                                                        <th style="width: 21%;">Mejora Propuesta</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($items as $ec)
                                                        <tr>
                                                            <td>
                                                                <span class="badge text-bg-light border me-1">{{ $ec->criterio->codigo }}</span>
                                                                <strong class="d-block mt-1">{{ $ec->criterio->nombre }}</strong>
                                                                <span class="text-muted d-block">{{ $ec->criterio->descripcion }}</span>
                                                                @if ($ec->criterio->discapacidad_impactada)
                                                                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle mt-1">
                                                                        <i class="bi bi-universal-access me-1" aria-hidden="true"></i>{{ $ec->criterio->discapacidad_impactada }}
                                                                    </span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <select name="criterios[{{ $ec->id }}][puntaje]" class="form-select form-select-sm" aria-label="Puntaje {{ $ec->criterio->codigo }}">
                                                                    <option value="0" {{ $ec->puntaje === 0 ? 'selected' : '' }}>0 · Crítico</option>
                                                                    <option value="1" {{ $ec->puntaje === 1 ? 'selected' : '' }}>1 · Deficiente</option>
                                                                    <option value="2" {{ $ec->puntaje === 2 ? 'selected' : '' }}>2 · Parcial</option>
                                                                    <option value="3" {{ $ec->puntaje === 3 ? 'selected' : '' }}>3 · Bueno</option>
                                                                    <option value="4" {{ $ec->puntaje === 4 ? 'selected' : '' }}>4 · Excelente</option>
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select name="criterios[{{ $ec->id }}][cumplimiento]" class="form-select form-select-sm" aria-label="Estado {{ $ec->criterio->codigo }}">
                                                                    @foreach (['Cumple', 'Parcial', 'No cumple', 'No aplica'] as $st)
                                                                        <option value="{{ $st }}" {{ $ec->cumplimiento === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            @if ($tareas->isNotEmpty())
                                                                <td>
                                                                    <select name="criterios[{{ $ec->id }}][tarea_id]" class="form-select form-select-sm" aria-label="Tarea {{ $ec->criterio->codigo }}">
                                                                        <option value="">General</option>
                                                                        @foreach ($tareas as $t)
                                                                            <option value="{{ $t->id }}" {{ $ec->tarea_id === $t->id ? 'selected' : '' }}>
                                                                                {{ $t->codigo }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                            @endif
                                                            <td>
                                                                <textarea name="criterios[{{ $ec->id }}][evidencia]" rows="2" class="form-control form-control-sm">{{ $ec->evidencia }}</textarea>
                                                            </td>
                                                            <td>
                                                                <textarea name="criterios[{{ $ec->id }}][mejora_propuesta]" rows="2" class="form-control form-control-sm">{{ $ec->mejora_propuesta }}</textarea>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="text-end mt-3">
                    <button type="submit" class="btn btn-hci btn-lg">
                        <i class="bi bi-save me-1" aria-hidden="true"></i>Guardar Cambios de la Matriz
                    </button>
                </div>
            </form>
        </div>

        <!-- TAB 3: Matriz por Tareas y Plan de Mejoras -->
        <div class="tab-pane fade" id="pane-mejoras" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-8">
                    @if (!empty($matrizTareas))
                        <div class="card shadow-sm mb-4">
                            <div class="card-header bg-white fw-bold">
                                <i class="bi bi-list-task text-primary me-2" aria-hidden="true"></i>Matriz de Evaluación por Tareas ({{ $evaluacion->prueba->nombre }})
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0 small">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Tarea</th>
                                                <th class="text-center">Criterios OK</th>
                                                <th class="text-center">A Mejorar</th>
                                                <th>Principios con Fricción</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($matrizTareas as $mt)
                                                <tr>
                                                    <td>
                                                        <span class="badge text-bg-primary me-1">{{ $mt['tarea']->codigo }}</span>
                                                        <strong>{{ $mt['tarea']->nombre }}</strong>
                                                        <div class="text-muted">{{ \Illuminate\Support\Str::limit($mt['tarea']->escenario, 90) }}</div>
                                                    </td>
                                                    <td class="text-center"><span class="badge text-bg-success">{{ $mt['ok'] }}</span></td>
                                                    <td class="text-center"><span class="badge text-bg-danger">{{ $mt['criticos']->count() }}</span></td>
                                                    <td>
                                                        @forelse ($mt['criticos']->take(5) as $crit)
                                                            <span class="badge text-bg-light border mb-1">{{ $crit->criterio->codigo }}: {{ \Illuminate\Support\Str::limit($crit->criterio->nombre, 26) }}</span>
                                                        @empty
                                                            <span class="text-success">Sin bloqueos asignados</span>
                                                        @endforelse
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-wrench-adjustable-circle text-danger me-2" aria-hidden="true"></i>Mejoras Prioritarias Ordenadas por Impacto ({{ $mejorasPrioritarias->count() }})
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse ($mejorasPrioritarias as $mp)
                                <div class="list-group-item p-3">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                                        <div>
                                            <span class="badge {{ $mp->puntaje <= 1 ? 'text-bg-danger' : 'text-bg-warning' }} me-1">{{ $mp->criterio->codigo }} · {{ $mp->puntaje }}/4</span>
                                            <strong>{{ $mp->criterio->nombre }}</strong>
                                            <small class="text-muted">({{ $mp->criterio->marco->nombre }})</small>
                                        </div>
                                        @if ($mp->criterio->discapacidad_impactada)
                                            <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle">
                                                <i class="bi bi-universal-access me-1" aria-hidden="true"></i>{{ $mp->criterio->discapacidad_impactada }}
                                            </span>
                                        @endif
                                    </div>
                                    <div class="small text-muted mb-1"><strong>Evidencia:</strong> {{ $mp->evidencia }}</div>
                                    <div class="small text-success"><strong>Mejora propuesta:</strong> {{ $mp->mejora_propuesta }}</div>
                                </div>
                            @empty
                                <div class="p-4 text-center text-success">
                                    <i class="bi bi-check-circle fs-3 d-block mb-2" aria-hidden="true"></i>
                                    No se detectaron criterios críticos pendientes de mejora.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Promover a Hallazgos y conectar con Sprint Backlog -->
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-3">
                        <div class="card-header card-header-hci">
                            <h3 class="h6 mb-0"><i class="bi bi-arrow-up-right-circle me-2" aria-hidden="true"></i>Enviar Mejoras a Hallazgos</h3>
                        </div>
                        <div class="card-body">
                            <p class="small text-muted">
                                Convierte automáticamente los criterios con puntaje bajo (&le; 2) en <strong>Hallazgos</strong> oficiales de tu Plan de Prueba (con su principio IHC e impacto de discapacidad) para luego generar el <strong>Sprint Backlog SCRUM</strong>.
                            </p>
                            <form method="POST" action="{{ route('evaluador.hallazgos.sync', $evaluacion) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="sync_prueba_id" class="form-label small fw-bold">Plan de Prueba destino</label>
                                    <select id="sync_prueba_id" name="prueba_id" class="form-select form-select-sm" required>
                                        <option value="">Selecciona un plan...</option>
                                        @foreach ($pruebas as $p)
                                            <option value="{{ $p->id }}" {{ $evaluacion->prueba_id === $p->id ? 'selected' : '' }}>
                                                {{ $p->nombre }} ({{ $p->producto }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-hci w-100">
                                    <i class="bi bi-bug me-1" aria-hidden="true"></i>Promover a Hallazgos del Plan
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h3 class="h6 fw-bold mb-2"><i class="bi bi-stars text-warning me-1" aria-hidden="true"></i>Siguiente Paso</h3>
                            <p class="small text-muted mb-3">También puedes pasar los hallazgos al Asistente IA para generar Historias de Usuario y Story Points.</p>
                            <a href="{{ route('ai.index') }}" class="btn btn-outline-primary btn-sm w-100">Ir a Sprint Backlog IA &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 4: Interfaz Construida por IA (Prototipo en Vivo) -->
        <div class="tab-pane fade" id="pane-prototipo" role="tabpanel">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-window-sidebar text-primary me-2" aria-hidden="true"></i>Propuesta de Interfaz Rediseñada por IA</h2>
                        <small class="text-muted">Interactúa directamente con el prototipo: prueba los botones de Alto Contraste, Lectura Fácil, A+/A- y los flujos guiados por tareas.</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <button type="button" class="btn btn-sm btn-outline-primary fw-semibold" id="btnCompareBeforeAfter" aria-pressed="false">
                            <i class="bi bi-layout-split me-1" aria-hidden="true"></i>Comparar Antes vs. Después
                        </button>
                        <div class="btn-group btn-group-sm" role="group" aria-label="Tamaño de vista previa">
                            <button type="button" class="btn btn-outline-secondary active" onclick="setPreviewWidth('100%', this)" title="Escritorio">
                                <i class="bi bi-display me-1" aria-hidden="true"></i>Escritorio
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setPreviewWidth('768px', this)" title="Tablet">
                                <i class="bi bi-tablet me-1" aria-hidden="true"></i>Tablet
                            </button>
                            <button type="button" class="btn btn-outline-secondary" onclick="setPreviewWidth('390px', this)" title="Móvil">
                                <i class="bi bi-phone me-1" aria-hidden="true"></i>Móvil
                            </button>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-dark" id="btnToggleCode">
                            <i class="bi bi-code-slash me-1" aria-hidden="true"></i>Ver Código HTML
                        </button>
                        <a href="{{ route('evaluador.prototipo.download', $evaluacion) }}" class="btn btn-sm btn-emerald">
                            <i class="bi bi-download me-1" aria-hidden="true"></i>Descargar .HTML
                        </a>
                    </div>
                </div>
                <div class="card-body bg-light p-3">
                    <!-- Vista Comparativa Lado a Lado: Antes (Sitio Original / Pantallas Capturadas) vs Después (Propuesta IA) -->
                    @php $pantallasCap = $evaluacion->pantallas_capturadas ?? []; @endphp
                    <div id="compareSplitWrapper" class="row g-3">
                        <div id="beforeColumn" class="col-lg-5 d-none">
                            <div class="card h-100 border-danger-subtle shadow-sm">
                                <div class="card-header bg-rose-soft d-flex justify-content-between align-items-center py-2">
                                    <span class="fw-bold small"><i class="bi bi-exclamation-octagon me-1" aria-hidden="true"></i>ANTES · Sitio Original Evaluado</span>
                                    <a href="{{ $evaluacion->url_evaluada }}" target="_blank" rel="noopener" class="btn btn-sm btn-light py-0 px-2 small">
                                        Abrir sitio <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                                <div class="card-body p-3 d-flex flex-column gap-3">
                                    @if (!empty($pantallasCap))
                                        <div>
                                            <div class="small fw-bold text-muted mb-2">Cambiar pantalla capturada ({{ count($pantallasCap) }}):</div>
                                            <div class="d-flex flex-wrap gap-1" id="beforeScreenPills">
                                                @foreach ($pantallasCap as $pIdx => $pan)
                                                    <button type="button"
                                                            class="btn btn-sm {{ $pIdx === 0 ? 'btn-primary' : 'btn-outline-primary' }} py-1 px-2 before-screen-btn"
                                                            data-index="{{ $pIdx }}"
                                                            data-screen-id="{{ $pan['id'] ?? ('pantalla-' . ($pIdx + 1)) }}">
                                                        {{ $pIdx + 1 }}. {{ \Illuminate\Support\Str::limit($pan['nombre'] ?? 'Pantalla', 22) }}
                                                    </button>
                                                @endforeach
                                            </div>
                                        </div>

                                        @foreach ($pantallasCap as $pIdx => $pan)
                                            <div class="before-screen-panel {{ $pIdx === 0 ? '' : 'd-none' }}" data-index="{{ $pIdx }}">
                                                <div class="small fw-bold mb-1">{{ $pan['nombre'] ?? ('Pantalla ' . ($pIdx + 1)) }}</div>
                                                <div class="small text-muted text-break mb-2">{{ $pan['url'] ?? $evaluacion->url_evaluada }}</div>

                                                @if (!empty($pan['screenshot_file']))
                                                    <div class="border rounded-3 overflow-hidden bg-white mb-2 text-center">
                                                        <img src="{{ route('evaluador.captura-imagen', $pan['screenshot_file']) }}"
                                                             alt="Captura original de {{ $pan['nombre'] ?? 'pantalla' }}"
                                                             class="img-fluid" style="max-height: 360px; object-fit: contain;">
                                                    </div>
                                                @else
                                                    <div class="p-3 rounded-3 bg-light border small text-muted mb-2">
                                                        <i class="bi bi-image me-1" aria-hidden="true"></i>Sin captura visual adjunta para esta pantalla (se auditó su HTML/DOM).
                                                    </div>
                                                @endif

                                                @if (!empty($pan['notas']))
                                                    <div class="small p-2 rounded bg-light border mb-2"><strong>Nota:</strong> {{ $pan['notas'] }}</div>
                                                @endif

                                                @php $pAlerts = $pan['resumen_tecnico']['auto_alerts'] ?? []; @endphp
                                                @if (!empty($pAlerts))
                                                    <div class="small fw-bold text-danger mb-1">Alertas en esta pantalla:</div>
                                                    <ul class="small ps-3 mb-0">
                                                        @foreach (array_slice($pAlerts, 0, 5) as $pa)
                                                            <li class="mb-1">{{ $pa }}</li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="border rounded-3 overflow-hidden bg-white position-relative">
                                            <iframe id="originalSiteIframe" src="" title="Vista previa del sitio original"
                                                    sandbox="allow-same-origin allow-scripts"
                                                    style="width: 100%; height: 290px; border: 0; display: block;"></iframe>
                                            <div class="px-2 py-1 bg-light border-top small text-muted" style="font-size: 0.72rem;">
                                                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>Si el sitio bloquea carga embebida (<code>X-Frame-Options</code>), captura la imagen con <strong>Ctrl+V</strong> al crear la evaluación o ábrelo con el botón superior.
                                            </div>
                                        </div>
                                        <div>
                                            <div class="small fw-bold text-danger text-uppercase mb-2">Problemas y brechas detectadas en el original:</div>
                                            @php $origAlerts = $evaluacion->resumen_tecnico['auto_alerts'] ?? []; @endphp
                                            @if (!empty($origAlerts))
                                                <ul class="small ps-3 mb-2">
                                                    @foreach (array_slice($origAlerts, 0, 5) as $oa)
                                                        <li class="mb-1">{{ $oa }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            @foreach ($mejorasPrioritarias->take(4) as $mp)
                                                <div class="small p-2 rounded-3 bg-light border mb-1">
                                                    <span class="badge text-bg-danger me-1">{{ $mp->criterio->codigo }}</span>
                                                    <strong>{{ $mp->criterio->nombre }}</strong> ({{ $mp->puntaje }}/4)
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div id="afterColumn" class="col-12">
                            <div id="afterHeaderBar" class="d-none alert alert-success py-2 px-3 mb-2 small fw-bold justify-content-between align-items-center">
                                <span><i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>DESPUÉS · Interfaz Rediseñada por IA (IHC + Inclusión WCAG 2.1 AA)</span>
                                <span class="badge bg-white text-success">Interactiva</span>
                            </div>
                            <div id="protoPreviewContainer" class="mx-auto bg-white shadow rounded-3 overflow-hidden border" style="width: 100%; transition: width 0.25s ease;">
                                <iframe id="protoIframe" title="Vista previa de interfaz rediseñada por IA" sandbox="allow-scripts allow-forms"
                                        style="width: 100%; height: 680px; border: 0; display: block;"></iframe>
                            </div>
                        </div>
                    </div>

                    <div id="protoCodeContainer" class="d-none mt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small fw-bold">Código HTML5 + Bootstrap 5 Generado</span>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="btnCopyCode">
                                <i class="bi bi-clipboard me-1" aria-hidden="true"></i>Copiar Código
                            </button>
                        </div>
                        <textarea id="protoCodeArea" rows="16" class="form-control font-monospace small" readonly>{{ $evaluacion->prototipo_html }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Justificación de mejoras aplicadas al prototipo -->
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-patch-check-fill text-success me-2" aria-hidden="true"></i>Justificación IHC e Inclusión del Prototipo Generado
                        </div>
                        <div class="list-group list-group-flush small">
                            @forelse (($evaluacion->prototipo_justificacion ?? []) as $just)
                                <div class="list-group-item py-3">
                                    <span class="badge text-bg-primary mb-1">{{ $just['marco'] ?? 'IHC' }}</span>
                                    <div class="text-dark">{{ $just['cambio'] ?? '' }}</div>
                                </div>
                            @empty
                                <div class="p-3 text-muted">Genera o regenera el prototipo para visualizar el detalle de mejoras aplicadas.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Regenerar prototipo con instrucciones personalizadas -->
                <div class="col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-header card-header-hci">
                            <h3 class="h6 mb-0"><i class="bi bi-arrow-repeat me-2" aria-hidden="true"></i>Personalizar y Regenerar Interfaz con IA</h3>
                        </div>
                        <div class="card-body">
                            <div id="regenAlert" class="alert d-none small"></div>
                            <form id="regenProtoForm" method="POST" action="{{ route('evaluador.prototipo.generate', $evaluacion) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="instrucciones_extra" class="form-label small fw-bold">Instrucciones adicionales para la IA</label>
                                    <textarea id="instrucciones_extra" name="instrucciones_extra" rows="4" class="form-control small"
                                              placeholder="Ej. Agrega un menú lateral simplificado, prioriza adultos mayores, incluye una sección de preguntas frecuentes y confirmación visual grande..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-hci w-100" id="btnRegenProto">
                                    <span class="spinner-border spinner-border-sm d-none me-1" id="regenSpinner" role="status" aria-hidden="true"></span>
                                    <i class="bi bi-stars me-1" aria-hidden="true"></i>Regenerar Interfaz Rediseñada
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB 5: Auditoría Técnica HTML/DOM -->
        <div class="tab-pane fade" id="pane-tecnico" role="tabpanel">
            @php $tech = $evaluacion->resumen_tecnico ?? []; @endphp
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0"><i class="bi bi-code-square text-primary me-2" aria-hidden="true"></i>Inspección Automática del Enlace Evaluado</h2>
                    <span class="badge {{ !empty($tech['reachable']) ? 'text-bg-success' : 'text-bg-warning' }}">
                        @if (($tech['source_mode'] ?? 'http') === 'multi_pantalla')
                            Multi-Pantalla Capturada ({{ $tech['screens_count'] ?? count($evaluacion->pantallas_capturadas ?? []) }} pantallas)
                        @elseif (($tech['source_mode'] ?? 'http') === 'html_renderizado')
                            HTML Renderizado / Pantalla Autenticada
                        @elseif (!empty($tech['is_spa_shell']))
                            Cascarón SPA Detectado (HTTP {{ $tech['http_status'] ?? 200 }})
                        @elseif (!empty($tech['reachable']))
                            HTML Inspeccionado (HTTP {{ $tech['http_status'] ?? 200 }})
                        @else
                            Modo Analítico (Sin descarga directa)
                        @endif
                    </span>
                </div>
                <div class="card-body">
                    @if (!empty($tech['spa_notice']))
                        <div class="alert alert-warning small">
                            <i class="bi bi-info-circle-fill me-1" aria-hidden="true"></i>{{ $tech['spa_notice'] }}
                        </div>
                    @endif
                    @if (!empty($tech['error']))
                        <div class="alert alert-warning small">{{ $tech['error'] }}</div>
                    @endif

                    <div class="row g-3 mb-4 text-center">
                        <div class="col-6 col-md-3">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="small text-muted">Idioma &lt;html lang&gt;</div>
                                <div class="fw-bold">{{ $tech['lang'] ?: 'No declarado' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="small text-muted">Meta Viewport</div>
                                <div class="fw-bold">{{ !empty($tech['has_viewport']) ? 'Presente' : 'Ausente' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="small text-muted">Imágenes sin ALT</div>
                                <div class="fw-bold {{ ($tech['images']['without_alt'] ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ $tech['images']['without_alt'] ?? 0 }} / {{ $tech['images']['total'] ?? 0 }}
                                </div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 border rounded-3 bg-light">
                                <div class="small text-muted">Inputs sin &lt;label&gt;</div>
                                <div class="fw-bold {{ ($tech['forms']['inputs_without_label'] ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ $tech['forms']['inputs_without_label'] ?? 0 }} / {{ $tech['forms']['inputs_total'] ?? 0 }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if (!empty($tech['auto_alerts']))
                        <h3 class="h6 fw-bold text-danger mb-2">Alertas Técnicas Detectadas en el DOM</h3>
                        <ul class="list-group mb-3 small">
                            @foreach ($tech['auto_alerts'] as $al)
                                <li class="list-group-item list-group-item-warning">
                                    <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ $al }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if (!empty($tech['navigation_items']))
                        <h3 class="h6 fw-bold mb-2">Elementos de Navegación Detectados</h3>
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($tech['navigation_items'] as $navItem)
                                <span class="badge text-bg-light border">{{ $navItem }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if (!empty($evaluacion->pantallas_capturadas))
                        <h3 class="h6 fw-bold mb-2 mt-4">Desglose Técnico por Pantalla Capturada ({{ count($evaluacion->pantallas_capturadas) }})</h3>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Pantalla</th>
                                        <th class="text-center">Captura Visual</th>
                                        <th class="text-center">Img sin ALT</th>
                                        <th class="text-center">Inputs sin Label</th>
                                        <th class="text-center">Botones</th>
                                        <th class="text-center">Alertas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($evaluacion->pantallas_capturadas as $pc)
                                        @php $pt = $pc['resumen_tecnico'] ?? []; @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ $pc['nombre'] ?? 'Pantalla' }}</strong>
                                                <div class="text-muted text-break">{{ \Illuminate\Support\Str::limit($pc['url'] ?? '', 60) }}</div>
                                            </td>
                                            <td class="text-center">
                                                @if (!empty($pc['screenshot_file']))
                                                    <span class="badge bg-emerald-soft">Sí</span>
                                                @else
                                                    <span class="badge text-bg-light border">No</span>
                                                @endif
                                            </td>
                                            <td class="text-center">{{ $pt['images']['without_alt'] ?? 0 }} / {{ $pt['images']['total'] ?? 0 }}</td>
                                            <td class="text-center">{{ $pt['forms']['inputs_without_label'] ?? 0 }} / {{ $pt['forms']['inputs_total'] ?? 0 }}</td>
                                            <td class="text-center">{{ $pt['interactive']['buttons_total'] ?? 0 }}</td>
                                            <td class="text-center"><span class="badge text-bg-warning">{{ count($pt['auto_alerts'] ?? []) }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    // 1. Radar Chart de los 8 Métodos IHC
    const matriz = @json($evaluacion->matriz_resultados ?? []);
    const radarCtx = document.getElementById('radarMarcosIhc');
    if (radarCtx && matriz.length) {
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: matriz.map(m => m.nombre.length > 20 ? m.nombre.slice(0, 20) + '…' : m.nombre),
                datasets: [{
                    label: 'Cumplimiento (%)',
                    data: matriz.map(m => m.porcentaje),
                    backgroundColor: 'rgba(37, 99, 235, 0.2)',
                    borderColor: '#2563EB',
                    pointBackgroundColor: '#0F2952',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                scales: {
                    r: {
                        min: 0,
                        max: 100,
                        ticks: { stepSize: 25 }
                    }
                },
                plugins: { legend: { display: false } }
            }
        });
    }

    // 2. Cargar prototipo en iframe de forma segura
    const initialHtml = @json($evaluacion->prototipo_html ?? '');
    const iframe = document.getElementById('protoIframe');
    const codeArea = document.getElementById('protoCodeArea');
    if (iframe && initialHtml) {
        iframe.srcdoc = initialHtml;
    }

    window.setPreviewWidth = function (width, btn) {
        const box = document.getElementById('protoPreviewContainer');
        if (box) box.style.width = width;
        if (btn && btn.parentElement) {
            btn.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
        }
    };

    document.getElementById('btnToggleCode')?.addEventListener('click', function () {
        document.getElementById('protoCodeContainer')?.classList.toggle('d-none');
    });

    const btnCompare = document.getElementById('btnCompareBeforeAfter');
    const originalUrl = @json($evaluacion->url_evaluada);
    let originalLoaded = false;
    btnCompare?.addEventListener('click', function () {
        const beforeCol = document.getElementById('beforeColumn');
        const afterCol = document.getElementById('afterColumn');
        const afterBar = document.getElementById('afterHeaderBar');
        const origIframe = document.getElementById('originalSiteIframe');
        const isComparing = beforeCol.classList.contains('d-none');

        beforeCol.classList.toggle('d-none', !isComparing);
        afterCol.className = isComparing ? 'col-lg-7' : 'col-12';
        afterBar.classList.toggle('d-none', !isComparing);
        afterBar.classList.toggle('d-flex', isComparing);
        btnCompare.classList.toggle('btn-primary', isComparing);
        btnCompare.classList.toggle('btn-outline-primary', !isComparing);
        btnCompare.setAttribute('aria-pressed', isComparing ? 'true' : 'false');

        if (isComparing && !originalLoaded && origIframe) {
            origIframe.src = originalUrl;
            originalLoaded = true;
        }
    });

    // Sincronizar selector de pantallas capturadas en Antes vs. Después con el prototipo IA
    document.querySelectorAll('.before-screen-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const idx = this.dataset.index;
            const screenId = this.dataset.screenId;

            document.querySelectorAll('.before-screen-btn').forEach(b => {
                const active = b.dataset.index === idx;
                b.classList.toggle('btn-primary', active);
                b.classList.toggle('btn-outline-primary', !active);
            });
            document.querySelectorAll('.before-screen-panel').forEach(p => {
                p.classList.toggle('d-none', p.dataset.index !== idx);
            });
            if (iframe && iframe.contentWindow && screenId) {
                iframe.contentWindow.postMessage({ type: 'switch-screen', screenId }, '*');
            }
        });
    });

    document.getElementById('btnCopyCode')?.addEventListener('click', function () {
        if (!codeArea) return;
        navigator.clipboard?.writeText(codeArea.value).then(() => {
            this.innerHTML = '<i class="bi bi-check2 me-1"></i>Copiado';
            setTimeout(() => { this.innerHTML = '<i class="bi bi-clipboard me-1"></i>Copiar Código'; }, 1800);
        });
    });

    // 3. Regenerar prototipo vía AJAX sin recargar
    const regenForm = document.getElementById('regenProtoForm');
    if (regenForm) {
        regenForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btnRegenProto');
            const sp = document.getElementById('regenSpinner');
            const alertBox = document.getElementById('regenAlert');
            const csrf = document.querySelector('meta[name="csrf-token"]').content;

            btn.disabled = true;
            sp.classList.remove('d-none');
            alertBox.className = 'alert alert-info small';
            alertBox.textContent = 'Construyendo interfaz rediseñada con mejoras IHC y accesibilidad...';

            try {
                const res = await fetch(regenForm.action, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({
                        instrucciones_extra: document.getElementById('instrucciones_extra').value
                    })
                });
                const data = await res.json();
                if (!res.ok) {
                    alertBox.className = 'alert alert-danger small';
                    alertBox.textContent = data.message || 'No se pudo regenerar el prototipo.';
                    return;
                }
                if (iframe && data.html) iframe.srcdoc = data.html;
                if (codeArea && data.html) codeArea.value = data.html;
                alertBox.className = 'alert alert-success small';
                alertBox.textContent = data.message + ' (' + (data.source === 'gemini' ? 'Google Gemini API' : 'Motor Local') + ')';
            } catch (err) {
                alertBox.className = 'alert alert-danger small';
                alertBox.textContent = 'Error de conexión: ' + err.message;
            } finally {
                btn.disabled = false;
                sp.classList.add('d-none');
            }
        });
    }

    // 4. Activar pestaña desde hash (#pane-matriz, #pane-prototipo)
    if (window.location.hash) {
        const trigger = document.querySelector(`button[data-bs-target="${window.location.hash}"]`);
        if (trigger && window.bootstrap) {
            new bootstrap.Tab(trigger).show();
        }
    }
})();
</script>
@endpush
