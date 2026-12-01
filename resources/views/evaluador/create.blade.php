@extends('layouts.app')

@section('title', 'Nueva Evaluación IHC + Planificación Asistida')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('evaluador.index') }}">Evaluador IHC + IA</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nueva Evaluación</li>
        </ol>
    </nav>

    <!-- Encabezado uniforme y limpio -->
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="section-pill mb-2"><i class="bi bi-magic" aria-hidden="true"></i>Flujo Guiado Asistido</span>
            <h1 class="page-title-hci mb-1">Evaluar Interfaz Web con los 8 Métodos IHC</h1>
            <p class="text-muted mb-0">
                Pega el enlace del sitio a evaluar, inspecciona su contenido real para ajustar las tareas propuestas y genera las matrices, el diagnóstico para personas con discapacidad y la interfaz rediseñada por IA.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge {{ $geminiConfigured ? 'bg-emerald-soft' : 'bg-indigo-soft' }} px-3 py-2">
                <i class="bi bi-cpu me-1" aria-hidden="true"></i>{{ $geminiConfigured ? 'Google Gemini Activa' : 'Motor Analítico Local + DOM' }}
            </span>
        </div>
    </div>

    @php $selectedModo = old('modo_evaluacion', $prefillPrueba ? 'rapido' : 'estudio_completo'); @endphp

    <form method="POST" action="{{ route('evaluador.store') }}" id="evalCreateForm" enctype="multipart/form-data">
        @csrf

        <div class="row g-4 align-items-start">
            <!-- Columna Principal del Formulario -->
            <div class="col-lg-8 d-flex flex-column gap-4">

                <!-- TARJETA 1: Enlace + Modo de Trabajo -->
                <div class="card">
                    <div class="card-header bg-white d-flex align-items-center gap-2">
                        <span class="step-badge-circle">1</span>
                        <div>
                            <h2 class="h5 mb-0">Enlace de la página y modo de evaluación</h2>
                            <small class="text-muted">Indica qué sitio vas a analizar y si deseas generar su planificación completa.</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="url_evaluada" class="form-label">URL de la página a evaluar <span class="text-danger">*</span></label>
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <div class="flex-grow-1">
                                    <input type="url" id="url_evaluada" name="url_evaluada"
                                           value="{{ old('url_evaluada', $prefillUrl) }}"
                                           class="form-control @error('url_evaluada') is-invalid @enderror"
                                           placeholder="https://autosolucion-mecanica-a8194d62bbbf.herokuapp.com/inicio" required>
                                    @error('url_evaluada')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="button" id="btnOpenSiteLogin" class="btn btn-outline-primary flex-shrink-0 px-3" style="min-height: 44px;" title="Abre la página en una pestaña para iniciar sesión con tu correo de prueba">
                                    <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                                    <span>Abrir sitio (Login)</span>
                                </button>
                                <button type="button" id="btnSugerirPlan" class="btn btn-emerald flex-shrink-0 px-3" style="min-height: 44px;">
                                    <span class="spinner-border spinner-border-sm d-none" id="sugerirSpinner" role="status" aria-hidden="true"></span>
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                    <span>Inspeccionar URL</span>
                                </button>
                            </div>
                            <div class="form-text">
                                Si el sitio requiere iniciar sesión con correo y contraseña, pulsa <strong>Abrir sitio (Login)</strong>, ingresa con tu cuenta de prueba y captura abajo las pantallas que desees evaluar.
                            </div>
                            <div id="urlInspectFeedback" class="alert d-none small mt-3 mb-0"></div>

                            <!-- Estudio de Captura Multi-Pantalla (Para páginas con Login / SPA) -->
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-outline-primary fw-semibold"
                                        data-bs-toggle="collapse" data-bs-target="#spaHtmlCaptureBox"
                                        aria-expanded="false" aria-controls="spaHtmlCaptureBox" id="btnToggleSpaBox">
                                    <i class="bi bi-window-stack" aria-hidden="true"></i>
                                    <span>Capturar pantallas internas (Login / SPA) para evaluar y ver Antes vs. Después</span>
                                    <span class="badge bg-indigo-soft ms-1" id="capturedScreensBadge">0 pantallas</span>
                                </button>

                                <div class="collapse mt-3" id="spaHtmlCaptureBox">
                                    <div class="p-3 p-md-4 rounded-4 border bg-light">
                                        <!-- Alcance: Solo principales vs Todas -->
                                        <div class="row g-3 align-items-center mb-3 pb-3 border-bottom">
                                            <div class="col-md-5">
                                                <div class="fw-bold small text-dark mb-1">¿Qué pantallas quieres evaluar?</div>
                                                <div class="small text-muted">Elige si auditar solo las pantallas clave o todo el recorrido del sistema.</div>
                                            </div>
                                            <div class="col-md-7">
                                                <div class="d-flex flex-wrap gap-2">
                                                    <input type="radio" class="btn-check" name="alcance_evaluacion" id="alcance_principales" value="principales" checked>
                                                    <label class="btn btn-sm btn-outline-primary" for="alcance_principales">
                                                        <i class="bi bi-star me-1" aria-hidden="true"></i>Solo pantallas principales (2–4)
                                                    </label>
                                                    <input type="radio" class="btn-check" name="alcance_evaluacion" id="alcance_todas" value="todas">
                                                    <label class="btn btn-sm btn-outline-primary" for="alcance_todas">
                                                        <i class="bi bi-collection me-1" aria-hidden="true"></i>Todas las pantallas (hasta 12)
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Capturador 1-Clic (Bookmarklet inmune a CSP) -->
                                        <div class="p-3 rounded-3 bg-white border mb-3">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                <div class="fw-bold small text-indigo">
                                                    <i class="bi bi-lightning-charge-fill me-1" aria-hidden="true"></i>Forma más rápida (1 clic sin abrir F12): Botón Capturador
                                                </div>
                                                <a id="uxlabBookmarklet" href="#"
                                                   class="btn btn-sm btn-hci"
                                                   title="Arrastra este botón a tu barra de marcadores (favoritos)"
                                                   onclick="event.preventDefault(); alert('Arrastra este botón morado hacia tu barra de marcadores (Ctrl+Shift+B para mostrarla). Luego haz clic en él cuando estés dentro de la página a evaluar.');">
                                                    <i class="bi bi-camera" aria-hidden="true"></i>Capturar para UXLab
                                                </a>
                                            </div>
                                            <ol class="small text-muted ps-3 mb-2">
                                                <li>Arrastra el botón morado <strong>Capturar para UXLab</strong> a tu barra de marcadores (solo la primera vez; pulsa <code>Ctrl+Shift+B</code> si no ves la barra).</li>
                                                <li>Entra al sitio con <strong>Abrir sitio (Login)</strong> e inicia sesión con tu correo de prueba.</li>
                                                <li>En cada pantalla que quieras evaluar, haz 1 clic en <strong>Capturar para UXLab</strong> en tus marcadores, vuelve aquí y pulsa <strong>Pegar pantalla capturada</strong>.</li>
                                                <li><em>Extra para Antes vs. Después visual exacto:</em> en cada tarjeta puedes presionar <strong>Win + Shift + S</strong> y pegar la captura con <strong>Ctrl + V</strong>.</li>
                                            </ol>
                                            <div class="d-flex flex-wrap gap-2">
                                                <button type="button" id="btnPasteCapturedScreen" class="btn btn-sm btn-emerald">
                                                    <i class="bi bi-clipboard-check" aria-hidden="true"></i>Pegar pantalla capturada (Portapapeles)
                                                </button>
                                                <button type="button" id="btnAddManualScreen" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-plus-lg" aria-hidden="true"></i>Agregar pantalla manualmente
                                                </button>
                                            </div>
                                            <div id="captureStatusMsg" class="small mt-2 d-none"></div>
                                        </div>

                                        <!-- Galería de Pantallas Capturadas -->
                                        <div id="capturedScreensList" class="d-flex flex-column gap-3"></div>
                                        <div id="capturedScreensEmpty" class="text-center py-3 small text-muted border border-dashed rounded-3 bg-white">
                                            Aún no has capturado pantallas internas. Usa <strong>Pegar pantalla capturada</strong> o <strong>Agregar pantalla manualmente</strong> (ej. Login, Inicio, Diagnóstico).
                                        </div>

                                        <!-- Compatibilidad rápida de 1 solo HTML opcional -->
                                        <details class="mt-3 small">
                                            <summary class="text-muted fw-semibold" style="cursor:pointer;">Opción clásica: adjuntar un solo archivo .html o pegar código directo</summary>
                                            <div class="row g-3 mt-1">
                                                <div class="col-md-5">
                                                    <label for="html_archivo" class="form-label">Archivo <code>.html</code></label>
                                                    <input type="file" id="html_archivo" name="html_archivo" accept=".html,.htm,.txt" class="form-control form-control-sm">
                                                </div>
                                                <div class="col-md-7">
                                                    <label for="html_renderizado" class="form-label">HTML pegado (F12 &rarr; Copy outerHTML)</label>
                                                    <textarea id="html_renderizado" name="html_renderizado" rows="2" class="form-control form-control-sm font-monospace"
                                                              placeholder="<!doctype html>...">{{ old('html_renderizado') }}</textarea>
                                                </div>
                                            </div>
                                        </details>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <span class="form-label d-block">¿Cómo deseas trabajar este enlace?</span>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="mode-option-card d-block h-100 {{ $selectedModo === 'estudio_completo' ? 'is-selected' : '' }}" for="modo_estudio">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input" type="radio" name="modo_evaluacion" id="modo_estudio" value="estudio_completo" {{ $selectedModo === 'estudio_completo' ? 'checked' : '' }}>
                                                <span class="fw-bold text-dark">Estudio Completo</span>
                                            </div>
                                            <span class="badge bg-emerald-soft">Recomendado</span>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Crea el Aplicativo, el Plan de Prueba y las Tareas que revises en el Paso 2. Los participantes y sesiones reales los registras después.
                                        </p>
                                    </label>
                                </div>
                                <div class="col-md-6">
                                    <label class="mode-option-card d-block h-100 {{ $selectedModo === 'rapido' ? 'is-selected' : '' }}" for="modo_rapido">
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="radio" name="modo_evaluacion" id="modo_rapido" value="rapido" {{ $selectedModo === 'rapido' ? 'checked' : '' }}>
                                            <span class="fw-bold text-dark">Evaluación Rápida</span>
                                        </div>
                                        <p class="small text-muted mb-0">
                                            Audita el link sin crear nuevos planes en la BD, o vincúlalo a un Plan de Prueba que ya tengas creado previamente.
                                        </p>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TARJETA 2: Datos del Estudio y Tareas Editables -->
                <div class="card">
                    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="step-badge-circle">2</span>
                            <div>
                                <h2 class="h5 mb-0">Planificación y tareas de evaluación</h2>
                                <small class="text-muted">Revisa el nombre del estudio y personaliza las tareas que probarán los usuarios.</small>
                            </div>
                        </div>
                        <button type="button" id="btnAddTask" class="btn btn-sm btn-outline-primary {{ $selectedModo === 'estudio_completo' ? '' : 'd-none' }}">
                            <i class="bi bi-plus-lg" aria-hidden="true"></i>Agregar tarea
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label for="titulo" class="form-label">Nombre de la evaluación / Plan <span class="text-danger">*</span></label>
                                <input type="text" id="titulo" name="titulo"
                                       value="{{ old('titulo') }}"
                                       class="form-control @error('titulo') is-invalid @enderror"
                                       placeholder="Ej. Evaluación IHC Portal Estudiantil UTA" required>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-5 {{ $selectedModo === 'estudio_completo' ? '' : 'd-none' }}" id="colProducto">
                                <label for="producto" class="form-label">Nombre del Aplicativo / Sitio</label>
                                <input type="text" id="producto" name="producto"
                                       value="{{ old('producto') }}"
                                       class="form-control"
                                       placeholder="Ej. Portal Estudiantil">
                            </div>
                        </div>

                        <!-- Bloque Estudio Completo: Objetivo + Tareas editables -->
                        <div id="panelEstudioCompleto" class="{{ $selectedModo === 'estudio_completo' ? '' : 'd-none' }}">
                            <div class="mb-4">
                                <label for="objetivo_plan" class="form-label">Objetivo del estudio</label>
                                <input type="text" id="objetivo_plan" name="objetivo_plan"
                                       value="{{ old('objetivo_plan') }}"
                                       class="form-control"
                                       placeholder="Ej. Evaluar facilidad de uso por tareas, los 8 métodos IHC y accesibilidad inclusiva.">
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="form-label mb-0">Tareas propuestas para esta página</span>
                                <span class="small text-muted" id="tasksCounterBadge">3 tareas</span>
                            </div>

                            <div id="tasksEditorContainer" class="d-flex flex-column gap-3"></div>

                            <div class="mt-3 p-3 rounded-3 bg-light border small text-muted d-flex align-items-start gap-2">
                                <i class="bi bi-info-circle-fill text-indigo mt-1" aria-hidden="true"></i>
                                <span>
                                    <strong>Rigor IHC:</strong> Los participantes y sesiones reales no se inventan automáticamente; podrás registrarlos paso a paso desde la barra de avance una vez creado el estudio.
                                </span>
                            </div>
                        </div>

                        <!-- Bloque Modo Rápido: Vincular plan existente opcional -->
                        <div id="panelModoRapido" class="row g-3 {{ $selectedModo === 'rapido' ? '' : 'd-none' }}">
                            <div class="col-md-6">
                                <label for="prueba_id" class="form-label">Vincular Plan Existente <span class="text-muted fw-normal">(Opcional)</span></label>
                                <select id="prueba_id" name="prueba_id" class="form-select">
                                    <option value="">Evaluación independiente (sin plan)</option>
                                    @foreach ($pruebas as $p)
                                        <option value="{{ $p->id }}" {{ (string) old('prueba_id', $prefillPrueba) === (string) $p->id ? 'selected' : '' }}>
                                            {{ $p->nombre }} ({{ $p->tareas_count }} tareas)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="aplicativo_id" class="form-label">Aplicativo del Catálogo <span class="text-muted fw-normal">(Opcional)</span></label>
                                <select id="aplicativo_id" name="aplicativo_id" class="form-select">
                                    <option value="">Ninguno / Independiente</option>
                                    @foreach ($aplicativos as $app)
                                        <option value="{{ $app->id }}" {{ (string) old('aplicativo_id') === (string) $app->id ? 'selected' : '' }}>
                                            {{ $app->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TARJETA 3: Enfoque, Prototipo IA y Envío -->
                <div class="card">
                    <div class="card-header bg-white d-flex align-items-center gap-2">
                        <span class="step-badge-circle">3</span>
                        <div>
                            <h2 class="h5 mb-0">Prioridades adicionales y prototipo IA</h2>
                            <small class="text-muted">Opcionalmente indica qué aspectos o perfiles deseas priorizar en el análisis.</small>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <label for="contexto_usuario" class="form-label">Notas o problemas específicos a priorizar <span class="text-muted fw-normal">(Opcional)</span></label>
                            <textarea id="contexto_usuario" name="contexto_usuario" rows="3"
                                      class="form-control @error('contexto_usuario') is-invalid @enderror"
                                      placeholder="Ej. Evaluar el menú principal, el proceso de registro y verificar qué mejoras requiere para personas con baja visión o navegación solo por teclado...">{{ old('contexto_usuario') }}</textarea>
                            @error('contexto_usuario')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="p-3 rounded-3 border bg-light mb-4">
                            <div class="form-check form-switch mb-1">
                                <input class="form-check-input" type="checkbox" role="switch" id="generar_prototipo" name="generar_prototipo" value="1" checked>
                                <label class="form-check-label fw-bold text-dark" for="generar_prototipo">
                                    Construir automáticamente una interfaz rediseñada con IA
                                </label>
                            </div>
                            <p class="small text-muted mb-0 ps-4">
                                Genera una vista previa interactiva en HTML/CSS resolviendo las brechas de los 8 métodos IHC y las adaptaciones para personas con discapacidad.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2 border-top">
                            <a href="{{ route('evaluador.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left" aria-hidden="true"></i>Volver al listado
                            </a>
                            <button type="submit" class="btn btn-hci btn-lg px-4" id="btnSubmitEval">
                                <span class="spinner-border spinner-border-sm d-none" id="evalSpinner" role="status" aria-hidden="true"></span>
                                <i class="bi bi-magic" aria-hidden="true"></i>
                                <span>Crear Estudio y Evaluar Interfaz</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Columna Lateral Informativa (Sticky) -->
            <div class="col-lg-4" style="position: sticky; top: 88px;">
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h3 class="h6 mb-0"><i class="bi bi-grid-3x3-gap text-indigo me-2" aria-hidden="true"></i>8 Métodos IHC Incluidos</h3>
                    </div>
                    <div class="card-body">
                        <p class="small text-muted mb-3">Tu evaluación generará una matriz editable con <strong>35 criterios</strong> distribuidos en:</p>
                        <div class="d-flex flex-column gap-2">
                            @foreach ($marcos as $m)
                                <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light border">
                                    <span class="small fw-semibold d-flex align-items-center gap-2">
                                        <i class="bi {{ $m->icono }}" style="color: {{ $m->color }};" aria-hidden="true"></i>
                                        <span>{{ $m->nombre }}</span>
                                    </span>
                                    <span class="badge bg-white text-dark border">{{ $m->criterios->count() }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card border-0 bg-cyan-soft">
                    <div class="card-body">
                        <h3 class="h6 mb-2">
                            <i class="bi bi-universal-access-circle me-1" aria-hidden="true"></i>Auditoría de Inclusión en el Sitio Evaluado
                        </h3>
                        <p class="small mb-2">
                            El informe indicará qué adaptaciones debe implementar la interfaz analizada para personas con discapacidad:
                        </p>
                        <div class="d-flex flex-wrap gap-1">
                            <span class="badge bg-white text-dark">Visual</span>
                            <span class="badge bg-white text-dark">Motriz / Teclado</span>
                            <span class="badge bg-white text-dark">Auditiva</span>
                            <span class="badge bg-white text-dark">Cognitiva</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const modoEstudio = document.getElementById('modo_estudio');
    const modoRapido = document.getElementById('modo_rapido');
    const panelEstudio = document.getElementById('panelEstudioCompleto');
    const panelRapido = document.getElementById('panelModoRapido');
    const colProducto = document.getElementById('colProducto');
    const tasksContainer = document.getElementById('tasksEditorContainer');
    const tasksCounter = document.getElementById('tasksCounterBadge');
    const btnAddTask = document.getElementById('btnAddTask');
    const btnSugerir = document.getElementById('btnSugerirPlan');
    const sugerirSpinner = document.getElementById('sugerirSpinner');
    const feedback = document.getElementById('urlInspectFeedback');

    let taskIndex = 0;
    let screenIndex = 0;

    // Configurar Bookmarklet 1-clic (copia JSON {__uxlab, url, title, html} al portapapeles, 100% inmune a CSP)
    const bookmarkletLink = document.getElementById('uxlabBookmarklet');
    if (bookmarkletLink) {
        const bmCode = "javascript:(function(){try{var p=JSON.stringify({__uxlab:1,url:location.href,title:document.title||location.pathname,html:'<!doctype html>'+document.documentElement.outerHTML});navigator.clipboard.writeText(p).then(function(){alert('Pantalla capturada ('+(document.title||location.pathname)+'). Vuelve a UXLab HCI y pulsa \"Pegar pantalla capturada\".');}).catch(function(){prompt('Copia este código (Ctrl+C) y pégalo en UXLab:',p);});}catch(e){alert('No se pudo capturar: '+e.message);}})();";
        bookmarkletLink.setAttribute('href', bmCode);
    }

    // Botón Abrir Sitio (Login)
    document.getElementById('btnOpenSiteLogin')?.addEventListener('click', function () {
        const u = document.getElementById('url_evaluada').value.trim();
        if (!u) {
            alert('Pega primero el enlace de la página a evaluar.');
            return;
        }
        window.open(u, '_blank', 'noopener');
        const spaBox = document.getElementById('spaHtmlCaptureBox');
        if (spaBox && window.bootstrap) {
            bootstrap.Collapse.getOrCreateInstance(spaBox, { toggle: false }).show();
        }
    });

    const screensList = document.getElementById('capturedScreensList');
    const screensEmpty = document.getElementById('capturedScreensEmpty');
    const screensBadge = document.getElementById('capturedScreensBadge');
    const captureStatus = document.getElementById('captureStatusMsg');

    function updateScreensCounter() {
        const count = screensList.querySelectorAll('.captured-screen-card').length;
        if (screensBadge) screensBadge.textContent = count === 1 ? '1 pantalla' : count + ' pantallas';
        if (screensEmpty) screensEmpty.classList.toggle('d-none', count > 0);
    }

    function showCaptureMsg(text, cls) {
        if (!captureStatus) return;
        captureStatus.className = 'small mt-2 alert py-2 px-3 mb-0 alert-' + cls;
        captureStatus.textContent = text;
    }

    function addScreenCard(data = {}) {
        const idx = screenIndex++;
        const num = screensList.querySelectorAll('.captured-screen-card').length + 1;
        const baseUrl = document.getElementById('url_evaluada').value.trim();
        const card = document.createElement('div');
        card.className = 'card border bg-white captured-screen-card';
        const hasHtml = Boolean(data.html && data.html.trim().length > 0);

        card.innerHTML = `
            <div class="card-body p-3">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-indigo-soft">Pantalla #${num}</span>
                        ${hasHtml ? '<span class="badge bg-emerald-soft"><i class="bi bi-code-slash me-1"></i>HTML real capturado</span>' : '<span class="badge text-bg-light border">HTML opcional</span>'}
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-screen-btn" title="Quitar pantalla">
                        <i class="bi bi-trash" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-5">
                        <label class="form-label">Nombre de la pantalla</label>
                        <input type="text" name="pantallas[${idx}][nombre]" class="form-control form-control-sm" value="${escapeAttr(data.nombre || ('Pantalla ' + num))}" placeholder="Ej. Login, Inicio, Diagnóstico">
                    </div>
                    <div class="col-md-7">
                        <label class="form-label">URL de esta pantalla</label>
                        <input type="url" name="pantallas[${idx}][url]" class="form-control form-control-sm" value="${escapeAttr(data.url || baseUrl)}" placeholder="https://...">
                    </div>
                </div>
                <div class="row g-2 align-items-start">
                    <div class="col-md-6">
                        <label class="form-label">Captura visual para "Antes vs. Después"</label>
                        <div class="paste-screenshot-zone p-2 border rounded-3 bg-light text-center small text-muted" tabindex="0" style="cursor:pointer;">
                            <div class="paste-prompt">
                                <i class="bi bi-image text-indigo me-1"></i>Haz clic aquí y presiona <strong>Ctrl + V</strong> (Win+Shift+S)
                            </div>
                            <img class="img-fluid rounded mt-2 d-none screenshot-preview" style="max-height:140px;" alt="Vista previa de captura">
                        </div>
                        <input type="hidden" name="pantallas[${idx}][screenshot_data]" class="screenshot-data-input">
                        <input type="file" name="pantallas[${idx}][screenshot_file]" accept="image/png,image/jpeg,image/webp" class="form-control form-control-sm mt-2">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">HTML de esta pantalla (para auditoría DOM/POUR)</label>
                        <textarea name="pantallas[${idx}][html]" rows="2" class="form-control form-control-sm font-monospace screen-html-area" placeholder="Se llena solo con el Bookmarklet, o sube .html abajo">${escapeAttr(data.html || '')}</textarea>
                        <input type="file" name="pantallas[${idx}][html_file]" accept=".html,.htm,.txt" class="form-control form-control-sm mt-2">
                    </div>
                    <div class="col-12">
                        <input type="text" name="pantallas[${idx}][notas]" class="form-control form-control-sm" value="${escapeAttr(data.notas || '')}" placeholder="Nota breve opcional: qué hace el usuario o qué problema viste en esta pantalla...">
                    </div>
                </div>
            </div>
        `;

        // Pegar imagen con Ctrl + V sobre la zona
        const pasteZone = card.querySelector('.paste-screenshot-zone');
        const previewImg = card.querySelector('.screenshot-preview');
        const hiddenInput = card.querySelector('.screenshot-data-input');
        const fileInput = card.querySelector('input[type="file"][accept^="image"]');

        pasteZone.addEventListener('paste', function (e) {
            const items = (e.clipboardData || window.clipboardData)?.items || [];
            for (const item of items) {
                if (item.type && item.type.startsWith('image/')) {
                    const blob = item.getAsFile();
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        hiddenInput.value = ev.target.result;
                        previewImg.src = ev.target.result;
                        previewImg.classList.remove('d-none');
                    };
                    reader.readAsDataURL(blob);
                    e.preventDefault();
                    return;
                }
            }
        });

        fileInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    previewImg.src = ev.target.result;
                    previewImg.classList.remove('d-none');
                };
                reader.readAsDataURL(this.files[0]);
            }
        });

        card.querySelector('.remove-screen-btn').addEventListener('click', () => {
            card.remove();
            updateScreensCounter();
        });

        screensList.appendChild(card);
        updateScreensCounter();
    }

    document.getElementById('btnAddManualScreen')?.addEventListener('click', () => addScreenCard({}));

    document.getElementById('btnPasteCapturedScreen')?.addEventListener('click', async function () {
        try {
            const clip = await navigator.clipboard.readText();
            if (!clip || !clip.trim()) {
                showCaptureMsg('El portapapeles está vacío. Primero haz clic en "Capturar para UXLab" dentro de la página a evaluar.', 'warning');
                return;
            }
            let parsed = null;
            try { parsed = JSON.parse(clip); } catch (e) {}

            if (parsed && parsed.__uxlab && parsed.html) {
                const cleanTitle = (parsed.title || '').trim() || (parsed.url ? new URL(parsed.url).pathname : 'Pantalla');
                addScreenCard({
                    nombre: cleanTitle,
                    url: parsed.url || document.getElementById('url_evaluada').value.trim(),
                    html: parsed.html
                });
                showCaptureMsg('¡Pantalla "' + cleanTitle + '" agregada con su HTML real! Puedes capturar más o pulsar "Inspeccionar URL".', 'success');
            } else if (clip.toLowerCase().includes('<html') || clip.toLowerCase().includes('<body')) {
                addScreenCard({
                    nombre: 'Pantalla capturada #' + (screensList.querySelectorAll('.captured-screen-card').length + 1),
                    url: document.getElementById('url_evaluada').value.trim(),
                    html: clip
                });
                showCaptureMsg('HTML pegado y agregado como nueva pantalla.', 'success');
            } else {
                showCaptureMsg('El contenido del portapapeles no es una captura de UXLab ni HTML. Usa el botón "Capturar para UXLab" en tus marcadores o F12 → Copy outerHTML.', 'warning');
            }
        } catch (err) {
            showCaptureMsg('Tu navegador pidió permiso para leer el portapapeles o lo bloqueó. Usa "Agregar pantalla manualmente" y pega con Ctrl + V.', 'warning');
        }
    });

    function updateTaskCounter() {
        const count = tasksContainer.querySelectorAll('.task-draft-row').length;
        if (tasksCounter) {
            tasksCounter.textContent = count === 1 ? '1 tarea' : count + ' tareas';
        }
    }

    function syncModeUI() {
        const isEstudio = modoEstudio.checked;
        panelEstudio.classList.toggle('d-none', !isEstudio);
        panelRapido.classList.toggle('d-none', isEstudio);
        colProducto?.classList.toggle('d-none', !isEstudio);
        btnAddTask?.classList.toggle('d-none', !isEstudio);

        document.querySelector('label[for="modo_estudio"]')?.classList.toggle('is-selected', isEstudio);
        document.querySelector('label[for="modo_rapido"]')?.classList.toggle('is-selected', !isEstudio);
    }

    function escapeAttr(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function addTaskCard(task = {}) {
        const idx = taskIndex++;
        const nextNum = tasksContainer.querySelectorAll('.task-draft-row').length + 1;
        const codigo = task.codigo || ('T' + nextNum);
        const div = document.createElement('div');
        div.className = 'card border shadow-none bg-light bg-opacity-50 task-draft-row';
        div.innerHTML = `
            <div class="card-body p-3">
                <div class="row g-3 align-items-end mb-2">
                    <div class="col-4 col-sm-2">
                        <label class="form-label">Código</label>
                        <input type="text" name="tareas_sugeridas[${idx}][codigo]" class="form-control form-control-sm fw-bold text-center" value="${escapeAttr(codigo)}" maxlength="20">
                    </div>
                    <div class="col-8 col-sm-9">
                        <label class="form-label">Nombre de la tarea</label>
                        <input type="text" name="tareas_sugeridas[${idx}][nombre]" class="form-control form-control-sm" value="${escapeAttr(task.nombre || '')}" placeholder="Ej. Encontrar el servicio principal desde el menú">
                    </div>
                    <div class="col-12 col-sm-1 d-grid">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-task-btn" title="Quitar tarea" aria-label="Quitar tarea">
                            <i class="bi bi-trash" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted fw-medium">Escenario</label>
                        <textarea name="tareas_sugeridas[${idx}][escenario]" rows="2" class="form-control form-control-sm" placeholder="Situación que intentará completar el usuario...">${escapeAttr(task.escenario || '')}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted fw-medium">Guion del moderador</label>
                        <textarea name="tareas_sugeridas[${idx}][guion_texto]" rows="2" class="form-control form-control-sm" placeholder="Indicación clara que leerá el moderador...">${escapeAttr(task.guion_texto || '')}</textarea>
                    </div>
                </div>
                <input type="hidden" name="tareas_sugeridas[${idx}][resultado_esperado]" value="${escapeAttr(task.resultado_esperado || '')}">
                <input type="hidden" name="tareas_sugeridas[${idx}][criterio_exito]" value="${escapeAttr(task.criterio_exito || 'Completar en menos de 90s sin ayuda.')}">
            </div>
        `;
        div.querySelector('.remove-task-btn').addEventListener('click', () => {
            div.remove();
            updateTaskCounter();
        });
        tasksContainer.appendChild(div);
        updateTaskCounter();
    }

    const defaultTasks = [
        { codigo: 'T1', nombre: 'Navegar y localizar la función principal desde el inicio', escenario: 'El usuario ingresa por primera vez y busca la opción principal de la página.', guion_texto: 'Imagina que entras por primera vez a esta página y necesitas encontrar el servicio principal. Muéstrame cómo lo harías.' },
        { codigo: 'T2', nombre: 'Completar un formulario o búsqueda sin errores', escenario: 'El usuario identifica los campos obligatorios y completa la acción principal.', guion_texto: 'Intenta completar la acción o formulario principal que muestra esta pantalla.' },
        { codigo: 'T3', nombre: 'Navegar solo con teclado y verificar legibilidad (POUR)', escenario: 'El usuario recorre el menú y el botón principal usando Tab y Enter.', guion_texto: 'Sin usar el ratón, intenta desplazarte con la tecla Tab hasta la acción principal.' }
    ];
    defaultTasks.forEach(addTaskCard);

    btnAddTask?.addEventListener('click', () => addTaskCard({}));
    modoEstudio?.addEventListener('change', syncModeUI);
    modoRapido?.addEventListener('change', syncModeUI);
    syncModeUI();

    btnSugerir?.addEventListener('click', async function () {
        const urlVal = document.getElementById('url_evaluada').value.trim();
        if (!urlVal) {
            feedback.className = 'alert alert-warning small mt-3 mb-0';
            feedback.textContent = 'Pega primero un enlace válido (https://...) para poder inspeccionarlo.';
            return;
        }

        btnSugerir.disabled = true;
        sugerirSpinner.classList.remove('d-none');
        feedback.className = 'alert alert-info small mt-3 mb-0';
        feedback.textContent = 'Leyendo la página web y preparando el borrador editable de Plan y Tareas...';

        try {
            const formData = new FormData();
            formData.append('url_evaluada', urlVal);
            formData.append('contexto_usuario', document.getElementById('contexto_usuario').value || '');

            let htmlPasted = document.getElementById('html_renderizado')?.value || '';
            if (htmlPasted.trim() === '') {
                // Si el usuario capturó pantallas en el estudio multi-pantalla, usar el primer HTML capturado para sugerir tareas
                const firstScreenHtml = Array.from(document.querySelectorAll('.screen-html-area'))
                    .map(el => el.value.trim())
                    .find(v => v.length > 0);
                if (firstScreenHtml) {
                    htmlPasted = firstScreenHtml;
                }
            }
            if (htmlPasted.trim() !== '') {
                formData.append('html_renderizado', htmlPasted);
            }
            const fileInput = document.getElementById('html_archivo');
            if (fileInput && fileInput.files && fileInput.files[0]) {
                formData.append('html_archivo', fileInput.files[0]);
            }

            const res = await fetch('{{ route('evaluador.sugerir-plan') }}', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: formData
            });
            const data = await res.json();
            if (!res.ok) {
                feedback.className = 'alert alert-danger small mt-3 mb-0';
                feedback.textContent = data.message || 'No se pudo inspeccionar el enlace. Revisa que comience con http:// o https://.';
                return;
            }

            if (data.titulo) document.getElementById('titulo').value = data.titulo;
            if (data.producto) document.getElementById('producto').value = data.producto;
            if (data.objetivo) document.getElementById('objetivo_plan').value = data.objetivo;

            if (Array.isArray(data.tareas) && data.tareas.length > 0) {
                tasksContainer.innerHTML = '';
                taskIndex = 0;
                data.tareas.forEach(addTaskCard);
            }

            const r = data.resumen_url || {};
            if (r.is_spa_shell) {
                feedback.className = 'alert alert-warning small mt-3 mb-0';
                feedback.innerHTML = `<strong>App dinámica (SPA) o protegida por login detectada (${r.title || 'sitio'}):</strong> ${r.spa_notice}`;
                const spaBox = document.getElementById('spaHtmlCaptureBox');
                if (spaBox && window.bootstrap) {
                    bootstrap.Collapse.getOrCreateInstance(spaBox, { toggle: false }).show();
                }
            } else if (r.source_mode === 'html_renderizado') {
                feedback.className = 'alert alert-success small mt-3 mb-0';
                feedback.innerHTML = `<strong>¡HTML renderizado analizado con éxito!</strong> Se detectaron ${r.buttons_count || 0} botón(es), ${r.forms_count || 0} formulario(s) y ${r.alerts_count || 0} alerta(s) de accesibilidad/IHC. Revisa las tareas en el Paso 2.`;
            } else {
                const infoExtra = r.reachable
                    ? `Página leída (HTTP ${r.http_status || 200}) · ${r.alerts_count || 0} alerta(s) técnica(s) detectada(s).`
                    : (r.error || 'Se generó el borrador con plantilla analítica.');
                feedback.className = 'alert alert-success small mt-3 mb-0';
                feedback.innerHTML = `<strong>¡Borrador listo!</strong> ${infoExtra} Revisa o edita las tareas en el Paso 2 antes de crear el estudio.`;
            }
        } catch (err) {
            feedback.className = 'alert alert-danger small mt-3 mb-0';
            feedback.textContent = 'Error de conexión al inspeccionar: ' + err.message;
        } finally {
            btnSugerir.disabled = false;
            sugerirSpinner.classList.add('d-none');
        }
    });

    document.getElementById('evalCreateForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('btnSubmitEval');
        const sp = document.getElementById('evalSpinner');
        if (btn && sp) {
            btn.disabled = true;
            sp.classList.remove('d-none');
        }
    });
})();
</script>
@endpush
