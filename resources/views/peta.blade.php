@extends('layouts.app')
@section('title', 'Peta proyek')
@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush
@section('content')
  <style>
    #peta-halaman {
      display: block
    }

    #peta-halaman .kartu-peta {
      display: flex;
      flex-direction: column;
      box-sizing: border-box;
      height: clamp(440px, 70vh, 740px);
      margin: 0;
      padding: 0;
      overflow: hidden;
      background: #ffffff;
      border: 1px solid #d5e1dd;
      border-radius: 16px;
      box-shadow: 0 8px 26px rgba(16, 42, 52, .1)
    }

    #peta-halaman .kepala {
      box-sizing: border-box;
      padding: 16px 20px;
      background: #ffffff;
      border-bottom: 1px solid #e1eae7;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px 18px;
      flex-wrap: wrap
    }

    #peta-halaman .kepala-judul {
      display: flex;
      flex-direction: column;
      gap: 3px
    }

    #peta-halaman .kepala h2 {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0;
      font-size: 1.15rem;
      color: #12263a
    }

    #peta-halaman .kepala h2::before {
      content: "";
      flex: none;
      width: 5px;
      height: 20px;
      border-radius: 3px;
      background: #0b6b5e
    }

    #peta-halaman .kepala-sub {
      margin: 0;
      font-size: .86rem;
      color: #42565c
    }

    /* Legenda/label berlatar tegas & kontras tinggi */
    #peta-halaman .keterangan {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center
    }

    #peta-halaman .leg-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border-radius: 999px;
      font-size: .84rem;
      font-weight: 700;
      border: 1px solid transparent;
      box-shadow: 0 1px 3px rgba(18, 38, 58, .08);
      white-space: nowrap
    }

    #peta-halaman .leg-badge i {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      border: 2px solid #ffffff;
      box-shadow: 0 0 0 1px rgba(18, 38, 58, .25);
      flex: none
    }

    #peta-halaman .leg-rencana {
      background: #f1f5f9;
      border-color: #cbd5e1;
      color: #1e293b
    }

    #peta-halaman .leg-rencana i {
      background: #475569
    }

    #peta-halaman .leg-fisik {
      background: #e6f6f1;
      border-color: #9ed6c5;
      color: #084c41
    }

    #peta-halaman .leg-fisik i {
      background: #0b6b5e
    }

    #peta-halaman .leg-uji {
      background: #e8eef6;
      border-color: #b7c8de;
      color: #12263a
    }

    #peta-halaman .leg-uji i {
      background: #12263a
    }

    #peta-halaman #peta {
      flex: 1;
      width: 100%;
      height: auto;
      min-height: 0;
      margin: 0;
      border: 0;
      border-radius: 0;
      z-index: 1
    }

    #peta-halaman .pin {
      width: 36px;
      height: 36px;
      font-size: .92rem;
      border: 3px solid #ffffff;
      box-shadow: 0 3px 10px rgba(18, 38, 58, .45);
      transition: transform .15s ease
    }

    #peta-halaman .pin:hover,
    #peta-halaman .pin.is-focus {
      transform: scale(1.14);
      box-shadow: 0 0 0 4px rgba(227, 163, 59, .75), 0 4px 12px rgba(18, 38, 58, .45)
    }

    #peta-halaman .pin.t1,
    #peta-halaman .pin.t2 {
      background: #475569
    }

    #peta-halaman .pin.t3 {
      background: #0b6b5e
    }

    #peta-halaman .pin.t4 {
      background: #12263a
    }

    /* Popup Leaflet tajam & mudah dibaca */
    #peta-halaman .leaflet-popup-content-wrapper {
      background: #ffffff;
      color: #12263a;
      border-radius: 14px;
      border: 1px solid #d5e1dd;
      box-shadow: 0 12px 30px rgba(18, 38, 58, .22);
      padding: 4px
    }

    #peta-halaman .leaflet-popup-content {
      margin: 14px 16px;
      min-width: 220px;
      max-width: 290px;
      font-family: 'Public Sans', system-ui, sans-serif;
      font-size: 14px;
      line-height: 1.45
    }

    .peta-pop-top {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 8px
    }

    .peta-pop-no {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 24px;
      height: 24px;
      border-radius: 999px;
      background: #12263a;
      color: #ffffff;
      font-size: 12px;
      font-weight: 700
    }

    .peta-pop-tahap {
      display: inline-block;
      padding: 3px 9px;
      border-radius: 999px;
      background: #e6f6f1;
      color: #084c41;
      font-size: 12px;
      font-weight: 700
    }

    .peta-pop-nama {
      display: block;
      font-family: 'Bricolage Grotesque', 'Public Sans', sans-serif;
      font-size: 16px;
      font-weight: 700;
      color: #12263a;
      margin-bottom: 4px;
      line-height: 1.3
    }

    .peta-pop-lok {
      font-size: 12.5px;
      color: #55626f;
      margin-bottom: 10px
    }

    .peta-pop-meta {
      background: #f6faf8;
      border: 1px solid #e1eae7;
      border-radius: 8px;
      padding: 8px 10px;
      font-size: 12.5px;
      color: #24393f;
      margin-bottom: 10px;
      display: flex;
      flex-direction: column;
      gap: 3px
    }

    .peta-pop-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 100%;
      min-height: 40px;
      padding: 0 14px;
      border-radius: 8px;
      background: #0b6b5e;
      color: #ffffff !important;
      font-weight: 600;
      font-size: 13.5px;
      text-decoration: none
    }

    .peta-pop-btn:hover {
      background: #08463d;
      color: #ffffff !important
    }

    @media (max-width:640px) {
      #peta-halaman .kartu-peta {
        height: clamp(380px, 65vh, 520px)
      }

      #peta-halaman .kepala {
        padding: 14px 16px
      }

      #peta-halaman .leg-badge {
        font-size: .78rem;
        padding: 5px 10px
      }
    }
  </style>

  @include('partials.kembali', ['url' => route('beranda'), 'label' => 'Kembali ke Beranda'])

  <div class="page-head">
    <h1 class="h1s">Peta sebaran proyek</h1>
    <p class="lead">Klik nomor penanda pada peta untuk melihat ringkasan progres, serapan dana, dan tautan ke rincian proyek.</p>
  </div>

  <div id="peta-halaman">
    <section class="kartu-peta">
      <div class="kepala">
        <div class="kepala-judul">
          <h2>Peta lokasi ({{ count($titik) }} titik proyek)</h2>
          <p class="kepala-sub">Pilih pin bernomor di peta untuk membuka detail proyek.</p>
        </div>
        <div class="keterangan" aria-label="Keterangan warna tahap proyek">
          <span class="leg-badge leg-rencana"><i aria-hidden="true"></i>Tahap 1–2 · Rencana</span>
          <span class="leg-badge leg-fisik"><i aria-hidden="true"></i>Tahap 3 · Fisik</span>
          <span class="leg-badge leg-uji"><i aria-hidden="true"></i>Tahap 4 · Uji Publik</span>
        </div>
      </div>
      <div id="peta" class="peta" role="application"
        aria-label="Peta proyek Kelurahan {{ config('jejakdana.kelurahan') }}"></div>
    </section>
  </div>
