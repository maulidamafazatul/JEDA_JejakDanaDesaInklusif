@extends('layouts.app')
@section('title', 'Kirim bukti lapangan')
@section('content')
  <style>
    #kirim-bukti .card {
      border: 1px solid #e1eae7;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .05)
    }

    #kirim-bukti input:not([type=radio]):not([type=file]),
    #kirim-bukti select,
    #kirim-bukti textarea {
      box-sizing: border-box;
      width: 100%;
      border: 1px solid #cfded9;
      border-radius: 10px
    }

    #kirim-bukti input:focus,
    #kirim-bukti select:focus,
    #kirim-bukti textarea:focus {
      outline: 3px solid #9fd6c9;
      border-color: #0f6b5c
    }

    #kirim-bukti fieldset {
      border: 1px solid #e1eae7;
      border-radius: 10px;
      padding: 12px 16px
    }

    #kirim-bukti input[type=radio] {
      accent-color: #0f6b5c
    }

    #kirim-bukti input[type=file] {
      box-sizing: border-box;
      width: 100%;
      padding: 14px;
      border: 1.5px dashed #9cc9bd;
      border-radius: 10px;
      background: #f4faf8;
      cursor: pointer
    }

    #kirim-bukti input[type=file]::file-selector-button {
      margin-right: 14px;
      padding: 9px 16px;
      border: 1px solid #b5ded3;
      border-radius: 8px;
      background: #fff;
      color: #0c5c4e;
      font: inherit;
      font-weight: 600;
      cursor: pointer
    }

    #kirim-bukti .pratinjau {
      display: block;
      max-width: 240px;
      max-height: 180px;
      margin-top: 10px;
      border-radius: 10px;
      border: 1px solid #dde8e4
    }

    #kirim-bukti .pratinjau[hidden] {
      display: none
    }

    #kirim-bukti button.btn {
      border-radius: 10px
    }
  </style>
  <div id="kirim-bukti">
    @include('partials.kembali', ['url' => route('laporan.index'), 'label' => 'Kembali'])
    <div class="page-head">
      <h1 class="h1s">Kirim bukti lapangan</h1>
      <p class="lead">Laporkan kondisi proyek di sekitar Anda dengan foto dan catatan singkat.</p>
    </div>
    <div class="detail">
      <form class="card form" method="post" action="{{ route('laporan.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @if ($errors->any())
          <div class="errbox" role="alert"><b>Laporan belum terkirim.</b> Periksa isian yang bertanda merah.</div>
        @endif

        <label>Pilih proyek
          <select name="proyek_id" required>
            <option value="">Pilih proyek</option>
            @foreach ($proyek as $p)
              <option value="{{ $p->id }}" @selected(old('proyek_id', $pilih) == $p->id)>{{ $p->nama }}</option>
            @endforeach
          </select>
          @error('proyek_id')
            <span class="err">{{ $message }}</span>
          @enderror
        </label>

        <fieldset>
          <legend>Kesesuaian dengan klaim pelaksana</legend>
          <label class="inline"><input type="radio" name="kesesuaian" value="sesuai" @checked(old('kesesuaian') === 'sesuai')>
            Sesuai</label>
          <label class="inline"><input type="radio" name="kesesuaian" value="tidak_sesuai" @checked(old('kesesuaian') === 'tidak_sesuai')>
            Tidak Sesuai</label>
          @error('kesesuaian')
            <span class="err">{{ $message }}</span>
          @enderror
        </fieldset>

        <label>Catatan lapangan
          <textarea name="catatan" rows="5" maxlength="1000" required placeholder="Apa yang Anda lihat di lokasi?">{{ old('catatan') }}</textarea>
          @error('catatan')
            <span class="err">{{ $message }}</span>
          @enderror
        </label>

        <label>Foto bukti (opsional, JPG atau PNG, maksimal 2 MB)
          <input type="file" name="foto" id="foto" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
          <span class="err" id="foto-pesan" role="alert" hidden></span>
          <img class="pratinjau" id="foto-pratinjau" alt="Pratinjau foto bukti" hidden>
          @error('foto')
            <span class="err">{{ $message }}</span>
          @enderror
        </label>

        <div class="two">
          <label>Nama
            <input name="nama_pelapor" value="{{ old('nama_pelapor') }}" maxlength="60" required
              placeholder="Contoh: Agus Santoso">
            @error('nama_pelapor')
              <span class="err">{{ $message }}</span>
            @enderror
          </label>
          <label>RW (opsional)
            <input name="rw" value="{{ old('rw') }}" maxlength="5" placeholder="03">
            @error('rw')
              <span class="err">{{ $message }}</span>
            @enderror
          </label>
        </div>

        <div class="hp" aria-hidden="true"><label>Jangan diisi<input name="website" tabindex="-1"
              autocomplete="off"></label></div>

        <button class="btn" type="submit">Kirim laporan</button>
      </form>

      <aside class="card stack">
        <h2>Setelah Anda kirim</h2>
        <ol class="steps">
          <li>Anda mendapat kode pelacakan, misalnya JD-2026-0007.</li>
          <li>Admin kelurahan memverifikasi laporan Anda.</li>
          <li>Kelurahan menjawab, dan jawabannya tampil terbuka di Pusat Laporan.</li>
        </ol>
        <p class="mute small">Di halaman publik nama Anda disingkat (contoh: Agus S., RW 03).</p>
      </aside>
    </div>
  </div>

  <script>
    (function() {
      var input = document.getElementById('foto');
      var pesan = document.getElementById('foto-pesan');
      var gambar = document.getElementById('foto-pratinjau');
      input.addEventListener('change', function() {
        var file = input.files[0];
        var salah = '';
        if (file && ['image/jpeg', 'image/png'].indexOf(file.type) === -1) salah =
          'Foto harus berformat JPG atau PNG.';
        else if (file && file.size > 2 * 1024 * 1024) salah = 'Ukuran foto maksimal 2 MB.';
        pesan.textContent = salah;
        pesan.hidden = !salah;
        if (salah) input.value = '';
        gambar.hidden = !file || !!salah;
        if (!gambar.hidden) gambar.src = URL.createObjectURL(file);
      });
    })();
  </script>
@endsection
