<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'JejakDana') · JejakDana {{ config('jejakdana.kelurahan') }}</title>
  <meta name="description"
    content="Lacak dana kelurahan per tahap proyek, bandingkan klaim pelaksana dengan kondisi lapangan, dan kirim bukti sebagai warga.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700&family=Public+Sans:wght@400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/jejakdana.css') }}">
  <style>
    /* Footer: strip putih dipendekkan, alamat di pojok kiri, copyright di pojok kanan */
    .foot {
      font-size: .78rem;
      line-height: 1.3;
      padding-top: 8px;
      padding-bottom: 8px;
      margin-top: 0;
      min-height: 0;
    }

    .foot .foot-inner {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 2px 20px;
      width: 100%;
      max-width: none;
      margin: 0;
      padding: 0 24px;
      box-sizing: border-box;
      text-align: left;
    }

    .foot .foot-copy {
      margin-left: auto;
      color: #1d5fa8;
      font-weight: 600;
      white-space: nowrap;
    }

    /* Logo gambar di menu atas */
    .brand {
      gap: 8px;
      font-size: 1.38rem;
      line-height: 1;
      letter-spacing: -0.015em;
    }

    .brand .mark-img {
      width: 44px;
      height: 44px;
      object-fit: contain;
      border-radius: 10px;
      flex: none;
      margin-right: 0;
      vertical-align: middle;
    }

    .brand .mark {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      font-size: 1.15rem;
    }

    /* Aksi kanan navbar + tombol ikon profil admin */
    .nav-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex: none;
    }

    .btn-admin-icon {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: #0b6b5c;
      color: #ffffff;
      border: 1px solid #0b6b5c;
      text-decoration: none;
      transition: background 0.15s, color 0.15s, border-color 0.15s, transform 0.05s;
    }

    .btn-admin-icon:hover,
    .btn-admin-icon:focus-visible {
      background: #095a4d;
      border-color: #095a4d;
      color: #ffffff;
    }

    .btn-admin-icon:active {
      transform: translateY(1px);
    }
  </style>
  @stack('head')
</head>

<body>
  @php($isAdmin = session()->has('is_petugas_kelurahan') || session()->has('admin_id'))

  {{-- ============================================================
     GANTI LOGO DI SINI SAJA.
     Taruh gambar di folder public/img/ lalu tulis nama filenya.
     Contoh: 'img/logo.png', 'img/logo.svg', 'img/logo.jpg'
     Kalau file tidak ditemukan, otomatis tampil kotak huruf "J".
     ============================================================ --}}
  @php($logo = 'img/logokelurahan.png')
  @php($logoAda = file_exists(public_path($logo)))

  <a class="skip" href="#isi">Langsung ke isi</a>
  <header class="nav">
    <a class="brand" href="{{ route('beranda') }}">
      @if ($logoAda)
        <img class="mark-img" src="{{ asset($logo) }}" alt="" width="44" height="44">
      @else
        <span class="mark" aria-hidden="true">J</span>
      @endif
      <span>JejakDana</span>
    </a>
    <nav id="nav-menu" aria-label="Menu utama">
      <a href="{{ route('beranda') }}" @class(['on' => request()->routeIs('beranda')])>Beranda</a>
      <a href="{{ route('proyek.index') }}" @class(['on' => request()->routeIs('proyek.*')])>Proyek</a>
      <a href="{{ route('peta') }}" @class(['on' => request()->routeIs('peta')])>Peta</a>
      <a href="{{ route('laporan.index') }}" @class(['on' => request()->routeIs('laporan.index', 'laporan.lacak')])>Laporan warga</a>
      <a href="{{ route('metodologi') }}" @class(['on' => request()->routeIs('metodologi')])>Metodologi</a>
    </nav>

    <div class="nav-actions">
      <a class="btn nav-cta" href="{{ route('laporan.create') }}">Lapor temuan</a>

      <a href="{{ $isAdmin ? route('admin.index') : route('admin.login') }}" @class([
          'btn-admin-icon',
          'is-active' => $isAdmin || request()->routeIs('admin.login'),
      ])
        title="{{ $isAdmin ? 'Panel admin kelurahan' : 'Masuk admin kelurahan' }}"
        aria-label="{{ $isAdmin ? 'Panel admin kelurahan' : 'Masuk admin kelurahan' }}">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="8" r="4" />
          <path d="M5 20a7 7 0 0 1 14 0" />
        </svg>
      </a>

      <button type="button" class="nav-toggle" id="nav-toggle" aria-expanded="false" aria-controls="nav-menu"
        aria-label="Buka menu navigasi">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <line x1="4" y1="7" x2="20" y2="7" />
          <line x1="4" y1="12" x2="20" y2="12" />
          <line x1="4" y1="17" x2="20" y2="17" />
        </svg>
      </button>
    </div>
  </header>

  <main id="isi">
    @if ($pesan = session('ok') ?? session('status'))
      <div class="flash" role="status">{{ $pesan }}</div>
    @endif
    @yield('content')
  </main>

  <footer class="foot">
    <div class="foot-inner">
      <span>JejakDana · prototipe Techcomfest 2027 · Kelurahan {{ config('jejakdana.kelurahan') }}, Kec.
        {{ config('jejakdana.kecamatan') }}, {{ config('jejakdana.kabupaten') }}</span>
      <span class="foot-copy">&copy; {{ date('Y') }} JejakDana Biru Team</span>
    </div>
  </footer>
  <script>
    (function() {
      var btn = document.getElementById('nav-toggle');
      var menu = document.getElementById('nav-menu');
      if (!btn || !menu) return;
      btn.addEventListener('click', function() {
        var open = menu.classList.toggle('is-open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    })();
  </script>
  @stack('scripts')
</body>

</html>
