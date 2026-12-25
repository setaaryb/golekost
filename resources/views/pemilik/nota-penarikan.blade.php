@extends('layouts.dashboard')
@section('title', 'Nota penarikan')
@section('actions') <button class="btn btn-ghost" onclick="window.print()">Cetak</button> <a class="btn btn-primary" href="{{ route('owner.saldo') }}">Kembali</a> @endsection

@section('content')
<div class="card" style="max-width:560px"><div class="card-body p-4">
    <div class="d-flex justify-content-between mb-3"><span class="gk-brand">GoleKost</span><strong>{{ $penarikan->kode_nota }}</strong></div>
    <dl class="row mb-0">
        <dt class="col-5">Tanggal</dt><dd class="col-7">{{ $penarikan->created_at->translatedFormat('d M Y H:i') }}</dd>
        <dt class="col-5">Pemilik</dt><dd class="col-7">{{ auth()->user()->nama_lengkap }}</dd>
        <dt class="col-5">Tujuan</dt><dd class="col-7">{{ $penarikan->bank_tujuan }} · {{ $penarikan->no_rekening }}</dd>
        <dt class="col-5">Jumlah</dt><dd class="col-7 gk-price">@rupiah($penarikan->jumlah_tarik)</dd>
        <dt class="col-5">Status</dt><dd class="col-7"><x-status-badge :status="$penarikan->status_penarikan" /></dd>
    </dl>
</div></div>
@endsection
