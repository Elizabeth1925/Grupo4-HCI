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
                                           placeholder="https://ejemplo.edu.ec/portal" required>
                                    @error('url_evaluada')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <button type="button" id="btnSugerirPlan" class="btn btn-emerald flex-shrink-0 px-3" style="min-height: 44px;">
                                    <span class="spinner-border spinner-border-sm d-none" id="sugerirSpinner" role="status" aria-hidden="true"></span>
                                    <i class="bi bi-search" aria-hidden="true"></i>
                                    <span>Inspeccionar URL</span>
                                </button>
                            </div>
                            <div class="form-text">
                                Pulsa <strong>Inspeccionar URL</strong> para analizar la estructura real de la página y rellenar automáticamente el título, objetivo y tareas sugeridas.
                            </div>
                            <div id="urlInspectFeedback" class="alert d-none small mt-3 mb-0"></div>

                            <!-- Bloque opcional para páginas con Login o SPA (React / Angular / Vue) -->
                            <div class="mt-3">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                        data-bs-toggle="collapse" data-bs-target="#spaHtmlCaptureBox"
                                        aria-expanded="false" aria-controls="spaHtmlCaptureBox" id="btnToggleSpaBox">
                                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                                    <span>¿La página requiere login o es SPA (React / Angular / Vue)? Adjuntar HTML renderizado</span>
                                </button>

                                <div class="collapse mt-3" id="spaHtmlCaptureBox">
                                    <div class="p-3 rounded-3 border bg-light">
                                        <div class="fw-bold small text-indigo mb-1">
                                            <i class="bi bi-lightbulb me-1" aria-hidden="true"></i>Cómo evaluar una pantalla privada (sin entregar tu contraseña):
                                        </div>
                                        <ol class="small text-muted ps-3 mb-3">
                                            <li>Abre la página en Chrome o Edge e inicia sesión con tu <strong>correo de prueba</strong>.</li>
                                            <li>Entra a la pantalla interna que quieres evaluar y presiona <strong>F12</strong> &rarr; pestaña <strong>Elements</strong> &rarr; clic derecho en <code>&lt;html&gt;</code> &rarr; <strong>Copy &rarr; Copy outerHTML</strong> (o guarda la página con <strong>Ctrl + S</strong>).</li>
                                            <li>Pega el código abajo <strong>o</strong> sube el archivo <code>.html</code>, y pulsa nuevamente <strong>Inspeccionar URL</strong>.</li>
                                        </ol>

                                        <div class="row g-3">
                                            <div class="col-md-5">
                                                <label for="html_archivo" class="form-label">Subir archivo <code>.html</code> guardado <span class="text-muted fw-normal">(Opcional)</span></label>
                                                <input type="file" id="html_archivo" name="html_archivo" accept=".html,.htm,.txt" class="form-control form-control-sm">
                                                <div class="form-text">Máximo 4 MB. Ideal tras guardar con Ctrl + S.</div>
                                            </div>
                                            <div class="col-md-7">
                                                <label for="html_renderizado" class="form-label">O pegar HTML copiado (Copy outerHTML) <span class="text-muted fw-normal">(Opcional)</span></label>
                                                <textarea id="html_renderizado" name="html_renderizado" rows="3" class="form-control form-control-sm font-monospace"
                                                          placeholder="<!doctype html><html lang=&quot;es&quot;>... pega aquí el HTML de la pantalla autenticada">{{ old('html_renderizado') }}</textarea>
                                            </div>
                                        </div>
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

            const htmlPasted = document.getElementById('html_renderizado')?.value || '';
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
