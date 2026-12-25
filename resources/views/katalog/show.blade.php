@extends('layouts.app')
@section('title', $kos->nama_kos)

@section('content')
@php $fasilitas = array_filter(array_map('trim', explode(',', (string) $kos->fasilitas))); @endphp
<div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li><li class="breadcrumb-item active">{{ $kos->nama_kos }}</li></ol></nav>
    <div class="row g-4">
        <div class="col-lg-8">
            <img class="w-100 rounded-3 mb-3" style="aspect-ratio:16/9;object-fit:cover" src="{{ $kos->foto_url ?? asset('img/kamar-'.(($kos->id_kos % 4) + 1).'.svg') }}" alt="Ilustrasi kamar {{ $kos->nama_kos }}">
            <h1>{{ $kos->nama_kos }}</h1>
            <p class="text-muted mb-1">{{ $kos->alamat }}</p>
            <p><x-rating :nilai="$ulasan->avg('rating') ?? 0" /> <span class="text-muted">({{ $ulasan->count() }} ulasan) · {{ $kos->jumlah_kamar }} kamar</span></p>
            <h2>Tentang kos ini</h2>
            <p class="gk-article">{{ $kos->deskripsi }}</p>
            <h2>Fasilitas</h2>
            <div class="d-flex flex-wrap gap-2 mb-4">@foreach ($fasilitas as $f)<span class="badge rounded-pill gk-badge px-3 py-2">{{ $f }}</span>@endforeach</div>
            <h2>Ulasan penyewa</h2>
            @forelse ($ulasan as $u)
                <div class="border-bottom py-3">
                    <x-rating :nilai="$u->rating" /> <strong class="ms-1">{{ $u->pelanggan->nama_lengkap }}</strong>
                    <span class="text-muted small-caption">{{ $u->created_at->translatedFormat('d M Y') }}</span>
                    <p class="mb-0">{{ $u->komentar }}</p>
                </div>
            @empty
                <p class="text-muted">Belum ada ulasan.</p>
            @endforelse
        </div>

        <aside class="col-lg-4">
            <div class="card shadow-sm sticky-lg-top" style="top:84px;z-index:1">
                <div class="card-body">
                    <div class="mb-3"><span class="gk-price fs-4">@rupiah($kos->harga_per_bulan)</span><span class="text-muted">/bulan</span></div>
                    @guest
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk untuk menyewa</button>
                    @endguest
                    @role('pelanggan')
                        <form action="{{ route('pelanggan.sewa', $kos->id_kos) }}" method="POST" data-harga="{{ (int) $kos->harga_per_bulan }}" data-once>
                            @csrf
                            <x-input name="tanggal_mulai" label="Tanggal mulai" type="date" min="{{ now()->toDateString() }}" required />
                            <x-input name="durasi_bulan" label="Lama sewa (bulan)" type="number" value="1" min="1" max="24" required />
                            <x-input name="metode_pembayaran" label="Metode pembayaran" type="select" :options="['va' => 'Virtual account', 'ewallet' => 'E-wallet', 'qris' => 'QRIS']" />
                            <div class="bg-surface rounded p-3 d-flex justify-content-between mb-3"><span>Total</span><strong data-total>@rupiah($kos->harga_per_bulan)</strong></div>
                            <button class="btn btn-primary w-100" type="submit">Sewa & bayar</button>
                        </form>
                        <hr>
                        <div class="d-grid gap-2">
                            <a class="btn btn-outline-primary" href="{{ route('chat.index', ['lawan' => $kos->id_owner, 'kos' => $kos->id_kos]) }}">Chat pemilik</a>
                            <a class="btn btn-ghost" href="{{ route('laporan.index', ['kos' => $kos->id_kos, 'terlapor' => $kos->id_owner]) }}">Laporkan ke admin</a>
                        </div>
                    @endrole
                    @role('owner', 'admin')
                        <div class="alert alert-info mb-0">Penyewaan hanya tersedia untuk akun pelanggan.</div>
                    @endrole
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
