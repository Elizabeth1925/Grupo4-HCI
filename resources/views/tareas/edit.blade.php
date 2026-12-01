@extends('layouts.app')

@section('title', 'Editar Tarea - Usability Test Dashboard')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Panel</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tareas.index') }}">Tareas</a></li>
            <li class="breadcrumb-item"><a href="{{ route('tareas.show', $tarea) }}">{{ $tarea->codigo }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Editar</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-header card-header-hci">
            <h1 class="h5 mb-0"><i class="bi bi-pencil-square me-2"></i>Editar Tarea {{ $tarea->codigo }}</h1>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('tareas.update', $tarea) }}">
                @csrf
                @method('PUT')
                @include('tareas._form')

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('tareas.show', $tarea) }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-hci">
                        <i class="bi bi-save me-1"></i>Actualizar Tarea
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
