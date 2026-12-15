@extends('layouts.app')
@section('title', 'Peta proyek')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush
@section('content')
<h1 class="h1s">Peta sebaran proyek</h1>
<div class="mapwrap">
    <div id="peta" class="peta" role="application" aria-label="Peta proyek Kelurahan {{ config('jejakdana.kelurahan') }}"></div>
    <aside class="card" style="display:flex; flex-direction:column; gap:12px;">
        <div>
            <h2 style="margin:0 0 6px 0;">Daftar proyek</h2>
            <div style="font-size:12px; color:#475569; line-height:1.5; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:8px 10px;">
                <div style="font-weight:600; color:#1e293b; margin-bottom:4px;">
                    Warna pin menunjukkan tahap: abu = rencana, hijau = fisik, biru tua = uji publik.
                </div>
                <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
                    <span style="display:inline-flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:#94a3b8; display:inline-block;"></span>
                        Abu: Rencana
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:#16a34a; display:inline-block;"></span>
                        Hijau: Fisik
                    </span>
                    <span style="display:inline-flex; align-items:center; gap:5px;">
                        <span style="width:10px; height:10px; border-radius:50%; background:#1e3a8a; display:inline-block;"></span>
                        Biru tua: Uji publik
                    </span>
                </div>
            </div>
        </div>

        <div style="display:flex; flex-direction:column; gap:10px; max-height:450px; overflow-y:auto; padding-right:2px;">
            @foreach ($titik as $t)
                @php
                    $tahapAngka = (int) ($t['tahap'] ?? 0);
                    if ($tahapAngka === 4) {
                        $pinWarna = '#1e3a8a';
                        $tahapTeks = 'Tahap 4 · Uji publik (pengecekan hasil)';
                        $tagBg = '#eff6ff';
                        $tagFg = '#1e3a8a';
                    } elseif ($tahapAngka === 3) {
                        $pinWarna = '#16a34a';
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
                    $isPerluTinjauan = str_contains(strtolower((string) $hargaLabel), 'tinjauan') || str_contains(strtolower((string) $hargaLabel), 'anomali');
                @endphp

                <div style="border:1px solid #e2e8f0; border-radius:10px; padding:12px; background:#ffffff;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px; flex-wrap:wrap;">
                        <span style="display:inline-flex; align-items:center; gap:7px; font-size:12px; font-weight:600; color:#334155;">
                            <span style="display:inline-flex; align-items:center; justify-content:center; width:24px; height:24px; border-radius:999px; background:{{ $pinWarna }}; color:#ffffff; font-size:12px; font-weight:700;">
                                {{ $t['no'] }}
                            </span>
                            <span>Pin #{{ $t['no'] }}</span>
                        </span>
                        <span style="font-size:11px; font-weight:600; background:{{ $tagBg }}; color:{{ $tagFg }}; padding:3px 8px; border-radius:999px;">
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
                        <a href="{{ $t['url'] }}" style="font-size:12px; font-weight:600; color:#0f766e; text-decoration:none;">
                            Buka rincian proyek →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="mute small" style="margin:0;">Titik koordinat masih perlu dicek ulang di peta sebelum dipakai sebagai data resmi.</p>
    </aside>
</div>
@endsection
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    const titik = @json($titik);
    const map = L.map('peta').setView([-8.1735, 113.7180], 16);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19, attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    const bounds = [];
    titik.forEach(t => {
        const icon = L.divIcon({className: '', html: '<span class="pin t' + t.tahap + '">' + t.no + '</span>', iconSize: [34, 34], iconAnchor: [17, 17]});
        const box = document.createElement('div');
        const nama = document.createElement('strong'); nama.textContent = t.nama;
        const info = document.createElement('div'); info.textContent = 'Tahap ' + t.tahap + ' · Terserap ' + t.persen + '% · Harga: ' + t.harga;
        const a = document.createElement('a'); a.href = t.url; a.textContent = 'Lihat detail prototipeyek';
        box.append(nama, info, a);
        L.marker([t.lat, t.lng], {icon, title: t.nama}).addTo(map).bindPopup(box);
        bounds.push([t.lat, t.lng]);
    });
    if (bounds.length > 1) map.fitBounds(bounds, {padding: [40, 40]});
</script>
@endpush