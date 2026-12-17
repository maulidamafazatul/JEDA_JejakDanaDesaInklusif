<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Menyajikan foto bukti warga lewat Laravel, tanpa perlu symlink public/storage
 * (yang sering gagal di hosting bersama seperti Hostinger).
 *
 * - Laporan terverifikasi / ditindaklanjuti: foto boleh dilihat publik.
 * - Laporan menunggu / ditolak: hanya staf kelurahan yang sudah login.
 */
class FotoController extends Controller
{
    public function __invoke(Request $request, Laporan $laporan)
    {
        abort_unless($laporan->foto, 404);

        $publik = in_array($laporan->status, ['terverifikasi', 'ditindaklanjuti'], true);
        $staf = $request->session()->has('admin_id');
        abort_unless($publik || $staf, 404);

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');
        abort_unless($disk->exists($laporan->foto), 404);
        
        return $disk->response($laporan->foto, null, [
            'Cache-Control' => $publik ? 'public, max-age=86400' : 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}