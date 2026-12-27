@extends('layouts.app')
@section('title', 'Pusat bantuan')

@section('content')
@php
$faq = [
    'penyewa' => ['Pelanggan', 'Cari, sewa, bayar, dan ulas', [
        ['Apakah harus masuk untuk melihat katalog?', 'Tidak. Katalog aktif bisa dilihat siapa saja. Anda perlu masuk untuk menyewa, chat, atau melapor.'],
        ['Bagaimana urutan menyewa kos?', 'Pilih kos, isi tanggal mulai dan lama sewa, lalu selesaikan pembayaran. Setelah lunas, pesanan menunggu jawaban pemilik.'],
        ['Di mana saya menemukan nota?', 'Buka Riwayat transaksi di dashboard, lalu pilih Lihat nota.'],
        ['Kapan saya bisa memberi ulasan?', 'Setelah pesanan diterima atau selesai, dari halaman nota.'],
    ]],
    'pemilik' => ['Pemilik Properti', 'Listing, pesanan, dan saldo', [
        ['Mengapa akun saya masih pending?', 'Admin memeriksa nama bank dan nomor rekening lebih dulu. Hasil dan catatannya tampil di dashboard Anda.'],
        ['Mengapa listing hilang setelah saya edit?', 'Setiap perubahan mengembalikan status listing ke pending sampai disetujui admin lagi.'],
        ['Kapan saldo bertambah?', 'Saat Anda menerima pesanan yang pembayarannya sudah lunas.'],
        ['Berapa yang bisa ditarik?', 'Lebih dari nol dan tidak melebihi saldo Anda saat ini.'],
    ]],
    'akun' => ['Akun & Keamanan', 'Data diri dan status akun', [
        ['Apa arti status diblokir?', 'Akun tidak bisa digunakan. Alasannya tercatat pada catatan moderasi.'],
        ['Bagaimana menjaga akun tetap aman?', 'Gunakan password minimal 8 karakter yang tidak dipakai di situs lain, dan jangan bagikan ke siapa pun.'],
    ]],
    'laporan' => ['Transaksi & Laporan', 'Pembayaran bermasalah dan aduan', [
        ['Apa arti status pembayaran kadaluarsa?', 'Batas waktu pembayaran terlewat. Buat pesanan baru bila masih ingin menyewa.'],
        ['Bagaimana memantau laporan saya?', 'Menu Lapor admin menampilkan status terbuka, diproses, atau selesai beserta tanggapan admin.'],
    ]],
];
@endphp
<div class="container py-5">
    <div class="text-center mx-auto mb-5" style="max-width:600px">
        <h1 class="display-6 fw-bold mb-2">Halo, apa yang bisa kami bantu?</h1>
        <p class="text-muted mb-4">Cari jawaban cepat seputar penyewaan, pembayaran, pengelolaan kos, dan laporan.</p>
        <form class="d-flex gap-2 mx-auto" style="max-width:480px" role="search">
            <input class="form-control" id="faqSearch" type="search" placeholder="Ketik kata kunci, mis. saldo" aria-label="Cari di pusat bantuan">
            <button class="btn btn-primary px-4 flex-shrink-0" type="submit">Cari</button>
        </form>
    </div>
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 mb-5">
        @foreach ($faq as $slug => [$judul, $ringkas])
            <div class="col"><a class="gk-tile" href="#faq-{{ $slug }}"><h2 class="h6 mb-1">{{ $judul }}</h2><span class="text-muted small">{{ $ringkas }}</span></a></div>
        @endforeach
    </div>
    <div id="faq" class="gk-article mx-auto">
        @foreach ($faq as $slug => [$judul, , $daftar])
            <section class="mb-4" id="faq-{{ $slug }}" data-faq-group style="scroll-margin-top:90px">
                <h2 class="h5 mb-3">{{ $judul }}</h2>
                <div class="accordion">
                    @foreach ($daftar as $i => [$tanya, $jawab])
                        <div class="accordion-item" data-faq>
                            <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#j-{{ $slug.$i }}" aria-expanded="false">{{ $tanya }}</button></h3>
                            <div class="accordion-collapse collapse" id="j-{{ $slug.$i }}"><div class="accordion-body">{{ $jawab }}</div></div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
        <p id="faqEmpty" class="gk-empty text-center p-4 text-muted d-none" role="status">Tidak ada jawaban yang cocok. Masuk lalu kirim laporan ke admin.</p>
    </div>
</div>
@endsection
