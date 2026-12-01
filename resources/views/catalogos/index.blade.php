@extends('layouts.app')

@section('title', 'Catálogos del Sistema - Usability Test Dashboard')

@section('content')
<div class="container">
    <div class="page-intro-card d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3" style="border-left-color: #06B6D4;">
        <div>
            <span class="section-pill bg-cyan-soft mb-2"><i class="bi bi-sliders2" aria-hidden="true"></i>Configuración Base</span>
            <h1 class="h3 fw-bold mb-1 page-title-hci">Catálogos del Sistema</h1>
            <p class="text-muted small mb-0">
                <strong>¿Qué haces aquí?</strong> Administras las opciones desplegables de toda la plataforma: los <strong>aplicativos y links</strong> a evaluar (ej. Sistema Original vs. Rediseño), métodos de prueba, escalas de severidad, prioridades y estados.
            </p>
        </div>
        <a href="{{ route('pruebas.create') }}" class="btn btn-hci">
            <i class="bi bi-journal-plus me-1" aria-hidden="true"></i>Ir a Nueva Prueba
        </a>
    </div>

    <ul class="nav nav-tabs mb-4" role="tablist">
        @foreach ($catalogosMeta as $key => $meta)
            <li class="nav-item" role="presentation">
                <a class="nav-link {{ $activeTab === $key ? 'active fw-semibold' : '' }}"
                   href="{{ route('catalogos.index', ['tab' => $key]) }}">
                    {{ $meta['label'] }}
                    <span class="badge text-bg-secondary ms-1">{{ $catalogosData[$key]->count() }}</span>
                </a>
            </li>
        @endforeach
    </ul>

    @php
        $currentMeta = $catalogosMeta[$activeTab];
        $currentItems = $catalogosData[$activeTab];
    @endphp

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header card-header-hci">
                    <h2 class="h6 mb-0"><i class="bi bi-plus-circle me-2"></i>Agregar en {{ $currentMeta['label'] }}</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('catalogos.store', $activeTab) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="nombre"
                                   name="nombre"
                                   value="{{ old('nombre') }}"
                                   maxlength="{{ $currentMeta['max'] }}"
                                   class="form-control @error('nombre') is-invalid @enderror"
                                   placeholder="Ej. Nuevo elemento..."
                                   required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($currentMeta['has_url'])
                            <div class="mb-3">
                                <label for="url" class="form-label fw-semibold">URL del Aplicativo <span class="text-muted fw-normal">(Opcional)</span></label>
                                <input type="url"
                                       id="url"
                                       name="url"
                                       value="{{ old('url') }}"
                                       class="form-control @error('url') is-invalid @enderror"
                                       placeholder="https://ejemplo.com">
                                @error('url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <button type="submit" class="btn btn-hci w-100">
                            <i class="bi bi-save me-1"></i>Guardar Registro
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">{{ $currentMeta['label'] }} Registrados</h2>
                    <span class="text-muted small">{{ $currentItems->count() }} elemento(s)</span>
                </div>
                <div class="card-body p-0">
                    @if ($currentItems->isEmpty())
                        <div class="text-center py-5 text-muted">
                            No hay registros en este catálogo todavía.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Nombre</th>
                                        @if ($currentMeta['has_url'])
                                            <th>URL</th>
                                        @endif
                                        <th class="text-end" style="width: 120px;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($currentItems as $item)
                                        <tr>
                                            <td class="text-muted">#{{ $item->id }}</td>
                                            <td class="fw-semibold">{{ $item->nombre }}</td>
                                            @if ($currentMeta['has_url'])
                                                <td>
                                                    @if ($item->url)
                                                        <a href="{{ $item->url }}" target="_blank" rel="noopener noreferrer" class="small">
                                                            {{ $item->url }} <i class="bi bi-box-arrow-up-right"></i>
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">Sin URL</span>
                                                    @endif
                                                </td>
                                            @endif
                                            <td class="text-end">
                                                <form method="POST"
                                                      action="{{ route('catalogos.destroy', [$activeTab, $item->id]) }}"
                                                      class="d-inline"
                                                      onsubmit="return confirm('¿Deseas eliminar {{ addslashes($item->nombre) }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Eliminar {{ $item->nombre }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
