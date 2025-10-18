<div class="mb-4">
    <label for="{{$id}}" class="h3 mb-3">{{$label}}</label>
    <input type="text" name="{{$id}}" value="{{ isset($value) ? $value : '' }}" id="{{ $id }}" class="form-control" placeholder="{{ $placeholder }}" required>
</div>