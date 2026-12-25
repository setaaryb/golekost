<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $user = fn (Blueprint $t, string $kolom) => $t->foreignId($kolom)->constrained('users', 'id_user');
        $kos = fn (Blueprint $t) => $t->foreignId('id_kos')->constrained('kos', 'id_kos');

        Schema::create('kos', function (Blueprint $t) use ($user) {
            $t->id('id_kos');
            $user($t, 'id_owner');
            $t->string('nama_kos', 150);
            $t->text('deskripsi');
            $t->text('alamat');
            $t->bigInteger('harga_per_bulan');
            $t->text('fasilitas');
            $t->integer('jumlah_kamar');
            $t->enum('status_listing', ['pending', 'aktif', 'ditolak', 'nonaktif'])->default('pending')->index();
            $t->text('catatan_admin')->nullable();
            $t->timestamps();
        });

        Schema::create('transaksi', function (Blueprint $t) use ($user, $kos) {
            $t->id('id_transaksi');
            $kos($t);
            $user($t, 'id_pelanggan');
            $t->string('kode_nota', 30)->unique();
            $t->date('tanggal_mulai');
            $t->integer('durasi_bulan');
            $t->bigInteger('total_harga');
            $t->string('metode_pembayaran', 30);
            $t->string('payment_gateway_ref', 100)->nullable();
            $t->enum('status_pembayaran', ['pending', 'lunas', 'gagal', 'kadaluarsa'])->default('pending');
            $t->enum('status_pesanan', ['menunggu', 'diterima', 'ditolak', 'selesai'])->default('menunggu');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('penarikan_saldo', function (Blueprint $t) use ($user) {
            $t->id('id_penarikan');
            $user($t, 'id_owner');
            $t->string('kode_nota', 30)->unique();
            $t->bigInteger('jumlah_tarik');
            $t->string('bank_tujuan', 50);
            $t->string('no_rekening', 30);
            $t->enum('status_penarikan', ['pending', 'berhasil', 'ditolak'])->default('pending');
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('chat', function (Blueprint $t) use ($user) {
            $t->id('id_chat');
            $user($t, 'id_pengirim');
            $user($t, 'id_penerima');
            $t->foreignId('id_kos')->nullable()->constrained('kos', 'id_kos');
            $t->text('pesan');
            $t->boolean('is_read')->default(false);
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('ulasan', function (Blueprint $t) use ($user, $kos) {
            $t->id('id_ulasan');
            $kos($t);
            $user($t, 'id_pelanggan');
            $t->smallInteger('rating');
            $t->text('komentar');
            $t->enum('status_ulasan', ['tampil', 'disembunyikan'])->default('tampil');
            $t->timestamp('created_at')->useCurrent();
            $t->unique(['id_kos', 'id_pelanggan']);
        });

        Schema::create('laporan', function (Blueprint $t) use ($user) {
            $t->id('id_laporan');
            $user($t, 'id_pelapor');
            $t->foreignId('id_terlapor')->nullable()->constrained('users', 'id_user');
            $t->foreignId('id_kos')->nullable()->constrained('kos', 'id_kos');
            $t->string('judul_laporan', 150);
            $t->text('isi_laporan');
            $t->text('tanggapan_admin')->nullable();
            $t->enum('status_laporan', ['terbuka', 'diproses', 'selesai'])->default('terbuka');
            $t->timestamp('created_at')->useCurrent();
        });

        if (DB::getDriverName() === 'pgsql') {
            foreach ([
                'users' => 'saldo >= 0',
                'kos' => 'harga_per_bulan > 0 AND jumlah_kamar >= 0',
                'transaksi' => 'durasi_bulan >= 1 AND total_harga >= 0',
                'penarikan_saldo' => 'jumlah_tarik > 0',
                'chat' => 'id_pengirim <> id_penerima',
                'ulasan' => 'rating BETWEEN 1 AND 5',
            ] as $tabel => $syarat) {
                DB::statement("ALTER TABLE {$tabel} ADD CONSTRAINT {$tabel}_cek CHECK ({$syarat})");
            }
        }
    }

    public function down(): void
    {
        foreach (['laporan', 'ulasan', 'chat', 'penarikan_saldo', 'transaksi', 'kos'] as $tabel) {
            Schema::dropIfExists($tabel);
        }
    }
};
