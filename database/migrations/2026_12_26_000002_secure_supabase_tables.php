<?php

/*
| Supabase dapat membuka tabel schema "public" lewat Data API.
| Aktifkan RLS TANPA policy dan cabut hak role publik: akses API tertutup,
| sedangkan Laravel (terhubung sebagai pemilik tabel) tetap bisa membaca/menulis.
| Jalankan ulang langkah ini untuk tabel yang Anda tambahkan kelak.
*/

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            return;
        }

        $roles = collect(DB::select("SELECT rolname FROM pg_roles WHERE rolname IN ('anon', 'authenticated')"))->pluck('rolname');

        foreach (DB::select('SELECT tablename FROM pg_tables WHERE schemaname = current_schema()') as $t) {
            DB::statement("ALTER TABLE \"{$t->tablename}\" ENABLE ROW LEVEL SECURITY");

            foreach ($roles as $role) {
                DB::statement("REVOKE ALL ON TABLE \"{$t->tablename}\" FROM {$role}");
            }
        }
    }

    public function down(): void
    {
        // Sengaja kosong: jangan membuka kembali akses publik.
    }
};
