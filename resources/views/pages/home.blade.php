@extends('layouts.app')

@section('title', 'Inicio - UXLab HCI')

@section('content')
<div class="container">
    <div class="hero-banner-hci p-4 p-lg-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-white text-indigo fw-bold mb-3 px-3 py-2 rounded-pill">
                    <i class="bi bi-mortarboard-fill me-1" aria-hidden="true"></i>Grupo 4 · Interacción Humano-Computador · UTA FISEI
                </span>
                <h1 class="display-6 fw-bold mb-3">Asistente IA y Gestión de Pruebas de Usabilidad</h1>
                <p class="opacity-90 mb-4" style="font-size: 1rem; line-height: 1.65;">
                    Evalúa interfaces web a partir de su enlace aplicando los <strong>8 métodos de IHC</strong> vistos en clase, organiza pruebas con <strong>tareas y participantes</strong>, analiza qué adaptaciones requiere cada página para <strong>personas con discapacidad</strong> y deja que la <strong>IA construya una interfaz mejorada</strong>.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('evaluador.create') }}" class="btn btn-emerald btn-lg px-4 shadow-sm">
                            <i class="bi bi-magic me-2" aria-hidden="true"></i>Evaluar Link con IHC + IA
                        </a>
                        <a href="{{ route('home') }}" class="btn btn-light text-indigo btn-lg px-4 fw-bold">
                            <i class="bi bi-grid-1x2 me-2" aria-hidden="true"></i>Ir al Panel Principal
                        </a>
                        <a href="{{ route('pruebas.index') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-journal-check me-2" aria-hidden="true"></i>Ver Pruebas
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-emerald btn-lg px-4 shadow-sm">
                            <i class="bi bi-box-arrow-in-right me-2" aria-hidden="true"></i>Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="bi bi-person-plus me-2" aria-hidden="true"></i>Crear Cuenta
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                    <h2 class="h6 fw-bold text-uppercase mb-3 text-indigo">
                        <i class="bi bi-compass me-1" aria-hidden="true"></i>¿Cómo se usa esta plataforma?
                    </h2>
                    <ol class="small text-secondary ps-3 mb-0">
                        <li class="mb-2"><strong>Evaluador IHC + IA:</strong> pega el link de la página a evaluar para auditar los 8 métodos, discapacidades y generar un prototipo.</li>
                        <li class="mb-2"><strong>Planificación:</strong> crea tu plan, define las tareas que harán los usuarios y registra a los participantes.</li>
                        <li class="mb-2"><strong>Ejecución:</strong> mide tiempo, errores y éxito en sesiones reales y documenta hallazgos.</li>
                        <li class="mb-0"><strong>Backlog IA:</strong> convierte todo lo evaluado en historias SCRUM descargables en PDF/MD.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Qué ofrece cada bloque -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="icon-pill bg-indigo-soft mb-3"><i class="bi bi-grid-3x3-gap" aria-hidden="true"></i></div>
                    <h2 class="h6 fw-bold mb-2">Matrices de 8 Métodos IHC</h2>
                    <p class="small text-muted mb-0">Evalúa cada interfaz bajo Nielsen, Fitts, Norman, POUR, UI/UX, Metáforas, Manipulación Directa y Entornos Virtuales.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="icon-pill bg-emerald-soft mb-3"><i class="bi bi-list-task" aria-hidden="true"></i></div>
                    <h2 class="h6 fw-bold mb-2">Pruebas Basadas en Tareas</h2>
                    <p class="small text-muted mb-0">Crea guiones paso a paso, mide tiempos y errores por participante y compara Antes vs. Después.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="icon-pill bg-cyan-soft mb-3"><i class="bi bi-universal-access-circle" aria-hidden="true"></i></div>
                    <h2 class="h6 fw-bold mb-2">Inclusión para Discapacidad</h2>
                    <p class="small text-muted mb-0">Te indica qué debe implementar la interfaz evaluada para personas con discapacidad visual, motriz, auditiva y cognitiva.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="icon-pill bg-violet-soft mb-3"><i class="bi bi-window-sidebar" aria-hidden="true"></i></div>
                    <h2 class="h6 fw-bold mb-2">Interfaz Rediseñada por IA</h2>
                    <p class="small text-muted mb-0">Construye un prototipo HTML/CSS interactivo aplicando las mejoras evaluadas, con vista previa y descarga.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
