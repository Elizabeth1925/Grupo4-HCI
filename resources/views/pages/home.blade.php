@extends('layouts.app')

@section('title', 'Inicio - Usability Test Dashboard HCI')

@section('content')
<div class="container">
    <div class="p-5 mb-4 bg-white rounded-3 shadow-sm border">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge text-bg-primary mb-2">Grupo 4 · Interacción Humano-Computador · UTA</span>
                <h1 class="display-6 fw-bold mb-3" style="color: #193566;">Asistente IA y Gestión de Pruebas de Usabilidad</h1>
                <p class="fs-5 text-secondary mb-4">
                    Centraliza tus planes de pruebas de usabilidad, diseña tareas con guiones de moderador, registra participantes y transforma hallazgos cualitativos en historias de usuario con apoyo de inteligencia artificial.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('home') }}" class="btn btn-hci btn-lg">
                            <i class="bi bi-speedometer2 me-2"></i>Ir al Panel Principal
                        </a>
                        <a href="{{ route('pruebas.index') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-journal-check me-2"></i>Ver Pruebas
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-hci btn-lg">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Crear Cuenta
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-4">
                <div class="p-4 rounded-3" style="background-color: #F4F8FC; border: 1px solid #CBD5E1;">
                    <h2 class="h6 fw-bold text-uppercase mb-3" style="color: #193566;">Flujo de Evaluación UX</h2>
                    <ol class="small text-secondary ps-3 mb-0">
                        <li class="mb-2"><strong>Catálogos:</strong> configura aplicativos, métodos y escalas.</li>
                        <li class="mb-2"><strong>Plan de Prueba:</strong> define producto, módulo, objetivo y método.</li>
                        <li class="mb-2"><strong>Tareas y Participantes:</strong> prepara escenarios, guiones y perfiles.</li>
                        <li class="mb-0"><strong>Asistente IA:</strong> traduce observaciones a historias SCRUM.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
