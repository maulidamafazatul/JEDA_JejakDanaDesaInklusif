<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admins', function (Blueprint $t) {
            // aktif = boleh masuk, menunggu = baru mendaftar dan belum disetujui staf
            $t->string('status', 20)->default('aktif')->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('admins', function (Blueprint $t) {
            $t->dropColumn('status');
        });
    }
};
