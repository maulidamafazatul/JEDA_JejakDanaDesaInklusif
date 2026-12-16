<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

/**
 * Menyiapkan kata sandi bersama awal (biru123) dan satu akun staf "admin".
 * Aman dijalankan berulang: tidak menimpa kata sandi yang sudah diganti.
 *
 *   php artisan db:seed --class=StafSeeder
 *
 * Ganti kata sandi bersama lewat menu Admin > Akun setelah masuk.
 */
class StafSeeder extends Seeder
{
    public function run(): void
    {
        if (! Pengaturan::sandiStafSudahAda()) {
            Pengaturan::ubahSandiStaf('biru123');
        }

        Admin::firstOrCreate(
            ['username' => 'admin'],
            ['nama' => 'Admin Kelurahan', 'email' => null]
        );
    }
}
