<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class GoleKostServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');

        // @role('admin') ... @endrole  (role: pelanggan | owner | admin)
        // Jika memakai spatie/laravel-permission, hapus baris ini agar tidak bentrok.
        Blade::if('role', fn (string ...$roles) => auth()->check() && in_array(auth()->user()->role, $roles, true));

        // @rupiah($angka)  ->  Rp1.250.000
        Blade::directive('rupiah', fn ($nilai) => "<?php echo 'Rp'.number_format((float) ($nilai), 0, ',', '.'); ?>");

        Paginator::useBootstrapFive();
    }
}
