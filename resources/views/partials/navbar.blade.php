@php
    $isDashboard = request()->routeIs('pelanggan.*', 'owner.*', 'admin.*', 'chat.*', 'laporan.*', 'profil') && ! request()->routeIs('admin.login*');
@endphp
<nav class="navbar navbar-expand-lg gk-navbar sticky-top py-2" aria-label="Navigasi utama">
    <div class="{{ $isDashboard ? 'container-fluid px-3 px-lg-4' : 'container' }}">
        <a class="navbar-brand d-flex align-items-center gap-2 gk-brand py-1 me-lg-4" href="{{ route('beranda') }}">
            <img src="{{ asset('img/logo.svg') }}" alt="" width="30" height="30"> GoleKost
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#navMenu" aria-controls="navMenu" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="offcanvas offcanvas-end" tabindex="-1" id="navMenu">
            <div class="offcanvas-header border-bottom">
                <span class="gk-brand d-flex align-items-center gap-2">
                    <img src="{{ asset('img/logo.svg') }}" alt="" width="26" height="26"> GoleKost
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body align-items-lg-center gap-2 gap-lg-3">
                <form class="d-flex gap-2 gk-search flex-grow-1 my-2 my-lg-0" action="{{ route('katalog.index') }}" method="GET" role="search">
                    <input class="form-control bg-surface" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama kos, area, atau alamat" aria-label="Cari kos">
                    <button class="btn btn-primary px-3 flex-shrink-0" type="submit">Cari</button>
                </form>
                <ul class="navbar-nav ms-auto align-items-lg-center gap-1">
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('katalog.*')) active @endif" href="{{ route('katalog.index') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('bantuan')) active @endif" href="{{ route('bantuan') }}">Pusat Bantuan</a></li>
                </ul>
                @guest
                    <button class="btn btn-outline-primary gk-nav-cta mt-3 mt-lg-0 px-3 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk / Daftar</button>
                @else
                    <div class="dropdown gk-nav-cta mt-3 mt-lg-0 flex-shrink-0">
                        <button class="btn btn-ghost dropdown-toggle w-100" data-bs-toggle="dropdown" aria-expanded="false">{{ \Illuminate\Support\Str::limit(auth()->user()->nama_lengkap, 18) }}</button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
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
                        </ul>
                    </div>
                @endguest
            </div>
        </div>
    </div>
</nav>