@endsection
@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script>
    const titik = @json($titik);
    const fokusSlug = @json($fokusSlug);
    const map = L.map('peta').setView([-8.1735, 113.7180], 16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = [];
    let fokusMarker = null;
    let fokusKoord = null;

    titik.forEach(t => {
      const isFokus = fokusSlug && t.slug === fokusSlug;
      const icon = L.divIcon({
        className: '',
        html: '<span class="pin t' + t.tahap + (isFokus ? ' is-focus' : '') + '">' + t.no + '</span>',
        iconSize: [36, 36],
        iconAnchor: [18, 18]
      });

      const box = document.createElement('div');

      const top = document.createElement('div');
      top.className = 'peta-pop-top';
      const noBadge = document.createElement('span');
      noBadge.className = 'peta-pop-no';
      noBadge.textContent = '#' + t.no;
      const tahapBadge = document.createElement('span');
      tahapBadge.className = 'peta-pop-tahap';
      tahapBadge.textContent = 'Tahap ' + t.tahap + ' · ' + t.tahap_nama;
      top.append(noBadge, tahapBadge);

      const nama = document.createElement('strong');
      nama.className = 'peta-pop-nama';
      nama.textContent = t.nama;

      const lok = document.createElement('div');
      lok.className = 'peta-pop-lok';
      lok.textContent = t.lokasi;

      const meta = document.createElement('div');
      meta.className = 'peta-pop-meta';
      const d1 = document.createElement('div');
      d1.textContent = 'Serapan: ' + t.terserap + ' dari ' + t.pagu + ' (' + t.persen + '%)';
      const d2 = document.createElement('div');
      d2.textContent = 'Kewajaran harga: ' + t.harga;
      meta.append(d1, d2);

      const a = document.createElement('a');
      a.className = 'peta-pop-btn';
      a.href = t.url;
      a.textContent = 'Lihat detail proyek →';

      box.append(top, nama, lok, meta, a);

      const marker = L.marker([t.lat, t.lng], {
        icon,
        title: t.nama
      }).addTo(map).bindPopup(box, { maxWidth: 310 });

      if (isFokus) {
        fokusMarker = marker;
        fokusKoord = [t.lat, t.lng];
      }

      bounds.push([t.lat, t.lng]);
    });

    if (fokusMarker && fokusKoord) {
      map.setView(fokusKoord, 18);
      fokusMarker.openPopup();
    } else if (bounds.length > 1) {
      map.fitBounds(bounds, {
        padding: [40, 40]
      });
    }
  </script>
@endpush
