<div class="row g-3">
    <div class="col-md-8">
        <label for="sesion_id" class="form-label fw-semibold">Sesión Evaluada <span class="text-danger">*</span></label>
        <select id="sesion_id" name="sesion_id" class="form-select @error('sesion_id') is-invalid @enderror" required>
            <option value="">Selecciona una sesión disponible...</option>
            @foreach ($sesiones as $s)
                @php
                    $label = sprintf(
                        'Sesión #%d | %s | %s | %s (%s)',
                        $s->id,
                        $s->participante->codigo ?? 'P?',
                        $s->tarea->codigo ?? 'T?',
                        $s->aplicativo->nombre ?? 'App',
                        \Illuminate\Support\Str::limit($s->prueba->nombre ?? '', 30)
                    );
                @endphp
                <option value="{{ $s->id }}" {{ (string) old('sesion_id', $observacion->sesion_id ?? ($selectedSesionId ?? '')) === (string) $s->id ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('sesion_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="severidad_id" class="form-label fw-semibold">Severidad Detectada</label>
        <select id="severidad_id" name="severidad_id" class="form-select @error('severidad_id') is-invalid @enderror">
            <option value="">Sin severidad / Ninguna</option>
            @foreach ($severidades as $sev)
                <option value="{{ $sev->id }}" {{ (string) old('severidad_id', $observacion->severidad_id ?? '') === (string) $sev->id ? 'selected' : '' }}>
                    {{ $sev->nombre }}
                </option>
            @endforeach
        </select>
        @error('severidad_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="exito" class="form-label fw-semibold">Estado de Finalización (Éxito) <span class="text-danger">*</span></label>
        <select id="exito" name="exito" class="form-select @error('exito') is-invalid @enderror" required>
            <option value="">Selecciona resultado...</option>
            @foreach ($exitoOptions as $opt)
                <option value="{{ $opt }}" {{ old('exito', $observacion->exito ?? '') === $opt ? 'selected' : '' }}>
                    {{ $opt }}
                </option>
            @endforeach
        </select>
        @error('exito')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="eficacia" class="form-label fw-semibold">Eficacia (0–3) <span class="text-danger">*</span></label>
        <input type="number" id="eficacia" name="eficacia" min="0" max="3"
               value="{{ old('eficacia', $observacion->eficacia ?? '') }}"
               class="form-control @error('eficacia') is-invalid @enderror" required>
        @error('eficacia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="eficiencia" class="form-label fw-semibold">Eficiencia (1–4)</label>
        <input type="number" id="eficiencia" name="eficiencia" min="1" max="4"
               value="{{ old('eficiencia', $observacion->eficiencia ?? '') }}"
               class="form-control @error('eficiencia') is-invalid @enderror">
        @error('eficiencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="satisfaccion" class="form-label fw-semibold">Satisf. (1.0–5.0)</label>
        <input type="number" id="satisfaccion" name="satisfaccion" min="1" max="5" step="0.1"
               value="{{ old('satisfaccion', $observacion->satisfaccion ?? '') }}"
               class="form-control @error('satisfaccion') is-invalid @enderror">
        @error('satisfaccion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-1">
        <label for="tiempo_seg" class="form-label fw-semibold">Tiempo (s)</label>
        <input type="number" id="tiempo_seg" name="tiempo_seg" min="0"
               value="{{ old('tiempo_seg', $observacion->tiempo_seg ?? '') }}"
               class="form-control @error('tiempo_seg') is-invalid @enderror">
        @error('tiempo_seg')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-1">
        <label for="errores" class="form-label fw-semibold">Errores <span class="text-danger">*</span></label>
        <input type="number" id="errores" name="errores" min="0"
               value="{{ old('errores', $observacion->errores ?? 0) }}"
               class="form-control @error('errores') is-invalid @enderror" required>
        @error('errores')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="comentarios" class="form-label fw-semibold">Comentarios del Participante / Moderador</label>
        <textarea id="comentarios" name="comentarios" rows="2"
                  class="form-control @error('comentarios') is-invalid @enderror"
                  placeholder="Frases textuales, dudas expresadas o comportamiento observado...">{{ old('comentarios', $observacion->comentarios ?? '') }}</textarea>
        @error('comentarios')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="problema_detectado" class="form-label fw-semibold">Problema Detectado</label>
        <textarea id="problema_detectado" name="problema_detectado" rows="3"
                  class="form-control @error('problema_detectado') is-invalid @enderror"
                  placeholder="Describe la fricción o error de usabilidad observado...">{{ old('problema_detectado', $observacion->problema_detectado ?? '') }}</textarea>
        @error('problema_detectado')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="mejora_propuesta" class="form-label fw-semibold">Mejora Propuesta</label>
        <textarea id="mejora_propuesta" name="mejora_propuesta" rows="3"
                  class="form-control @error('mejora_propuesta') is-invalid @enderror"
                  placeholder="Sugerencia concreta de mejora para el rediseño...">{{ old('mejora_propuesta', $observacion->mejora_propuesta ?? '') }}</textarea>
        @error('mejora_propuesta')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
<script>
(function () {
    const exitoSelect = document.getElementById('exito');
    const eficaciaInput = document.getElementById('eficacia');
    if (!exitoSelect || !eficaciaInput) return;

    const mapEficacia = {
        'No completó': 0,
        'Sí, con mucha ayuda': 1,
        'Sí, con poca ayuda': 2,
        'Sí, sin ayuda': 3
    };

    exitoSelect.addEventListener('change', function () {
        if (Object.prototype.hasOwnProperty.call(mapEficacia, this.value)) {
            eficaciaInput.value = mapEficacia[this.value];
        }
    });
})();
</script>
@endpush
