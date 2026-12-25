<?php

/*
| PRATINJAU TAMPILAN dengan data contoh — tanpa database. Hanya aktif di APP_ENV=local.
| Ganti peran: /?as=pelanggan | owner | owner-pending | admin | tamu
| Hapus file ini setelah route & controller asli dibuat.
*/

use Illuminate\Auth\GenericUser;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

if (! app()->environment('local')) {
    return;
}

$o = fn (array $a) => (object) $a;
$user = fn ($id, $nama, $role, $status = 'aktif', $saldo = 0) => [
    'id' => $id, 'id_user' => $id, 'nama_lengkap' => $nama, 'email' => strtolower(strtok($nama, ' ')).'@contoh.test', 'no_hp' => '081200000000',
    'role' => $role, 'nama_bank' => 'Bank Contoh', 'no_rekening' => '1234567890', 'status_akun' => $status,
    'catatan_moderasi' => null, 'saldo' => $saldo, 'created_at' => Carbon::parse('2026-12-01'), 'password' => '',
];

$data = function () use ($o, $user) {
    $pelanggan = $o($user(1, 'Rani Lestari', 'pelanggan'));
    $owner = $o($user(2, 'Bambang Wijaya', 'owner', 'aktif', 2550000));
    $calon = $o($user(3, 'Sri Handayani', 'owner', 'pending'));
    $kos = collect([
        [1, 'Kos Melati Asri', 'Jl. Melati 12, Tembalang, Semarang', 850000, 'WiFi, Kamar mandi dalam, Parkir motor', 8, 'aktif'],
        [2, 'Griya Kenanga', 'Jl. Kenanga 4, Depok, Sleman', 1200000, 'WiFi, AC, Dapur', 12, 'aktif'],
        [3, 'Pondok Cemara', 'Jl. Cemara 27, Lowokwaru, Malang', 700000, 'WiFi, Dapur, Parkir motor', 6, 'aktif'],
        [4, 'Wisma Flamboyan', 'Jl. Flamboyan 8, Coblong, Bandung', 1650000, 'WiFi, AC, Kamar mandi dalam', 10, 'aktif'],
        [5, 'Kos Anggrek Baru', 'Jl. Anggrek 3, Banyumanik, Semarang', 950000, 'WiFi, AC', 5, 'pending'],
    ])->map(fn ($k) => $o([
        'id_kos' => $k[0], 'id_owner' => 2, 'nama_kos' => $k[1], 'alamat' => $k[2], 'harga_per_bulan' => $k[3], 'fasilitas' => $k[4], 'jumlah_kamar' => $k[5],
        'status_listing' => $k[6], 'catatan_admin' => null, 'owner' => $owner, 'rating_rata' => $k[0] < 4 ? 4.5 : null,
        'deskripsi' => 'Kamar terang dengan kasur, meja belajar, dan lemari. Dekat warung makan dan halte. Tamu menginap tidak diperbolehkan.',
        'updated_at' => Carbon::parse('2026-12-20'),
    ]));
    $trx = collect([
        [1, 'GK-2612-0001', 1, 3, 'lunas', 'menunggu'],
        [2, 'GK-2612-0002', 2, 1, 'pending', 'menunggu'],
        [3, 'GK-2611-0007', 3, 6, 'lunas', 'diterima'],
    ])->map(fn ($t) => $o([
        'id_transaksi' => $t[0], 'kode_nota' => $t[1], 'id_kos' => $t[2], 'kos' => $kos[$t[2] - 1], 'pelanggan' => $pelanggan,
        'tanggal_mulai' => Carbon::parse('2027-01-05'), 'durasi_bulan' => $t[3], 'total_harga' => $t[3] * $kos[$t[2] - 1]->harga_per_bulan,
        'metode_pembayaran' => 'qris', 'payment_gateway_ref' => 'SIM-'.(1000 + $t[0]), 'status_pembayaran' => $t[4], 'status_pesanan' => $t[5],
        'created_at' => Carbon::parse('2026-12-24 10:15'),
    ]));
    $ulasan = collect([$o([
        'id_ulasan' => 1, 'kos' => $kos[0], 'pelanggan' => $pelanggan, 'rating' => 5, 'status_ulasan' => 'tampil',
        'komentar' => 'Air lancar dan pemilik cepat membalas chat.', 'created_at' => Carbon::parse('2026-12-10'),
    ])]);
    $laporan = collect([$o([
        'id_laporan' => 1, 'judul_laporan' => 'Foto kamar tidak sesuai', 'isi_laporan' => 'Ukuran kamar di lokasi lebih kecil dari deskripsi.',
        'status_laporan' => 'terbuka', 'tanggapan_admin' => null, 'pelapor' => $pelanggan, 'terlapor' => $owner, 'kos' => $kos[0], 'created_at' => Carbon::parse('2026-12-22'),
    ])]);
    $penarikan = collect([$o([
        'id_penarikan' => 1, 'kode_nota' => 'WD-2612-0001', 'jumlah_tarik' => 1000000, 'bank_tujuan' => 'Bank Contoh', 'no_rekening' => '1234567890',
        'status_penarikan' => 'berhasil', 'created_at' => Carbon::parse('2026-12-15 09:00'),
    ])]);

    return compact('pelanggan', 'owner', 'calon', 'kos', 'trx', 'ulasan', 'laporan', 'penarikan');
};

