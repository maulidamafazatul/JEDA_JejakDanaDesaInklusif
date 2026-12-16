@extends('layouts.app')
@section('title', 'Tambah Proyek Baru · Admin')
@section('content')
  <style>
    #admin-form .card {
      border: 1px solid #d5e1dd;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .05)
    }

    #admin-form .sec-title {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 14px;
      font-size: 1.12rem;
      color: #12263a
    }

    #admin-form .sec-title::before {
      content: "";
      flex: none;
      width: 5px;
      height: 18px;
      border-radius: 3px;
      background: #0b6b5e
    }

    #admin-form .sub-box {
      padding: 14px 16px;
      border-radius: 10px;
      background: #f6faf8;
      border: 1px solid #dce6e2
    }

    #admin-form .form-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      align-items: center;
      justify-content: flex-end;
      margin-top: 8px
    }

    @media (max-width:640px) {
      #admin-form .form-actions a,
      #admin-form .form-actions button {
        width: 100%;
        justify-content: center
      }
    }
  </style>

  <div id="admin-form">
    @include('partials.kembali', ['url' => route('admin.index'), 'label' => 'Kembali ke Panel Admin'])

    <div class="page-head">
      <p class="breadcrumb">
        <a href="{{ route('admin.index') }}">Panel admin</a>
        <span aria-hidden="true">/</span>
        <span>Tambah proyek baru</span>
      </p>
      <h1 class="h1s">Tambah proyek baru</h1>
      <p class="lead">Data yang disimpan akan langsung tampil di daftar proyek, peta lokasi, dan ringkasan anggaran Beranda.</p>
    </div>

    <form class="card form" method="post" action="{{ route('admin.proyek.store') }}">
      @csrf

      @if ($errors->any())
        <div class="errbox" role="alert">
          <b>Proyek belum tersimpan.</b> Periksa kembali isian berikut:
          <ul style="margin:6px 0 0;padding-left:18px">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div>
        <h2 class="sec-title">1. Informasi Utama Proyek</h2>
        <div class="form" style="gap:14px">
          <label>Nama proyek / kegiatan *
            <input name="nama" value="{{ old('nama') }}" maxlength="180" required
              placeholder="Contoh: Perbaikan Jalan Lingkungan RW 04">
            @error('nama') <span class="err">{{ $message }}</span> @enderror
          </label>

          <div class="two">
            <label>Bidang / kategori anggaran *
              <select name="bidang_id" required>
                <option value="">Pilih bidang</option>
                @foreach ($bidang as $b)
                  <option value="{{ $b->id }}" @selected(old('bidang_id') == $b->id)>{{ $b->nama }}</option>
                @endforeach
              </select>
              @error('bidang_id') <span class="err">{{ $message }}</span> @enderror
            </label>

            <label>Tahap proyek awal *
              <select name="tahap_aktif" required>
                @foreach (config('jejakdana.tahap') as $n => $namaTahap)
                  <option value="{{ $n }}" @selected(old('tahap_aktif', 1) == $n)>Tahap {{ $n }} · {{ $namaTahap }}</option>
                @endforeach
              </select>
              @error('tahap_aktif') <span class="err">{{ $message }}</span> @enderror
            </label>
          </div>

          <div class="sub-box">
            <div class="two">
              <label>Pilih pelaksana yang sudah ada
                <select name="pelaksana_id">
                  <option value="">-- Pilih pelaksana --</option>
                  @foreach ($pelaksana as $pel)
                    <option value="{{ $pel->id }}" @selected(old('pelaksana_id') == $pel->id)>{{ $pel->nama }} ({{ $pel->jenis }})</option>
                  @endforeach
                </select>
                @error('pelaksana_id') <span class="err">{{ $message }}</span> @enderror
              </label>

              <label>Atau tambah pelaksana baru (opsional)
                <input name="pelaksana_baru_nama" value="{{ old('pelaksana_baru_nama') }}" maxlength="140"
                  placeholder="Isi jika pelaksana belum ada di daftar">
                @error('pelaksana_baru_nama') <span class="err">{{ $message }}</span> @enderror
              </label>
            </div>
            <div style="margin-top:10px;max-width:260px">
              <label>Jenis pelaksana baru
                <select name="pelaksana_baru_jenis">
                  @foreach (['CV', 'Pokmas', 'Swakelola', 'PT', 'Lainnya'] as $j)
                    <option value="{{ $j }}" @selected(old('pelaksana_baru_jenis', 'CV') === $j)>{{ $j }}</option>
                  @endforeach
                </select>
              </label>
            </div>
          </div>
        </div>
      </div>

      <div>
        <h2 class="sec-title">2. Anggaran &amp; Ringkasan RAB</h2>
        <div class="form" style="gap:14px">
          <div class="two">
            <label>Pagu anggaran proyek (Rp) *
              <input type="number" name="pagu" value="{{ old('pagu') }}" min="1000" step="1000" required
                placeholder="Contoh: 150000000">
              @error('pagu') <span class="err">{{ $message }}</span> @enderror
            </label>

            <label>Realisasi / serapan awal (Rp, opsional)
              <input type="number" name="realisasi_awal" value="{{ old('realisasi_awal', 0) }}" min="0" step="1000"
                placeholder="0 jika belum ada pencairan">
              @error('realisasi_awal') <span class="err">{{ $message }}</span> @enderror
            </label>
          </div>

          <div class="two">
            <label>Acuan Standar Satuan Harga (opsional)
              <select name="ssh_id">
                <option value="">Paket non-satuan (tidak dibandingkan)</option>
                @foreach ($ssh as $item)
                  <option value="{{ $item->id }}" @selected(old('ssh_id') == $item->id)>
                    {{ $item->uraian }} (Rp{{ number_format($item->harga, 0, ',', '.') }} /{{ $item->satuan }})
                  </option>
                @endforeach
              </select>
            </label>

            <label>Harga satuan proyek (Rp, opsional)
              <input type="number" name="harga_satuan" value="{{ old('harga_satuan') }}" min="0"
                placeholder="Contoh: 185000">
              @error('harga_satuan') <span class="err">{{ $message }}</span> @enderror
            </label>
          </div>

          <div class="two">
            <label>Volume pekerjaan (opsional)
              <input type="number" name="volume" value="{{ old('volume') }}" min="0" step="0.01"
                placeholder="Contoh: 500">
            </label>

            <label>Satuan (opsional)
              <input name="satuan" value="{{ old('satuan') }}" maxlength="20"
                placeholder="Contoh: m², m, titik, paket">
            </label>
          </div>
        </div>
      </div>

      <div>
        <h2 class="sec-title">3. Lokasi &amp; Titik Peta</h2>
        <div class="form" style="gap:14px">
          <label>Lokasi / alamat proyek *
            <input name="lokasi" value="{{ old('lokasi') }}" maxlength="180" required
              placeholder="Contoh: Jl. Mastrip Gang II, RW 04">
            @error('lokasi') <span class="err">{{ $message }}</span> @enderror
          </label>

          <div class="two">
            <label>Latitude (opsional, agar tampil di Peta)
              <input type="number" name="lat" value="{{ old('lat') }}" step="0.000001"
                placeholder="Contoh: -8.173500">
              @error('lat') <span class="err">{{ $message }}</span> @enderror
            </label>

            <label>Longitude (opsional, agar tampil di Peta)
              <input type="number" name="lng" value="{{ old('lng') }}" step="0.000001"
                placeholder="Contoh: 113.718000">
              @error('lng') <span class="err">{{ $message }}</span> @enderror
            </label>
          </div>
        </div>
      </div>

      <div>
        <h2 class="sec-title">4. Deskripsi &amp; Klaim Awal</h2>
        <div class="form" style="gap:14px">
          <label>Deskripsi singkat proyek *
            <textarea name="deskripsi" rows="3" maxlength="2000" required
              placeholder="Jelaskan manfaat dan ruang lingkup pekerjaan untuk warga...">{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <span class="err">{{ $message }}</span> @enderror
          </label>

          <label>Klaim / keterangan progres awal (opsional)
            <textarea name="klaim" rows="2" maxlength="2000"
              placeholder="Contoh: Pekerjaan persiapan dimulai minggu ini.">{{ old('klaim') }}</textarea>
          </label>
        </div>
      </div>

      <div class="form-actions">
        <a class="btn ghost" href="{{ route('admin.index') }}">Batal</a>
        <button class="btn" type="submit">Simpan Proyek Baru</button>
      </div>
    </form>
  </div>
@endsection
