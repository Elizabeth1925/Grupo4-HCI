@extends('layouts.app')

@section('title', 'Acceso Restringido (403)')

@section('content')
<div class="container">
    <div class="row justify-content-center my-5">
        <div class="col-md-7">
            <div class="card shadow-sm border-danger text-center p-4">
                <div class="card-body">
                    <i class="bi bi-shield-lock text-danger" style="font-size: 3.5rem;"></i>
                    <h1 class="h3 fw-bold mt-3" style="color: #193566;">Acceso Restringido (403)</h1>
                    <p class="text-muted mb-4">
                        {{ $exception->getMessage() ?: 'No cuentas con permisos suficientes para acceder a este módulo.' }}
                    </p>
                    <a href="{{ auth()->check() ? route('home') : url('/') }}" class="btn btn-hci">
                        <i class="bi bi-arrow-left me-1"></i>Volver al Panel Principal
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
