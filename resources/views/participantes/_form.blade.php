<div class="row g-3">
    <div class="col-12">
        <label for="prueba_id" class="form-label fw-semibold">Plan de Prueba <span class="text-danger">*</span></label>
        <select id="prueba_id" name="prueba_id" class="form-select @error('prueba_id') is-invalid @enderror" required>
            <option value="">Selecciona un plan de prueba...</option>
            @foreach ($pruebas as $p)
                <option value="{{ $p->id }}"
                    {{ (string) old('prueba_id', $participante->prueba_id ?? ($selectedPruebaId ?? '')) === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->nombre }} ({{ $p->producto }})
                </option>
            @endforeach
        </select>
        @error('prueba_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="codigo" class="form-label fw-semibold">Código <span class="text-danger">*</span></label>
        <input type="text" id="codigo" name="codigo" maxlength="10"
               value="{{ old('codigo', $participante->codigo ?? '') }}"
               class="form-control @error('codigo') is-invalid @enderror"
               placeholder="Ej. P1" required>
        @error('codigo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="perfil" class="form-label fw-semibold">Perfil del Participante <span class="text-danger">*</span></label>
        <input type="text" id="perfil" name="perfil"
               value="{{ old('perfil', $participante->perfil ?? '') }}"
               class="form-control @error('perfil') is-invalid @enderror"
               placeholder="Ej. Estudiante universitario / Usuario externo" required>
        @error('perfil')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-8">
        <label for="experiencia" class="form-label fw-semibold">Experiencia Previa</label>
        <input type="text" id="experiencia" name="experiencia"
               value="{{ old('experiencia', $participante->experiencia ?? '') }}"
               class="form-control @error('experiencia') is-invalid @enderror"
               placeholder="Ej. Sin experiencia previa / Uso frecuente de banca web">
        @error('experiencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="edad" class="form-label fw-semibold">Edad</label>
        <input type="number" id="edad" name="edad" min="10" max="99"
               value="{{ old('edad', $participante->edad ?? '') }}"
               class="form-control @error('edad') is-invalid @enderror"
               placeholder="Ej. 22">
        @error('edad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
