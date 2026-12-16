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

    /* ===== Tata letak di tengah ===== */
    #kirim-bukti .kb-wrap {
      max-width: 720px;
      margin: 0 auto 24px
    }

    #kirim-bukti form.card {
      padding: 34px 34px 28px;
      border-radius: 20px;
      background: #fff;
      box-shadow: 0 1px 2px rgba(16, 42, 52, .05), 0 22px 54px -24px rgba(16, 42, 52, .4)
    }

    #kirim-bukti .kb-head {
      text-align: center;
      margin-bottom: 6px
    }

    #kirim-bukti .kb-ico {
      width: 54px;
      height: 54px;
      margin: 0 auto 14px;
      display: grid;
      place-items: center;
      border-radius: 16px;
      background: #0f6b5c;
      color: #fff;
      box-shadow: 0 10px 22px -10px rgba(15, 107, 92, .85)
    }

    #kirim-bukti .kb-ico svg {
      width: 27px;
      height: 27px
    }

    #kirim-bukti .kb-head h1 {
      margin: 0 0 10px;
      font-size: clamp(2.1rem, 5.5vw, 3rem);
      line-height: 1.12;
      letter-spacing: -.01em
    }

    #kirim-bukti .kb-sub {
      margin: 0;
      color: #5b6b78;
      font-size: 1.08rem;
      line-height: 1.55
    }

    #kirim-bukti form.card>button.btn {
      width: 100%;
      min-height: 48px
    }

    #kirim-bukti .kb-note {
      margin: 2px 0 0;
      text-align: center;
      font-size: 13px;
      color: #5b6b78
    }

    /* ===== Pilih proyek: bisa diketik untuk mencari ===== */
    #kirim-bukti .kb-native {
      display: none
    }

    #kirim-bukti .kb-combo {
      position: relative;
      margin-top: 6px
    }

    #kirim-bukti .kb-combo input {
      padding-right: 42px;
      background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23607882' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") no-repeat right 14px center / 16px
    }

    #kirim-bukti .kb-list {
      position: absolute;
      left: 0;
      right: 0;
      top: calc(100% + 6px);
      z-index: 30;
      max-height: 264px;
      margin: 0;
      padding: 6px;
      list-style: none;
      overflow-y: auto;
      background: #fff;
      border: 1px solid #cfded9;
      border-radius: 12px;
      box-shadow: 0 18px 40px -16px rgba(16, 42, 52, .35)
    }

    #kirim-bukti .kb-list[hidden] {
      display: none
    }

    #kirim-bukti .kb-list li {
      padding: 10px 12px;
      border-radius: 8px;
      cursor: pointer;
      line-height: 1.35;
      color: #12263a
    }

    #kirim-bukti .kb-list li.on,
    #kirim-bukti .kb-list li:hover {
      background: #eef8f5;
      color: #0c5c4e
    }

    #kirim-bukti .kb-list li[aria-selected="true"] {
      font-weight: 600
    }

    #kirim-bukti .kb-list li.kb-kosong {
      cursor: default;
      color: #5b6b78;
      background: transparent
    }

    @media (max-width:560px) {
      #kirim-bukti form.card {
        padding: 26px 18px 22px
      }
    }
  </style>
  <div id="kirim-bukti">
<<<<<<< HEAD
    @include('partials.kembali', ['url' => route('laporan.index'), 'label' => 'Kembali'])
    <div class="page-head">
      <h1 class="h1s">Kirim bukti lapangan</h1>
      <p class="lead">Laporkan kondisi proyek di sekitar Anda dengan foto dan catatan singkat.</p>
    </div>
    <div class="detail">
      <form class="card form" method="post" action="{{ route('laporan.store') }}" enctype="multipart/form-data" novalidate>
=======
    <div class="kb-wrap">
      <form class="card form" method="post" action="{{ route('laporan.store') }}" enctype="multipart/form-data"
        novalidate>
