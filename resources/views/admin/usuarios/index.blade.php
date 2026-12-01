@extends('layouts.app')

@section('title', 'Administración de Usuarios - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #4F46E5;">
        <div>
            <span class="section-pill mb-2"><i class="bi bi-shield-check" aria-hidden="true"></i>Solo Administradores</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Administración de Usuarios y Roles</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Creas o editas cuentas de tu equipo de trabajo y asignas quién tiene rol <strong>Administrador</strong> (gestión total) o <strong>Evaluador</strong> (pruebas, evaluador IHC y backlog IA).
            </p>
        </div>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-hci">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i>Nuevo Usuario
        </a>
    </div>

    <!-- Filtros -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.usuarios.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="q" class="form-label small fw-semibold">Buscar</label>
                    <input type="text" id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nombre o correo electrónico...">
                </div>
                <div class="col-md-4">
                    <label for="role" class="form-label small fw-semibold">Rol</label>
                    <select id="role" name="role" class="form-select">
                        <option value="">Todos los roles</option>
                        @foreach ($roles as $key => $label)
                            <option value="{{ $key }}" {{ request('role') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-hci flex-grow-1">Filtrar</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Usuario</th>
                            <th>Correo Electrónico</th>
                            <th style="width: 190px;">Rol</th>
                            <th class="text-center">Pruebas Creadas</th>
                            <th>Registrado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $usuario)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $usuario->name }}
                                    @if ($usuario->id === Auth::id())
                                        <span class="badge text-bg-info ms-1">Tú</span>
                                    @endif
                                </td>
                                <td>{{ $usuario->email }}</td>
                                <td>
                                    @if ($usuario->id === Auth::id())
                                        <span class="badge text-bg-primary">{{ $roles[$usuario->role] ?? $usuario->role }}</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.usuarios.cambiar-rol', $usuario) }}">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Cambiar rol de {{ $usuario->name }}">
                                                @foreach ($roles as $key => $label)
                                                    <option value="{{ $key }}" {{ $usuario->role === $key ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge text-bg-light border">{{ $usuario->pruebas_usabilidad_count }}</span>
                                </td>
                                <td class="small text-muted">{{ $usuario->created_at ? $usuario->created_at->format('d/m/Y') : '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    @if ($usuario->id !== Auth::id())
                                        <form method="POST" action="{{ route('admin.usuarios.destroy', $usuario) }}" class="d-inline" onsubmit="return confirm('¿Eliminar al usuario {{ addslashes($usuario->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @if ($usuarios->hasPages())
            <div class="card-footer bg-white">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
