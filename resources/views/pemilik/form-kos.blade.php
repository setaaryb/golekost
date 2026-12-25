@extends('layouts.dashboard')
@section('title', $kos ? 'Edit listing' : 'Tambah kos')

@section('content')
<div class="card" style="max-width:760px"><div class="card-body p-4">
    <div class="alert alert-info">Setelah disimpan, status listing menjadi <strong>menunggu persetujuan admin</strong> dan tidak tampil di katalog sampai disetujui.</div>
    <form action="{{ $kos ? route('owner.kos.update', $kos->id_kos) : route('owner.kos.store') }}" method="POST" data-once>
        @csrf
        @if ($kos) @method('PUT') @endif
        <x-input name="nama_kos" label="Nama kos" :value="$kos->nama_kos ?? null" maxlength="150" required />
        <x-input name="alamat" label="Alamat lengkap" type="textarea" rows="2" :value="$kos->alamat ?? null" required />
        <x-input name="deskripsi" label="Deskripsi" type="textarea" rows="5" :value="$kos->deskripsi ?? null" required />
        <div class="row">
            <div class="col-md-6"><x-input name="harga_per_bulan" label="Harga per bulan (Rp)" type="number" min="1" step="1000" :value="isset($kos) ? (int) $kos->harga_per_bulan : null" required /></div>
            <div class="col-md-6"><x-input name="jumlah_kamar" label="Jumlah kamar" type="number" min="0" :value="$kos->jumlah_kamar ?? null" required /></div>
        </div>
        <x-input name="fasilitas" label="Fasilitas" :value="$kos->fasilitas ?? null" hint="Pisahkan dengan koma, mis. WiFi, AC, Parkir motor" required />
        <button class="btn btn-primary" type="submit" @disabled(auth()->user()->status_akun !== 'aktif')>Simpan & ajukan</button>
        <a class="btn btn-ghost" href="{{ route('owner.kos.index') }}">Batal</a>
    </form>
</div></div>
@endsection
