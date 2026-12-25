@props(['opsi', 'param' => 'status'])
<ul class="nav nav-tabs mb-3 flex-nowrap overflow-auto">
    @foreach (['' => 'Semua'] + $opsi as $nilai => $label)
        <li class="nav-item"><a class="nav-link text-nowrap @if(request($param, '') === $nilai) active @endif" href="{{ request()->fullUrlWithQuery([$param => $nilai ?: null, 'page' => null]) }}">{{ $label }}</a></li>
    @endforeach
</ul>
