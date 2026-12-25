@extends('layouts.dashboard')
@section('title', 'Beranda')
@section('subtitle', 'Halo, '.auth()->user()->nama_lengkap)
@section('actions') <a class="btn btn-primary" href="{{ route('katalog.index') }}">Cari kos</a> @endsection

@section('content')
<div class="row row-cols-1 row-cols-sm-3 g-3 mb-4">
    <div class="col"><x-stat-card label="Menunggu pembayaran" :href="route('pelanggan.transaksi', ['status' => 'pending'])">{{ $ringkasan['belum_bayar'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Sewa diterima" :href="route('pelanggan.transaksi')">{{ $ringkasan['diterima'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Pesan belum dibaca" :href="route('chat.index')">{{ $ringkasan['pesan_baru'] }}</x-stat-card></div>
</div>
<h2 class="h5">Transaksi terakhir</h2>
@include('partials.tabel-transaksi')
@endsection
