@extends('layouts.app')

@section('content')
<section class="gk-hero py-5">
    <div class="container">
        <h1>Cari kos yang pas, sewa tanpa bolak-balik.</h1>
        <p class="text-muted fs-6">Bandingkan harga dan fasilitas, tanya pemiliknya, lalu bayar dan simpan notanya di satu tempat.</p>
        <form class="card card-body shadow-sm flex-md-row gap-2" action="{{ route('katalog.index') }}" method="GET" role="search">
            <input class="form-control" type="search" name="q" placeholder="Mau tinggal di daerah mana?" aria-label="Area atau nama kos">
            <input class="form-control" type="number" name="harga_max" min="0" step="50000" placeholder="Harga maksimal per bulan" aria-label="Harga maksimal">
            <button class="btn btn-primary px-4 flex-shrink-0" type="submit">Cari kos</button>
        </form>
    </div>
</section>

<div class="container">
    <section class="mb-5" aria-labelledby="judulInfo">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 id="judulInfo" class="mb-0">Sebelum menyewa</h2>
            <div class="d-flex gap-2">
                <button class="btn btn-ghost btn-sm" data-scroll="strip" data-dir="-1" aria-label="Geser ke kiri">←</button>
                <button class="btn btn-ghost btn-sm" data-scroll="strip" data-dir="1" aria-label="Geser ke kanan">→</button>
            </div>
        </div>
        <div class="gk-scroller" id="strip">
            @foreach ([
                ['Tanya dulu lewat chat', 'Pastikan kamar masih kosong dan aturan kos cocok dengan Anda.', 'bg-success-subtle'],
                ['Cek total biaya', 'Harga per bulan dikali lama sewa tampil sebelum Anda membayar.', 'bg-warning-subtle'],
                ['Simpan nota', 'Setiap transaksi punya kode nota yang bisa dibuka lagi kapan saja.', 'bg-info-subtle'],
                ['Ada masalah? Lapor', 'Admin menanggapi laporan dan statusnya bisa Anda pantau.', 'bg-secondary-subtle'],
            ] as [$judul, $teks, $warna])
                <div class="gk-promo p-4 {{ $warna }}"><h3>{{ $judul }}</h3><p class="mb-0">{{ $teks }}</p></div>
            @endforeach
        </div>
    </section>

    <section class="mb-5" aria-labelledby="judulBaru">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div><h2 id="judulBaru" class="mb-0">Kos terbaru</h2><div class="text-muted">Sudah disetujui admin</div></div>
            <a class="fw-bold" href="{{ route('katalog.index') }}">Lihat semua →</a>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
            @forelse ($terbaru as $kos)
                <div class="col"><x-listing-card :kos="$kos" /></div>
            @empty
                <div class="col-12"><p class="text-muted">Belum ada kos yang tayang.</p></div>
            @endforelse
        </div>
    </section>

    <section class="card bg-surface mb-5">
        <div class="card-body p-4 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <div><h2 class="mb-1">Punya kamar kosong?</h2><div class="text-muted">Daftar sebagai pemilik, pasang listing, dan kelola pesanan dari satu dashboard.</div></div>
            @guest <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalAuth">Daftarkan kos Anda</button> @endguest
            @role('owner') <a class="btn btn-outline-primary" href="{{ route('owner.kos.index') }}">Kelola katalog</a> @endrole
        </div>
    </section>

    <section class="gk-article" aria-labelledby="judulCara">
        <h2 id="judulCara">Cara menyewa di GoleKost</h2>
        <ol>
            <li>Daftar atau masuk sebagai pelanggan.</li>
            <li>Pilih kos, tentukan tanggal mulai dan lama sewa.</li>
            <li>Selesaikan pembayaran (simulasi payment gateway).</li>
            <li>Tunggu pemilik menerima atau menolak pesanan Anda.</li>
            <li>Setelah pesanan diterima, Anda bisa memberi ulasan.</li>
        </ol>
        <p><a href="{{ route('bantuan') }}">Masih ada pertanyaan? Buka pusat bantuan.</a></p>
    </section>
</div>
@endsection
