<nav class="nav flex-column gap-1">
    <a class="nav-link @if(request()->routeIs('owner.beranda')) active @endif" href="{{ route('owner.beranda') }}">Beranda</a>
    <a class="nav-link @if(request()->routeIs('owner.kos.*')) active @endif" href="{{ route('owner.kos.index') }}">Katalog saya</a>
    <a class="nav-link @if(request()->routeIs('owner.pesanan*')) active @endif" href="{{ route('owner.pesanan') }}">Pesanan masuk</a>
    <a class="nav-link @if(request()->routeIs('owner.saldo*')) active @endif" href="{{ route('owner.saldo') }}">Saldo & penarikan</a>
    <a class="nav-link @if(request()->routeIs('owner.transaksi')) active @endif" href="{{ route('owner.transaksi') }}">Riwayat transaksi</a>
    <a class="nav-link @if(request()->routeIs('chat.*')) active @endif" href="{{ route('chat.index') }}">Chat pelanggan</a>
    <a class="nav-link @if(request()->routeIs('laporan.*')) active @endif" href="{{ route('laporan.index') }}">Lapor admin</a>
    <a class="nav-link @if(request()->routeIs('profil')) active @endif" href="{{ route('profil') }}">Profil saya</a>
</nav>
<hr>
<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button class="btn btn-ghost w-100" type="submit">Keluar</button>
</form>
