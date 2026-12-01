<div class="row g-3">
    <div class="col-md-6">
        <label for="prueba_id" class="form-label fw-semibold">Plan de Prueba <span class="text-danger">*</span></label>
        <select id="prueba_id" name="prueba_id" class="form-select @error('prueba_id') is-invalid @enderror" required>
            <option value="">Selecciona un plan de prueba...</option>
            @foreach ($pruebas as $p)
                <option value="{{ $p->id }}"
                    {{ (string) old('prueba_id', $tarea->prueba_id ?? ($selectedPruebaId ?? '')) === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->nombre }} ({{ $p->producto }})
                </option>
            @endforeach
        </select>
        @error('prueba_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="codigo" class="form-label fw-semibold">Código <span class="text-danger">*</span></label>
        <input type="text" id="codigo" name="codigo" maxlength="10"
               value="{{ old('codigo', $tarea->codigo ?? '') }}"
               class="form-control @error('codigo') is-invalid @enderror"
               placeholder="Ej. T1" required>
        @error('codigo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="nombre" class="form-label fw-semibold">Nombre de la Tarea <span class="text-danger">*</span></label>
        <input type="text" id="nombre" name="nombre"
               value="{{ old('nombre', $tarea->nombre ?? '') }}"
               class="form-control @error('nombre') is-invalid @enderror"
               placeholder="Ej. Simulador de Crédito" required>
        @error('nombre')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="escenario" class="form-label fw-semibold">Escenario / Tarea para el Usuario <span class="text-danger">*</span></label>
        <textarea id="escenario" name="escenario" rows="3"
                  class="form-control @error('escenario') is-invalid @enderror"
                  placeholder="Describe la situación práctica que debe completar el participante..." required>{{ old('escenario', $tarea->escenario ?? '') }}</textarea>
        @error('escenario')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="resultado_esperado" class="form-label fw-semibold">Resultado Esperado</label>
        <textarea id="resultado_esperado" name="resultado_esperado" rows="2"
                  class="form-control @error('resultado_esperado') is-invalid @enderror"
                  placeholder="Acción o pantalla final que confirma que la tarea se completó.">{{ old('resultado_esperado', $tarea->resultado_esperado ?? '') }}</textarea>
        @error('resultado_esperado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="metrica_principal" class="form-label fw-semibold">Métrica Principal</label>
        <input type="text" id="metrica_principal" name="metrica_principal"
               value="{{ old('metrica_principal', $tarea->metrica_principal ?? '') }}"
               class="form-control @error('metrica_principal') is-invalid @enderror"
               placeholder="Ej. Tiempo y Errores">
        @error('metrica_principal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="criterio_exito" class="form-label fw-semibold">Criterio de Éxito</label>
        <input type="text" id="criterio_exito" name="criterio_exito"
               value="{{ old('criterio_exito', $tarea->criterio_exito ?? '') }}"
               class="form-control @error('criterio_exito') is-invalid @enderror"
               placeholder="Ej. Completar en menos de 60 segundos sin ayuda">
        @error('criterio_exito')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="guion_texto" class="form-label fw-semibold">Guion para el Moderador</label>
        <textarea id="guion_texto" name="guion_texto" rows="3"
                  class="form-control @error('guion_texto') is-invalid @enderror"
                  placeholder="Texto exacto que el moderador leerá al participante...">{{ old('guion_texto', $tarea->guion_texto ?? '') }}</textarea>
        @error('guion_texto')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="pregunta_seguimiento" class="form-label fw-semibold">Pregunta de Seguimiento / Cierre</label>
        <textarea id="pregunta_seguimiento" name="pregunta_seguimiento" rows="2"
                  class="form-control @error('pregunta_seguimiento') is-invalid @enderror"
                  placeholder="Ej. ¿Qué fue lo más confuso o fácil durante este proceso?">{{ old('pregunta_seguimiento', $tarea->pregunta_seguimiento ?? '') }}</textarea>
        @error('pregunta_seguimiento')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
