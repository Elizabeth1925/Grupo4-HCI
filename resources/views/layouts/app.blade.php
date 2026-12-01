<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Usability Test Dashboard - Grupo 4 HCI'))</title>

    <!-- Tipografía moderna + Bootstrap 5.3 & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <style>
        :root {
            --hci-primary: #4F46E5;
            --hci-primary-dark: #3730A3;
            --hci-violet: #7C3AED;
            --hci-emerald: #10B981;
            --hci-cyan: #06B6D4;
            --hci-amber: #F59E0B;
            --hci-rose: #F43F5E;
            --hci-ink: #0F172A;
            --hci-muted: #64748B;
            --hci-bg: #F6F7FB;
            --hci-surface: #FFFFFF;
            --hci-border: #E2E8F0;
            /* Compatibilidad con variables previas */
            --hci-navy: #312E81;
            --hci-cobalt: #4F46E5;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            font-size: 0.9375rem;
            line-height: 1.6;
            background: linear-gradient(180deg, #EEF2FF 0%, #F6F7FB 260px, #F6F7FB 100%);
            color: var(--hci-ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }
        /* Escala tipográfica unificada en todos los módulos (UI/UX + Consistencia N4) */
        h1, .h1 { font-size: 1.6rem; font-weight: 800; line-height: 1.25; letter-spacing: -0.025em; }
        h2, .h2 { font-size: 1.25rem; font-weight: 700; line-height: 1.3; letter-spacing: -0.015em; }
        h3, .h3 { font-size: 1.15rem; font-weight: 700; line-height: 1.35; }
        h4, .h4 { font-size: 1.05rem; font-weight: 700; line-height: 1.35; }
        h5, .h5 { font-size: 0.98rem; font-weight: 700; line-height: 1.4; }
        h6, .h6 { font-size: 0.9rem; font-weight: 700; line-height: 1.4; }
        .display-6 { font-size: 1.85rem; font-weight: 800; line-height: 1.2; letter-spacing: -0.03em; }
        .page-intro-card h1 { font-size: 1.4rem; }
        .page-intro-card p { font-size: 0.89rem; line-height: 1.55; max-width: 78ch; }
        .small, small { font-size: 0.84rem; }
        .breadcrumb { font-size: 0.82rem; margin-bottom: 1rem; }
        .breadcrumb-item a { color: var(--hci-muted); text-decoration: none; font-weight: 500; }
        .breadcrumb-item a:hover { color: var(--hci-primary); }
        .badge {
            font-weight: 600;
            font-size: 0.76rem;
            padding: 0.38em 0.7em;
            border-radius: 0.5rem;
            letter-spacing: 0.01em;
        }
        /* Navbar moderna translúcida */
        .navbar-hci {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.9);
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
        }
        .navbar-hci .navbar-brand {
            color: var(--hci-ink);
            letter-spacing: -0.025em;
            font-weight: 800;
        }
        .navbar-hci .brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--hci-primary) 0%, var(--hci-violet) 100%);
            color: #FFFFFF;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            box-shadow: 0 6px 16px rgba(79, 70, 229, 0.28);
        }
        .navbar-hci .nav-link {
            color: #334155;
            border-radius: 0.7rem;
            padding: 0.48rem 0.85rem;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.16s ease;
        }
        .navbar-hci .nav-link:hover,
        .navbar-hci .nav-link:focus {
            color: var(--hci-primary);
            background-color: rgba(79, 70, 229, 0.08);
        }
        .navbar-hci .nav-link.active {
            color: var(--hci-primary);
            background-color: rgba(79, 70, 229, 0.12);
        }
        .navbar-hci .nav-link-highlight {
            background: linear-gradient(135deg, var(--hci-primary) 0%, var(--hci-violet) 100%);
            color: #FFFFFF !important;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.28);
        }
        .navbar-hci .nav-link-highlight:hover,
        .navbar-hci .nav-link-highlight.active {
            background: linear-gradient(135deg, var(--hci-primary-dark) 0%, #6D28D9 100%);
            color: #FFFFFF !important;
            transform: translateY(-1px);
        }
        /* Dropdowns descriptivos modernos */
        .dropdown-menu {
            border: 1px solid var(--hci-border);
            border-radius: 1rem;
            box-shadow: 0 20px 44px rgba(15, 23, 42, 0.12);
            padding: 0.55rem;
        }
        .dropdown-menu-rich {
            min-width: 325px;
        }
        .dropdown-item {
            border-radius: 0.7rem;
            padding: 0.6rem 0.75rem;
            font-size: 0.9rem;
            transition: background-color 0.15s ease;
        }
        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: #F5F3FF;
            color: var(--hci-ink);
        }
        .dropdown-item.active,
        .dropdown-item:active {
            background-color: #EEF2FF;
            color: var(--hci-primary);
        }
        .menu-item-icon {
            width: 34px;
            height: 34px;
            border-radius: 0.6rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }
        .menu-item-desc {
            font-size: 0.76rem;
            color: var(--hci-muted);
            white-space: normal;
            line-height: 1.3;
        }
        /* Botones modernos y proporcionados (Ley de Fitts) */
        .btn {
            border-radius: 0.7rem;
            font-weight: 600;
            font-size: 0.875rem;
            min-height: 40px;
            padding: 0.5rem 1.05rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            transition: all 0.16s ease;
        }
        .btn-sm {
            font-size: 0.8125rem;
            min-height: 34px;
            padding: 0.35rem 0.75rem;
            border-radius: 0.6rem;
        }
        .btn-lg {
            font-size: 0.94rem;
            min-height: 46px;
            padding: 0.65rem 1.35rem;
            border-radius: 0.75rem;
        }
        .btn-link {
            min-height: auto;
            padding: 0.2rem 0.35rem;
        }
        .btn-hci {
            background: linear-gradient(135deg, var(--hci-primary) 0%, var(--hci-violet) 100%);
            border: none;
            color: #FFFFFF;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.25);
        }
        .btn-hci:hover,
        .btn-hci:focus {
            background: linear-gradient(135deg, var(--hci-primary-dark) 0%, #6D28D9 100%);
            color: #FFFFFF;
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(79, 70, 229, 0.34);
        }
        .btn-emerald {
            background: linear-gradient(135deg, #10B981 0%, #0D9488 100%);
            border: none;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }
        .btn-emerald:hover {
            background: linear-gradient(135deg, #059669 0%, #0F766E 100%);
            color: #FFFFFF;
        }
        /* Tarjetas y encabezados modernos */
        .card {
            border: 1px solid var(--hci-border);
            border-radius: 1.1rem;
            background-color: var(--hci-surface);
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
        }
        .card-header {
            border-top-left-radius: 1.1rem !important;
            border-top-right-radius: 1.1rem !important;
            border-bottom-color: var(--hci-border);
            padding: 1rem 1.35rem;
        }
        .card-body {
            padding: 1.35rem;
        }
        .card-header-hci {
            background: linear-gradient(135deg, #1E1B4B 0%, #4338CA 60%, #6D28D9 100%);
            color: #FFFFFF;
            border-bottom: none;
        }
        .hero-banner-hci {
            background: radial-gradient(circle at top right, rgba(6, 182, 212, 0.32), transparent 42%),
                        linear-gradient(135deg, #1E1B4B 0%, #3730A3 52%, #6D28D9 100%);
            color: #FFFFFF;
            border-radius: 1.35rem;
            box-shadow: 0 18px 40px rgba(49, 46, 129, 0.22);
        }
        .page-intro-card {
            background: #FFFFFF;
            border: 1px solid var(--hci-border);
            border-left: 5px solid var(--hci-primary);
            border-radius: 1.1rem;
            padding: 1.25rem 1.5rem;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        }
        .page-title-hci {
            color: var(--hci-ink);
            letter-spacing: -0.02em;
        }
        .section-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.28rem 0.72rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            background: #EEF2FF;
            color: var(--hci-primary);
        }
        .step-badge-circle {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--hci-primary), var(--hci-violet));
            color: #FFFFFF;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .mode-option-card {
            border: 1.5px solid var(--hci-border);
            border-radius: 0.95rem;
            background: #FFFFFF;
            padding: 1.05rem 1.15rem;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .mode-option-card:hover {
            border-color: #A5B4FC;
            background: #FAFBFF;
        }
        .mode-option-card.is-selected {
            border-color: var(--hci-primary);
            background: #F5F7FF;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }
        .kpi-card {
            border: 1px solid var(--hci-border);
            border-top: 3px solid var(--hci-primary);
            border-left: 1px solid var(--hci-border);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .kpi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(79, 70, 229, 0.1) !important;
        }
        .guide-step-card {
            border: 1px solid var(--hci-border);
            border-radius: 1rem;
            background: #FFFFFF;
            transition: all 0.18s ease;
            text-decoration: none;
            color: inherit;
        }
        .guide-step-card:hover {
            border-color: var(--hci-primary);
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(79, 70, 229, 0.12);
            color: inherit;
        }
        .icon-pill {
            width: 42px;
            height: 42px;
            border-radius: 0.85rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }
        /* Formularios amplios, legibles y consistentes (Norman Signifiers + Fitts) */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1E293B;
            margin-bottom: 0.4rem;
        }
        .form-text {
            font-size: 0.79rem;
            color: var(--hci-muted);
            margin-top: 0.35rem;
            line-height: 1.45;
        }
        .form-control,
        .form-select {
            font-size: 0.9rem;
            line-height: 1.5;
            min-height: 44px;
            border-radius: 0.7rem;
            border: 1.5px solid #CBD5E1;
            padding: 0.6rem 0.9rem;
            color: var(--hci-ink);
            background-color: #FFFFFF;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .form-control::placeholder {
            color: #94A3B8;
            font-size: 0.87rem;
        }
        textarea.form-control {
            min-height: 92px;
            padding: 0.72rem 0.95rem;
            line-height: 1.55;
            resize: vertical;
        }
        .form-control-sm,
        .form-select-sm {
            font-size: 0.85rem;
            min-height: 38px;
            padding: 0.44rem 0.75rem;
            border-radius: 0.6rem;
        }
        textarea.form-control-sm {
            min-height: 74px;
            padding: 0.55rem 0.8rem;
            line-height: 1.5;
        }
        .form-control-lg,
        .form-select-lg {
            font-size: 0.95rem;
            min-height: 48px;
            padding: 0.68rem 1rem;
        }
        .form-control:hover:not(:disabled),
        .form-select:hover:not(:disabled) {
            border-color: #94A3B8;
        }
        .form-control:focus,
        .form-select:focus {
            border-color: var(--hci-primary);
            box-shadow: 0 0 0 0.22rem rgba(79, 70, 229, 0.15);
        }
        .table > :not(caption) > * > * {
            padding: 0.78rem 0.95rem;
        }
        .table-sm > :not(caption) > * > * {
            padding: 0.55rem 0.75rem;
        }
        .skip-link {
            position: absolute;
            top: -50px;
            left: 12px;
            background: var(--hci-primary);
            color: #FFFFFF;
            font-weight: 700;
            padding: 10px 16px;
            border-radius: 0.65rem;
            text-decoration: none;
            z-index: 2050;
        }
        .skip-link:focus {
            top: 10px;
        }
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid rgba(79, 70, 229, 0.65);
            outline-offset: 2px;
        }
        .nav-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            gap: 0.35rem;
            border-bottom: 2px solid var(--hci-border);
        }
        .nav-tabs .nav-link {
            white-space: nowrap;
            border: none;
            border-bottom: 3px solid transparent;
            color: var(--hci-muted);
            padding: 0.75rem 1.1rem;
            border-radius: 0.65rem 0.65rem 0 0;
            font-weight: 600;
        }
        .nav-tabs .nav-link:hover {
            color: var(--hci-primary);
            background-color: rgba(79, 70, 229, 0.06);
        }
        .nav-tabs .nav-link.active {
            color: var(--hci-primary);
            background-color: #FFFFFF;
            border-bottom-color: var(--hci-primary);
            font-weight: 700;
        }
        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--hci-muted);
            font-weight: 700;
        }
        .text-indigo {
            color: var(--hci-primary) !important;
        }
        .bg-indigo-soft {
            background-color: #EEF2FF !important;
            color: #4338CA !important;
        }
        .bg-violet-soft {
            background-color: #F5F3FF !important;
            color: #6D28D9 !important;
        }
        .bg-emerald-soft {
            background-color: #ECFDF5 !important;
            color: #047857 !important;
        }
        .bg-cyan-soft {
            background-color: #ECFEFF !important;
            color: #0E7490 !important;
        }
        .bg-amber-soft {
            background-color: #FFFBEB !important;
            color: #B45309 !important;
        }
        .bg-rose-soft {
            background-color: #FFF1F2 !important;
            color: #BE123C !important;
        }
        @media (max-width: 767.98px) {
            .btn { min-height: 40px; }
            .display-6 { font-size: 1.65rem; }
            .table td, .table th { font-size: 0.875rem; padding: 0.5rem; }
            .dropdown-menu-rich { min-width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Saltar al contenido principal</a>

    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg navbar-light navbar-hci sticky-top" aria-label="Navegación principal">
            <div class="container py-1">
                <a class="navbar-brand d-flex align-items-center gap-2" href="{{ auth()->check() ? route('home') : url('/') }}">
                    <span class="brand-icon"><i class="bi bi-layers-half" aria-hidden="true"></i></span>
                    <span>UXLab <span class="text-indigo">HCI</span></span>
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Alternar menú de navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    @auth
                        <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0 ms-lg-3">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}" title="Resumen de métricas, gráficos y guía de apartados">
                                    <i class="bi bi-grid-1x2-fill me-1" aria-hidden="true"></i>Panel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link nav-link-highlight {{ request()->routeIs('evaluador.*') ? 'active' : '' }}" href="{{ route('evaluador.index') }}" title="Evaluar una URL con 8 métodos IHC, diagnóstico de discapacidades y prototipo IA">
                                    <i class="bi bi-magic me-1" aria-hidden="true"></i>Evaluador IHC + IA
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('pruebas.*', 'tareas.*', 'participantes.*') ? 'active' : '' }}"
                                   href="#" id="navPlanificacion" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-journal-check me-1" aria-hidden="true"></i>Planificación
                                </a>
                                <ul class="dropdown-menu dropdown-menu-rich" aria-labelledby="navPlanificacion">
                                    <li class="px-2 pt-1 pb-2 small text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Paso 1 · Prepara tu estudio de usabilidad</li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-start gap-2 {{ request()->routeIs('pruebas.*') ? 'active' : '' }}" href="{{ route('pruebas.index') }}">
                                            <span class="menu-item-icon bg-indigo-soft"><i class="bi bi-journal-check" aria-hidden="true"></i></span>
                                            <span>
                                                <strong class="d-block">Pruebas de Usabilidad</strong>
                                                <span class="menu-item-desc">Crea el plan general: qué sistema evalúas, objetivo y método.</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-start gap-2 {{ request()->routeIs('tareas.*') ? 'active' : '' }}" href="{{ route('tareas.index') }}">
                                            <span class="menu-item-icon bg-violet-soft"><i class="bi bi-list-task" aria-hidden="true"></i></span>
                                            <span>
                                                <strong class="d-block">Tareas y Guiones</strong>
                                                <span class="menu-item-desc">Define las acciones que hará el usuario y el guion del moderador.</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-start gap-2 {{ request()->routeIs('participantes.*') ? 'active' : '' }}" href="{{ route('participantes.index') }}">
                                            <span class="menu-item-icon bg-cyan-soft"><i class="bi bi-people" aria-hidden="true"></i></span>
                                            <span>
                                                <strong class="d-block">Participantes</strong>
                                                <span class="menu-item-desc">Registra a las personas que probarán la app (perfil y experiencia).</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('sesiones.*', 'observaciones.*', 'hallazgos.*') ? 'active' : '' }}"
                                   href="#" id="navEjecucion" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-activity me-1" aria-hidden="true"></i>Ejecución
                                </a>
                                <ul class="dropdown-menu dropdown-menu-rich" aria-labelledby="navEjecucion">
                                    <li class="px-2 pt-1 pb-2 small text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Paso 2 · Registra pruebas reales y problemas</li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-start gap-2 {{ request()->routeIs('sesiones.*') ? 'active' : '' }}" href="{{ route('sesiones.index') }}">
                                            <span class="menu-item-icon bg-emerald-soft"><i class="bi bi-calendar-event" aria-hidden="true"></i></span>
                                            <span>
                                                <strong class="d-block">Sesiones</strong>
                                                <span class="menu-item-desc">Conecta Participante + Tarea + App para iniciar una prueba.</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-start gap-2 {{ request()->routeIs('observaciones.*') ? 'active' : '' }}" href="{{ route('observaciones.index') }}">
                                            <span class="menu-item-icon bg-amber-soft"><i class="bi bi-clipboard2-data" aria-hidden="true"></i></span>
                                            <span>
                                                <strong class="d-block">Observaciones</strong>
                                                <span class="menu-item-desc">Anota tiempo, errores, si completó la tarea y satisfacción.</span>
                                            </span>
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex align-items-start gap-2 {{ request()->routeIs('hallazgos.*') ? 'active' : '' }}" href="{{ route('hallazgos.index') }}">
                                            <span class="menu-item-icon bg-rose-soft"><i class="bi bi-bug" aria-hidden="true"></i></span>
                                            <span>
                                                <strong class="d-block">Hallazgos</strong>
                                                <span class="menu-item-desc">Documenta fallos encontrados, severidad y mejora sugerida.</span>
                                            </span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('catalogos.*') ? 'active' : '' }}" href="{{ route('catalogos.index') }}" title="Configura aplicativos/URLs, métodos y escalas de severidad">
                                    <i class="bi bi-sliders2 me-1" aria-hidden="true"></i>Catálogos
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}" href="{{ route('ai.index') }}" title="Convierte hallazgos en historias SCRUM y Sprint Backlog PDF/MD">
                                    <i class="bi bi-stars me-1" aria-hidden="true"></i>Backlog IA
                                </a>
                            </li>
                            @if (Auth::user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}" title="Gestiona cuentas y roles del equipo">
                                        <i class="bi bi-shield-check me-1" aria-hidden="true"></i>Admin
                                    </a>
                                </li>
                            @endif
                        </ul>
                    @endauth

                    <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-hci btn-sm px-3 py-2" href="{{ route('register') }}">Registrarse</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-2 border rounded-pill px-3 py-1 bg-white" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-indigo-soft fw-bold" style="width: 26px; height: 26px; font-size: 0.78rem;">
                                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                    <span class="small fw-semibold">{{ Auth::user()->name }}</span>
                                    <span class="badge bg-violet-soft text-uppercase" style="font-size: 0.65rem;">
                                        {{ Auth::user()->role ?? 'evaluator' }}
                                    </span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        <i class="bi bi-grid-1x2 me-2 text-indigo" aria-hidden="true"></i>Panel Principal
                                    </a>
                                    <a class="dropdown-item" href="{{ route('evaluador.create') }}">
                                        <i class="bi bi-magic me-2 text-indigo" aria-hidden="true"></i>Nueva Evaluación IHC
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Cerrar Sesión
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main id="main-content" class="py-4 flex-grow-1">
            <div class="container">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4" role="status">
                        <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif
            </div>

            @yield('content')
        </main>

        <footer class="bg-white border-top py-3 text-muted mt-auto">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="fw-medium">UXLab HCI &copy; {{ date('Y') }} · Grupo 4 · Universidad Técnica de Ambato (FISEI)</small>
                <small class="text-muted">Nielsen · Fitts · Norman · POUR · UI/UX · Metáforas · Manipulación Directa · Entornos Virtuales</small>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