$peran = function (Request $r) use ($user) {
    if ($r->has('as')) {
        session(['as' => $r->query('as')]);
    }
    $akun = [
        'pelanggan' => $user(1, 'Rani Lestari', 'pelanggan'), 'owner' => $user(2, 'Bambang Wijaya', 'owner', 'aktif', 2550000),
        'owner-pending' => $user(3, 'Sri Handayani', 'owner', 'pending'), 'admin' => $user(9, 'Admin GoleKost', 'admin'),
    ][session('as')] ?? null;
    if ($akun) {
        Auth::setUser(new GenericUser($akun));
    }
};

$halaman = function (string $uri, string $nama, string $view, Closure $isi, ?string $butuh = null) use ($data, $peran) {
    Route::get($uri, function (Request $r) use ($view, $isi, $butuh, $data, $peran) {
        $peran($r);
        $u = Auth::user();
        if ($butuh && ! ($u && ($butuh === 'auth' || $u->role === $butuh))) {
            // pratinjau: pindah otomatis ke peran yang sesuai
            return redirect($r->url().'?as='.($butuh === 'auth' ? 'pelanggan' : $butuh));
        }

        return view($view, $isi($data(), $r));
    })->middleware('web')->name($nama);
};

$halaman('/', 'beranda', 'beranda', fn ($d) => ['terbaru' => $d['kos']->where('status_listing', 'aktif')]);
$halaman('/katalog', 'katalog.index', 'katalog.index', fn ($d, $r) => ['listings' => $d['kos']->where('status_listing', 'aktif')
    ->filter(fn ($k) => str_contains(strtolower($k->nama_kos.' '.$k->alamat), strtolower((string) $r->query('q'))))]);
$halaman('/katalog/{kos}', 'katalog.show', 'katalog.show', fn ($d) => ['kos' => $d['kos'][0], 'ulasan' => $d['ulasan']]);
$halaman('/bantuan', 'bantuan', 'bantuan.index', fn () => []);
$halaman('/masuk', 'login', 'auth.masuk', fn () => []);
$halaman('/admin/masuk', 'admin.login', 'auth.admin', fn () => []);
$halaman('/profil', 'profil', 'shared.profil', fn () => [], 'auth');
$halaman('/chat', 'chat.index', 'shared.chat', function ($d) {
    $lawan = Auth::user()->role === 'owner' ? $d['pelanggan'] : $d['owner'];
    $saya = Auth::user()->id_user;
    $pesan = collect([[$saya, 'Halo, apakah masih ada kamar kosong untuk Januari?'], [$lawan->id_user, 'Masih ada dua kamar. Silakan kalau mau survei.']])
        ->map(fn ($p) => (object) ['id_pengirim' => $p[0], 'pesan' => $p[1], 'is_read' => true, 'created_at' => Carbon::parse('2026-12-25 14:00')]);

    return ['lawan' => $lawan, 'kos' => $d['kos'][0], 'pesan' => $pesan,
        'percakapan' => collect([(object) ['lawan' => $lawan, 'kos' => $d['kos'][0], 'pesan_terakhir' => $pesan->last()->pesan, 'belum_dibaca' => 1]])];
}, 'auth');
$halaman('/laporan', 'laporan.index', 'shared.laporan', fn ($d) => ['laporan' => $d['laporan']], 'auth');

$halaman('/pelanggan', 'pelanggan.beranda', 'pelanggan.beranda', fn ($d) => ['transaksi' => $d['trx'], 'ringkasan' => ['belum_bayar' => 1, 'diterima' => 1, 'pesan_baru' => 1]], 'pelanggan');
$halaman('/pelanggan/transaksi', 'pelanggan.transaksi', 'pelanggan.transaksi', fn ($d) => ['transaksi' => $d['trx']], 'pelanggan');
$halaman('/pelanggan/transaksi/{id}/bayar', 'pelanggan.bayar', 'pelanggan.bayar', fn ($d) => ['transaksi' => $d['trx'][1]], 'pelanggan');
$halaman('/pelanggan/transaksi/{id}', 'pelanggan.nota', 'pelanggan.nota', fn ($d) => ['transaksi' => $d['trx'][2], 'sudahDiulas' => false], 'pelanggan');

