@extends('layouts.app')

@section('content')
<section class="gk-hero py-4 py-lg-5 mb-4 mb-lg-5">
    <div class="container py-lg-3">
        <h1 class="mb-2 mb-lg-3" style="max-width:18ch">Cari kos yang pas, sewa tanpa bolak-balik.</h1>
        <p class="text-muted fs-6 mb-4" style="max-width:58ch">Bandingkan harga dan fasilitas, tanya pemiliknya, lalu bayar dan simpan notanya di satu tempat.</p>
        <form class="gk-hero-search p-2 p-md-3 d-flex flex-column flex-md-row gap-2" action="{{ route('katalog.index') }}" method="GET" role="search">
            <input class="form-control border-0 bg-surface" type="search" name="q" placeholder="Mau tinggal di daerah mana?" aria-label="Area atau nama kos">
            <input class="form-control border-0 bg-surface gk-hero-price" type="number" name="harga_max" min="0" step="50000" placeholder="Harga maksimal per bulan" aria-label="Harga maksimal">
            <button class="btn btn-primary px-4 flex-shrink-0" type="submit">Cari kos</button>
        </form>
    </div>
</section>

<div class="container">
    <section class="mb-4 mb-lg-5" aria-labelledby="judulInfo">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 id="judulInfo" class="mb-0">Sebelum menyewa</h2>
                <div class="text-muted small">Tips singkat agar transaksi sewa makin aman</div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-ghost btn-icon" data-scroll="strip" data-dir="-1" aria-label="Geser ke kiri">←</button>
                <button class="btn btn-ghost btn-icon" data-scroll="strip" data-dir="1" aria-label="Geser ke kanan">→</button>
            </div>
        </div>
        <div class="gk-scroller" id="strip">
            @foreach ([
                ['01', 'Tanya dulu lewat chat', 'Pastikan kamar masih kosong dan aturan kos cocok dengan Anda.', 'bg-success-subtle'],
                ['02', 'Cek total biaya', 'Harga per bulan dikali lama sewa tampil sebelum Anda membayar.', 'bg-warning-subtle'],
                ['03', 'Simpan nota', 'Setiap transaksi punya kode nota yang bisa dibuka lagi kapan saja.', 'bg-info-subtle'],
                ['04', 'Ada masalah? Lapor', 'Admin menanggapi laporan dan statusnya bisa Anda pantau.', 'bg-secondary-subtle'],
            ] as [$nomor, $judul, $teks, $warna])
                <div class="gk-promo p-4 {{ $warna }}">
                    <div>
                        <span class="gk-promo-step">{{ $nomor }}</span>
                        <h3 class="mb-1">{{ $judul }}</h3>
                    </div>
                    <p class="mb-0 text-body-secondary">{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="mb-4 mb-lg-5" aria-labelledby="judulBaru">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <div><h2 id="judulBaru" class="mb-0">Kos terbaru</h2><div class="text-muted small">Sudah disetujui admin</div></div>
            <a class="fw-bold small" href="{{ route('katalog.index') }}">Lihat semua →</a>
        </div>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
            @forelse ($terbaru as $kos)
                <div class="col"><x-listing-card :kos="$kos" /></div>
            @empty
                <div class="col-12">
                    <div class="gk-empty text-center py-5 px-3">
                        <h3 class="mb-1">Belum ada kos yang tayang</h3>
                        <p class="text-muted mb-0">Listing kos yang telah disetujui admin akan muncul di sini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </section>

    <section class="card gk-cta-banner mb-4 mb-lg-5">
        <div class="card-body p-4 p-lg-5 d-flex flex-wrap gap-3 justify-content-between align-items-center">
            <div style="max-width:56ch">
                <h2 class="mb-1">Punya kamar kosong?</h2>
                <div class="text-muted">Daftar sebagai pemilik, pasang listing, dan kelola pesanan dari satu dashboard.</div>
            </div>
            @guest <button class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#modalAuth">Daftarkan kos Anda</button> @endguest
            @role('owner') <a class="btn btn-primary px-4" href="{{ route('owner.kos.index') }}">Kelola katalog</a> @endrole
        </div>
    </section>

    <section class="mb-3" aria-labelledby="judulCara">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
            <div>
                <h2 id="judulCara" class="mb-0">Cara menyewa di GoleKost</h2>
                <div class="text-muted small">Lima langkah mudah dari memilih hingga mengulas kos</div>
            </div>
            <a class="fw-bold small" href="{{ route('bantuan') }}">Buka pusat bantuan →</a>
        </div>
        <ol class="gk-steps">
            @foreach ([
                ['1', 'Daftar atau masuk sebagai pelanggan.'],
                ['2', 'Pilih kos, tentukan tanggal mulai dan lama sewa.'],
                ['3', 'Selesaikan pembayaran (simulasi payment gateway).'],
                ['4', 'Tunggu pemilik menerima atau menolak pesanan Anda.'],
                ['5', 'Setelah pesanan diterima, Anda bisa memberi ulasan.'],
            ] as [$n, $langkah])
                <li class="gk-step-item">
                    <span class="gk-step-num">{{ $n }}</span>
                    <span>{{ $langkah }}</span>
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
