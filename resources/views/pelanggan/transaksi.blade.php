@extends('layouts.dashboard')
@section('title', 'Riwayat transaksi')

@section('content')
<x-filter-tabs :opsi="['pending' => 'Belum dibayar', 'lunas' => 'Lunas', 'gagal' => 'Gagal', 'kadaluarsa' => 'Kadaluarsa']" />
@include('partials.tabel-transaksi')
@endsection
