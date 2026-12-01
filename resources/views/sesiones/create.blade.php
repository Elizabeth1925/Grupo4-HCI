@extends('layouts.app')

@section('title', 'Nueva Sesión - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('sesiones.index') }}">Sesiones</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nueva Sesión</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-calendar-plus me-2"></i>Registrar Sesión de Prueba</h1>
        </div>
        <div class="card-body">
            @if ($pruebas->isEmpty() || $aplicativos->isEmpty())
                <div class="alert alert-warning">
                    Para registrar una sesión necesitas tener al menos un <a href="{{ route('pruebas.create') }}" class="alert-link">Plan de Prueba</a> (con tareas y participantes) y un <a href="{{ route('catalogos.index') }}" class="alert-link">Aplicativo en el catálogo</a>.
                </div>
            @endif

            <form method="POST" action="{{ route('sesiones.store') }}">
                @csrf
                @if (!empty($selectedPruebaId))
                    <input type="hidden" name="redirect_to_prueba" value="1">
                @endif

                @include('sesiones._form')

                <div class="d-flex flex-wrap justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ !empty($selectedPruebaId) ? route('pruebas.show', $selectedPruebaId) : route('sesiones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-check-lg me-1"></i>Guardar Sesión
                    </button>
                    <button type="submit" name="redirect_to_observacion" value="1" class="btn btn-hci">
                        <i class="bi bi-clipboard-plus me-1"></i>Guardar y Capturar Observación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
