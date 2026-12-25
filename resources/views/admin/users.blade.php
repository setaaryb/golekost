@extends('layouts.dashboard')
@section('title', 'Data pengguna')

@section('content')
<form class="d-flex gap-2 gk-search mb-3" method="GET" action="{{ route('admin.users') }}">
    <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email" aria-label="Cari pengguna"><button class="btn btn-primary">Cari</button>
</form>
<x-filter-tabs param="role" :opsi="['pelanggan' => 'Pelanggan', 'owner' => 'Pemilik']" />
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Status</th><th>Catatan</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
        <tbody>
        @forelse ($users as $u)
            <tr><td class="fw-bold">{{ $u->nama_lengkap }}</td><td>{{ $u->email }}</td><td>{{ ucfirst($u->role) }}</td><td><x-status-badge :status="$u->status_akun" /></td><td>{{ $u->catatan_moderasi ?: '—' }}</td>
                <td>
                    @if (in_array($u->status_akun, ['aktif', 'diblokir']) && $u->role !== 'admin')
                        @php $baru = $u->status_akun === 'aktif' ? 'diblokir' : 'aktif'; @endphp
                        <button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#modalUser" data-action="{{ route('admin.users.moderasi', $u->id_user) }}" data-nama="{{ $u->nama_lengkap }}" data-info="{{ $u->email }}" data-opsi="{{ $baru }}">{{ $baru === 'diblokir' ? 'Blokir' : 'Aktifkan' }}</button>
                    @endif
                </td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Pengguna tidak ditemukan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$users" />
<x-modal-aksi id="modalUser" judul="Moderasi pengguna">
    <label class="form-label" for="u-status">Status baru</label>
    <select class="form-select mb-3" id="u-status" name="status_akun" data-options data-old="{{ old('status_akun') }}" required></select>
    <label class="form-label" for="u-catatan">Catatan moderasi</label>
    <textarea class="form-control @error('catatan_moderasi') is-invalid @enderror" id="u-catatan" name="catatan_moderasi" rows="3" placeholder="Wajib diisi bila diblokir">{{ old('catatan_moderasi') }}</textarea>
    @error('catatan_moderasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</x-modal-aksi>
@endsection
