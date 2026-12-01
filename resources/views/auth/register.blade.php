@extends('layouts.app')

@section('title', 'Registro de Usuario - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-center my-4">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header card-header-hci py-3">
                    <h1 class="h5 mb-0"><i class="bi bi-person-plus me-2"></i>Crear Cuenta de Evaluador</h1>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nombre Completo</label>
                            <input id="name" type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   name="name" value="{{ old('name') }}"
                                   required autocomplete="name" autofocus>
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                            <input id="email" type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}"
                                   placeholder="usuario@uta.edu.ec"
                                   required autocomplete="email">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Contraseña</label>
                            <input id="password" type="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   name="password" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password-confirm" class="form-label fw-semibold">Confirmar Contraseña</label>
                            <input id="password-confirm" type="password"
                                   class="form-control" name="password_confirmation"
                                   required autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-hci w-100 py-2 fw-semibold">
                            Registrarme
                        </button>
                    </form>
                </div>
                <div class="card-footer bg-white text-center py-3 small">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Iniciar Sesión</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