>>>>>>> origin/main
        @csrf

        <div class="kb-head">
          <div class="kb-ico" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
              stroke-linejoin="round">
              <path
                d="M4 8.5A2.5 2.5 0 0 1 6.5 6H8l1.2-1.8A1 1 0 0 1 10 3.8h4a1 1 0 0 1 .8.4L16 6h1.5A2.5 2.5 0 0 1 20 8.5v9a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17.5z" />
              <circle cx="12" cy="13" r="3.5" />
            </svg>
          </div>
          <h1 class="h1s">Kirim bukti lapangan</h1>
          <p class="kb-sub">Ceritakan apa yang Anda lihat di lokasi proyek.</p>
        </div>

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
  <script>
    // Pilih proyek: bisa diketik untuk mencari. Tanpa JavaScript, dropdown biasa tetap dipakai.
    (function() {
      var sel = document.querySelector('select[name="proyek_id"]');
      if (!sel) return;
      var items = [].filter.call(sel.options, function(o) {
        return o.value !== '';
      }).map(function(o) {
        return {
          value: o.value,
          text: o.textContent.trim()
        };
      });

      var box = document.createElement('div');
      box.className = 'kb-combo';
      var input = document.createElement('input');
      input.type = 'text';
      input.placeholder = 'Cari atau pilih proyek…';
      input.autocomplete = 'off';
      input.setAttribute('role', 'combobox');
      input.setAttribute('aria-label', 'Pilih proyek');
      input.setAttribute('aria-autocomplete', 'list');
      input.setAttribute('aria-expanded', 'false');
      input.setAttribute('aria-controls', 'proyek-daftar');
      var list = document.createElement('ul');
      list.id = 'proyek-daftar';
      list.className = 'kb-list';
      list.setAttribute('role', 'listbox');
      list.hidden = true;
      box.appendChild(input);
      box.appendChild(list);
      sel.parentNode.insertBefore(box, sel);
      sel.classList.add('kb-native');

      var tampil = [],
        aktif = -1;

      function terpilih() {
        var o = items.filter(function(i) {
          return i.value === sel.value;
        })[0];
        return o ? o.text : '';
      }

      function render(q) {
        q = (q || '').toLowerCase();
        tampil = items.filter(function(i) {
          return i.text.toLowerCase().indexOf(q) !== -1;
        });
        list.innerHTML = '';
        if (!tampil.length) {
          var k = document.createElement('li');
          k.className = 'kb-kosong';
          k.textContent = 'Proyek tidak ditemukan';
          list.appendChild(k);
          return;
        }
        tampil.forEach(function(i, n) {
          var li = document.createElement('li');
          li.setAttribute('role', 'option');
          li.dataset.n = n;
          li.textContent = i.text;
          li.setAttribute('aria-selected', i.value === sel.value ? 'true' : 'false');
          if (n === aktif) li.className = 'on';
          list.appendChild(li);
        });
      }

      function buka() {
        list.hidden = false;
        input.setAttribute('aria-expanded', 'true');
      }

      function tutup() {
        list.hidden = true;
        input.setAttribute('aria-expanded', 'false');
        aktif = -1;
      }

      function pilih(i) {
        sel.value = i.value;
        input.value = i.text;
        tutup();
        sel.dispatchEvent(new Event('change', {
          bubbles: true
        }));
      }

      function sorot(n) {
        if (!tampil.length) return;
        aktif = (n + tampil.length) % tampil.length;
        [].forEach.call(list.children, function(li, idx) {
          li.classList.toggle('on', idx === aktif);
        });
        list.children[aktif].scrollIntoView({
          block: 'nearest'
        });
      }

      input.value = terpilih();

      input.addEventListener('focus', function() {
        aktif = -1;
        render(input.value === terpilih() ? '' : input.value);
        buka();
        input.select();
      });
      input.addEventListener('click', function() {
        if (list.hidden) {
          render('');
          buka();
        }
      });
      input.addEventListener('input', function() {
        sel.value = '';
        aktif = 0;
        render(input.value);
        buka();
      });
      input.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowDown') {
          e.preventDefault();
          if (list.hidden) {
            render('');
            buka();
          }
          sorot(aktif + 1);
        } else if (e.key === 'ArrowUp') {
          e.preventDefault();
          sorot(aktif - 1);
        } else if (e.key === 'Enter') {
          if (!list.hidden && tampil[aktif]) {
            e.preventDefault();
            pilih(tampil[aktif]);
          }
        } else if (e.key === 'Escape') {
          tutup();
          input.value = terpilih();
        }
      });
      input.addEventListener('blur', function() {
        tutup();
        input.value = terpilih();
      });
      list.addEventListener('mousedown', function(e) {
        e.preventDefault();
      });
      list.addEventListener('click', function(e) {
        var li = e.target.closest('li[data-n]');
        if (!li) return;
        e.preventDefault();
        pilih(tampil[+li.dataset.n]);
      });
    })();
  </script>
@endsection
