<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Membuat admin dari .env, atau mereset sandinya kalau username sudah ada.
 * Hanya menyentuh tabel admins. Data lain tidak berubah.
 *
 * Cara pakai:
 *   1. Isi ADMIN_USERNAME dan ADMIN_PASSWORD di .env
 *   2. php artisan config:clear
 *   3. php artisan db:seed --class=AdminSeeder
 *   4. Hapus baris ADMIN_PASSWORD dari .env
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = env('ADMIN_USERNAME', 'admin');
        $password = env('ADMIN_PASSWORD');

        if (! $password) {
            $this->command?->warn('ADMIN_PASSWORD belum diisi di .env, tidak ada yang diubah.');

            return;
        }

        $admin = Admin::where('username', $username)->first();

        if ($admin) {
            $admin->update(['password' => Hash::make($password)]);
            $this->command?->info("Sandi admin '{$username}' diperbarui. Hapus ADMIN_PASSWORD dari .env sekarang.");

            return;
        }

        Admin::create([
            'nama' => env('ADMIN_NAMA', 'Admin Kelurahan'),
            'username' => $username,
            'password' => Hash::make($password),
        ]);

        $this->command?->info("Admin '{$username}' dibuat. Hapus ADMIN_PASSWORD dari .env sekarang.");
    }
}