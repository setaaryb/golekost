@props(['kos'])
@php
    $fasilitas = is_array($kos->fasilitas) ? $kos->fasilitas : array_filter(array_map('trim', explode(',', (string) $kos->fasilitas)));
    $foto = $kos->foto_url ?? asset('img/kamar-'.(($kos->id_kos % 4) + 1).'.svg');
@endphp
<article class="card gk-listing h-100 position-relative">
    <div class="gk-listing-media">
        <img src="{{ $foto }}" alt="Ilustrasi kamar {{ $kos->nama_kos }}" loading="lazy">
    </div>
    <div class="card-body p-3 d-flex flex-column">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-2">
            <span class="badge rounded-pill gk-badge">{{ $kos->jumlah_kamar }} kamar</span>
            @if ($kos->rating_rata ?? null)
                <span class="small-caption fw-bold"><span class="gk-stars" aria-hidden="true">★</span> {{ number_format($kos->rating_rata, 1, ',', '.') }}</span>
            @endif
        </div>
        <h3 class="mb-1 text-truncate"><a class="stretched-link text-reset" href="{{ route('katalog.show', $kos->id_kos) }}">{{ $kos->nama_kos }}</a></h3>
        <div class="text-truncate small text-body-secondary">{{ $kos->alamat }}</div>
        <div class="text-muted small-caption text-truncate mb-3">{{ implode(' · ', $fasilitas) }}</div>
        <div class="mt-auto pt-2 border-top d-flex align-items-baseline gap-1">
            <span class="gk-price">@rupiah($kos->harga_per_bulan)</span>
            <span class="text-muted small-caption">/bulan</span>
        </div>
    </div>
</article>
