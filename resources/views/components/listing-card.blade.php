@props(['kos'])
@php
    $fasilitas = is_array($kos->fasilitas) ? $kos->fasilitas : array_filter(array_map('trim', explode(',', (string) $kos->fasilitas)));
    $foto = $kos->foto_url ?? asset('img/kamar-'.(($kos->id_kos % 4) + 1).'.svg');
@endphp
<article class="card gk-listing h-100 position-relative">
    <img src="{{ $foto }}" alt="Ilustrasi kamar {{ $kos->nama_kos }}" loading="lazy">
    <div class="card-body p-3 d-flex flex-column">
        <div class="d-flex flex-wrap gap-2 align-items-center mb-2">
            <span class="badge gk-badge">{{ $kos->jumlah_kamar }} kamar</span>
            @if ($kos->rating_rata ?? null)
                <span class="small-caption"><span class="gk-stars" aria-hidden="true">★</span> {{ number_format($kos->rating_rata, 1, ',', '.') }}</span>
            @endif
        </div>
        <h3 class="mb-1 text-truncate"><a class="stretched-link text-reset" href="{{ route('katalog.show', $kos->id_kos) }}">{{ $kos->nama_kos }}</a></h3>
        <div class="text-truncate">{{ $kos->alamat }}</div>
        <div class="text-muted small-caption text-truncate mb-2">{{ implode(' · ', $fasilitas) }}</div>
        <div class="mt-auto"><span class="gk-price">@rupiah($kos->harga_per_bulan)</span><span class="text-muted">/bulan</span></div>
    </div>
</article>
