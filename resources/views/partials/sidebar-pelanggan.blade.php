<nav class="nav flex-column gap-1">
    <a class="nav-link @if(request()->routeIs('pelanggan.beranda')) active @endif" href="{{ route('pelanggan.beranda') }}">Beranda</a>
    <a class="nav-link @if(request()->routeIs('katalog.*')) active @endif" href="{{ route('katalog.index') }}">Cari kos</a>
    <a class="nav-link @if(request()->routeIs('pelanggan.transaksi*')) active @endif" href="{{ route('pelanggan.transaksi') }}">Riwayat transaksi</a>
    <a class="nav-link @if(request()->routeIs('chat.*')) active @endif" href="{{ route('chat.index') }}">Chat pemilik</a>
    <a class="nav-link @if(request()->routeIs('laporan.*')) active @endif" href="{{ route('laporan.index') }}">Lapor admin</a>
    <a class="nav-link @if(request()->routeIs('profil')) active @endif" href="{{ route('profil') }}">Profil saya</a>
</nav>
<hr>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-ghost w-100" type="submit">Keluar</button>
</form>
