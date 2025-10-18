<div class="mb-4">
    <label for="{{$id}}" class="h3 mb-3">{{$label}}</label>
    <select name="{{ $id }}" id="{{ $id }}" class="form-control">
        @foreach ($options as $optionValue => $optionText)
            <option value="{{ $optionValue }}" {{ $optionValue == old($id, $value ?? '') ? 'selected' : '' }}>
                {{ $optionText }}
            </option>
        @endforeach
    </select>
</div>