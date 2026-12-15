# JEDA_JEJAK DANA DESA INKLUSIF

**Platform digitalisasi dan audit publik berbasis tahapan (Stage-Based Transparency) untuk anggaran dan pengadaan kelurahan.**

Karya lomba Web Application Techcomfest 2027 · Sub-Tema 1: Smart Governance & Public Service · SDG 16 (Peace, Justice, and Strong Institutions)


| Tim | BIRU |
 
| Asal institusi |Universitas Muhammadiyah Jember |

| Wilayah studi kasus | Kelurahan Karangrejo, Kecamatan Sumbersari, Kabupaten Jember |

---

## 1. Masalah yang diselesaikan

1. **Warga tidak tahu uang kelurahan dipakai untuk apa.** Informasi anggaran biasanya berupa laporan tahunan yang sulit dibaca dan jarang dibuka.
2. **Harga yang janggal sulit disadari.** Tanpa pembanding, warga tidak bisa menilai apakah harga satuan sebuah proyek wajar.
3. **Laporan warga sering hilang tanpa jawaban.** Warga yang melihat ketidaksesuaian di lapangan tidak punya saluran yang jelas, dan tidak tahu laporannya diproses atau tidak.

## 2. Solusi: Stage-Based Transparency (SBT)

Anggaran desa/kelurahan tidak berubah setiap detik, dan pelaporannya memang dilakukan per tahap. Karena itu JejakDana tidak mengejar data real-time, melainkan membagi siklus tiap proyek ke dalam **empat tahap berurutan** yang masing-masing punya dokumen wajib:

| Tahap | Dokumen wajib | Artinya bagi warga |
|---|---|---|
| 1. Rencana | Usulan Musrenbang, RAB | Proyek direncanakan dan dianggarkan |
| 2. Vendor | Penetapan Pelaksana, Nilai Kontrak | Siapa pelaksananya dan berapa nilainya |
| 3. Fisik | Foto Progres, Berita Acara Termin | Pekerjaan berjalan dan uang dibayar bertahap |
| 4. Uji Publik | Berita Acara Uji Publik | Warga menilai hasil di lapangan |

Sebuah proyek **hanya bisa maju ke tahap berikutnya bila dokumen wajib tahap itu sudah dipublikasikan**. Dokumen yang belum ada tampil sebagai "Belum dipublikasikan", sehingga kekosongan informasi pun terlihat oleh warga.

## 3. Fitur utama

**Untuk warga (tanpa perlu akun)**
- **Beranda:** ringkasan pagu, dana terserap, dan sisa; serapan per bidang; proyek yang perlu perhatian; posisi proyek menurut tahap.
- **Jelajah Proyek:** kartu proyek dengan filter bidang, filter tahap, dan pencarian.
- **Detail Proyek:** jejak tahap beserta tanggal dan dokumen, rincian termin pembayaran, indikator kewajaran harga, serta perbandingan *klaim pelaksana vs bukti warga*.
- **Indikator kewajaran harga satuan:** harga proyek dibandingkan dengan harga standar, lalu diberi label **Wajar** (selisih ≤10%), **Perhatian** (10–25%), atau **Perlu Tinjauan** (>25%). Label ini sinyal awal untuk diperiksa, bukan vonis.
- **Peta interaktif (Leaflet + OpenStreetMap):** pin proyek berwarna menurut tahap, dengan ringkasan saat diklik.
- **Kirim bukti lapangan:** warga memilih proyek, menandai *Sesuai/Tidak Sesuai*, menulis catatan, dan melampirkan foto. Warga mendapat **kode pelacakan**.
- **Pusat Laporan dan Lacak Laporan:** semua laporan terbuka dengan status verifikasi dan jawaban kelurahan, sehingga siklus akuntabilitas tertutup.
- **Metodologi:** menjelaskan data mana yang riil, mana rujukan regulasi, dan mana simulasi.

**Untuk admin kelurahan (`/admin`, dilindungi kata sandi)**
- Verifikasi laporan dan tulis jawaban resmi.
- Publikasikan dokumen per tahap dan tambah termin pembayaran. Dana terserap proyek dihitung otomatis dari termin berstatus *Dibayar*.
- Memajukan tahap proyek, dengan pengecekan dokumen wajib.

## 4. Cara kerja singkat

```
Admin input proyek, dokumen, termin
        │
        ▼
Warga melihat tahap, harga, dan klaim pelaksana
        │
        ▼
Warga mengirim bukti lapangan (kode pelacakan)
        │
        ▼
Admin verifikasi dan menjawab
        │
        ▼
Jawaban tampil terbuka di Pusat Laporan dan halaman proyek
```

