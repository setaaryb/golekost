@extends('layouts.base')

@php
    $peran = auth()->user()->role;
    $menu = ['pelanggan' => 'partials.sidebar-pelanggan', 'owner' => 'partials.sidebar-pemilik', 'admin' => 'partials.sidebar-admin'][$peran];
@endphp

@section('body')
<div class="d-lg-flex gk-dashboard-shell">
    <aside class="offcanvas-lg offcanvas-start gk-sidebar" tabindex="-1" id="sidebar" aria-label="Menu dashboard">
        <div class="offcanvas-header border-bottom">
            <span class="gk-brand d-flex align-items-center gap-2">
                <img src="{{ asset('img/logo.svg') }}" alt="" width="26" height="26"> GoleKost
            </span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-block p-3">@include($menu)</div>
    </aside>

    <main id="konten" class="gk-main p-3 p-lg-4">
        <button class="btn btn-ghost btn-sm d-lg-none mb-3 no-print" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar">☰ Menu</button>
        @include('partials.flash')
        @if ($peran === 'owner' && auth()->user()->status_akun !== 'aktif')
            <div class="alert alert-warning" role="alert">
                <strong>Akun Anda belum aktif (status: {{ auth()->user()->status_akun }}).</strong>
                Admin perlu memvalidasi data rekening sebelum Anda bisa menambah listing atau menarik saldo.
                @if (auth()->user()->catatan_moderasi) <div>Catatan admin: {{ auth()->user()->catatan_moderasi }}</div> @endif
            </div>
        @endif
        <div class="d-flex flex-wrap gap-3 justify-content-between align-items-end mb-4 pb-2 border-bottom">
            <div>
                <h1 class="h3 mb-1">@yield('title')</h1>
                <div class="text-muted small">@yield('subtitle')</div>
            </div>
            <div class="no-print">@yield('actions')</div>
        </div>
        @yield('content')
    </main>
</div>
@endsection
