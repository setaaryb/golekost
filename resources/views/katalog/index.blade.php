@extends('layouts.app')
@section('title', 'Katalog kos')

@section('content')
<div class="container">
    <h1 class="h2">Katalog kos</h1>
    <button class="btn btn-ghost w-100 d-lg-none mb-3" data-bs-toggle="offcanvas" data-bs-target="#filter" aria-controls="filter">Filter & urutkan</button>

    <div class="offcanvas-lg offcanvas-bottom h-auto mb-lg-3" tabindex="-1" id="filter" aria-label="Filter katalog">
        <div class="offcanvas-header">
            <span class="fw-bold">Filter & urutkan</span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filter" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-block">
            <form class="bg-surface border rounded-3 p-3" action="{{ route('katalog.index') }}" method="GET">
                <div class="row g-2 align-items-end">
                    <div class="col-12 col-lg-3"><label class="form-label" for="q">Nama atau alamat</label><input class="form-control" id="q" name="q" value="{{ request('q') }}"></div>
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

    <div class="d-flex justify-content-between mb-2">
        <span class="fw-bold">{{ method_exists($listings, 'total') ? $listings->total() : count($listings) }} kos ditemukan</span>
        @if (request()->query()) <a href="{{ route('katalog.index') }}">Hapus filter</a> @endif
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        @forelse ($listings as $kos)
            <div class="col"><x-listing-card :kos="$kos" /></div>
        @empty
            <div class="col-12 text-center py-5">
                <h2>Belum ada kos yang cocok</h2>
                <p class="text-muted">Coba perlebar rentang harga atau ganti kata kunci.</p>
                <a class="btn btn-outline-primary" href="{{ route('katalog.index') }}">Tampilkan semua</a>
            </div>
        @endforelse
    </div>
    <x-pagination :data="$listings" />
</div>
@endsection
