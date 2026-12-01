<div class="row g-3">
    <div class="col-md-6">
        <label for="prueba_id" class="form-label fw-semibold">Plan de Prueba <span class="text-danger">*</span></label>
        <select id="prueba_id" name="prueba_id" class="form-select @error('prueba_id') is-invalid @enderror" required>
            <option value="">Selecciona un plan de prueba...</option>
            @foreach ($pruebas as $p)
                <option value="{{ $p->id }}"
                    {{ (string) old('prueba_id', $hallazgo->prueba_id ?? ($prefill['prueba_id'] ?? '')) === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->nombre }} ({{ $p->producto }})
                </option>
            @endforeach
        </select>
        @error('prueba_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="severidad_id" class="form-label fw-semibold">Severidad <span class="text-danger">*</span></label>
        <select id="severidad_id" name="severidad_id" class="form-select @error('severidad_id') is-invalid @enderror" required>
            <option value="">Selecciona...</option>
            @foreach ($severidades as $sev)
                <option value="{{ $sev->id }}"
                    {{ (string) old('severidad_id', $hallazgo->severidad_id ?? ($prefill['severidad_id'] ?? '')) === (string) $sev->id ? 'selected' : '' }}>
                    {{ $sev->nombre }}
                </option>
            @endforeach
        </select>
        @error('severidad_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="prioridad_id" class="form-label fw-semibold">Prioridad <span class="text-danger">*</span></label>
        <select id="prioridad_id" name="prioridad_id" class="form-select @error('prioridad_id') is-invalid @enderror" required>
            <option value="">Selecciona...</option>
            @foreach ($prioridades as $pri)
                <option value="{{ $pri->id }}"
                    {{ (string) old('prioridad_id', $hallazgo->prioridad_id ?? '') === (string) $pri->id ? 'selected' : '' }}>
                    {{ $pri->nombre }}
                </option>
            @endforeach
        </select>
        @error('prioridad_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-2">
        <label for="estado_id" class="form-label fw-semibold">Estado <span class="text-danger">*</span></label>
        <select id="estado_id" name="estado_id" class="form-select @error('estado_id') is-invalid @enderror" required>
            <option value="">Selecciona...</option>
            @foreach ($estados as $est)
                <option value="{{ $est->id }}"
                    {{ (string) old('estado_id', $hallazgo->estado_id ?? ($estados->first()->id ?? '')) === (string) $est->id ? 'selected' : '' }}>
                    {{ $est->nombre }}
                </option>
            @endforeach
        </select>
        @error('estado_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="criterio_ihc_id" class="form-label fw-semibold">Principio / Método IHC Infringido <span class="text-muted fw-normal">(Opcional)</span></label>
        <select id="criterio_ihc_id" name="criterio_ihc_id" class="form-select @error('criterio_ihc_id') is-invalid @enderror">
            <option value="">Sin asignar a un criterio IHC...</option>
            @foreach (($marcosIhc ?? collect()) as $marco)
                <optgroup label="{{ $marco->nombre }}">
                    @foreach ($marco->criterios as $crit)
                        <option value="{{ $crit->id }}"
                            {{ (string) old('criterio_ihc_id', $hallazgo->criterio_ihc_id ?? '') === (string) $crit->id ? 'selected' : '' }}>
                            [{{ $crit->codigo }}] {{ $crit->nombre }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('criterio_ihc_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="impacto_accesibilidad" class="form-label fw-semibold">Impacto en Personas con Discapacidad <span class="text-muted fw-normal">(Opcional)</span></label>
        <select id="impacto_accesibilidad" name="impacto_accesibilidad" class="form-select @error('impacto_accesibilidad') is-invalid @enderror">
            @php
                $impactos = [
                    '' => 'Sin especificar',
                    'Visual / Baja visión / Daltonismo' => 'Discapacidad Visual (ceguera, baja visión, daltonismo)',
                    'Motriz / Teclado / Táctil' => 'Discapacidad Motriz (navegación por teclado, objetivos Fitts)',
                    'Auditiva / Subtítulos' => 'Discapacidad Auditiva (subtítulos, alertas visuales)',
                    'Cognitiva / Lectura fácil / Adulto mayor' => 'Discapacidad Cognitiva (dislexia, TDAH, lectura fácil)',
                    'Todas / Inclusión universal' => 'Inclusión Universal (múltiples perfiles)',
                ];
                $selectedImpacto = old('impacto_accesibilidad', $hallazgo->impacto_accesibilidad ?? '');
            @endphp
            @foreach ($impactos as $val => $label)
                <option value="{{ $val }}" {{ $selectedImpacto === $val ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('impacto_accesibilidad')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-9">
        <label for="problema" class="form-label fw-semibold">Descripción del Problema <span class="text-danger">*</span></label>
        <textarea id="problema" name="problema" rows="3"
                  class="form-control @error('problema') is-invalid @enderror"
                  placeholder="Ej. El usuario no encuentra el botón de confirmación al finalizar la reserva." required>{{ old('problema', $hallazgo->problema ?? ($prefill['problema'] ?? '')) }}</textarea>
        @error('problema')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="frecuencia" class="form-label fw-semibold">Frecuencia</label>
        <input type="text" id="frecuencia" name="frecuencia" maxlength="20"
               value="{{ old('frecuencia', $hallazgo->frecuencia ?? '') }}"
               class="form-control @error('frecuencia') is-invalid @enderror"
               placeholder="Ej. 4/6 usuarios o 67%">
        @error('frecuencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="evidencia" class="form-label fw-semibold">Evidencia / Notas de Soporte</label>
        <textarea id="evidencia" name="evidencia" rows="2"
                  class="form-control @error('evidencia') is-invalid @enderror"
                  placeholder="Ej. Observado en sesiones P1, P3 y P4; tiempo promedio superior a 90 segundos.">{{ old('evidencia', $hallazgo->evidencia ?? ($prefill['evidencia'] ?? '')) }}</textarea>
        @error('evidencia')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="recomendacion" class="form-label fw-semibold">Recomendación de Mejora <span class="text-danger">*</span></label>
        <textarea id="recomendacion" name="recomendacion" rows="3"
                  class="form-control @error('recomendacion') is-invalid @enderror"
                  placeholder="Propuesta concreta de rediseño UX/UI o corrección técnica..." required>{{ old('recomendacion', $hallazgo->recomendacion ?? ($prefill['recomendacion'] ?? '')) }}</textarea>
        @error('recomendacion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
