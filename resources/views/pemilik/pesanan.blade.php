@extends('layouts.dashboard')
@section('title', 'Pesanan masuk')
@section('subtitle', 'Saldo bertambah saat Anda menerima pesanan yang sudah lunas.')

@section('content')
<x-filter-tabs :opsi="['menunggu' => 'Menunggu', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak', 'selesai' => 'Selesai']" />
<div class="row row-cols-1 row-cols-xl-2 g-3">
    @forelse ($pesanan as $t)
        <div class="col"><div class="card h-100"><div class="card-body">
            <div class="d-flex justify-content-between"><strong>{{ $t->kode_nota }}</strong><x-status-badge :status="$t->status_pesanan" /></div>
            <h2 class="h6 mt-2 mb-1">{{ $t->kos->nama_kos }}</h2>
            <div>{{ $t->pelanggan->nama_lengkap }} · mulai {{ $t->tanggal_mulai->translatedFormat('d M Y') }} · {{ $t->durasi_bulan }} bulan</div>
            <div class="d-flex justify-content-between align-items-center mt-2"><span class="gk-price">@rupiah($t->total_harga)</span><x-status-badge :status="$t->status_pembayaran" /></div>
            @if ($t->status_pesanan === 'menunggu')
                <hr>
                @if ($t->status_pembayaran === 'lunas')
                    @foreach (['diterima' => ['Terima', 'btn-primary'], 'ditolak' => ['Tolak', 'btn-ghost']] as $nilai => [$label, $kelas])
                        <button class="btn {{ $kelas }} btn-sm" data-bs-toggle="modal" data-bs-target="#modalPesanan"
                            data-action="{{ route('owner.pesanan.update', $t->id_transaksi) }}" data-nama="{{ $label }} pesanan {{ $t->kode_nota }}?"
                            data-info="{{ $t->pelanggan->nama_lengkap }} — {{ $t->kos->nama_kos }}" data-status="{{ $nilai }}">{{ $label }}</button>
                    @endforeach
                @else
                    <span class="text-muted">Menunggu pembayaran pelanggan.</span>
                @endif
            @endif
        </div></div></div>
    @empty
        <div class="col-12"><p class="text-muted">Tidak ada pesanan.</p></div>
    @endforelse
</div>
<x-pagination :data="$pesanan" />
<x-modal-aksi id="modalPesanan" judul="Konfirmasi pesanan" tombol="Ya, lanjutkan">
    <input type="hidden" name="status_pesanan" data-input="status">
</x-modal-aksi>
@endsection
