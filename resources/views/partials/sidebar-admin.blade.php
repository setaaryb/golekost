<nav class="nav flex-column gap-1">
    <a class="nav-link @if(request()->routeIs('admin.beranda')) active @endif" href="{{ route('admin.beranda') }}">Beranda</a>
    <a class="nav-link @if(request()->routeIs('admin.pemilik*')) active @endif" href="{{ route('admin.pemilik') }}">Validasi pemilik</a>
    <a class="nav-link @if(request()->routeIs('admin.listing*')) active @endif" href="{{ route('admin.listing') }}">Moderasi listing</a>
    <a class="nav-link @if(request()->routeIs('admin.ulasan*')) active @endif" href="{{ route('admin.ulasan') }}">Moderasi ulasan</a>
    <a class="nav-link @if(request()->routeIs('admin.users*')) active @endif" href="{{ route('admin.users') }}">Data pengguna</a>
    <a class="nav-link @if(request()->routeIs('admin.laporan*')) active @endif" href="{{ route('admin.laporan') }}">Laporan</a>
    <a class="nav-link @if(request()->routeIs('admin.transaksi')) active @endif" href="{{ route('admin.transaksi') }}">Riwayat transaksi</a>
    <a class="nav-link @if(request()->routeIs('profil')) active @endif" href="{{ route('profil') }}">Profil saya</a>
</nav>
<hr>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-ghost w-100" type="submit">Keluar</button>
</form>
