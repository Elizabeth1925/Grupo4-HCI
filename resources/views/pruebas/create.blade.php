@extends('layouts.app')

@section('title', 'Nuevo Plan de Prueba - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pruebas.index') }}">Pruebas de Usabilidad</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nueva Prueba</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-journal-plus me-2"></i>Crear Plan de Prueba de Usabilidad</h1>
        </div>
        <div class="card-body">
            @if ($metodos->isEmpty() || $estados->isEmpty())
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Faltan registros en los catálogos de <strong>Métodos</strong> o <strong>Estados de Prueba</strong>.
                    <a href="{{ route('catalogos.index') }}" class="alert-link">Configurar catálogos ahora</a>.
                </div>
            @endif

            <form method="POST" action="{{ route('pruebas.store') }}">
                @csrf
                @include('pruebas._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('pruebas.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-check-lg me-1"></i>Guardar Plan de Prueba
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
