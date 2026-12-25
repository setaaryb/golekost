@extends('layouts.dashboard')
@section('title', 'Moderasi listing')

@section('content')
<x-filter-tabs :opsi="['pending' => 'Menunggu', 'aktif' => 'Aktif', 'ditolak' => 'Ditolak', 'nonaktif' => 'Nonaktif']" />
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Kos</th><th>Pemilik</th><th>Harga/bulan</th><th>Status</th><th>Catatan</th><th><span class="visually-hidden">Aksi</span></th></tr></thead>
        <tbody>
        @forelse ($listings as $k)
            <tr><td><strong>{{ $k->nama_kos }}</strong><div class="small-caption text-muted">{{ $k->alamat }}</div>
                    <details class="small-caption"><summary>Detail</summary>{{ $k->deskripsi }}<div>Fasilitas: {{ $k->fasilitas }} · {{ $k->jumlah_kamar }} kamar</div></details></td>
                <td>{{ $k->owner->nama_lengkap }}</td><td>@rupiah($k->harga_per_bulan)</td><td><x-status-badge :status="$k->status_listing" /></td><td>{{ $k->catatan_admin ?: '—' }}</td>
                <td>
                    @php $opsi = ['pending' => 'aktif,ditolak,nonaktif', 'aktif' => 'aktif,ditolak,nonaktif'][$k->status_listing] ?? null; @endphp
                    @if ($opsi)
                        <button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#modalListing" data-action="{{ route('admin.listing.moderasi', $k->id_kos) }}" data-nama="{{ $k->nama_kos }}" data-info="Pemilik: {{ $k->owner->nama_lengkap }}" data-opsi="{{ $opsi }}">Moderasi</button>
                    @else
                        <span class="small-caption text-muted">Menunggu revisi pemilik</span>
                    @endif
                </td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada listing.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<x-pagination :data="$listings" />
<x-modal-aksi id="modalListing" judul="Moderasi listing">
    <label class="form-label" for="l-status">Status baru</label>
    <select class="form-select mb-3" id="l-status" name="status_listing" data-options data-old="{{ old('status_listing') }}" required></select>
    <label class="form-label" for="l-catatan">Catatan admin</label>
    <textarea class="form-control @error('catatan_admin') is-invalid @enderror" id="l-catatan" name="catatan_admin" rows="3" placeholder="Wajib diisi bila ditolak atau dinonaktifkan">{{ old('catatan_admin') }}</textarea>
    @error('catatan_admin')<div class="invalid-feedback">{{ $message }}</div>@enderror
</x-modal-aksi>
@endsection
