<div class="mb-4">
    <label for="{{ $id }}" class="h3 mb-3">{{ $label }}</label>
    <div class="input-group">
        <span class="input-group-text">
            <i class="bi bi-calendar"></i> <!-- Ícono de calendario (Bootstrap Icons) -->
        </span>
        <input 
            type="date" 
            class="form-control" 
            id="{{ $id }}" 
            name="{{ $id }}"
            value="{{ $value ?? $defaultValue ?? '' }}" 
            @if ($minDate) min="{{ $minDate }}" @endif 
            @if ($maxDate) max="{{ $maxDate }}" @endif 
            {{ $attributes }}
        >
    </div>
    @error($id)  <!-- Ahora 'name' y 'id' son iguales -->
        <div class="text-danger mt-1 small">{{ $message }}</div>
    @enderror
</div>
