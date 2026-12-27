@extends('layouts.dashboard')
@section('title', 'Pembayaran')
@section('subtitle', 'Simulasi payment gateway — tidak ada uang sungguhan yang ditarik.')

@section('content')
<div class="card" style="max-width:560px"><div class="card-body p-3 p-sm-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2"><strong>{{ $transaksi->kode_nota }}</strong><x-status-badge :status="$transaksi->status_pembayaran" /></div>
    <hr>
    <dl class="row mb-3">
        <dt class="col-5">Kos</dt><dd class="col-7 text-break">{{ $transaksi->kos->nama_kos }}</dd>
        <dt class="col-5">Mulai</dt><dd class="col-7">{{ $transaksi->tanggal_mulai->translatedFormat('d M Y') }}, {{ $transaksi->durasi_bulan }} bulan</dd>
        <dt class="col-5">Metode</dt><dd class="col-7 text-uppercase">{{ $transaksi->metode_pembayaran }}</dd>
        <dt class="col-5">Referensi</dt><dd class="col-7 text-break">{{ $transaksi->payment_gateway_ref }}</dd>
    </dl>
    <div class="bg-surface rounded p-3 d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><span>Total tagihan</span><strong class="fs-5">@rupiah($transaksi->total_harga)</strong></div>
    @if ($transaksi->status_pembayaran === 'pending')
        <form action="{{ route('pelanggan.bayar.proses', $transaksi->id_transaksi) }}" method="POST" class="d-flex flex-column flex-sm-row gap-2" data-once>
            @csrf
            {{-- tombol dinonaktifkan sesaat setelah kirim, sehingga name/value tetap ikut terkirim --}}
            <button class="btn btn-primary flex-grow-1" name="hasil" value="lunas">Simulasikan berhasil</button>
            <button class="btn btn-ghost" name="hasil" value="gagal">Simulasikan gagal</button>
        </form>
    @else
        <a class="btn btn-primary w-100" href="{{ route('pelanggan.nota', $transaksi->id_transaksi) }}">Lihat nota</a>
    @endif
</div></div>
@endsection
