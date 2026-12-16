<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::with('proyek')->where('status', '!=', 'ditolak')->latest()->get();

        return view('laporan.index', [
            'laporan' => $laporan,
            'total' => $laporan->count(),
            'sesuai' => $laporan->where('kesesuaian', 'sesuai')->count(),
            'tidak' => $laporan->where('kesesuaian', 'tidak_sesuai')->count(),
        ]);
    }

    public function create(Request $request)
    {
        return view('laporan.create', [
            'proyek' => Proyek::orderBy('id')->get(['id', 'slug', 'nama']),
            'pilih' => Proyek::where('slug', $request->query('proyek'))->value('id'),
        ]);
    }

    public function store(Request $request)
    {
        // Kolom jebakan untuk bot: manusia tidak melihat dan tidak mengisinya.
        if ($request->filled('website')) {
            return redirect()->route('laporan.index');
        }

        $data = $request->validate([
            'proyek_id' => 'required|exists:proyek,id',
            'kesesuaian' => 'required|in:sesuai,tidak_sesuai',
            'catatan' => 'required|string|min:10|max:1000',
            'nama_pelapor' => 'required|string|max:60',
            'rw' => 'nullable|string|max:5',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'proyek_id.required' => 'Pilih proyek yang ingin dilaporkan.',
            'kesesuaian.required' => 'Pilih Sesuai atau Tidak Sesuai.',
            'catatan.required' => 'Tulis apa yang Anda lihat di lokasi.',
            'catatan.min' => 'Catatan terlalu singkat. Tulis minimal 10 karakter.',
            'nama_pelapor.required' => 'Isi nama Anda. Di halaman publik nama akan disingkat.',
            'foto.image' => 'Berkas harus berupa foto (JPG atau PNG).',
            'foto.mimes' => 'Foto harus berformat JPG atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'foto.uploaded' => 'Foto gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
        ]);

        $laporan = DB::transaction(function () use ($data, $request) {
            $l = Laporan::create([
                'proyek_id' => $data['proyek_id'],
                'kode' => 'TMP'.bin2hex(random_bytes(6)),
                'nama_pelapor' => strip_tags($data['nama_pelapor']),
                'rw' => $data['rw'] ?? null,
                'kesesuaian' => $data['kesesuaian'],
                'catatan' => strip_tags($data['catatan']),
                'foto' => $request->file('foto')?->store('laporan', 'public'),
            ]);
            $l->update(['kode' => sprintf('JD-%d-%04d', now()->year, $l->id)]);

            return $l;
        });

        return redirect()->route('laporan.index')
            ->with('ok', 'Laporan terkirim dengan nomor '.$laporan->kode.'. Admin kelurahan akan memverifikasinya.');
    }
}