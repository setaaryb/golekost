@props(['name', 'label', 'type' => 'text', 'value' => null, 'id' => null, 'show' => true, 'hint' => null, 'options' => null])
@php
    $id ??= 'f-'.$name;
    $invalid = $show && $errors->has($name);
    $isi = $show && $type !== 'password' ? old($name, $value) : $value;
@endphp
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-control'.($invalid ? ' is-invalid' : ''), 'rows' => 3]) }}>{{ $isi }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'form-select'.($invalid ? ' is-invalid' : '')]) }}>
            @foreach ($options as $k => $teks)<option value="{{ $k }}" @selected((string) $isi === (string) $k)>{{ $teks }}</option>@endforeach
        </select>
    @else
        <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $isi }}" {{ $attributes->merge(['class' => 'form-control'.($invalid ? ' is-invalid' : '')]) }}>
    @endif
    @if ($show) @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror @endif
    @if ($hint)<div class="form-text">{{ $hint }}</div>@endif
</div>
