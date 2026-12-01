<div class="row g-3">
    <div class="col-md-6">
        <label for="metodo_id" class="form-label fw-semibold">Método de Evaluación <span class="text-danger">*</span></label>
        <select id="metodo_id" name="metodo_id" class="form-select @error('metodo_id') is-invalid @enderror" required>
            <option value="">Selecciona un método...</option>
            @foreach ($metodos as $metodo)
                <option value="{{ $metodo->id }}" {{ (string) old('metodo_id', $prueba->metodo_id ?? '') === (string) $metodo->id ? 'selected' : '' }}>
                    {{ $metodo->nombre }}
                </option>
            @endforeach
        </select>
        @error('metodo_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="estado_id" class="form-label fw-semibold">Estado de la Prueba <span class="text-danger">*</span></label>
        <select id="estado_id" name="estado_id" class="form-select @error('estado_id') is-invalid @enderror" required>
            <option value="">Selecciona un estado...</option>
            @foreach ($estados as $estado)
                <option value="{{ $estado->id }}" {{ (string) old('estado_id', $prueba->estado_id ?? '') === (string) $estado->id ? 'selected' : '' }}>
                    {{ $estado->nombre }}
                </option>
            @endforeach
        </select>
        @error('estado_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12">
        <label for="nombre" class="form-label fw-semibold">Nombre del Plan de Prueba <span class="text-danger">*</span></label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $prueba->nombre ?? '') }}"
               class="form-control @error('nombre') is-invalid @enderror"
               placeholder="Ej. Evaluación comparativa de usabilidad - Módulo de Reservas" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="producto" class="form-label fw-semibold">Producto / Sistema Evaluado <span class="text-danger">*</span></label>
        <input type="text" id="producto" name="producto" value="{{ old('producto', $prueba->producto ?? '') }}"
               class="form-control @error('producto') is-invalid @enderror"
               placeholder="Ej. Sistema Web Tutorías UTA" required>
        @error('producto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="modulo" class="form-label fw-semibold">Módulo o Sección Evaluada</label>
        <input type="text" id="modulo" name="modulo" value="{{ old('modulo', $prueba->modulo ?? '') }}"
               class="form-control @error('modulo') is-invalid @enderror"
               placeholder="Ej. Registro de citas y filtros">
        @error('modulo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="objetivo" class="form-label fw-semibold">Objetivo de la Prueba <span class="text-danger">*</span></label>
        <textarea id="objetivo" name="objetivo" rows="3"
                  class="form-control @error('objetivo') is-invalid @enderror"
                  placeholder="Describe qué deseas medir o validar con los usuarios..." required>{{ old('objetivo', $prueba->objetivo ?? '') }}</textarea>
        @error('objetivo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="perfil_usuarios" class="form-label fw-semibold">Perfil de los Participantes</label>
        <textarea id="perfil_usuarios" name="perfil_usuarios" rows="2"
                  class="form-control @error('perfil_usuarios') is-invalid @enderror"
                  placeholder="Ej. Estudiantes universitarios de 18 a 25 años con experiencia básica en plataformas académicas.">{{ old('perfil_usuarios', $prueba->perfil_usuarios ?? '') }}</textarea>
        @error('perfil_usuarios')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="fecha" class="form-label fw-semibold">Fecha Programada</label>
        <input type="date" id="fecha" name="fecha"
               value="{{ old('fecha', isset($prueba) && $prueba->fecha ? $prueba->fecha->format('Y-m-d') : '') }}"
               class="form-control @error('fecha') is-invalid @enderror">
        @error('fecha')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="lugar" class="form-label fw-semibold">Lugar / Modalidad</label>
        <input type="text" id="lugar" name="lugar" value="{{ old('lugar', $prueba->lugar ?? '') }}"
               class="form-control @error('lugar') is-invalid @enderror"
               placeholder="Ej. Laboratorio FISEI / Remoto (Meet)">
        @error('lugar')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="duracion" class="form-label fw-semibold">Duración Estimada</label>
        <input type="text" id="duracion" name="duracion" value="{{ old('duracion', $prueba->duracion ?? '') }}"
               class="form-control @error('duracion') is-invalid @enderror"
               placeholder="Ej. 25 - 30 min">
        @error('duracion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
