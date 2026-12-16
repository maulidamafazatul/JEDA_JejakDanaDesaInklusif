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
    /* Logo gambar di menu atas */
    .brand .mark-img {
      width: 36px;
      height: 36px;
      object-fit: contain;
      border-radius: 8px;
      flex: none;
      margin-right: 8px;
      vertical-align: middle;
    }
  </style>
  @stack('head')
</head>

<body>
  @php($isAdmin = session()->has('admin_id'))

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
        <img class="mark-img" src="{{ asset($logo) }}" alt="" width="36" height="36">
      @else
        <span class="mark" aria-hidden="true">J</span>
      @endif
      JejakDana
    </a>
    <nav aria-label="Menu utama">
      <a href="{{ route('beranda') }}" @class(['on' => request()->routeIs('beranda')])>Beranda</a>
      <a href="{{ route('proyek.index') }}" @class(['on' => request()->routeIs('proyek.*')])>Proyek</a>
      <a href="{{ route('peta') }}" @class(['on' => request()->routeIs('peta')])>Peta</a>
      <a href="{{ route('laporan.index') }}" @class(['on' => request()->routeIs('laporan.index', 'laporan.lacak')])>Laporan warga</a>
      <a href="{{ route('metodologi') }}" @class(['on' => request()->routeIs('metodologi')])>Metodologi</a>
    </nav>
    @if ($isAdmin)
      {{-- Admin kelurahan: tidak mengirim laporan, hanya memverifikasi --}}
      <a class="btn" href="{{ route('admin.index') }}">Panel admin</a>
    @else
      {{-- Warga (tanpa login) --}}
      <a class="btn" href="{{ route('laporan.create') }}">Lapor temuan</a>
    @endif
  </header>

  <main id="isi">
    @if ($pesan = session('ok') ?? session('status'))
      <div class="flash" role="status">{{ $pesan }}</div>
    @endif
    @yield('content')
  </main>

  <footer class="foot">
    <span>JejakDana · prototipe Techcomfest 2027 · Kelurahan {{ config('jejakdana.kelurahan') }}, Kec.
      {{ config('jejakdana.kecamatan') }}, {{ config('jejakdana.kabupaten') }}</span>
    <span>Angka proyek adalah simulasi. <a href="{{ route('metodologi') }}">Baca metodologi</a> ·
      @if ($isAdmin)
        <a href="{{ route('admin.index') }}">Panel admin</a>
      @else
        <a href="{{ route('admin.login') }}">Admin</a>
      @endif
    </span>
  </footer>
  @stack('scripts')
</body>

</html>
