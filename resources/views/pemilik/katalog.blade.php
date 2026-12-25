@extends('layouts.dashboard')
@section('title', 'Katalog saya')
@section('actions')
    @if (auth()->user()->status_akun === 'aktif')
        <a class="btn btn-primary" href="{{ route('owner.kos.create') }}">+ Tambah kos</a>
    @else
        <button class="btn btn-primary" disabled>+ Tambah kos</button>
    @endif
@endsection

@section('content')
<x-filter-tabs :opsi="['pending' => 'Menunggu persetujuan', 'aktif' => 'Aktif', 'ditolak' => 'Ditolak', 'nonaktif' => 'Nonaktif']" />
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Nama kos</th><th>Harga/bulan</th><th>Kamar</th><th>Status</th><th>Catatan admin</th><th>Diperbarui</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
        <tbody>
        @forelse ($listings as $k)
            <tr>
                <td><strong>{{ $k->nama_kos }}</strong><div class="small-caption text-muted">{{ $k->alamat }}</div></td>
                <td>@rupiah($k->harga_per_bulan)</td><td>{{ $k->jumlah_kamar }}</td>
                <td><x-status-badge :status="$k->status_listing" /></td>
                <td>{{ $k->catatan_admin ?: '—' }}</td>
                <td class="text-nowrap">{{ $k->updated_at->translatedFormat('d M Y') }}</td>
                <td><a class="btn btn-ghost btn-sm" href="{{ route('owner.kos.edit', $k->id_kos) }}">Edit</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada listing.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$listings" />
@endsection
