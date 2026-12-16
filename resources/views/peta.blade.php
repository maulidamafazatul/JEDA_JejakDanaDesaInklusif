@extends('layouts.app')
@section('title', 'Peta proyek')
@push('head')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush
@section('content')
  <h1 class="h1s">Peta sebaran proyek</h1>
  <style>
    #peta-halaman {
      display: grid;
      grid-template-columns: minmax(0, 1fr) 340px;
      gap: 24px;
      align-items: stretch
    }

    #peta-halaman .kartu-peta {
      display: flex;
      flex-direction: column;
      box-sizing: border-box;
      height: 680px;
      margin: 0;
      padding: 0;
      overflow: hidden;
      background: #fff;
      border: 1px solid #e1eae7;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .08)
    }

    #peta-halaman .kepala {
      box-sizing: border-box;
      min-height: 92px;
      padding: 18px 20px;
      border-bottom: 1px solid #e1eae7
    }

    #peta-halaman .kepala h2 {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 8px;
      font-size: 19px
    }

    #peta-halaman .kepala h2::before {
      content: "";
      width: 5px;
      height: 20px;
      border-radius: 3px;
      background: #0f6b5c
    }

    #peta-halaman .keterangan {
      display: flex;
      flex-wrap: wrap;
      gap: 6px 16px;
      font-size: 13px;
      color: #4a6166
    }

    #peta-halaman .keterangan span {
      display: inline-flex;
      align-items: center;
      gap: 6px
    }

    #peta-halaman .keterangan i {
      width: 10px;
      height: 10px;
      border-radius: 50%
    }

    #peta-halaman #peta {
      flex: 1;
      width: 100%;
      height: auto;
      min-height: 0;
      margin: 0;
      border: 0;
      border-radius: 0
    }

    #peta-halaman .daftar {
      flex: 1;
      min-height: 0;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 12px;
      padding: 16px
    }

    #peta-halaman .catatan {
      margin: 0;
      padding: 12px 20px;
      border-top: 1px solid #e1eae7
    }

    #peta-halaman .pin.t1,
    #peta-halaman .pin.t2 {
      background: #94a3b8
    }

    #peta-halaman .pin.t3 {
      background: #0f6b5c
    }

    #peta-halaman .pin.t4 {
      background: #12263a
    }

    @media (max-width:900px) {
      #peta-halaman {
        grid-template-columns: minmax(0, 1fr)
      }

      #peta-halaman .kartu-peta {
        height: 520px
      }
    }
  </style>
  <div id="peta-halaman">
    <section class="kartu-peta">
      <div class="kepala">
        <h2>Peta lokasi</h2>
        <div class="keterangan">
          <span><i style="background:#94a3b8"></i>Rencana</span>
          <span><i style="background:#0f6b5c"></i>Fisik</span>
          <span><i style="background:#12263a"></i>Uji publik</span>
        </div>
      </div>
      <div id="peta" class="peta" role="application"
        aria-label="Peta proyek Kelurahan {{ config('jejakdana.kelurahan') }}"></div>
    </section>

    <aside class="kartu-peta">
      <div class="kepala">
        <h2>Daftar proyek</h2>
        <div class="keterangan">{{ count($titik) }} proyek di peta</div>
      </div>

      <div class="daftar">
        @foreach ($titik as $t)
          @php
            $tahapAngka = (int) ($t['tahap'] ?? 0);
            if ($tahapAngka === 4) {
                $pinWarna = '#12263a';
                $tahapTeks = 'Tahap 4 · Uji publik (pengecekan hasil)';
                $tagBg = '#eff6ff';
                $tagFg = '#12263a';
            } elseif ($tahapAngka === 3) {
                $pinWarna = '#0f6b5c';
                $tahapTeks = 'Tahap 3 · Fisik (pengerjaan di lapangan)';
                $tagBg = '#f0fdf4';
                $tagFg = '#15803d';
            } else {
                $pinWarna = '#94a3b8';
                $tahapTeks = 'Tahap ' . ($t['tahap'] ?? 1) . ' · Rencana (persiapan/awal)';
                $tagBg = '#f1f5f9';
                $tagFg = '#334155';
            }

            $hargaLabel = $t['harga'] ?? '-';
            $isPerluTinjauan =
                str_contains(strtolower((string) $hargaLabel), 'tinjauan') ||
                str_contains(strtolower((string) $hargaLabel), 'anomali');
          @endphp

          <div style="border:1px solid #e2e8f0; border-radius:10px; padding:12px; background:#ffffff;">
            <div
              style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px; flex-wrap:wrap;">
              <span
                style="display:inline-flex; align-items:center; gap:7px; font-size:12px; font-weight:600; color:#334155;">
                <span
                  style="display:inline-flex; align-items:center; justify-content:center; width:24px; height:24px; border-radius:999px; background:{{ $pinWarna }}; color:#ffffff; font-size:12px; font-weight:700;">
                  {{ $t['no'] }}
                </span>
                <span
                  style="font-size:11px; font-weight:600; background:{{ $tagBg }}; color:{{ $tagFg }}; padding:3px 8px; border-radius:999px;">
                  {{ $tahapTeks }}
                </span>
            </div>

            <div style="font-size:14px; font-weight:700; color:#0f172a; line-height:1.35; margin-bottom:8px;">
              {{ $t['nama'] }}
            </div>

            <div style="font-size:12px; color:#475569; line-height:1.5; margin-bottom:10px;">
              <div>Dana terpakai: <strong style="color:#0f172a;">{{ $t['persen'] }}%</strong> dari anggaran proyek</div>
              <div>
                Kewajaran harga:
                <strong style="color:{{ $isPerluTinjauan ? '#b45309' : '#15803d' }};">
                  {{ $hargaLabel }}
                </strong>
              </div>
            </div>

            <div style="border-top:1px solid #f1f5f9; padding-top:8px; display:flex; justify-content:flex-end;">
              <a href="{{ $t['url'] }}"
                style="font-size:12px; font-weight:600; color:#0f766e; text-decoration:none;">
                Buka rincian proyek →
              </a>
            </div>
          </div>
        @endforeach
      </div>


    </aside>
  </div>
@endsection
@push('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script>
    const titik = @json($titik);
    const map = L.map('peta').setView([-8.1735, 113.7180], 16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = [];
    titik.forEach(t => {
      const icon = L.divIcon({
        className: '',
        html: '<span class="pin t' + t.tahap + '">' + t.no + '</span>',
        iconSize: [34, 34],
        iconAnchor: [17, 17]
      });
      const box = document.createElement('div');
      const nama = document.createElement('strong');
      nama.textContent = t.nama;
      const info = document.createElement('div');
      info.textContent = 'Tahap ' + t.tahap + ' · Terserap ' + t.persen + '% · Harga: ' + t.harga;
      const a = document.createElement('a');
      a.href = t.url;
      a.textContent = 'Lihat detail proyek';
      box.append(nama, info, a);
      L.marker([t.lat, t.lng], {
        icon,
        title: t.nama
      }).addTo(map).bindPopup(box);
      bounds.push([t.lat, t.lng]);
    });
    if (bounds.length > 1) map.fitBounds(bounds, {
      padding: [40, 40]
    });
  </script>
@endpush
