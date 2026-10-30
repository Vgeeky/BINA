@props(['name', 'label', 'value' => null, 'required' => false, 'rows' => 3, 'hint' => null])
@php
    $key = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $id = str_replace('.', '_', $key);
@endphp
<div class="form-group">
    <label for="{{ $id }}" class="small font-weight-bold mb-1">{{ $label }}@if($required) <span class="text-danger">*</span>@endif</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @if($required) required @endif
              {{ $attributes->merge(['class' => 'form-control form-control-sm' . ($errors->has($key) ? ' is-invalid' : '')]) }}>{{ old($key, $value) }}</textarea>
    @if($hint)<small class="form-text text-muted">{{ $hint }}</small>@endif
    @error($key)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
