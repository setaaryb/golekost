<footer class="gk-footer mt-5 py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="gk-brand d-flex align-items-center gap-2 mb-2">
                    <img src="{{ asset('img/logo.svg') }}" alt="" width="24" height="24"> GoleKost
                </div>
                <p class="text-muted mb-0" style="max-width:40ch">Tempat mencari kos, menghubungi pemiliknya, dan mencatat pembayaran sewa dalam satu akun.</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="h6 mb-3">Jelajahi</h2>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('katalog.index') }}">Katalog kos</a></li>
                    <li><a href="{{ route('bantuan') }}">Pusat bantuan</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h2 class="h6 mb-3">Butuh bantuan?</h2>
                <p class="text-muted mb-0">Masuk ke akun Anda lalu kirim laporan ke admin dari menu <em>Lapor Admin</em>.</p>
            </div>
        </div>
        <hr class="my-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 text-muted small-caption">
            <span>© {{ date('Y') }} GoleKost</span>
            <span>Cari &amp; sewa kos lebih praktis</span>
        </div>
    </div>
</footer>
