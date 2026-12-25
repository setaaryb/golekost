@extends('layouts.dashboard')
@section('title', 'Beranda Admin')
@section('subtitle', 'Antrean yang perlu ditindaklanjuti.')

@section('content')
<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3">
    <div class="col"><x-stat-card label="Pemilik menunggu validasi" :href="route('admin.pemilik')">{{ $ringkasan['owner_pending'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Listing menunggu" :href="route('admin.listing', ['status' => 'pending'])">{{ $ringkasan['listing_pending'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Laporan terbuka" :href="route('admin.laporan', ['status' => 'terbuka'])">{{ $ringkasan['laporan_terbuka'] }}</x-stat-card></div>
    <div class="col"><x-stat-card label="Total transaksi" :href="route('admin.transaksi')">{{ $ringkasan['transaksi'] }}</x-stat-card></div>
</div>
@endsection
