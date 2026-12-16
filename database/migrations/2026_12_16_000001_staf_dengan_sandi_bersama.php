<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Akun staf kelurahan: nama, username, email. Kata sandi TIDAK disimpan per akun,
 * melainkan satu kata sandi bersama (di-hash) di tabel pengaturan.
 * Data proyek dan laporan tidak disentuh.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('admins');

        Schema::create('admins', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('username', 40)->unique();
            $t->string('email', 80)->nullable();
            $t->timestamps();
        });

        Schema::create('pengaturan', function (Blueprint $t) {
            $t->id();
            $t->string('kunci', 60)->unique();
            $t->text('nilai')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
        Schema::dropIfExists('admins');
    }
};
