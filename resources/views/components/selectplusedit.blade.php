<div>
    <label for="{{ $id }}" class="h3 mb-3 d-flex justify-content-between">
        {{ $label }}
        <button type="button" class="btn btn-outline-success btn-sm" id="add-{{ $id }}">+</button>
    </label>

    <div id="{{ $id }}-container">
        <!-- Mostrar selects para las asignaciones existentes -->
        @foreach($selected as $item)
            <div class="mb-4 select-wrapper d-flex align-items-center">
                <select name="{{ $id }}[]" class="form-control" required>
                    <option value="" disabled>Seleccione una opción</option>
                    @foreach($options as $option)
                        <option value="{{ $option->id }}" 
                                @if($option->id == $item->id) selected @endif>
                            @if($id === 'medicos')
                                {{ $option->nombres ?? 'Nombres no definidos' }} {{ $option->apellidos ?? 'Apellidos no definidos' }}
                            @else
                                {{ $option->nombre ?? 'Nombre no definido' }}
                            @endif
                        </option>
                    @endforeach
                </select>
                <button type="button" class="btn btn-outline-danger remove-btn ml-2">X</button>
            </div>
        @endforeach
    </div>
</div>


