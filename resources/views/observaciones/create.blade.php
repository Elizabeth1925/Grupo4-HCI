@extends('layouts.app')

@section('title', 'Nueva Observación - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('observaciones.index') }}">Observaciones</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nueva Observación</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-clipboard-plus me-2"></i>Capturar Observación de Sesión</h1>
        </div>
        <div class="card-body">
            @if ($sesiones->isEmpty())
                <div class="alert alert-warning">
                    Todas las sesiones actuales ya tienen observación o aún no existen sesiones.
                    <a href="{{ route('sesiones.create') }}" class="alert-link">Crear nueva sesión</a>.
                </div>
            @endif

            <form method="POST" action="{{ route('observaciones.store') }}">
                @csrf
                @include('observaciones._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('observaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-check-lg me-1"></i>Guardar Observación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
