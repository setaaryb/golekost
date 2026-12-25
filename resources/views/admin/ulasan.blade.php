@extends('layouts.dashboard')
@section('title', 'Moderasi ulasan')

@section('content')
<x-filter-tabs :opsi="['tampil' => 'Tampil', 'disembunyikan' => 'Disembunyikan']" />
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Kos</th><th>Pelanggan</th><th>Rating</th><th>Komentar</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
        <tbody>
        @forelse ($ulasan as $u)
            <tr><td>{{ $u->kos->nama_kos }}</td><td>{{ $u->pelanggan->nama_lengkap }}</td><td class="text-nowrap"><x-rating :nilai="$u->rating" /></td><td>{{ $u->komentar }}</td><td><x-status-badge :status="$u->status_ulasan" /></td>
                <td><form action="{{ route('admin.ulasan.toggle', $u->id_ulasan) }}" method="POST" data-once>
                    @csrf @method('PATCH')
                    <button class="btn btn-ghost btn-sm" type="submit">{{ $u->status_ulasan === 'tampil' ? 'Sembunyikan' : 'Tampilkan' }}</button>
                </form></td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada ulasan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$ulasan" />
@endsection
