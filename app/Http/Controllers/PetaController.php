<?php

namespace App\Http\Controllers;

use App\Models\Proyek;
use App\Support\Fmt;
use Illuminate\Http\Request;

class PetaController extends Controller
{
    public function __invoke(Request $request)
    {
        $proyek = Proyek::with(['ssh'])
            ->withSum(['termin as terserap' => fn ($q) => $q->where('status', 'dibayar')], 'nilai')
            ->orderBy('id')->get();

        $tahapNama = config('jejakdana.tahap');

        $titik = $proyek->filter(fn ($p) => $p->lat && $p->lng)->values()->map(fn ($p, $i) => [
            'no' => $i + 1,
            'slug' => $p->slug,
            'nama' => $p->nama,
            'lokasi' => $p->lokasi,
            'lat' => $p->lat,
            'lng' => $p->lng,
            'tahap' => $p->tahap_aktif,
            'tahap_nama' => $tahapNama[$p->tahap_aktif] ?? 'Rencana',
            'persen' => $p->persen(),
            'pagu' => Fmt::rp($p->pagu),
            'terserap' => Fmt::rp($p->terserap()),
            'harga' => $p->labelHarga(),
            'url' => route('proyek.show', $p),
        ]);

        $fokusSlug = $request->query('proyek');

        return view('peta', compact('proyek', 'titik', 'fokusSlug'));
    }
}