Logika perhitungan:
- **Dana terserap** = jumlah termin berstatus *Dibayar*; **persentase** = terserap ÷ pagu.
- **Selisih harga** = (harga satuan proyek − harga standar) ÷ harga standar.
- **Bukti warga di halaman proyek** hanya menampilkan laporan yang sudah *Terverifikasi* atau *Ditindaklanjuti*, untuk mencegah spam dan laporan palsu.


## 5. Teknologi

- **Backend:** Laravel (PHP), Eloquent ORM, migrasi dan seeder
- **Database:** MySQL (SQLite juga bisa)
- **Frontend:** Blade dan CSS buatan sendiri (tanpa template maupun website builder)
- **Peta:** Leaflet dan OpenStreetMap
- **Font:** Bricolage Grotesque dan Public Sans (Google Fonts)


## 6. Keamanan data pengguna

- Perlindungan CSRF pada semua formulir.
- Validasi sisi server untuk semua input; foto dibatasi ke JPG/PNG/WebP maksimal 3 MB.
- Pembatasan kecepatan kirim (5 permintaan per menit) pada formulir laporan dan login admin.
- Kolom jebakan (*honeypot*) untuk bot.
- Nama pelapor **disamarkan** di halaman publik (contoh: "Agus S., RW 03"); nama lengkap hanya terlihat oleh admin.
- Keluaran selalu di-*escape* oleh Blade; tautan dokumen hanya menerima `http://` atau `https://`.
- Halaman admin dilindungi sesi; kata sandi diatur lewat `.env`, tidak ditulis di dalam kode.

## 7. Transparansi data (penting bagi juri)

Prototipe ini memakai **data hibrida**:

| Jenis | Isi |
|---|---|
| **Riil / rujukan publik** | Nama kelurahan dan kecamatan, struktur wilayah, Dana Kelurahan Rp200 juta per kelurahan untuk TA 2026 (KMK 366/2025), dan acuan Permendagri 130/2018 untuk bidang sarana prasarana dan pemberdayaan |
| **Simulasi** | Pagu per bidang, RAB, harga satuan dan harga standar, pelaksana, termin, dan laporan warga |

Rincian anggaran per kegiatan Kelurahan Karangrejo tidak ditemukan dipublikasikan, sehingga data proyek dibuat sebagai simulasi untuk menguji fitur. Angka dan nama pada data simulasi **bukan data resmi dan tidak menuduh pihak mana pun**. Penjelasan ini juga tampil di halaman **Metodologi** pada aplikasi. Titik koordinat proyek masih perlu diverifikasi sebelum dipakai sebagai data resmi.

## 8. Menjalankan di komputer lokal

Kebutuhan: PHP 8.1+, Composer, MySQL (misalnya lewat Laragon), Laravel 10 atau lebih baru.

```bash
# 1. salin isi repositori ke proyek Laravel, lalu atur .env
DB_CONNECTION=mysql
DB_DATABASE=jejakdana        # buat database kosong dengan nama ini
DB_USERNAME=root
DB_PASSWORD=
ADMIN_PASSWORD=isi-sandi-admin
APP_TIMEZONE=Asia/Jakarta

# 2. migrasi, data contoh, dan tautan penyimpanan foto
php artisan migrate:fresh --seed
php artisan storage:link

# 3. jalankan
php artisan serve
```

Buka `http://127.0.0.1:8000`. Panel admin ada di `/admin/masuk` dengan kata sandi dari `ADMIN_PASSWORD`.

## 9. Peta jalur

| Jalur | Fungsi |
|---|---|
| `/` | Beranda |
| `/proyek`, `/proyek/{slug}` | Jelajah dan detail proyek |
| `/peta` | Peta sebaran proyek |
| `/lapor` | Kirim bukti lapangan |
| `/laporan`, `/lacak` | Pusat laporan dan pelacakan kode |
| `/metodologi` | Asal data dan cara membaca indikator |
| `/admin` | Verifikasi laporan, dokumen, termin, dan tahap proyek |

## 10. Struktur kode utama

```
app/Http/Controllers/   Beranda, Proyek, Peta, Laporan, Admin
app/Models/             Bidang, Pelaksana, SshReferensi, Proyek, Tahap, Dokumen, Termin, Laporan
app/Support/Fmt.php     Pemformat rupiah
config/jejakdana.php    Nama tahap, dokumen wajib, ambang label harga
database/migrations/    Skema basis data
database/seeders/       Data contoh (simulasi)
resources/views/        Tampilan Blade
public/css/             Gaya tampilan
routes/web.php          Definisi jalur
```


Dibuat untuk Techcomfest 2027 · "Champions of the Deep: Pioneer of Ultimate Tech Core".
