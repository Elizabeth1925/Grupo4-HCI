@extends('layouts.app')

@section('title', 'Editar Observación - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('observaciones.index') }}">Observaciones</a></li>
            <li class="breadcrumb-item"><a href="{{ route('observaciones.show', $observacion) }}">Observación #{{ $observacion->id }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Observación #{{ $observacion->id }}</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('observaciones.update', $observacion) }}">
                @csrf
                @method('PUT')
                @include('observaciones._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('observaciones.show', $observacion) }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-save me-1"></i>Actualizar Observación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
