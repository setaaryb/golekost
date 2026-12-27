@extends('layouts.dashboard')
@section('title', 'Lapor admin')
@section('subtitle', 'Sampaikan kendala dan pantau tanggapannya.')

@section('content')
<div class="row g-3">
    <div class="col-xl-5">
        <div class="card"><div class="card-body">
            <h2 class="h5">Laporan baru</h2>
            <form action="{{ route('laporan.store') }}" method="POST" data-once>
                @csrf
                <input type="hidden" name="id_kos" value="{{ old('id_kos', request('kos')) }}">
                <input type="hidden" name="id_terlapor" value="{{ old('id_terlapor', request('terlapor')) }}">
                @if (request('kos')) <div class="alert alert-info">Laporan ini akan ditautkan ke kos yang Anda pilih.</div> @endif
                <x-input name="judul_laporan" label="Judul" maxlength="150" required />
                <x-input name="isi_laporan" label="Ceritakan kejadiannya" type="textarea" rows="5" maxlength="2000" required />
                <button class="btn btn-primary" type="submit">Kirim laporan</button>
            </form>
        </div></div>
    </div>
    <div class="col-xl-7">
        @forelse ($laporan as $l)
            <div class="card mb-2"><div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2"><h3 class="mb-1 text-break">{{ $l->judul_laporan }}</h3><div><x-status-badge :status="$l->status_laporan" /></div></div>
                <div class="small-caption text-muted">{{ $l->created_at->translatedFormat('d M Y') }}</div>
                <p class="mb-2 text-break">{{ $l->isi_laporan }}</p>
                @if ($l->tanggapan_admin) <div class="bg-surface rounded p-2 text-break"><strong>Tanggapan admin:</strong> {{ $l->tanggapan_admin }}</div> @endif
            </div></div>
        @empty
            <p class="text-muted">Anda belum pernah membuat laporan.</p>
        @endforelse
        <x-pagination :data="$laporan" />
    </div>
</div>
@endsection
