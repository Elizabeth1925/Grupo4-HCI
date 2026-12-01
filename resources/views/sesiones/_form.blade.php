<div class="row g-3">
    <div class="col-md-6">
        <label for="prueba_id" class="form-label fw-semibold">Plan de Prueba <span class="text-danger">*</span></label>
        <select id="prueba_id" name="prueba_id" class="form-select @error('prueba_id') is-invalid @enderror" required>
            <option value="">Selecciona un plan de prueba...</option>
            @foreach ($pruebas as $p)
                <option value="{{ $p->id }}" {{ (string) old('prueba_id', $sesion->prueba_id ?? ($selectedPruebaId ?? '')) === (string) $p->id ? 'selected' : '' }}>
                    {{ $p->nombre }} ({{ $p->producto }})
                </option>
            @endforeach
        </select>
        @error('prueba_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="aplicativo_id" class="form-label fw-semibold">Aplicativo Evaluado <span class="text-danger">*</span></label>
        <select id="aplicativo_id" name="aplicativo_id" class="form-select @error('aplicativo_id') is-invalid @enderror" required>
            <option value="">Selecciona un aplicativo...</option>
            @foreach ($aplicativos as $app)
                <option value="{{ $app->id }}" {{ (string) old('aplicativo_id', $sesion->aplicativo_id ?? '') === (string) $app->id ? 'selected' : '' }}>
                    {{ $app->nombre }}
                </option>
            @endforeach
        </select>
        @error('aplicativo_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="participante_id" class="form-label fw-semibold">Participante <span class="text-danger">*</span></label>
        <select id="participante_id" name="participante_id" class="form-select @error('participante_id') is-invalid @enderror" required>
            <option value="">Selecciona un participante...</option>
            @foreach ($participantes as $part)
                <option value="{{ $part->id }}" {{ (string) old('participante_id', $sesion->participante_id ?? '') === (string) $part->id ? 'selected' : '' }}>
                    {{ $part->codigo }} — {{ $part->perfil }}
                </option>
            @endforeach
        </select>
        @error('participante_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text" id="participanteHelp">Solo se muestran los participantes asociados al plan seleccionado.</div>
    </div>

    <div class="col-md-6">
        <label for="tarea_id" class="form-label fw-semibold">Tarea a Evaluar <span class="text-danger">*</span></label>
        <select id="tarea_id" name="tarea_id" class="form-select @error('tarea_id') is-invalid @enderror" required>
            <option value="">Selecciona una tarea...</option>
            @foreach ($tareas as $t)
                <option value="{{ $t->id }}" {{ (string) old('tarea_id', $sesion->tarea_id ?? '') === (string) $t->id ? 'selected' : '' }}>
                    {{ $t->codigo }} — {{ $t->nombre }}
                </option>
            @endforeach
        </select>
        @error('tarea_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text" id="tareaHelp">Un participante no puede repetir la misma tarea en el mismo aplicativo.</div>
    </div>

    <div class="col-md-6">
        <label for="fecha_sesion" class="form-label fw-semibold">Fecha y Hora de la Sesión <span class="text-danger">*</span></label>
        <input type="datetime-local" id="fecha_sesion" name="fecha_sesion"
               value="{{ old('fecha_sesion', isset($sesion) && $sesion->fecha_sesion ? $sesion->fecha_sesion->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}"
               class="form-control @error('fecha_sesion') is-invalid @enderror" required>
        @error('fecha_sesion')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="moderador" class="form-label fw-semibold">Moderador</label>
        <input type="text" id="moderador" name="moderador"
               value="{{ old('moderador', $sesion->moderador ?? ($defaultModerador ?? Auth::user()->name)) }}"
               class="form-control @error('moderador') is-invalid @enderror"
               placeholder="Nombre del moderador">
        @error('moderador')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
<script>
(function () {
    const pruebaSelect = document.getElementById('prueba_id');
    const participanteSelect = document.getElementById('participante_id');
    const tareaSelect = document.getElementById('tarea_id');

    if (!pruebaSelect) return;

    pruebaSelect.addEventListener('change', async function () {
        const pruebaId = this.value;
        participanteSelect.innerHTML = '<option value="">Cargando participantes...</option>';
        tareaSelect.innerHTML = '<option value="">Cargando tareas...</option>';

        if (!pruebaId) {
            participanteSelect.innerHTML = '<option value="">Selecciona primero un plan de prueba...</option>';
            tareaSelect.innerHTML = '<option value="">Selecciona primero un plan de prueba...</option>';
            return;
        }

        try {
            const response = await fetch(`/pruebas/${pruebaId}/dependencias`, {
                headers: { 'Accept': 'application/json' }
            });
            const data = await response.json();

            participanteSelect.innerHTML = data.participantes.length
                ? '<option value="">Selecciona un participante...</option>'
                : '<option value="">Este plan no tiene participantes registrados</option>';
            data.participantes.forEach(p => {
                const opt = document.createElement('option');
                opt.value = p.id;
                opt.textContent = `${p.codigo} — ${p.perfil}`;
                participanteSelect.appendChild(opt);
            });

            tareaSelect.innerHTML = data.tareas.length
                ? '<option value="">Selecciona una tarea...</option>'
                : '<option value="">Este plan no tiene tareas registradas</option>';
            data.tareas.forEach(t => {
                const opt = document.createElement('option');
                opt.value = t.id;
                opt.textContent = `${t.codigo} — ${t.nombre}`;
                tareaSelect.appendChild(opt);
            });
        } catch (err) {
            participanteSelect.innerHTML = '<option value="">Error al cargar participantes</option>';
            tareaSelect.innerHTML = '<option value="">Error al cargar tareas</option>';
        }
    });
})();
</script>
@endpush
