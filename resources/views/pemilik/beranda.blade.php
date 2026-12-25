@extends('layouts.dashboard')
@section('title', 'Beranda Pemilik')
@section('subtitle', 'Halo, '.auth()->user()->nama_lengkap)

@section('content')
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <div class="col"><x-stat-card label="Saldo" :href="route('owner.saldo')">@rupiah(auth()->user()->saldo)</x-stat-card></div>
    <div class="col"><x-stat-card label="Pesanan menunggu" :href="route('owner.pesanan', ['status' => 'menunggu'])">{{ $ringkasan['menunggu'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Listing aktif" :href="route('owner.kos.index', ['status' => 'aktif'])">{{ $ringkasan['aktif'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Pesan belum dibaca" :href="route('chat.index')">{{ $ringkasan['pesan_baru'] }}</x-stat-card></div>
</div>
<h2 class="h5">Pesanan terbaru</h2>
@include('partials.tabel-transaksi')
@endsection
