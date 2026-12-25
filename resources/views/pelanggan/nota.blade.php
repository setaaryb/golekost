@extends('layouts.dashboard')
@section('title', 'Nota transaksi')
@section('actions')
    <button class="btn btn-ghost" onclick="window.print()">Cetak</button>
    @if (in_array($transaksi->status_pesanan, ['diterima', 'selesai']) && ! $sudahDiulas)
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalUlasan">Beri ulasan</button>
    @endif
@endsection

@section('content')
<div class="card" style="max-width:640px"><div class="card-body p-4">
    <div class="d-flex justify-content-between mb-3"><span class="gk-brand">GoleKost</span><strong>{{ $transaksi->kode_nota }}</strong></div>
    <table class="table mb-0"><tbody>
        @foreach ([
            'Tanggal transaksi' => $transaksi->created_at->translatedFormat('d M Y H:i'),
            'Penyewa' => $transaksi->pelanggan->nama_lengkap,
            'Kos' => $transaksi->kos->nama_kos,
            'Alamat' => $transaksi->kos->alamat,
            'Mulai sewa' => $transaksi->tanggal_mulai->translatedFormat('d M Y'),
            'Durasi' => $transaksi->durasi_bulan.' bulan',
            'Metode' => strtoupper($transaksi->metode_pembayaran),
            'Referensi gateway' => $transaksi->payment_gateway_ref,
        ] as $label => $isi)
            <tr><th class="text-muted fw-normal">{{ $label }}</th><td>{{ $isi }}</td></tr>
        @endforeach
        <tr><th class="text-muted fw-normal">Pembayaran</th><td><x-status-badge :status="$transaksi->status_pembayaran" /></td></tr>
        <tr><th class="text-muted fw-normal">Pesanan</th><td><x-status-badge :status="$transaksi->status_pesanan" /></td></tr>
        <tr><th>Total</th><td class="fw-bold fs-5">@rupiah($transaksi->total_harga)</td></tr>
    </tbody></table>
</div></div>

<div class="modal fade" id="modalUlasan" tabindex="-1" aria-labelledby="judulUlasan" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('pelanggan.ulasan.store', $transaksi->id_kos) }}" method="POST" data-once>
            @csrf
            <div class="modal-header"><h2 class="modal-title h5" id="judulUlasan">Ulas {{ $transaksi->kos->nama_kos }}</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button></div>
            <div class="modal-body">
                <x-input name="rating" label="Rating" type="select" :options="[5 => '★★★★★ Sangat baik', 4 => '★★★★ Baik', 3 => '★★★ Cukup', 2 => '★★ Kurang', 1 => '★ Buruk']" required />
                <x-input name="komentar" label="Komentar" type="textarea" maxlength="1000" required />
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Kirim ulasan</button></div>
        </form>
    </div>
</div>
@endsection

@if ($errors->hasAny(['rating', 'komentar']))
    @push('scripts')<script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance('#modalUlasan').show());</script>@endpush
@endif
