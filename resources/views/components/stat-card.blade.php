@props(['label', 'href' => null])
<div class="card gk-stat h-100">
    <div class="card-body p-3 p-lg-4 position-relative d-flex flex-column">
        <div class="text-muted small fw-semibold">{{ $label }}</div>
        <div class="value">{{ $slot }}</div>
        @if ($href)<a class="stretched-link small-caption fw-bold mt-auto pt-2" href="{{ $href }}">Lihat detail →</a>@endif
    </div>
</div>
