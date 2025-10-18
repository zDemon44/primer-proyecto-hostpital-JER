<div class="mb-4">
    <label for="{{ $id }}" class="h3 mb-3">{{ $label }}</label>
    <textarea 
        name="{{ $id }}" 
        id="{{ $id }}" 
        class="form-control" 
        placeholder="{{ $placeholder }}" 
        rows="5" 
        required>{{ isset($value) ? $value : '' }}</textarea>
</div>
