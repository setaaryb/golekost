<?php

// Menggantikan migrasi users bawaan Laravel (nama file sengaja sama).

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $t) {
            $t->id('id_user');
            $t->string('nama_lengkap', 100);
            $t->string('email')->unique();
            $t->string('password');
            $t->string('no_hp', 20);
            $t->enum('role', ['pelanggan', 'owner', 'admin'])->default('pelanggan');
            $t->string('nama_bank', 50)->nullable();
            $t->string('no_rekening', 30)->nullable();
            $t->enum('status_akun', ['pending', 'aktif', 'ditolak', 'diblokir'])->default('aktif');
            $t->text('catatan_moderasi')->nullable();
            $t->bigInteger('saldo')->default(0);
            $t->rememberToken();
            $t->timestamp('created_at')->useCurrent();
        });

        Schema::create('sessions', function (Blueprint $t) {
            $t->string('id')->primary();
            $t->foreignId('user_id')->nullable()->index();
            $t->string('ip_address', 45)->nullable();
            $t->text('user_agent')->nullable();
            $t->longText('payload');
            $t->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
