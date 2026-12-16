<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Laporan;
use App\Models\Proyek;

class BerandaController extends Controller
{
    public function index()
    {
        $bidang = Bidang::orderBy('id')->get();
        $pagu = (int) $bidang->sum('pagu');
        $real = (int) $bidang->sum('realisasi');

        $proyek = Proyek::with(['ssh', 'bidang', 'pelaksana'])
            ->withSum(['termin as terserap' => fn ($q) => $q->where('status', 'dibayar')], 'nilai')
            ->withCount(['laporan as tidak_sesuai' => fn ($q) => $q->terbukti()->where('kesesuaian', 'tidak_sesuai')])
            ->orderBy('id')
            ->get();

        $perhatian = $proyek
            ->filter(fn ($p) => $p->labelHarga() === 'Perlu Tinjauan' || $p->tidak_sesuai > 0)
            ->values();

        $perTahap = $proyek->groupBy('tahap_aktif')->map->count();

        // Titik untuk peta di Beranda
        $titik = $proyek->filter(fn ($p) => $p->lat && $p->lng)->values()->map(fn ($p, $i) => [
            'no' => $i + 1,
            'nama' => $p->nama,
            'lat' => $p->lat,
            'lng' => $p->lng,
            'tahap' => $p->tahap_aktif,
            'persen' => $p->persen(),
            'harga' => $p->labelHarga(),
            'url' => route('proyek.show', $p),
        ]);

        // Ringkasan laporan warga untuk Beranda
        $visible = Laporan::where('status', '!=', 'ditolak');
        $lapStat = [
            'total' => (clone $visible)->count(),
            'sesuai' => (clone $visible)->where('kesesuaian', 'sesuai')->count(),
            'tidak' => (clone $visible)->where('kesesuaian', 'tidak_sesuai')->count(),
        ];
        $laporanTerbaru = Laporan::with('proyek')->where('status', '!=', 'ditolak')->latest()->take(4)->get();

        return view('beranda', compact(
            'bidang', 'pagu', 'real', 'proyek', 'perhatian', 'perTahap', 'titik', 'lapStat', 'laporanTerbaru'
        ));
    }
}