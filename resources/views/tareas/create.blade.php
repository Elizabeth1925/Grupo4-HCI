@extends('layouts.app')

@section('title', 'Nueva Tarea - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tareas.index') }}">Tareas</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nueva Tarea</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-plus-square me-2"></i>Registrar Tarea de Usabilidad</h1>
        </div>
        <div class="card-body">
            @if ($pruebas->isEmpty())
                <div class="alert alert-warning">
                    Primero debes crear un <a href="{{ route('pruebas.create') }}" class="alert-link">Plan de Prueba de Usabilidad</a> para poder asociar tareas.
                </div>
            @endif

            <form method="POST" action="{{ route('tareas.store') }}">
                @csrf
                @if (!empty($selectedPruebaId))
                    <input type="hidden" name="redirect_to_prueba" value="1">
                @endif

                @include('tareas._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ !empty($selectedPruebaId) ? route('pruebas.show', $selectedPruebaId) : route('tareas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-check-lg me-1"></i>Guardar Tarea
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
