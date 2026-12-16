<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';
    protected $fillable = ['kunci', 'nilai'];

    private const KUNCI_SANDI = 'password_staf';

    /** Cocokkan kata sandi yang diketik dengan kata sandi bersama staf. */
    public static function sandiStafCocok(string $input): bool
    {
        $hash = self::where('kunci', self::KUNCI_SANDI)->value('nilai');

        return is_string($hash) && $hash !== '' && Hash::check($input, $hash);
    }

    /** Ganti kata sandi bersama (disimpan sebagai hash). */
    public static function ubahSandiStaf(string $baru): void
    {
        self::updateOrCreate(['kunci' => self::KUNCI_SANDI], ['nilai' => Hash::make($baru)]);
    }

    public static function sandiStafSudahAda(): bool
    {
        return self::where('kunci', self::KUNCI_SANDI)->exists();
    }
}
