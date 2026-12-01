<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label fw-semibold">Nombre Completo <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $usuario->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" required>
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="email" class="form-label fw-semibold">Correo Electrónico <span class="text-danger">*</span></label>
        <input type="email" id="email" name="email" value="{{ old('email', $usuario->email ?? '') }}"
               class="form-control @error('email') is-invalid @enderror" required>
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="role" class="form-label fw-semibold">Rol <span class="text-danger">*</span></label>
        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
            @foreach ($roles as $key => $label)
                <option value="{{ $key }}" {{ old('role', $usuario->role ?? 'evaluator') === $key ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('role')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="password" class="form-label fw-semibold">
            Contraseña @if(!isset($usuario))<span class="text-danger">*</span>@else<span class="text-muted fw-normal">(Opcional)</span>@endif
        </label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               {{ !isset($usuario) ? 'required' : '' }}>
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="password_confirmation" class="form-label fw-semibold">Confirmar Contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control"
               {{ !isset($usuario) ? 'required' : '' }}>
    </div>
</div>
