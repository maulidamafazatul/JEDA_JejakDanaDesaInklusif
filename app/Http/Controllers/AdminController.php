<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Dokumen;
use App\Models\Laporan;
use App\Models\Pelaksana;
use App\Models\Proyek;
use App\Models\SshReferensi;
use App\Models\Tahap;
use App\Models\Termin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'proyek' => Proyek::with(['pelaksana', 'bidang'])
                ->withSum(['termin as terserap' => fn ($q) => $q->where('status', 'dibayar')], 'nilai')
                ->orderByDesc('id')
                ->get(),
            'menunggu' => Laporan::where('status', 'menunggu')->count(),
        ]);
    }

    public function laporan(Request $request)
    {
        $status = $request->query('status');

        return view('admin.laporan', [
            'laporan' => Laporan::with('proyek')
                ->when(in_array($status, Laporan::STATUS, true), fn ($q) => $q->where('status', $status))
                ->latest()->get(),
            'status' => $status,
        ]);
    }

    public function laporanUpdate(Request $request, Laporan $laporan)
    {
        $data = $request->validate([
            'status' => 'required|in:'.implode(',', Laporan::STATUS),
            'jawaban' => 'nullable|string|max:1000',
        ]);

        if ($data['status'] === 'ditindaklanjuti' && blank($data['jawaban'] ?? null)) {
            return back()->withErrors(['jawaban' => 'Tulis jawaban kelurahan sebelum menandai Ditindaklanjuti.']);
        }

        $laporan->update([
            'status' => $data['status'],
            'jawaban' => $data['jawaban'] ?? null,
            'dijawab_at' => filled($data['jawaban'] ?? null) ? now() : null,
        ]);

        return back()->with('ok', 'Laporan '.$laporan->kode.' diperbarui.');
    }

    public function proyekCreate()
    {
        return view('admin.proyek-create', [
            'bidang' => Bidang::orderBy('id')->get(),
            'pelaksana' => Pelaksana::orderBy('nama')->get(),
            'ssh' => SshReferensi::orderBy('uraian')->get(),
        ]);
    }

    public function proyekStore(Request $request)
    {
        $data = $this->validasiProyek($request, true);
        $realisasiAwal = (int) ($data['realisasi_awal'] ?? 0);

        if ($realisasiAwal > (int) $data['pagu']) {
            return back()->withErrors(['realisasi_awal' => 'Realisasi awal tidak boleh melebihi pagu anggaran.'])->withInput();
        }

        $proyek = DB::transaction(function () use ($data, $realisasiAwal) {
            $pelaksanaId = $this->resolvePelaksanaId($data);
            $slug = $this->buatSlugUnik($data['nama']);
            $aktif = (int) $data['tahap_aktif'];

            $pr = Proyek::create([
                'slug' => $slug,
                'bidang_id' => $data['bidang_id'],
                'pelaksana_id' => $pelaksanaId,
                'ssh_id' => $data['ssh_id'] ?: null,
                'nama' => $data['nama'],
                'lokasi' => $data['lokasi'],
                'lat' => $data['lat'] !== '' && $data['lat'] !== null ? (float) $data['lat'] : null,
                'lng' => $data['lng'] !== '' && $data['lng'] !== null ? (float) $data['lng'] : null,
                'pagu' => (int) $data['pagu'],
                'volume' => $data['volume'] !== '' && $data['volume'] !== null ? (float) $data['volume'] : null,
                'satuan' => $data['satuan'] ?: null,
                'harga_satuan' => $data['harga_satuan'] !== '' && $data['harga_satuan'] !== null ? (int) $data['harga_satuan'] : null,
                'tahap_aktif' => $aktif,
                'deskripsi' => $data['deskripsi'],
                'klaim' => $data['klaim'] ?: null,
            ]);

            $this->sinkronTahap($pr, $aktif);

            if ($realisasiAwal > 0) {
                Termin::create([
                    'proyek_id' => $pr->id,
                    'urutan' => 1,
                    'tanggal' => now()->toDateString(),
                    'nilai' => $realisasiAwal,
                    'status' => 'dibayar',
                    'keterangan' => 'Realisasi / pencairan awal',
                ]);
            }

            $bidang = Bidang::findOrFail($data['bidang_id']);
            $bidang->increment('pagu', (int) $data['pagu']);
            if ($realisasiAwal > 0) {
                $bidang->increment('realisasi', $realisasiAwal);
            }

            return $pr;
        });

        return redirect()->route('admin.proyek', $proyek)
            ->with('ok', 'Proyek baru "'.$proyek->nama.'" berhasil ditambahkan dan langsung tampil di halaman publik.');
    }

    public function proyek(Proyek $proyek)
    {
        $proyek->load(['tahap', 'dokumen', 'termin', 'pelaksana', 'bidang', 'ssh']);

        return view('admin.proyek', [
            'proyek' => $proyek,
            'bidang' => Bidang::orderBy('id')->get(),
            'pelaksana' => Pelaksana::orderBy('nama')->get(),
            'ssh' => SshReferensi::orderBy('uraian')->get(),
        ]);
    }

    public function proyekUpdate(Request $request, Proyek $proyek)
    {
        $data = $this->validasiProyek($request, false);
        $sudahTerserap = $proyek->terserap();

        if ((int) $data['pagu'] < $sudahTerserap) {
            return back()->withErrors(['pagu' => 'Pagu tidak boleh lebih kecil dari dana yang sudah dibayarkan (Rp'.number_format($sudahTerserap, 0, ',', '.').').'])->withInput();
        }

        DB::transaction(function () use ($proyek, $data, $sudahTerserap) {
            $oldBidangId = (int) $proyek->bidang_id;
            $newBidangId = (int) $data['bidang_id'];
            $oldPagu = (int) $proyek->pagu;
            $newPagu = (int) $data['pagu'];
            $pelaksanaId = $this->resolvePelaksanaId($data);
            $aktif = (int) $data['tahap_aktif'];

            $proyek->update([
                'bidang_id' => $newBidangId,
                'pelaksana_id' => $pelaksanaId,
                'ssh_id' => $data['ssh_id'] ?: null,
                'nama' => $data['nama'],
                'lokasi' => $data['lokasi'],
                'lat' => $data['lat'] !== '' && $data['lat'] !== null ? (float) $data['lat'] : null,
                'lng' => $data['lng'] !== '' && $data['lng'] !== null ? (float) $data['lng'] : null,
                'pagu' => $newPagu,
                'volume' => $data['volume'] !== '' && $data['volume'] !== null ? (float) $data['volume'] : null,
                'satuan' => $data['satuan'] ?: null,
                'harga_satuan' => $data['harga_satuan'] !== '' && $data['harga_satuan'] !== null ? (int) $data['harga_satuan'] : null,
                'tahap_aktif' => $aktif,
                'deskripsi' => $data['deskripsi'],
                'klaim' => $data['klaim'] ?: null,
            ]);

            $this->sinkronTahap($proyek, $aktif);

            if ($oldBidangId === $newBidangId) {
                $selisihPagu = $newPagu - $oldPagu;
                if ($selisihPagu !== 0) {
                    $bidang = Bidang::findOrFail($newBidangId);
                    $bidang->update(['pagu' => max(0, (int) $bidang->pagu + $selisihPagu)]);
                }
            } else {
                $oldBidang = Bidang::findOrFail($oldBidangId);
                $oldBidang->update([
                    'pagu' => max(0, (int) $oldBidang->pagu - $oldPagu),
                    'realisasi' => max(0, (int) $oldBidang->realisasi - $sudahTerserap),
                ]);

                $newBidang = Bidang::findOrFail($newBidangId);
                $newBidang->increment('pagu', $newPagu);
                if ($sudahTerserap > 0) {
                    $newBidang->increment('realisasi', $sudahTerserap);
                }
            }
        });

        return back()->with('ok', 'Data proyek "'.$proyek->nama.'" berhasil diperbarui.');
    }

    /** Hapus proyek permanen beserta tahap, dokumen, termin, dan laporan warganyaa (foto ikut dihapus). */
    public function proyekDestroy(Request $request, Proyek $proyek)
    {
        $request->validate([
            'konfirmasi' => ['required', 'in:HAPUS'],
        ], [
            'konfirmasi.required' => 'Ketik HAPUS untuk mengonfirmasi penghapusan.',
            'konfirmasi.in' => 'Konfirmasi salah. Ketik HAPUS (huruf besar semua).',
        ]);

        $nama = $proyek->nama;
        $foto = Laporan::where('proyek_id', $proyek->id)->whereNotNull('foto')->pluck('foto')->all();

        DB::transaction(function () use ($proyek) {
            Laporan::where('proyek_id', $proyek->id)->delete();
            Termin::where('proyek_id', $proyek->id)->delete();
            Dokumen::where('proyek_id', $proyek->id)->delete();
            Tahap::where('proyek_id', $proyek->id)->delete();
            $proyek->delete();
        });

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()->route('admin.index')
            ->with('ok', 'Proyek "'.$nama.'" beserta dokumen, termin, dan laporan warganya sudah dihapus.');
    }

    public function dokumenStore(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'tahap' => 'required|integer|between:1,4',
            'jenis' => 'required|string|max:80',
            'url' => ['nullable', 'string', 'max:255', 'regex:/^https?:\/\//i'],
        ], ['url.regex' => 'Tautan harus diawali http:// atau https://.']);

        if (! in_array($data['jenis'], config("jejakdana.dokumen_wajib.{$data['tahap']}", []), true)) {
            return back()->withErrors(['jenis' => 'Jenis dokumen tidak sesuai dengan tahap yang dipilih.'])->withInput();
        }

        Dokumen::updateOrCreate(
            ['proyek_id' => $proyek->id, 'tahap' => $data['tahap'], 'jenis' => $data['jenis']],
            ['url' => $data['url'] ?? null]
        );

        return back()->with('ok', 'Dokumen dipublikasikan.');
    }

    public function terminStore(Request $request, Proyek $proyek)
    {
        $data = $request->validate([
            'nilai' => 'required|integer|min:1|max:'.$proyek->pagu,
            'status' => 'required|in:dibayar,ditahan,belum',
            'tanggal' => 'nullable|date',
            'keterangan' => 'nullable|string|max:120',
        ]);

        $total = (int) $proyek->termin()->sum('nilai');
        if ($total + $data['nilai'] > $proyek->pagu) {
            return back()->withErrors(['nilai' => 'Jumlah seluruh termin tidak boleh melebihi pagu proyek.'])->withInput();
        }

        DB::transaction(function () use ($proyek, $data) {
            Termin::create($data + [
                'proyek_id' => $proyek->id,
                'urutan' => (int) $proyek->termin()->max('urutan') + 1,
            ]);

            if ($data['status'] === 'dibayar') {
                $proyek->bidang()->increment('realisasi', (int) $data['nilai']);
            }
        });

        return back()->with('ok', 'Termin ditambahkan. Dana terserap proyek dan serapan bidang ikut diperbarui bila statusnya Dibayar.');
    }

    public function terminUpdate(Request $request, Proyek $proyek, Termin $termin)
    {
        if ((int) $termin->proyek_id !== (int) $proyek->id) {
            abort(404);
        }

        $data = $request->validate([
            'status' => 'required|in:dibayar,ditahan,belum',
            'tanggal' => 'nullable|date',
        ]);

        $oldStatus = $termin->status;
        $newStatus = $data['status'];

        DB::transaction(function () use ($proyek, $termin, $data, $oldStatus, $newStatus) {
            $termin->update([
                'status' => $newStatus,
                'tanggal' => $data['tanggal'] ?? ($newStatus === 'dibayar' ? ($termin->tanggal ?? now()->toDateString()) : $termin->tanggal),
            ]);

            if ($oldStatus !== 'dibayar' && $newStatus === 'dibayar') {
                $proyek->bidang()->increment('realisasi', (int) $termin->nilai);
            } elseif ($oldStatus === 'dibayar' && $newStatus !== 'dibayar') {
                $bidang = $proyek->bidang;
                $bidang->update(['realisasi' => max(0, (int) $bidang->realisasi - (int) $termin->nilai)]);
            }
        });

        return back()->with('ok', 'Status termin diperbarui.');
    }

    public function tahapMaju(Proyek $proyek)
    {
        $t = $proyek->tahap_aktif;
        if ($t >= 4) {
            return back()->withErrors(['tahap' => 'Proyek sudah berada di tahap terakhir.']);
        }

        $proyek->load('dokumen');
        if (! $proyek->dokumenLengkap($t)) {
            return back()->withErrors(['tahap' => "Dokumen wajib Tahap {$t} belum lengkap, jadi proyek belum bisa maju."]);
        }

        DB::transaction(function () use ($proyek, $t) {
            Tahap::updateOrCreate(['proyek_id' => $proyek->id, 'tahap' => $t], ['status' => 'selesai', 'selesai' => now()]);
            Tahap::updateOrCreate(['proyek_id' => $proyek->id, 'tahap' => $t + 1], ['status' => 'berjalan', 'mulai' => now()]);
            $proyek->update(['tahap_aktif' => $t + 1]);
        });

        return back()->with('ok', 'Proyek maju ke Tahap '.($t + 1).'.');
    }

    private function validasiProyek(Request $request, bool $isCreate): array
    {
        $rules = [
            'nama' => 'required|string|max:180',
            'bidang_id' => 'required|integer|exists:bidang,id',
            'pelaksana_id' => 'nullable|integer|exists:pelaksana,id',
            'pelaksana_baru_nama' => 'nullable|string|max:140',
            'pelaksana_baru_jenis' => 'nullable|in:CV,Pokmas,Swakelola,PT,Lainnya',
            'pagu' => 'required|integer|min:1000',
            'tahap_aktif' => 'required|integer|between:1,4',
            'lokasi' => 'required|string|max:180',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
            'ssh_id' => 'nullable|integer|exists:ssh_referensi,id',
            'volume' => 'nullable|numeric|min:0',
            'satuan' => 'nullable|string|max:20',
            'harga_satuan' => 'nullable|integer|min:0',
            'deskripsi' => 'required|string|max:2000',
            'klaim' => 'nullable|string|max:2000',
        ];

        if ($isCreate) {
            $rules['realisasi_awal'] = 'nullable|integer|min:0';
        }

        $data = $request->validate($rules, [
            'nama.required' => 'Nama proyek wajib diisi.',
            'bidang_id.required' => 'Pilih bidang anggaran.',
            'pagu.required' => 'Pagu anggaran wajib diisi.',
            'pagu.min' => 'Pagu anggaran minimal Rp1.000.',
            'lokasi.required' => 'Lokasi proyek wajib diisi.',
            'deskripsi.required' => 'Deskripsi proyek wajib diisi.',
        ]);

        if (blank($data['pelaksana_id'] ?? null) && blank($data['pelaksana_baru_nama'] ?? null)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'pelaksana_id' => 'Pilih pelaksana yang ada atau isi nama pelaksana baru.',
            ]);
        }

        return $data;
    }

    private function resolvePelaksanaId(array $data): int
    {
        if (filled($data['pelaksana_baru_nama'] ?? null)) {
            $pel = Pelaksana::firstOrCreate(
                ['nama' => trim($data['pelaksana_baru_nama'])],
                ['jenis' => $data['pelaksana_baru_jenis'] ?? 'CV']
            );

            return (int) $pel->id;
        }

        return (int) $data['pelaksana_id'];
    }

    private function buatSlugUnik(string $nama): string
    {
        $base = Str::slug($nama) ?: 'proyek';
        $slug = $base;
        $i = 2;
        while (Proyek::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }

    private function sinkronTahap(Proyek $proyek, int $aktif): void
    {
        foreach (range(1, 4) as $t) {
            $status = $t < $aktif ? 'selesai' : ($t === $aktif ? 'berjalan' : 'belum');
            $existing = Tahap::where('proyek_id', $proyek->id)->where('tahap', $t)->first();
            $mulai = $t <= $aktif ? ($existing?->mulai ?? now()->toDateString()) : null;
            $selesai = $status === 'selesai' ? ($existing?->selesai ?? now()->toDateString()) : null;

            Tahap::updateOrCreate(
                ['proyek_id' => $proyek->id, 'tahap' => $t],
                ['status' => $status, 'mulai' => $mulai, 'selesai' => $selesai]
            );
        }
    }
}
