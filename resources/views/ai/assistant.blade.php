@extends('layouts.app')

@section('title', 'Asistente IA de Sprint Backlog - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #7C3AED;">
        <div>
            <span class="section-pill bg-violet-soft mb-2"><i class="bi bi-stars" aria-hidden="true"></i>Paso 4 · Inteligencia Artificial SCRUM</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Asistente IA de Sprint Backlog & Análisis UX</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Seleccionas un aplicativo y la IA lee tus pruebas y hallazgos de la base de datos para redactar automáticamente un <strong>Sprint Backlog SCRUM</strong> (Historias de Usuario + Story Points) editable y descargable en Markdown o PDF.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge {{ $geminiConfigured ? 'bg-emerald-soft' : 'text-bg-light border text-dark' }} p-2">
                <i class="bi bi-cpu me-1" aria-hidden="true"></i>Gemini API: {{ $geminiConfigured ? 'Activa' : 'Modo Local Determinista' }}
            </span>
            <span class="badge {{ $mondayConfigured ? 'bg-indigo-soft' : 'text-bg-light border text-dark' }} p-2">
                <i class="bi bi-kanban me-1" aria-hidden="true"></i>Monday.com: {{ $mondayConfigured ? 'Conectado' : 'Sin configurar' }}
            </span>
        </div>
    </div>

    <div class="alert alert-primary border-0 shadow-sm rounded-4 d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="icon-pill bg-primary text-white"><i class="bi bi-magic" aria-hidden="true"></i></div>
            <div>
                <div class="fw-bold">¿Quieres evaluar un enlace web con los 8 métodos IHC y que la IA construya la interfaz mejorada?</div>
                <div class="small text-muted">Usa el nuevo módulo <strong>Evaluador IHC + Prototipado IA</strong> para analizar una URL, revisar matrices (Nielsen, Fitts, Norman, POUR, Metáforas, Manipulación Directa), detectar requisitos para discapacidad y previsualizar el prototipo HTML generado.</div>
            </div>
        </div>
        <a href="{{ route('evaluador.create') }}" class="btn btn-hci">
            <i class="bi bi-window-sidebar me-1" aria-hidden="true"></i>Abrir Evaluador y Generador UI
        </a>
    </div>

    <ul class="nav nav-tabs mb-4" id="aiTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold" id="tab-backlog" data-bs-toggle="tab" data-bs-target="#pane-backlog" type="button" role="tab">
                <i class="bi bi-stars me-1"></i>Sprint Backlog Global (Desde BD)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-semibold" id="tab-quick" data-bs-toggle="tab" data-bs-target="#pane-quick" type="button" role="tab">
                <i class="bi bi-chat-square-text me-1"></i>Análisis Rápido de Notas
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- TAB 1: Sprint Backlog conectado a BD -->
        <div class="tab-pane fade show active" id="pane-backlog" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header card-header-hci">
                            <h2 class="h6 mb-0"><i class="bi bi-sliders me-2"></i>Configuración de Generación</h2>
                        </div>
                        <div class="card-body">
                            <div id="backlogFeedback" class="d-none alert mb-3" role="alert"></div>

                            <div class="mb-3">
                                <label for="aplicativo_id" class="form-label fw-semibold">Aplicativo / Proyecto <span class="text-danger">*</span></label>
                                <select id="aplicativo_id" class="form-select">
                                    <option value="">Selecciona un aplicativo...</option>
                                    @foreach ($aplicativos as $app)
                                        <option value="{{ $app->id }}">{{ $app->nombre }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="prueba_id" class="form-label fw-semibold">Plan de Prueba <span class="text-muted fw-normal">(Opcional)</span></label>
                                <select id="prueba_id" class="form-select">
                                    <option value="">Consolidar todos los planes del aplicativo</option>
                                    @foreach ($pruebas as $p)
                                        <option value="{{ $p->id }}">{{ $p->nombre }} ({{ $p->producto }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="button" id="btnGenerateBacklog" class="btn btn-hci w-100">
                                <span class="spinner-border spinner-border-sm d-none me-1" id="backlogSpinner" role="status" aria-hidden="true"></span>
                                <i class="bi bi-stars me-1"></i>Generar Backlog Global con IA
                            </button>
                        </div>
                    </div>

                    <!-- Historial Guardado -->
                    <div class="card shadow-sm">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Historial Guardado</h2>
                            <span class="badge text-bg-secondary" id="historyCount">{{ $historiales->count() }}</span>
                        </div>
                        <div class="list-group list-group-flush" id="historyList">
                            @forelse ($historiales as $hist)
                                <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
                                    <button type="button" class="btn btn-link text-start p-0 text-decoration-none flex-grow-1 load-history-btn" data-id="{{ $hist->id }}">
                                        <div class="fw-semibold small text-dark">{{ $hist->version_name }}</div>
                                        <small class="text-muted">{{ $hist->aplicativo->nombre ?? 'App' }} · {{ $hist->created_at->format('d/m/Y H:i') }}</small>
                                    </button>
                                    <form method="POST" action="{{ route('ai.backlog.history.destroy', $hist) }}" onsubmit="return confirm('¿Eliminar esta versión del historial?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar versión">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            @empty
                                <div class="p-3 text-center text-muted small" id="historyEmptyMsg">
                                    Aún no hay versiones guardadas en el historial.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Editor Humano-en-el-bucle y Exportación -->
                <div class="col-lg-8">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h2 class="h6 fw-bold mb-0"><i class="bi bi-file-earmark-text me-2 text-primary"></i>Borrador del Sprint Backlog (Humano-en-el-bucle)</h2>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" id="btnSaveHistory" class="btn btn-sm btn-success" disabled>
                                    <i class="bi bi-cloud-arrow-up me-1"></i>Guardar Historial
                                </button>
                                <button type="button" id="btnExportMd" class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="bi bi-markdown me-1"></i>Exportar .MD
                                </button>
                                <button type="button" id="btnPreviewPdf" class="btn btn-sm btn-outline-danger" disabled>
                                    <i class="bi bi-file-earmark-pdf me-1"></i>Vista Previa / PDF
                                </button>
                                <button type="button" id="btnPublishMonday" class="btn btn-sm text-white" style="background-color: #6161FF;" disabled>
                                    <i class="bi bi-rocket-takeoff me-1"></i>Monday.com
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="version_name" class="form-label">Nombre de Versión (al guardar en historial)</label>
                                <input type="text" id="version_name" class="form-control" placeholder="Ej. Sprint 5 - Versión Revisada">
                            </div>
                            <label for="backlogEditor" class="form-label">Contenido Markdown (Editable)</label>
                            <textarea id="backlogEditor" rows="12" class="form-control font-monospace" style="font-size: 0.85rem; line-height: 1.55;" placeholder="Selecciona un aplicativo y pulsa 'Generar Backlog Global con IA' o carga una versión del historial..."></textarea>
                        </div>
                    </div>

                    <!-- Tabla de ítems estructurados -->
                    <div class="card shadow-sm d-none" id="structuredItemsCard">
                        <div class="card-header bg-white fw-bold">
                            <i class="bi bi-table me-2 text-success"></i>Ítems Estructurados del Backlog (JSON / SCRUM)
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Título</th>
                                            <th>Épica</th>
                                            <th>Prioridad</th>
                                            <th class="text-center">SP</th>
                                        </tr>
                                    </thead>
                                    <tbody id="structuredItemsBody"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Formularios ocultos para descarga MD y vista previa PDF -->
            <form id="exportMdForm" method="POST" action="{{ route('ai.backlog.export-md') }}" class="d-none">
                @csrf
                <input type="hidden" name="aplicativo_id" id="exportMdAppId">
                <input type="hidden" name="content" id="exportMdContent">
            </form>
            <form id="previewPdfForm" method="POST" action="{{ route('ai.backlog.preview-pdf') }}" target="_blank" class="d-none">
                @csrf
                <input type="hidden" name="aplicativo_id" id="previewPdfAppId">
                <input type="hidden" name="content" id="previewPdfContent">
            </form>
        </div>

        <!-- TAB 2: Análisis Rápido de Observaciones Libres -->
        <div class="tab-pane fade" id="pane-quick" role="tabpanel">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header card-header-hci">
                            <h2 class="h6 mb-0">Captura Rápida de Observaciones</h2>
                        </div>
                        <div class="card-body">
                            <form id="aiForm">
                                @csrf
                                <div class="mb-3">
                                    <label for="observations" class="form-label fw-semibold">Notas de la Prueba de Usabilidad</label>
                                    <textarea class="form-control" id="observations" name="observations" rows="10" placeholder="Ej. El usuario se demoró mucho en encontrar el botón de guardar. Hubo un error de validación que no se mostró claramente..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-hci w-100" id="btnAnalyze">
                                    <span class="spinner-border spinner-border-sm d-none" id="loadingSpinner" role="status" aria-hidden="true"></span>
                                    Analizar Notas con IA (Heurísticas de Nielsen)
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm h-100">
                        <div class="card-header bg-success text-white">
                            <h2 class="h6 mb-0">Resultados y Sugerencias</h2>
                        </div>
                        <div class="card-body" id="resultContainer">
                            <p class="text-muted text-center my-5">Los resultados estructurados aparecerán aquí...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const aplicativoSelect = document.getElementById('aplicativo_id');
    const pruebaSelect = document.getElementById('prueba_id');
    const editor = document.getElementById('backlogEditor');
    const versionInput = document.getElementById('version_name');
    const feedback = document.getElementById('backlogFeedback');
    const btnGen = document.getElementById('btnGenerateBacklog');
    const spinner = document.getElementById('backlogSpinner');
    const btnSave = document.getElementById('btnSaveHistory');
    const btnExportMd = document.getElementById('btnExportMd');
    const btnPreviewPdf = document.getElementById('btnPreviewPdf');
    const btnMonday = document.getElementById('btnPublishMonday');
    const itemsCard = document.getElementById('structuredItemsCard');
    const itemsBody = document.getElementById('structuredItemsBody');

    let currentItems = [];
    let currentSynthesis = null;

    function showFeedback(message, type) {
        feedback.className = `alert alert-${type} mb-3`;
        feedback.textContent = message;
        feedback.classList.remove('d-none');
    }

    function updateActionButtons() {
        const hasContent = editor.value.trim().length > 0;
        btnSave.disabled = !hasContent || !aplicativoSelect.value;
        btnExportMd.disabled = !hasContent;
        btnPreviewPdf.disabled = !hasContent;
        btnMonday.disabled = !hasContent || currentItems.length === 0 || !aplicativoSelect.value;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function renderStructuredItems(items) {
        currentItems = Array.isArray(items) ? items : [];
        itemsBody.innerHTML = '';
        if (currentItems.length === 0) {
            itemsCard.classList.add('d-none');
            return;
        }
        itemsCard.classList.remove('d-none');
        currentItems.forEach(item => {
            const tr = document.createElement('tr');
            const priClass = item.priority === 'Critical' ? 'text-bg-danger' : (item.priority === 'High' ? 'text-bg-warning' : 'text-bg-secondary');
            tr.innerHTML = `
                <td><span class="badge text-bg-light border">${escapeHtml(item.type || 'Story')}</span></td>
                <td class="fw-semibold small">${escapeHtml(item.title || '')}</td>
                <td class="small text-muted">${escapeHtml(item.epic || '-')}</td>
                <td><span class="badge ${priClass}">${escapeHtml(item.priority || 'Medium')}</span></td>
                <td class="text-center fw-bold">${escapeHtml(item.story_points || 0)}</td>
            `;
            itemsBody.appendChild(tr);
        });
    }

    editor.addEventListener('input', updateActionButtons);
    aplicativoSelect.addEventListener('change', updateActionButtons);

    btnGen.addEventListener('click', async function () {
        if (!aplicativoSelect.value) {
            showFeedback('Selecciona primero un aplicativo del catálogo.', 'warning');
            return;
        }
        btnGen.disabled = true;
        spinner.classList.remove('d-none');
        showFeedback('Consolidando pruebas, tareas y hallazgos de la BD...', 'info');

        try {
            const res = await fetch('{{ route('ai.backlog.generate') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    aplicativo_id: aplicativoSelect.value,
                    prueba_id: pruebaSelect.value || null
                })
            });
            const data = await res.json();
            if (!res.ok) {
                showFeedback(data.message || 'No se pudo generar el backlog.', 'warning');
                return;
            }
            editor.value = data.markdown || '';
            currentSynthesis = data.synthesis || null;
            renderStructuredItems(data.items || []);
            const origen = data.source === 'gemini' ? 'Google Gemini API' : 'Motor Analítico Local (BD real)';
            showFeedback(`Backlog generado con ${origen} a partir de ${data.pruebas_count} plan(es) de prueba.`, 'success');
        } catch (err) {
            showFeedback('Error de conexión: ' + err.message, 'danger');
        } finally {
            btnGen.disabled = false;
            spinner.classList.add('d-none');
            updateActionButtons();
        }
    });

    btnSave.addEventListener('click', async function () {
        if (!aplicativoSelect.value || !editor.value.trim()) return;
        btnSave.disabled = true;
        try {
            const res = await fetch('{{ route('ai.backlog.history.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    aplicativo_id: aplicativoSelect.value,
                    content: editor.value,
                    version_name: versionInput.value || null,
                    synthesis: currentSynthesis,
                    json_data: currentItems
                })
            });
            const data = await res.json();
            if (!res.ok) {
                showFeedback(data.message || 'No se pudo guardar la versión.', 'danger');
                return;
            }
            showFeedback(data.message, 'success');
            versionInput.value = '';
            window.location.reload();
        } catch (err) {
            showFeedback('Error al guardar historial: ' + err.message, 'danger');
        } finally {
            updateActionButtons();
        }
    });

    document.querySelectorAll('.load-history-btn').forEach(btn => {
        btn.addEventListener('click', async function () {
            const id = this.dataset.id;
            try {
                const res = await fetch(`/ai-assistant/backlog/history/${id}`, { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                aplicativoSelect.value = data.aplicativo_id;
                editor.value = data.markdown || '';
                currentSynthesis = data.synthesis || null;
                versionInput.value = data.version_name || '';
                renderStructuredItems(data.items || []);
                showFeedback(`Versión "${data.version_name}" cargada desde el historial.`, 'info');
                updateActionButtons();
            } catch (err) {
                showFeedback('No se pudo cargar la versión seleccionada.', 'danger');
            }
        });
    });

    btnExportMd.addEventListener('click', function () {
        document.getElementById('exportMdAppId').value = aplicativoSelect.value;
        document.getElementById('exportMdContent').value = editor.value;
        document.getElementById('exportMdForm').submit();
    });

    btnPreviewPdf.addEventListener('click', function () {
        document.getElementById('previewPdfAppId').value = aplicativoSelect.value;
        document.getElementById('previewPdfContent').value = editor.value;
        document.getElementById('previewPdfForm').submit();
    });

    btnMonday.addEventListener('click', async function () {
        btnMonday.disabled = true;
        try {
            const res = await fetch('{{ route('ai.backlog.monday') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                body: JSON.stringify({
                    aplicativo_id: aplicativoSelect.value,
                    items: currentItems
                })
            });
            const data = await res.json();
            showFeedback(data.message, res.ok ? 'success' : 'warning');
        } catch (err) {
            showFeedback('Error al conectar con Monday.com: ' + err.message, 'danger');
        } finally {
            updateActionButtons();
        }
    });

    // Tab 2: Análisis rápido de notas libres
    const aiForm = document.getElementById('aiForm');
    if (aiForm) {
        aiForm.addEventListener('submit', async function (e) {
            e.preventDefault();
            const btn = document.getElementById('btnAnalyze');
            const loadSpin = document.getElementById('loadingSpinner');
            const container = document.getElementById('resultContainer');
            const observations = document.getElementById('observations').value;

            if (observations.trim().length < 10) {
                alert('Por favor ingresa al menos 10 caracteres sobre la prueba.');
                return;
            }

            btn.disabled = true;
            loadSpin.classList.remove('d-none');
            container.innerHTML = '<div class="text-center my-5"><div class="spinner-grow text-primary" role="status"></div><p class="mt-2">Interpretando hallazgos...</p></div>';

            try {
                const response = await fetch('{{ route('ai.analyze') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ observations })
                });
                const data = await response.json();
                let html = `<div class="alert alert-info"><strong>Resumen Ejecutivo:</strong> ${escapeHtml(data.summary || '')}</div>`;
                if (Array.isArray(data.findings)) {
                    data.findings.forEach(finding => {
                        const badgeClass = finding.severity === 'CRITICAL' ? 'text-bg-danger' : (finding.severity === 'MAJOR' ? 'text-bg-warning' : 'text-bg-secondary');
                        const criteria = (finding.suggestedUserStory && Array.isArray(finding.suggestedUserStory.acceptanceCriteria))
                            ? finding.suggestedUserStory.acceptanceCriteria.map(c => `<li>${escapeHtml(c)}</li>`).join('')
                            : '';
                        html += `
                        <div class="card mb-3 border shadow-sm">
                            <div class="card-body bg-light">
                                <div class="d-flex justify-content-between">
                                    <h6>${escapeHtml(finding.category || 'Usabilidad')}</h6>
                                    <span class="badge ${badgeClass}">${escapeHtml(finding.severity || 'MAJOR')}</span>
                                </div>
                                <p class="mb-1 small text-muted"><strong>Heurística:</strong> ${escapeHtml(finding.heuristic || '-')}</p>
                                <p class="mb-3">${escapeHtml(finding.description || '')}</p>
                                <div class="bg-white p-3 border rounded">
                                    <strong>Historia de Usuario Sugerida:</strong><br>
                                    <em>Como</em> ${escapeHtml(finding.suggestedUserStory?.asA || '')},<br>
                                    <em>quiero</em> ${escapeHtml(finding.suggestedUserStory?.iWant || '')},<br>
                                    <em>para</em> ${escapeHtml(finding.suggestedUserStory?.soThat || '')}.
                                    <ul class="mt-2 mb-0">${criteria}</ul>
                                </div>
                            </div>
                        </div>`;
                    });
                }
                container.innerHTML = html;
            } catch (error) {
                container.innerHTML = `<div class="alert alert-danger">Error al conectar con el servidor de IA: ${escapeHtml(error.message)}</div>`;
            } finally {
                btn.disabled = false;
                loadSpin.classList.add('d-none');
            }
        });
    }
})();
</script>
@endpush
