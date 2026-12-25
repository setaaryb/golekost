@props(['label', 'href' => null])
<div class="card gk-stat h-100">
    <div class="card-body position-relative">
        <div class="text-muted">{{ $label }}</div>
        <div class="value">{{ $slot }}</div>
        @if ($href)<a class="stretched-link small-caption" href="{{ $href }}">Lihat detail →</a>@endif
    </div>
</div>
