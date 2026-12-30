@php
    $isBeranda = request()->routeIs('beranda');
    $isDashboard = request()->routeIs('pelanggan.*', 'owner.*', 'admin.*', 'chat.*', 'laporan.*', 'profil') && ! request()->routeIs('admin.login*');
@endphp
@if ($isBeranda)
<nav class="navbar gk-navbar-hero position-absolute top-0 start-0 end-0 py-3 py-lg-4" aria-label="Navigasi beranda">
    <div class="container-fluid px-3 px-md-4 px-lg-5 d-flex justify-content-between align-items-center">
        <a class="navbar-brand d-flex align-items-center gap-2 gk-hero-brand m-0 py-0" href="{{ route('beranda') }}">
            <img src="{{ asset('img/logo.svg') }}" alt="" width="30" height="30">
            <span class="gk-hero-brand-text">GoleKost</span>
        </a>

        <div class="dropdown">
            <button class="gk-pill-menu dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Buka menu">
                <svg class="gk-pill-hamburger" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M2 4h12M2 8h12M2 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span class="gk-pill-avatar" aria-hidden="true">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="8.5" r="4"/>
                        <path d="M4.5 20c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6v.5h-15V20Z"/>
                    </svg>
                </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end gk-hero-dropdown shadow-lg mt-2">
                <li><a class="dropdown-item" href="{{ route('katalog.index') }}">Katalog Kos</a></li>
                <li><a class="dropdown-item" href="{{ route('bantuan') }}">Pusat Bantuan</a></li>
                <li><hr class="dropdown-divider"></li>
                @guest
                    <li>
                        <button class="dropdown-item fw-bold text-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk / Daftar</button>
                    </li>
                @else
                    <li class="dropdown-header small text-muted pb-1">{{ \Illuminate\Support\Str::limit(auth()->user()->nama_lengkap, 22) }}</li>
                    @role('pelanggan') <li><a class="dropdown-item" href="{{ route('pelanggan.beranda') }}">Dashboard</a></li> @endrole
                    @role('owner') <li><a class="dropdown-item" href="{{ route('owner.beranda') }}">Dashboard Pemilik</a></li> @endrole
                    @role('admin') <li><a class="dropdown-item" href="{{ route('admin.beranda') }}">Panel Admin</a></li> @endrole
                    <li><a class="dropdown-item" href="{{ route('profil') }}">Profil saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">Keluar</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
@endif
<nav class="navbar gk-navbar py-2 py-md-3 {{ $isBeranda ? 'fixed-top gk-navbar-scroll' : 'sticky-top' }}" @if($isBeranda) data-scroll-nav @endif aria-label="Navigasi utama">
    <div class="{{ $isDashboard ? 'container-fluid px-3 px-lg-4' : 'container' }} d-flex flex-wrap flex-md-nowrap align-items-center justify-content-between gap-2 gap-md-4">
        <a class="navbar-brand d-flex align-items-center gap-2 gk-brand m-0 py-1 flex-shrink-0 order-1" href="{{ route('beranda') }}">
            <img src="{{ asset('img/logo.svg') }}" alt="" width="30" height="30"> GoleKost
        </a>

        <form id="gkNavSearch" class="gk-nav-search-pill order-3 order-md-2 mx-md-auto" action="{{ route('katalog.index') }}" method="GET" role="search">
            <input class="gk-nav-search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama kos, area, atau alamat" aria-label="Cari kos">
            <button class="gk-nav-search-btn" type="submit" aria-label="Cari kos">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.4"/>
                    <path d="m20 20-3.8-3.8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
            </button>
        </form>

        <div class="d-flex align-items-center gap-2 flex-shrink-0 order-2 order-md-3">
            <button class="gk-nav-search-toggle d-md-none" type="button" data-search-toggle="gkNavSearch" aria-controls="gkNavSearch" aria-expanded="false" aria-label="Buka pencarian">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2.4"/>
                    <path d="m20 20-3.8-3.8" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
            </button>

            <div class="dropdown">
                <button class="gk-pill-menu gk-pill-menu-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Buka menu">
                    <svg class="gk-pill-hamburger" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M2 4h12M2 8h12M2 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <span class="gk-pill-avatar" aria-hidden="true">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="8.5" r="4"/>
                            <path d="M4.5 20c0-3.6 3.4-6 7.5-6s7.5 2.4 7.5 6v.5h-15V20Z"/>
                        </svg>
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end gk-hero-dropdown shadow-lg mt-2">
                    <li><a class="dropdown-item @if(request()->routeIs('katalog.*')) active @endif" href="{{ route('katalog.index') }}">Katalog Kos</a></li>
                    <li><a class="dropdown-item @if(request()->routeIs('bantuan')) active @endif" href="{{ route('bantuan') }}">Pusat Bantuan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    @guest
                        <li>
                            <button class="dropdown-item fw-bold text-primary" type="button" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk / Daftar</button>
                        </li>
                    @else
                        <li class="dropdown-header small text-muted pb-1">{{ \Illuminate\Support\Str::limit(auth()->user()->nama_lengkap, 22) }}</li>
                        @role('pelanggan') <li><a class="dropdown-item" href="{{ route('pelanggan.beranda') }}">Dashboard</a></li> @endrole
                        @role('owner') <li><a class="dropdown-item" href="{{ route('owner.beranda') }}">Dashboard Pemilik</a></li> @endrole
                        @role('admin') <li><a class="dropdown-item" href="{{ route('admin.beranda') }}">Panel Admin</a></li> @endrole
                        <li><a class="dropdown-item" href="{{ route('profil') }}">Profil saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit">Keluar</button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>
</nav>
