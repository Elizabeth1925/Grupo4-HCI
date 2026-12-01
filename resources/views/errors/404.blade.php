@extends('layouts.app')

@section('title', 'Página no encontrada (404)')

@section('content')
<div class="container">
    <div class="row justify-content-center my-5">
        <div class="col-md-7">
            <div class="card shadow-sm text-center p-4">
                <div class="card-body">
                    <i class="bi bi-compass text-primary" style="font-size: 3.5rem;"></i>
                    <h1 class="h3 fw-bold mt-3" style="color: #193566;">Página no encontrada (404)</h1>
                    <p class="text-muted mb-4">
                        El recurso o ruta que buscas no existe o fue movido.
                    </p>
                    <a href="{{ auth()->check() ? route('home') : url('/') }}" class="btn btn-hci">
                        <i class="bi bi-house me-1"></i>Ir al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
