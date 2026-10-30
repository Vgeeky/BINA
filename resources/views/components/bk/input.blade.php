@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'hint' => null, 'list' => null])
@php
    $key = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $id = str_replace('.', '_', $key);
@endphp
<div class="form-group">
    <label for="{{ $id }}" class="small font-weight-bold mb-1">{{ $label }}@if($required) <span class="text-danger">*</span>@endif</label>
    <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($key, $value) }}"
           @if($required) required @endif @if($list) list="{{ $list }}" @endif
           {{ $attributes->merge(['class' => 'form-control form-control-sm' . ($errors->has($key) ? ' is-invalid' : '')]) }}>
    @if($hint)<small class="form-text text-muted">{{ $hint }}</small>@endif
    @error($key)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
