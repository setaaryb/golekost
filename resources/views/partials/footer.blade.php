<footer class="border-top mt-5 py-5 bg-surface">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="gk-brand mb-2">GoleKost</div>
                <p class="text-muted mb-0">Tempat mencari kos, menghubungi pemiliknya, dan mencatat pembayaran sewa dalam satu akun.</p>
            </div>
            <div class="col-6 col-md-3">
                <h2 class="h6">Jelajahi</h2>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('katalog.index') }}">Katalog kos</a></li>
                    <li><a href="{{ route('bantuan') }}">Pusat bantuan</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h2 class="h6">Butuh bantuan?</h2>
                <p class="text-muted mb-0">Masuk ke akun Anda lalu kirim laporan ke admin dari menu <em>Lapor Admin</em>.</p>
            </div>
        </div>
        <hr>
        <div class="text-muted small-caption">© {{ date('Y') }} GoleKost</div>
    </div>
</footer>
