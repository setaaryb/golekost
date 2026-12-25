@extends('layouts.dashboard')
@section('title', 'Laporan pengguna')

@section('content')
<x-filter-tabs :opsi="['terbuka' => 'Terbuka', 'diproses' => 'Diproses', 'selesai' => 'Selesai']" />
@forelse ($laporan as $l)
    <div class="card mb-2"><div class="card-body">
        <div class="d-flex justify-content-between gap-2"><h2 class="h6 mb-1">{{ $l->judul_laporan }}</h2><div><x-status-badge :status="$l->status_laporan" /></div></div>
        <div class="small-caption text-muted">Dari {{ $l->pelapor->nama_lengkap }} · terlapor: {{ $l->terlapor->nama_lengkap ?? '—' }} · kos: {{ $l->kos->nama_kos ?? '—' }} · {{ $l->created_at->translatedFormat('d M Y') }}</div>
        <p class="mb-2">{{ $l->isi_laporan }}</p>
        @if ($l->tanggapan_admin) <div class="bg-surface rounded p-2 mb-2"><strong>Tanggapan:</strong> {{ $l->tanggapan_admin }}</div> @endif
        @if ($l->status_laporan !== 'selesai')
            <button class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#modalLaporan" data-action="{{ route('admin.laporan.tanggapi', $l->id_laporan) }}" data-nama="{{ $l->judul_laporan }}" data-opsi="{{ $l->status_laporan === 'terbuka' ? 'diproses' : 'selesai' }}" data-tanggapan="{{ $l->tanggapan_admin }}">Tanggapi</button>
        @endif
    </div></div>
@empty
    <p class="text-muted">Tidak ada laporan.</p>
@endforelse
<x-pagination :data="$laporan" />
<x-modal-aksi id="modalLaporan" judul="Tanggapi laporan">
    <label class="form-label" for="r-status">Status baru</label>
    <select class="form-select mb-3" id="r-status" name="status_laporan" data-options required></select>
    <label class="form-label" for="r-tanggapan">Tanggapan</label>
    <textarea class="form-control @error('tanggapan_admin') is-invalid @enderror" id="r-tanggapan" name="tanggapan_admin" rows="4" data-input="tanggapan" data-old="{{ old('tanggapan_admin') }}" required></textarea>
    @error('tanggapan_admin')<div class="invalid-feedback">{{ $message }}</div>@enderror
</x-modal-aksi>
@endsection
