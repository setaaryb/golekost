@extends('layouts.dashboard')
@section('title', 'Validasi akun pemilik')
@section('subtitle', 'Cocokkan nama pemilik dengan data rekening sebelum mengaktifkan.')

@section('content')
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Pemilik</th><th>Kontak</th><th>Bank</th><th>No. rekening</th><th>Daftar</th><th>Status</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
        <tbody>
        @forelse ($pemilik as $u)
            <tr><td class="fw-bold">{{ $u->nama_lengkap }}</td><td>{{ $u->email }}<div class="small-caption text-muted">{{ $u->no_hp }}</div></td><td>{{ $u->nama_bank }}</td><td>{{ $u->no_rekening }}</td>
                <td class="text-nowrap">{{ $u->created_at->translatedFormat('d M Y') }}</td><td><x-status-badge :status="$u->status_akun" /></td>
                <td><button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalValidasi" data-action="{{ route('admin.pemilik.validasi', $u->id_user) }}" data-nama="{{ $u->nama_lengkap }}" data-info="{{ $u->nama_bank }} · {{ $u->no_rekening }}" data-opsi="aktif,ditolak">Periksa</button></td></tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada akun yang menunggu.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$pemilik" />
<x-modal-aksi id="modalValidasi" judul="Validasi akun">
    <label class="form-label" for="v-status">Keputusan</label>
    <select class="form-select mb-3" id="v-status" name="status_akun" data-options data-old="{{ old('status_akun') }}" required></select>
    <label class="form-label" for="v-catatan">Catatan moderasi</label>
    <textarea class="form-control @error('catatan_moderasi') is-invalid @enderror" id="v-catatan" name="catatan_moderasi" rows="3" placeholder="Wajib diisi bila ditolak">{{ old('catatan_moderasi') }}</textarea>
    @error('catatan_moderasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
</x-modal-aksi>
@endsection
