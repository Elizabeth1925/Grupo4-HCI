@extends('layouts.app')

@section('title', 'Nuevo Hallazgo - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('hallazgos.index') }}">Hallazgos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Nuevo Hallazgo</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-bug me-2"></i>Registrar Hallazgo de Usabilidad</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('hallazgos.store') }}">
                @csrf
                @if (!empty($prefill['prueba_id']) && !request()->filled('observacion_id'))
                    <input type="hidden" name="redirect_to_prueba" value="1">
                @endif

                @include('hallazgos._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('hallazgos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-check-lg me-1"></i>Guardar Hallazgo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
