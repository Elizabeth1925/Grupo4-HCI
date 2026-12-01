@extends('layouts.app')

@section('title', 'Nuevo Participante - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('participantes.index') }}">Participantes</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nuevo Participante</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-person-plus me-2"></i>Registrar Participante</h1>
        </div>
        <div class="card-body">
            @if ($pruebas->isEmpty())
                <div class="alert alert-warning">
                    Primero debes crear un <a href="{{ route('pruebas.create') }}" class="alert-link">Plan de Prueba de Usabilidad</a> para poder asociar participantes.
                </div>
            @endif

            <form method="POST" action="{{ route('participantes.store') }}">
                @csrf
                @if (!empty($selectedPruebaId))
                    <input type="hidden" name="redirect_to_prueba" value="1">
                @endif

                @include('participantes._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ !empty($selectedPruebaId) ? route('pruebas.show', $selectedPruebaId) : route('participantes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-check-lg me-1"></i>Guardar Participante
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
