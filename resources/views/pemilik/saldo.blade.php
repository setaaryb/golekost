@extends('layouts.dashboard')
@section('title', 'Saldo & penarikan')

@section('content')
@php $u = auth()->user(); $boleh = $u->status_akun === 'aktif' && $u->saldo > 0; @endphp
<div class="row g-3 mb-4">
    <div class="col-lg-4"><x-stat-card label="Saldo tersedia">@rupiah($u->saldo)</x-stat-card></div>
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h2 class="h5">Tarik saldo</h2>
        <form action="{{ route('owner.saldo.tarik') }}" method="POST" data-once>
            @csrf
            <x-input name="jumlah_tarik" label="Jumlah penarikan (Rp)" type="number" min="1" max="{{ (int) $u->saldo }}" :disabled="! $boleh" required />
            <div class="row">
                <div class="col-sm-6"><x-input name="bank_tujuan" label="Bank tujuan" :value="$u->nama_bank" readonly /></div>
                <div class="col-sm-6"><x-input name="no_rekening" label="Nomor rekening" :value="$u->no_rekening" readonly /></div>
            </div>
            <button class="btn btn-primary" type="submit" @disabled(! $boleh)>Ajukan penarikan</button>
        </form>
    </div></div></div>
</div>
<h2 class="h5">Riwayat penarikan</h2>
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Nota</th><th>Tanggal</th><th>Tujuan</th><th class="text-end">Jumlah</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
        <tbody>
        @forelse ($penarikan as $p)
            <tr><td class="fw-bold">{{ $p->kode_nota }}</td><td class="text-nowrap">{{ $p->created_at->translatedFormat('d M Y') }}</td><td>{{ $p->bank_tujuan }} · {{ $p->no_rekening }}</td><td class="text-end">@rupiah($p->jumlah_tarik)</td><td><x-status-badge :status="$p->status_penarikan" /></td><td><a class="btn btn-ghost btn-sm" href="{{ route('owner.saldo.nota', $p->id_penarikan) }}">Nota</a></td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada penarikan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$penarikan" />
@endsection
