<div>
    <label for="{{ $id }}" class="h3 mb-3 d-flex justify-content-between">
        {{ $label }}
        <button type="button" class="btn btn-outline-success btn-sm" id="add-{{ $id }}">+</button>
    </label>

    <div id="{{ $id }}-container">
        <!-- Select inicial que no puede eliminarse -->
        <div class="mb-4 select-wrapper d-flex align-items-center">
            <select name="{{ $id }}[]" id="{{ $id }}" class="form-control">
                <option value="" disabled selected>Seleccione una opción</option>
                @foreach($options as $option)
                    <option value="{{ $option['id'] }}">{{ $option['nombre'] }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>



























