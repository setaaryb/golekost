@extends('layouts.app')
@section('title', 'Katalog kos')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
        <div>
            <h1 class="h2 mb-1">Katalog kos</h1>
            <p class="text-muted mb-0 small">Temukan kos sesuai lokasi, anggaran, dan fasilitas yang Anda butuhkan.</p>
        </div>
        @if (request()->query()) <a class="small fw-bold" href="{{ route('katalog.index') }}">Reset filter</a> @endif
    </div>
    <button class="btn btn-ghost w-100 d-lg-none mb-3" data-bs-toggle="offcanvas" data-bs-target="#filter" aria-controls="filter">Filter &amp; urutkan</button>

    <div class="offcanvas-lg offcanvas-bottom gk-filter-sheet h-auto mb-lg-4" tabindex="-1" id="filter" aria-label="Filter katalog">
        <div class="offcanvas-header border-bottom">
            <span class="fw-bold">Filter &amp; urutkan</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filter" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-block p-3 p-lg-0 overflow-y-auto">
            <form class="gk-filter-bar p-3" action="{{ route('katalog.index') }}" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-lg-3"><label class="form-label" for="q">Nama atau alamat</label><input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Contoh: Melati, Sleman"></div>
                    <div class="col-6 col-lg-2"><label class="form-label" for="min">Harga min</label><input class="form-control" id="min" type="number" name="harga_min" min="0" step="50000" value="{{ request('harga_min') }}" placeholder="Rp0"></div>
                    <div class="col-6 col-lg-2"><label class="form-label" for="max">Harga maks</label><input class="form-control" id="max" type="number" name="harga_max" min="0" step="50000" value="{{ request('harga_max') }}" placeholder="Rp5.000.000"></div>
                    <div class="col-6 col-lg-2">
                        <label class="form-label" for="fas">Fasilitas</label>
                        <select class="form-select" id="fas" name="fasilitas">
                            <option value="">Semua</option>
                            @foreach (['WiFi', 'AC', 'Kamar mandi dalam', 'Parkir motor', 'Dapur'] as $f)<option @selected(request('fasilitas') === $f)>{{ $f }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-6 col-lg-2">
                        <label class="form-label" for="urut">Urutkan</label>
                        <select class="form-select" id="urut" name="urut">
                            @foreach (['terbaru' => 'Terbaru', 'termurah' => 'Termurah', 'termahal' => 'Termahal'] as $k => $t)<option value="{{ $k }}" @selected(request('urut') === $k)>{{ $t }}</option>@endforeach
                        </select>
                    </div>
                    <div class="col-12 col-lg-1"><button class="btn btn-primary w-100" type="submit">Set</button></div>
                </div>
            </form>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="fw-bold small">{{ method_exists($listings, 'total') ? $listings->total() : count($listings) }} kos ditemukan</span>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        @forelse ($listings as $kos)
            <div class="col"><x-listing-card :kos="$kos" /></div>
        @empty
            <div class="col-12">
                <div class="gk-empty text-center py-5 px-3">
                    <h2 class="h4 mb-2">Belum ada kos yang cocok</h2>
                    <p class="text-muted mb-3">Coba perlebar rentang harga atau ganti kata kunci.</p>
                    <a class="btn btn-outline-primary" href="{{ route('katalog.index') }}">Tampilkan semua</a>
                </div>
            </div>
        @endforelse
    </div>
    <x-pagination :data="$listings" />
</div>
@endsection
