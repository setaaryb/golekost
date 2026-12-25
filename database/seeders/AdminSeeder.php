<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || strlen((string) $password) < 8) {
            throw new RuntimeException('Isi ADMIN_EMAIL dan ADMIN_PASSWORD (min. 8 karakter) di .env.');
        }

        DB::table('users')->updateOrInsert(['email' => $email], [
            'nama_lengkap' => 'Admin GoleKost',
            'password' => Hash::make($password),
            'no_hp' => '-',
            'role' => 'admin',
            'status_akun' => 'aktif',
        ]);
    }
}
