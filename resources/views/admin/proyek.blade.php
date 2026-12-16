@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Admin: ' . $proyek->nama)
@section('content')
  <style>
    #admin-proyek .card {
      border: 1px solid #d5e1dd;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .05)
    }

    #admin-proyek .card h2 {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 0
    }

    #admin-proyek .card h2::before {
      content: "";
      flex: none;
      width: 5px;
      height: 18px;
      border-radius: 3px;
      background: #0b6b5e
    }

    #admin-proyek .sub-box {
      padding: 14px 16px;
      border-radius: 10px;
      background: #f6faf8;
      border: 1px solid #dce6e2
    }

    #admin-proyek .termin-edit {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto;
      gap: 10px;
      padding: 12px 0;
      border-top: 1px solid #e4e9e6;
      align-items: center
    }

    #admin-proyek .termin-edit-form {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap
    }

    #admin-proyek .termin-edit-form select {
      width: auto;
      min-width: 120px;
      min-height: 38px;
      padding: 4px 10px;
      font-size: .88rem
    }

    #admin-proyek .termin-edit-form button {
      min-height: 38px;
      padding: 0 14px;
      font-size: .85rem
    }

    @media (max-width:640px) {
      #admin-proyek .termin-edit {
        grid-template-columns: minmax(0, 1fr)
      }
    }
  </style>

  <div id="admin-proyek">
    @include('partials.kembali', ['url' => route('admin.index'), 'label' => 'Kembali ke Panel Admin'])

    <div class="page-head">
      <p class="breadcrumb">
        <a href="{{ route('admin.index') }}">Panel admin</a>
        <span aria-hidden="true">/</span>
        <span>Kelola proyek</span>
      </p>
      <div class="split">
        <h1 class="h1s">{{ $proyek->nama }}</h1>
        <a class="btn ghost" href="{{ route('proyek.show', $proyek) }}">Lihat di halaman publik →</a>
      </div>
      <p class="lead">{{ $proyek->bidang->nama ?? '' }} · {{ $proyek->lokasi }}</p>
    </div>

    @if ($errors->any())
      <div class="errbox" role="alert">
        @foreach ($errors->all() as $e)
          <div>{{ $e }}</div>
        @endforeach
      </div>
    @endif

    <div class="detail">
      <div class="stack">
        <form class="card form" method="post" action="{{ route('admin.proyek.update', $proyek) }}">
          @csrf
          @method('PATCH')
          <h2>Perbarui data proyek</h2>

          <label>Nama proyek / kegiatan *
            <input name="nama" value="{{ old('nama', $proyek->nama) }}" maxlength="180" required>
          </label>

          <div class="two">
            <label>Bidang / kategori anggaran *
              <select name="bidang_id" required>
                @foreach ($bidang as $b)
                  <option value="{{ $b->id }}" @selected(old('bidang_id', $proyek->bidang_id) == $b->id)>{{ $b->nama }}</option>
                @endforeach
              </select>
            </label>

            <label>Tahap aktif *
              <select name="tahap_aktif" required>
                @foreach (config('jejakdana.tahap') as $n => $namaTahap)
                  <option value="{{ $n }}" @selected(old('tahap_aktif', $proyek->tahap_aktif) == $n)>Tahap {{ $n }} · {{ $namaTahap }}</option>
                @endforeach
              </select>
            </label>
          </div>

          <div class="sub-box">
            <div class="two">
              <label>Pelaksana proyek
                <select name="pelaksana_id">
                  @foreach ($pelaksana as $pel)
                    <option value="{{ $pel->id }}" @selected(old('pelaksana_id', $proyek->pelaksana_id) == $pel->id)>{{ $pel->nama }} ({{ $pel->jenis }})</option>
                  @endforeach
                </select>
              </label>

              <label>Atau ganti dengan pelaksana baru (opsional)
                <input name="pelaksana_baru_nama" value="{{ old('pelaksana_baru_nama') }}" maxlength="140"
                  placeholder="Kosongkan jika tetap memakai pilihan di kiri">
              </label>
            </div>
            <div style="margin-top:10px;max-width:240px">
              <label>Jenis pelaksana baru
                <select name="pelaksana_baru_jenis">
                  @foreach (['CV', 'Pokmas', 'Swakelola', 'PT', 'Lainnya'] as $j)
                    <option value="{{ $j }}" @selected(old('pelaksana_baru_jenis', 'CV') === $j)>{{ $j }}</option>
                  @endforeach
                </select>
              </label>
            </div>
          </div>

          <div class="two">
            <label>Pagu anggaran (Rp) *
              <input type="number" name="pagu" value="{{ old('pagu', $proyek->pagu) }}" min="1000" required>
            </label>

            <label>Lokasi / alamat *
              <input name="lokasi" value="{{ old('lokasi', $proyek->lokasi) }}" maxlength="180" required>
            </label>
          </div>

          <div class="two">
            <label>Latitude (titik peta)
              <input type="number" name="lat" value="{{ old('lat', $proyek->lat) }}" step="0.000001" placeholder="-8.173500">
            </label>
            <label>Longitude (titik peta)
              <input type="number" name="lng" value="{{ old('lng', $proyek->lng) }}" step="0.000001" placeholder="113.718000">
            </label>
          </div>

          <div class="sub-box">
            <div class="two">
              <label>Acuan Standar Satuan Harga (RAB)
                <select name="ssh_id">
                  <option value="">Paket non-satuan</option>
                  @foreach ($ssh as $item)
                    <option value="{{ $item->id }}" @selected(old('ssh_id', $proyek->ssh_id) == $item->id)>
                      {{ $item->uraian }} (Rp{{ number_format($item->harga, 0, ',', '.') }} /{{ $item->satuan }})
                    </option>
                  @endforeach
                </select>
              </label>
              <label>Harga satuan proyek (Rp)
                <input type="number" name="harga_satuan" value="{{ old('harga_satuan', $proyek->harga_satuan) }}" min="0">
              </label>
            </div>
            <div class="two" style="margin-top:10px">
              <label>Volume
                <input type="number" name="volume" value="{{ old('volume', $proyek->volume) }}" min="0" step="0.01">
              </label>
              <label>Satuan
                <input name="satuan" value="{{ old('satuan', $proyek->satuan) }}" maxlength="20" placeholder="m², m, titik">
              </label>
            </div>
          </div>

          <label>Deskripsi proyek *
            <textarea name="deskripsi" rows="3" maxlength="2000" required>{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
          </label>

          <label>Klaim / laporan progres pelaksana
            <textarea name="klaim" rows="2" maxlength="2000">{{ old('klaim', $proyek->klaim) }}</textarea>
          </label>

          <button class="btn" type="submit">Simpan Perubahan Proyek</button>
        </form>

        <section class="card">
          <div class="split">
            <h2>Tahap {{ $proyek->tahap_aktif }} · {{ config('jejakdana.tahap')[$proyek->tahap_aktif] }}</h2>
            @if ($proyek->tahap_aktif < 4)
              <form method="post" action="{{ route('admin.tahap.maju', $proyek) }}">
                @csrf
                <button class="btn" type="submit">Maju ke tahap berikutnya</button>
              </form>
            @endif
          </div>
          <p class="mute small">Proyek hanya bisa maju lewat tombol ini bila semua dokumen wajib tahap berjalan sudah dipublikasikan.</p>
          @foreach (config("jejakdana.dokumen_wajib.{$proyek->tahap_aktif}") as $jenis)
            <div class="trow plain">
              <span>{{ $jenis }}</span>
              <span class="chip {{ $proyek->dokumen->where('tahap', $proyek->tahap_aktif)->contains('jenis', $jenis) ? 'ok' : 'warn' }}">
                {{ $proyek->dokumen->where('tahap', $proyek->tahap_aktif)->contains('jenis', $jenis) ? 'Tersedia' : 'Belum ada' }}
              </span>
            </div>
          @endforeach
        </section>

        <form class="card form" method="post" action="{{ route('admin.dokumen.store', $proyek) }}">
          @csrf
          <h2>Publikasikan dokumen wajib</h2>
          <div class="two">
            <label>Tahap
              <select name="tahap">
                @foreach (config('jejakdana.tahap') as $n => $nama)
                  <option value="{{ $n }}" @selected(old('tahap', $proyek->tahap_aktif) == $n)>Tahap {{ $n }} · {{ $nama }}</option>
                @endforeach
              </select>
            </label>
            <label>Jenis dokumen
              <select name="jenis">
                @foreach (config('jejakdana.dokumen_wajib') as $n => $docs)
                  <optgroup label="Tahap {{ $n }}">
                    @foreach ($docs as $d)
                      <option @selected(old('jenis') === $d)>{{ $d }}</option>
                    @endforeach
                  </optgroup>
                @endforeach
              </select>
            </label>
          </div>
          <label>Tautan dokumen (opsional)
            <input name="url" value="{{ old('url') }}" placeholder="https://drive.google.com/...">
          </label>
          <button class="btn" type="submit">Publikasikan dokumen</button>
        </form>
      </div>

      <div class="stack">
        <section class="card">
          <h2>Pencairan dana (Termin)</h2>
          <p class="mute small">Terserap <strong>{{ Fmt::rp($proyek->terserap()) }}</strong> dari pagu <strong>{{ Fmt::rp($proyek->pagu) }}</strong> ({{ $proyek->persen() }}%)</p>
          @forelse ($proyek->termin as $t)
            <div class="termin-edit">
              <div>
                <strong>{{ $t->keterangan ?? 'Termin ' . $t->urutan }}</strong>
                <div class="mute small">{{ Fmt::rp($t->nilai) }}@if ($t->tanggal) · {{ $t->tanggal->format('d/m/Y') }}@endif</div>
              </div>
              <form class="termin-edit-form" method="post" action="{{ route('admin.termin.update', [$proyek, $t]) }}">
                @csrf
                @method('PATCH')
                <select name="status" aria-label="Status termin {{ $t->urutan }}">
                  <option value="dibayar" @selected($t->status === 'dibayar')>Dibayar</option>
                  <option value="ditahan" @selected($t->status === 'ditahan')>Ditahan</option>
                  <option value="belum" @selected($t->status === 'belum')>Belum</option>
                </select>
                <button class="btn ghost" type="submit">Ubah</button>
              </form>
            </div>
          @empty
            <p class="mute small">Belum ada termin pencairan.</p>
          @endforelse
        </section>

        <form class="card form" method="post" action="{{ route('admin.termin.store', $proyek) }}">
          @csrf
          <h2>Tambah termin baru</h2>
          <label>Nilai (rupiah) *
            <input type="number" name="nilai" min="1" value="{{ old('nilai') }}" required>
          </label>
          <div class="two">
            <label>Status
              <select name="status">
                <option value="dibayar">Dibayar</option>
                <option value="ditahan">Ditahan</option>
                <option value="belum">Belum</option>
              </select>
            </label>
            <label>Tanggal
              <input type="date" name="tanggal" value="{{ old('tanggal') }}">
            </label>
          </div>
          <label>Keterangan
            <input name="keterangan" maxlength="120" value="{{ old('keterangan') }}" placeholder="Contoh: Progres fisik 50%">
          </label>
          <button class="btn" type="submit">Tambah termin</button>
        </form>
      </div>
    </div>
  </div>
  <form class="card form" method="post" action="{{ route('admin.proyek.destroy', $proyek) }}"
    style="border-color:#E8B4AC;margin-top:24px"
    onsubmit="return confirm('Hapus proyek ini beserta semua dokumen, termin, dan laporan warganya? Tindakan ini tidak bisa dibatalkan.')">
    @csrf
    @method('DELETE')
    <h2 style="color:#8a2a1c">Hapus proyek</h2>
    <p class="mute small" style="margin:0">
      Proyek akan hilang dari halaman publik. Ikut terhapus:
      {{ $proyek->tahap->count() }} tahap, {{ $proyek->dokumen->count() }} dokumen,
      {{ $proyek->termin->count() }} termin, dan {{ $proyek->laporan()->count() }} laporan warga.
      Tindakan ini tidak bisa dibatalkan.
    </p>
    <label>Ketik <b>HAPUS</b> untuk mengonfirmasi
      <input name="konfirmasi" autocomplete="off" required placeholder="HAPUS" aria-describedby="err-hapus">
      @error('konfirmasi')
        <span class="err" id="err-hapus">{{ $message }}</span>
      @enderror
    </label>
    <button class="btn" type="submit" style="background:#B3352A;align-self:flex-start">Hapus proyek permanen</button>
  </form>
@endsection