$halaman('/pemilik', 'owner.beranda', 'pemilik.beranda', fn ($d) => ['transaksi' => $d['trx'], 'ringkasan' => ['menunggu' => 2, 'aktif' => 4, 'pesan_baru' => 1]], 'owner');
$halaman('/pemilik/kos', 'owner.kos.index', 'pemilik.katalog', fn ($d) => ['listings' => $d['kos']], 'owner');
$halaman('/pemilik/kos/baru', 'owner.kos.create', 'pemilik.form-kos', fn () => ['kos' => null], 'owner');
$halaman('/pemilik/kos/{kos}/edit', 'owner.kos.edit', 'pemilik.form-kos', fn ($d) => ['kos' => $d['kos'][0]], 'owner');
$halaman('/pemilik/pesanan', 'owner.pesanan', 'pemilik.pesanan', fn ($d) => ['pesanan' => $d['trx']], 'owner');
$halaman('/pemilik/saldo', 'owner.saldo', 'pemilik.saldo', fn ($d) => ['penarikan' => $d['penarikan']], 'owner');
$halaman('/pemilik/saldo/{id}', 'owner.saldo.nota', 'pemilik.nota-penarikan', fn ($d) => ['penarikan' => $d['penarikan'][0]], 'owner');
$halaman('/pemilik/transaksi', 'owner.transaksi', 'pemilik.transaksi', fn ($d) => ['transaksi' => $d['trx'], 'properti' => $d['kos']], 'owner');

$halaman('/admin', 'admin.beranda', 'admin.beranda', fn () => ['ringkasan' => ['owner_pending' => 1, 'listing_pending' => 1, 'laporan_terbuka' => 1, 'transaksi' => 3]], 'admin');
$halaman('/admin/pemilik', 'admin.pemilik', 'admin.pemilik', fn ($d) => ['pemilik' => collect([$d['calon']])], 'admin');
$halaman('/admin/listing', 'admin.listing', 'admin.listing', fn ($d) => ['listings' => $d['kos']], 'admin');
$halaman('/admin/ulasan', 'admin.ulasan', 'admin.ulasan', fn ($d) => ['ulasan' => $d['ulasan']], 'admin');
$halaman('/admin/pengguna', 'admin.users', 'admin.users', fn ($d) => ['users' => collect([$d['pelanggan'], $d['owner']])], 'admin');
$halaman('/admin/laporan', 'admin.laporan', 'admin.laporan', fn ($d) => ['laporan' => $d['laporan']], 'admin');
$halaman('/admin/transaksi', 'admin.transaksi', 'admin.transaksi', fn ($d) => ['transaksi' => $d['trx']], 'admin');

// Semua aksi tulis hanya menampilkan flash message.
foreach ([
    ['post', '/masuk', 'masuk.proses'], ['post', '/daftar', 'daftar.proses'], ['post', '/admin/masuk', 'admin.login.proses'], ['post', '/keluar', 'logout'],
    ['post', '/chat', 'chat.store'], ['post', '/laporan', 'laporan.store'],
    ['post', '/katalog/{kos}/sewa', 'pelanggan.sewa'], ['post', '/pelanggan/transaksi/{id}/bayar', 'pelanggan.bayar.proses'], ['post', '/pelanggan/ulasan/{kos}', 'pelanggan.ulasan.store'],
    ['post', '/pemilik/kos', 'owner.kos.store'], ['put', '/pemilik/kos/{kos}', 'owner.kos.update'], ['patch', '/pemilik/pesanan/{id}', 'owner.pesanan.update'], ['post', '/pemilik/saldo', 'owner.saldo.tarik'],
    ['patch', '/admin/pemilik/{id}', 'admin.pemilik.validasi'], ['patch', '/admin/listing/{id}', 'admin.listing.moderasi'], ['patch', '/admin/ulasan/{id}', 'admin.ulasan.toggle'],
    ['patch', '/admin/pengguna/{id}', 'admin.users.moderasi'], ['patch', '/admin/laporan/{id}', 'admin.laporan.tanggapi'],
] as [$metode, $uri, $nama]) {
    Route::$metode($uri, function () use ($nama) {
        if ($nama === 'logout') {
            session()->forget('as');

            return redirect('/')->with('success', 'Anda sudah keluar.');
        }

        return back()->with('info', 'Mode pratinjau: form terkirim, tidak ada data yang disimpan.');
    })->middleware('web')->name($nama);
}
