<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Usability Test Dashboard - Grupo 4 HCI'))</title>

    <!-- Bootstrap 5.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>

    <style>
        :root {
            --hci-navy: #193566;
            --hci-cobalt: #2B5A96;
            --hci-bg: #F4F8FC;
            --hci-border: #CBD5E1;
        }
        body {
            background-color: var(--hci-bg);
            color: #1E293B;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-hci {
            background-color: var(--hci-navy);
        }
        .navbar-hci .nav-link {
            color: rgba(255, 255, 255, 0.88);
            border-radius: 0.375rem;
            padding: 0.45rem 0.75rem;
        }
        .navbar-hci .nav-link:hover,
        .navbar-hci .nav-link:focus,
        .navbar-hci .nav-link.active {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.14);
        }
        .btn-hci {
            background-color: var(--hci-cobalt);
            border-color: var(--hci-cobalt);
            color: #FFFFFF;
        }
        .btn-hci:hover,
        .btn-hci:focus {
            background-color: var(--hci-navy);
            border-color: var(--hci-navy);
            color: #FFFFFF;
        }
        .card {
            border-color: var(--hci-border);
        }
        .card-header-hci {
            background-color: var(--hci-navy);
            color: #FFFFFF;
        }
        .kpi-card {
            border-left: 4px solid var(--hci-cobalt);
            transition: transform 0.15s ease;
        }
        .kpi-card:hover {
            transform: translateY(-2px);
        }
        .skip-link {
            position: absolute;
            top: -40px;
            left: 0;
            background: var(--hci-navy);
            color: #fff;
            padding: 8px 12px;
            z-index: 1050;
        }
        .skip-link:focus {
            top: 0;
        }
        /* Accesibilidad WCAG 2.1 AA: foco visible y objetivos táctiles */
        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible {
            outline: 3px solid var(--hci-cobalt);
            outline-offset: 2px;
        }
        .nav-tabs {
            flex-wrap: nowrap;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }
        .nav-tabs .nav-link {
            white-space: nowrap;
        }
        @media (max-width: 767.98px) {
            .btn {
                min-height: 38px;
            }
            .display-6 {
                font-size: 1.65rem;
            }
            .table td, .table th {
                font-size: 0.875rem;
                padding: 0.5rem;
            }
            .navbar-hci .dropdown-menu {
                background-color: rgba(255, 255, 255, 0.96);
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Saltar al contenido principal</a>

    <div id="app" class="d-flex flex-column min-vh-100">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-hci shadow-sm" aria-label="Navegación principal">
            <div class="container">
                <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ auth()->check() ? route('home') : url('/') }}">
                    <i class="bi bi-clipboard2-pulse"></i>
                    <span>Usability HCI · G4</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Alternar menú de navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    @auth
                        <ul class="navbar-nav me-auto gap-1 mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                                    <i class="bi bi-speedometer2 me-1"></i>Panel
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('pruebas.*', 'tareas.*', 'participantes.*') ? 'active' : '' }}"
                                   href="#" id="navPlanificacion" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-journal-check me-1"></i>Planificación
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navPlanificacion">
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('pruebas.*') ? 'active' : '' }}" href="{{ route('pruebas.index') }}">
                                            <i class="bi bi-journal-check me-2"></i>Pruebas de Usabilidad
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('tareas.*') ? 'active' : '' }}" href="{{ route('tareas.index') }}">
                                            <i class="bi bi-list-task me-2"></i>Tareas y Guiones
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('participantes.*') ? 'active' : '' }}" href="{{ route('participantes.index') }}">
                                            <i class="bi bi-people me-2"></i>Participantes
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('sesiones.*', 'observaciones.*', 'hallazgos.*') ? 'active' : '' }}"
                                   href="#" id="navEjecucion" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-activity me-1"></i>Ejecución
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="navEjecucion">
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('sesiones.*') ? 'active' : '' }}" href="{{ route('sesiones.index') }}">
                                            <i class="bi bi-calendar-event me-2"></i>Sesiones
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('observaciones.*') ? 'active' : '' }}" href="{{ route('observaciones.index') }}">
                                            <i class="bi bi-clipboard2-data me-2"></i>Observaciones
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item {{ request()->routeIs('hallazgos.*') ? 'active' : '' }}" href="{{ route('hallazgos.index') }}">
                                            <i class="bi bi-bug me-2"></i>Hallazgos
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('catalogos.*') ? 'active' : '' }}" href="{{ route('catalogos.index') }}">
                                    <i class="bi bi-collection me-1"></i>Catálogos
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}" href="{{ route('ai.index') }}">
                                    <i class="bi bi-stars me-1"></i>Asistente IA
                                </a>
                            </li>
                            @if (Auth::user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">
                                        <i class="bi bi-shield-check me-1"></i>Administración
                                    </a>
                                </li>
                            @endif
                        </ul>
                    @endauth

                    <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                                </li>
                            @endif

                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="btn btn-light btn-sm fw-semibold text-dark ms-lg-2" href="{{ route('register') }}">Registrarse</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="bi bi-person-circle"></i>
                                    <span>{{ Auth::user()->name }}</span>
                                    <span class="badge bg-light text-dark text-uppercase" style="font-size: 0.7rem;">
                                        {{ Auth::user()->role ?? 'evaluator' }}
                                    </span>
                                </a>

                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        <i class="bi bi-speedometer2 me-2"></i>Panel Principal
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Cerrar Sesión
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
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                    </div>
                @endif
            </div>

            @yield('content')
        </main>

        <footer class="bg-white border-top text-center py-3 text-muted mt-auto">
            <div class="container">
                <small>Usability Test Dashboard &copy; {{ date('Y') }} · Grupo 4 HCI · Universidad Técnica de Ambato (FISEI)</small>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
