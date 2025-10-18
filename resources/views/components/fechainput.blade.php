<!-- FechaInput.blade.php -->
<div class="mb-3">
    <label for="{{$id}}" class="h3 mb-3">{{ $label ?? '' }}</label>
     <!-- Aquí se muestra el texto, por defecto será M3 -->
    <input type="date" class="form-control" id="{{$id}}" name="{{$id}}" value="{{ $value ?? '' }}" required>
</div>



