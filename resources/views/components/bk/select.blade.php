@props(['name', 'label', 'options' => [], 'value' => null, 'required' => false, 'placeholder' => '— Pilih —', 'hint' => null])
@php
    $key = rtrim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $id = str_replace('.', '_', $key);
    $current = (string) old($key, $value);
@endphp
<div class="form-group">
    <label for="{{ $id }}" class="small font-weight-bold mb-1">{{ $label }}@if($required) <span class="text-danger">*</span>@endif</label>
    <select id="{{ $id }}" name="{{ $name }}" @if($required) required @endif
            {{ $attributes->merge(['class' => 'custom-select custom-select-sm' . ($errors->has($key) ? ' is-invalid' : '')]) }}>
        @if($placeholder !== null)<option value="">{{ $placeholder }}</option>@endif
        @foreach($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected((string) $optValue === $current)>{{ $optLabel }}</option>
        @endforeach
    </select>
    @if($hint)<small class="form-text text-muted">{{ $hint }}</small>@endif
    @error($key)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
</div>
