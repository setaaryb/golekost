@extends('layouts.app')
@section('title', $kos->nama_kos)

@section('content')
@php $fasilitas = array_filter(array_map('trim', explode(',', (string) $kos->fasilitas))); @endphp
<div class="container py-4">
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb small mb-0"><li class="breadcrumb-item"><a href="{{ route('katalog.index') }}">Katalog</a></li><li class="breadcrumb-item active">{{ $kos->nama_kos }}</li></ol></nav>
    <div class="row g-4">
        <div class="col-lg-8">
            <img class="w-100 rounded-3 mb-4 gk-detail-img" src="{{ $kos->foto_url ?? asset('img/kamar-'.(($kos->id_kos % 4) + 1).'.svg') }}" alt="Ilustrasi kamar {{ $kos->nama_kos }}">
            <h1 class="mb-1">{{ $kos->nama_kos }}</h1>
            <p class="text-muted mb-2">{{ $kos->alamat }}</p>
            <p class="mb-4"><x-rating :nilai="$ulasan->avg('rating') ?? 0" /> <span class="text-muted small">({{ $ulasan->count() }} ulasan) · {{ $kos->jumlah_kamar }} kamar tersedia</span></p>

            <section class="card card-body mb-4">
                <h2 class="h5 mb-2">Tentang kos ini</h2>
                <p class="gk-article mb-0 text-body-secondary">{{ $kos->deskripsi }}</p>
            </section>

            <section class="card card-body mb-4">
                <h2 class="h5 mb-3">Fasilitas</h2>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($fasilitas as $f)
                        <span class="badge rounded-pill gk-badge px-3 py-2">{{ $f }}</span>
                    @endforeach
                </div>
            </section>

            <section class="card card-body">
                <h2 class="h5 mb-3">Ulasan penyewa</h2>
                @forelse ($ulasan as $u)
                    <div class="@if(!$loop->last) border-bottom pb-3 mb-3 @endif">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <x-rating :nilai="$u->rating" />
                            <strong>{{ $u->pelanggan->nama_lengkap }}</strong>
                            <span class="text-muted small-caption">· {{ $u->created_at->translatedFormat('d M Y') }}</span>
                        </div>
                        <p class="mb-0 text-body-secondary">{{ $u->komentar }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada ulasan untuk kos ini.</p>
                @endforelse
            </section>
        </div>

        <aside class="col-lg-4">
            <div class="card gk-booking-card sticky-lg-top">
                <div class="card-body p-4">
                    <div class="mb-3 pb-3 border-bottom d-flex align-items-baseline gap-1">
                        <span class="gk-price fs-3">@rupiah($kos->harga_per_bulan)</span>
                        <span class="text-muted small">/bulan</span>
                    </div>
                    @guest
                        <button class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk untuk menyewa</button>
                    @endguest
                    @role('pelanggan')
                        <form action="{{ route('pelanggan.sewa', $kos->id_kos) }}" method="POST" data-harga="{{ (int) $kos->harga_per_bulan }}" data-once>
                            @csrf
                            <x-input name="tanggal_mulai" label="Tanggal mulai" type="date" min="{{ now()->toDateString() }}" required />
                            <x-input name="durasi_bulan" label="Lama sewa (bulan)" type="number" value="1" min="1" max="24" required />
                            <x-input name="metode_pembayaran" label="Metode pembayaran" type="select" :options="['va' => 'Virtual account', 'ewallet' => 'E-wallet', 'qris' => 'QRIS']" />
                            <div class="bg-surface border rounded-3 p-3 d-flex justify-content-between align-items-center mb-3">
                                <span class="text-muted small fw-semibold">Total biaya</span>
                                <strong class="gk-price" data-total>@rupiah($kos->harga_per_bulan)</strong>
                            </div>
                            <button class="btn btn-primary w-100" type="submit">Sewa &amp; bayar</button>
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
