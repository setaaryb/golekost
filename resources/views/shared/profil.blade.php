@extends('layouts.dashboard')
@section('title', 'Profil saya')

@section('content')
@php $u = auth()->user(); @endphp
<div class="card" style="max-width:640px"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-4">Nama lengkap</dt><dd class="col-sm-8">{{ $u->nama_lengkap }}</dd>
        <dt class="col-sm-4">Email</dt><dd class="col-sm-8">{{ $u->email }}</dd>
        <dt class="col-sm-4">Nomor HP</dt><dd class="col-sm-8">{{ $u->no_hp }}</dd>
        <dt class="col-sm-4">Peran</dt><dd class="col-sm-8">{{ ['pelanggan' => 'Pelanggan', 'owner' => 'Pemilik Properti', 'admin' => 'Admin'][$u->role] }}</dd>
        <dt class="col-sm-4">Status akun</dt><dd class="col-sm-8"><x-status-badge :status="$u->status_akun" /></dd>
        @role('owner')
            <dt class="col-sm-4">Rekening</dt><dd class="col-sm-8">{{ $u->nama_bank }} · {{ $u->no_rekening }}</dd>
        @endrole
    </dl>
</div></div>
@endsection
