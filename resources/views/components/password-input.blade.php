@props(['name' => 'password', 'label' => 'Password', 'id', 'show' => true, 'autocomplete' => 'current-password'])
<div class="mb-3">
    <label class="form-label" for="{{ $id }}">{{ $label }}</label>
    <div class="d-flex align-items-center gap-2">
        <input type="password" id="{{ $id }}" name="{{ $name }}" class="form-control @if($show && $errors->has($name)) is-invalid @endif" autocomplete="{{ $autocomplete }}" minlength="8" required>
        <button type="button" class="btn btn-ghost btn-sm" data-toggle-password="{{ $id }}" aria-pressed="false" aria-controls="{{ $id }}">Lihat</button>
    </div>
    @if ($show) @error($name)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror @endif
</div>
