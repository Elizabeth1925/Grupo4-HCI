@extends('layouts.app')

@section('title', 'Iniciar Sesión - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-center my-4">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-header card-header-hci py-3">
                    <h1 class="h5 mb-0"><i class="bi bi-box-arrow-in-right me-2"></i>Iniciar Sesión</h1>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Correo Electrónico</label>
                            <input id="email" type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   name="email" value="{{ old('email') }}"
                                   placeholder="usuario@uta.edu.ec"
                                   required autocomplete="email" autofocus>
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
                                   name="password" required autocomplete="current-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">Recordarme</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a class="small text-decoration-none" href="{{ route('password.request') }}">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-hci w-100 py-2 fw-semibold">
                            Ingresar al Sistema
                        </button>
                    </form>
                </div>
                @if (Route::has('register'))
                    <div class="card-footer bg-white text-center py-3 small">
                        ¿Aún no tienes cuenta? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Regístrate aquí</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
