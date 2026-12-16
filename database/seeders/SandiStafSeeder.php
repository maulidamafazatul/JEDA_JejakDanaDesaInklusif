<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class SandiStafSeeder extends Seeder
{
    public function run()
    {
        Pengaturan::ubahSandiStaf('biru123');

        $admin = Admin::firstOrNew(['username' => 'admin']);

        if (! $admin->exists) {
            $admin->forceFill(['nama' => 'Admin Kelurahan', 'email' => 'admin@jejakdana.test']);
        }

        $admin->forceFill(['status' => 'aktif'])->save();
    }
}