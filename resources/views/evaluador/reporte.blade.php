<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte IHC e Inclusión — {{ $evaluacion->titulo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: system-ui, -apple-system, 'Segoe UI', sans-serif; color: #0F172A; }
        @media print {
            .no-print { display: none !important; }
            .page-break { page-break-before: always; }
        }
    </style>
</head>
<body class="bg-white py-4">
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="{{ route('evaluador.show', $evaluacion) }}" class="btn btn-outline-secondary btn-sm">&larr; Volver a la evaluación</a>
        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm">Imprimir / Guardar como PDF</button>
    </div>

    <div class="border-bottom pb-3 mb-4">
        <div class="small text-uppercase text-primary fw-bold">Universidad Técnica de Ambato · FISEI · Interacción Humano-Computador</div>
        <h1 class="h3 fw-bold mb-1">Informe de Evaluación Integral IHC y Accesibilidad Inclusiva</h1>
        <div class="text-muted small">
            <strong>Interfaz:</strong> {{ $evaluacion->titulo }} ·
            <strong>URL:</strong> {{ $evaluacion->url_evaluada }} ·
            <strong>Fecha:</strong> {{ $evaluacion->created_at->format('d/m/Y H:i') }}
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <div class="small text-muted">Puntaje Global IHC (8 Métodos)</div>
                <div class="h3 fw-bold text-primary mb-0">{{ number_format($evaluacion->puntaje_global, 1) }} / 100</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <div class="small text-muted">Accesibilidad POUR (WCAG 2.1)</div>
                <div class="h3 fw-bold text-success mb-0">{{ number_format($evaluacion->puntaje_accesibilidad, 1) }} / 100</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 border rounded bg-light">
                <div class="small text-muted">Plan de Prueba Vinculado</div>
                <div class="fw-bold">{{ $evaluacion->prueba->nombre ?? 'Evaluación independiente' }}</div>
            </div>
        </div>
    </div>

    <p class="mb-4">{{ $evaluacion->resumen_ejecutivo }}</p>

    <h2 class="h5 fw-bold mb-2">1. Matriz Resumen por Marco IHC</h2>
    <table class="table table-bordered table-sm mb-4">
        <thead class="table-light">
            <tr>
                <th>Marco / Método IHC</th>
                <th class="text-center">Criterios</th>
                <th class="text-center">Cumplen</th>
                <th class="text-center">Parcial</th>
                <th class="text-center">No cumplen</th>
                <th class="text-center">Puntaje</th>
            </tr>
        </thead>
        <tbody>
            @foreach (($evaluacion->matriz_resultados ?? []) as $row)
                <tr>
                    <td class="fw-semibold">{{ $row['nombre'] }}</td>
                    <td class="text-center">{{ $row['criterios_count'] }}</td>
                    <td class="text-center">{{ $row['cumplen'] }}</td>
                    <td class="text-center">{{ $row['parciales'] }}</td>
                    <td class="text-center">{{ $row['no_cumplen'] }}</td>
                    <td class="text-center fw-bold">{{ $row['porcentaje'] }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2 class="h5 fw-bold mb-2">2. Implementaciones Requeridas para Personas con Discapacidad</h2>
    <div class="row g-3 mb-4">
        @foreach (($evaluacion->evaluacion_discapacidades ?? []) as $d)
            <div class="col-md-6">
                <div class="p-3 border rounded h-100">
                    <div class="fw-bold">{{ $d['tipo'] }} <span class="badge text-bg-warning ms-1">{{ $d['nivel_prioridad'] }}</span></div>
                    <p class="small text-muted my-2">{{ $d['diagnostico'] }}</p>
                    <ul class="small mb-0">
                        @foreach (($d['implementaciones'] ?? []) as $imp)
                            <li>{{ $imp }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    </div>

    <div class="page-break"></div>
    <h2 class="h5 fw-bold mb-3">3. Matriz Detallada de Criterios y Mejoras</h2>
    @foreach ($marcos as $marco)
        @php $items = $criteriosPorMarco->get($marco->codigo, collect()); @endphp
        @if ($items->isNotEmpty())
            <h3 class="h6 fw-bold mt-3 text-primary">{{ $marco->nombre }}</h3>
            <table class="table table-bordered table-sm small mb-3">
                <thead class="table-light">
                    <tr>
                        <th style="width:7%;">Cód.</th>
                        <th style="width:22%;">Criterio</th>
                        <th style="width:10%;" class="text-center">Puntaje</th>
                        <th style="width:28%;">Evidencia</th>
                        <th style="width:33%;">Mejora Propuesta</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $ec)
                        <tr>
                            <td class="fw-bold">{{ $ec->criterio->codigo }}</td>
                            <td>{{ $ec->criterio->nombre }}</td>
                            <td class="text-center">{{ $ec->puntaje }}/4 ({{ $ec->cumplimiento }})</td>
                            <td>{{ $ec->evidencia }}</td>
                            <td>{{ $ec->mejora_propuesta }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endforeach
</div>
</body>
</html>
