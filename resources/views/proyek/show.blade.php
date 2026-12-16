@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', $proyek->nama)
@section('content')
  <style>
    #proyek-detail .card {
      border: 1px solid #e1eae7;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .05)
    }

    #proyek-detail .card h2 {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 0
    }

    #proyek-detail .card h2::before {
      content: "";
      flex: none;
      width: 5px;
      height: 20px;
      border-radius: 3px;
      background: #0f6b5c
    }

    #proyek-detail .status-strip {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 12px;
      margin-top: 18px;
      padding-top: 18px;
      border-top: 1px solid #e5ece9
    }

    #proyek-detail .status-box {
      padding: 12px 14px;
      border-radius: 10px;
      background: #f6faf8;
      border: 1px solid #e1eae7;
      display: flex;
      flex-direction: column;
      gap: 4px
    }

    #proyek-detail .status-box span.lbl {
      font-size: .78rem;
      color: #55626f;
      font-weight: 500
    }

    #proyek-detail .status-box strong {
      font-size: 1rem;
      color: #12263a;
      line-height: 1.3
    }

    #proyek-detail .head-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 16px
    }

    #proyek-detail .btn-map {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-height: 44px;
      padding: 0 18px;
      border-radius: 10px;
      background: #12263a;
      color: #fff;
      font: 600 .92rem 'Public Sans', sans-serif;
      text-decoration: none;
      transition: background .15s, transform .1s
    }

    #proyek-detail .btn-map:hover {
      background: #1e3a56;
      color: #fff;
      transform: translateY(-1px)
    }

    #proyek-detail .chip {
      border: 1px solid transparent;
      border-radius: 8px;
      padding: 5px 12px;
      font-weight: 600;
      line-height: 1.3
    }

    #proyek-detail .chip.ok {
      background: #eef8f5;
      border-color: #b5ded3;
      color: #0c5c4e
    }

    #proyek-detail .chip.warn {
      background: #fff7ea;
      border-color: #f1d29b;
      color: #7a4a08
    }

    #proyek-detail .docs li {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap
    }

    #proyek-detail .rab-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
      margin: 14px 0
    }

    #proyek-detail .rab-box {
      padding: 14px;
      border-radius: 10px;
      background: #f7faf9;
      border: 1px solid #e1eae7;
      display: flex;
      flex-direction: column;
      gap: 4px
    }

    #proyek-detail .rab-box span {
      font-size: .8rem;
      color: #55626f
    }

    #proyek-detail .rab-box strong {
      font: 700 1.25rem 'Bricolage Grotesque', sans-serif;
      color: #12263a
    }

    #proyek-detail .rab-box strong.teal {
      color: #0b6b5e
    }

    #proyek-detail .pair {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 12px;
      margin: 14px 0
    }

    #proyek-detail .pair>div {
      display: flex;
      flex-direction: column;
      gap: 6px;
      padding: 16px;
      border: 1px solid #e1eae7;
      border-radius: 10px;
      background: #f7faf9
    }

    #proyek-detail .rab-note {
      padding: 12px 14px;
      border-radius: 10px;
      background: #eef8f5;
      border: 1px solid #cce6de;
      color: #0c5c4e;
      font-size: .9rem;
      line-height: 1.5;
      margin-top: 12px
    }

    #proyek-detail .rab-note.warn {
      background: #fff7ea;
      border-color: #f1d29b;
      color: #7a4a08
    }

    #proyek-detail .vs .box {
      border: 1px solid #e1eae7;
      border-radius: 10px;
      padding: 16px
    }

    #proyek-detail .vs .flagbox {
      background: #fffaf1;
      border-color: #f1d29b
    }

    #proyek-detail .vs-label {
      display: inline-block;
      font-size: .78rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: .04em;
      color: #0b6b5e;
      margin-bottom: 4px
    }

    #proyek-detail .jawab {
      background: #eef8f5;
      border: 1px solid #b5ded3;
      border-radius: 8px;
      padding: 12px 14px
    }

    #proyek-detail .foto {
      max-width: 100%;
      border-radius: 10px
    }

    #proyek-detail .kv dd {
      font-weight: 600;
      word-break: break-word
    }

    #proyek-detail .bar,
    #proyek-detail .bar i {
      border-radius: 6px
    }

    #proyek-detail .trow {
      display: grid;
      grid-template-columns: minmax(0, 1fr) auto auto;
      align-items: center;
      gap: 10px;
      padding: 12px 0
    }

    #proyek-detail .trow .t-ket {
      display: flex;
      flex-direction: column;
      gap: 2px
    }

    #proyek-detail .trow .chip {
      text-align: center;
      white-space: nowrap
    }

    #proyek-detail .btn.block {
      border-radius: 10px;
      transition: transform .2s ease, box-shadow .2s ease
    }

    #proyek-detail .btn.block:hover {
      transform: translateY(-1px);
      box-shadow: 0 8px 18px rgba(15, 107, 92, .25)
    }

    #proyek-detail .vs {
      align-items: start
    }

    #proyek-detail .jawab b {
      display: block;
      margin-bottom: 2px;
      color: #0c5c4e
    }

    @media (min-width:1025px) {
      #proyek-detail .sisi {
        position: sticky;
        top: 16px;
        align-self: start
      }
    }

    @media (max-width:900px) {
      #proyek-detail .status-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr))
      }

      #proyek-detail .rab-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr))
      }
    }

    @media (max-width:560px) {
      #proyek-detail .status-strip,
      #proyek-detail .rab-grid {
        grid-template-columns: minmax(0, 1fr)
      }

      #proyek-detail .trow {
        grid-template-columns: minmax(0, 1fr) auto;
      }

      #proyek-detail .trow .chip {
        grid-column: 1 / -1;
        justify-self: start
      }

      #proyek-detail .head-actions a {
        width: 100%;
        justify-content: center
      }
    }
  </style>

  @php
    $tahapArti = [
      1 => 'Perencanaan anggaran & usulan warga',
      2 => 'Penetapan pelaksana & nilai kontrak',
      3 => 'Pekerjaan fisik sedang berjalan di lapangan',
      4 => 'Uji publik & pemeriksaan hasil bersama warga',
    ];
    $terserap = $proyek->terserap();
    $retensi = $proyek->retensi();
    $belumCair = max(0, (int) $proyek->pagu - $terserap - $retensi);
  @endphp

  <div id="proyek-detail">
    @include('partials.kembali', ['url' => route('proyek.index'), 'label' => 'Kembali ke Daftar Proyek'])

    <div class="page-head">
      <p class="breadcrumb">
        <a href="{{ route('beranda') }}">Beranda</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('proyek.index') }}">Proyek</a>
        <span aria-hidden="true">/</span>
        <span>{{ $proyek->bidang->nama }}</span>
      </p>
      <h1 class="h1s">{{ $proyek->nama }}</h1>
      <p class="lead">{{ $proyek->deskripsi }}</p>

      <div class="status-strip" aria-label="Ringkasan status proyek">
        <div class="status-box">
          <span class="lbl">Status Saat Ini</span>
          <strong>Tahap {{ $proyek->tahap_aktif }} · {{ config('jejakdana.tahap')[$proyek->tahap_aktif] }}</strong>
          <span class="mute small">{{ $tahapArti[$proyek->tahap_aktif] ?? '' }}</span>
        </div>
        <div class="status-box">
          <span class="lbl">Serapan Dana</span>
          <strong>{{ $proyek->persen() }}% ({{ Fmt::rp($terserap) }})</strong>
          <span class="mute small">Dari pagu {{ Fmt::rp($proyek->pagu) }}</span>
        </div>
        <div class="status-box">
          <span class="lbl">Kewajaran Harga</span>
          <strong>{{ $proyek->labelHarga() }}</strong>
          <span class="mute small">
            @if ($proyek->selisihHarga() !== null)
              Selisih {{ $proyek->selisihHarga() > 0 ? '+' : '' }}{{ $proyek->selisihHarga() }}% vs standar
            @else
              Paket non-satuan
            @endif
          </span>
        </div>
        <div class="status-box">
          <span class="lbl">Bukti Lapangan Warga</span>
          <strong>{{ $bukti->count() }} terverifikasi</strong>
          <span class="mute small">
            {{ $menunggu > 0 ? $menunggu . ' menunggu verifikasi' : 'Lokasi: ' . $proyek->lokasi }}
          </span>
        </div>
      </div>

      <div class="head-actions">
        @if ($proyek->lat && $proyek->lng)
          <a class="btn-map" href="{{ route('peta', ['proyek' => $proyek->slug]) }}">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z" />
              <circle cx="12" cy="9.5" r="2.5" />
            </svg>
            Lihat titik lokasi di Peta
          </a>
        @endif
        <a class="btn" href="{{ route('laporan.create', ['proyek' => $proyek->slug]) }}">Kirim bukti warga</a>
      </div>
    </div>

    <div class="detail">
      <div class="stack">

        <section class="card">
          <h2>Jejak tahap proyek</h2>
          <p class="mute small" style="margin-top:0">Setiap proyek melewati 4 tahap berurutan dari perencanaan hingga uji publik bersama warga.</p>
          <ol class="trail">
            @foreach (config('jejakdana.tahap') as $n => $nama)
              @php($tp = $proyek->tahap->firstWhere('tahap', $n))
              @php($status = $tp->status ?? 'belum')
              <li class="{{ $status }}">
                <div class="tname">Tahap {{ $n }} · {{ $nama }}
                  <span class="mute small">
                    {{ ['selesai' => 'Selesai', 'berjalan' => 'Sedang berjalan', 'belum' => 'Belum dimulai'][$status] }}
                    @if ($tp?->mulai)
                      · {{ $tp->mulai->format('d/m/Y') }}@if ($tp->selesai)
                        – {{ $tp->selesai->format('d/m/Y') }}
                      @endif
                    @endif
                  </span>
                </div>
                @if ($n <= $proyek->tahap_aktif)
                  <ul class="docs">
                    @foreach (config("jejakdana.dokumen_wajib.$n") as $jenis)
                      @php($d = $proyek->dokumen->where('tahap', $n)->firstWhere('jenis', $jenis))
                      <li>
                        @if ($d)
                          <span class="chip ok">Tersedia</span>
                          @if ($d->url)
                            <a href="{{ $d->url }}" target="_blank"
                              rel="noopener noreferrer">{{ $jenis }}</a>
                          @else
                            {{ $jenis }}
                          @endif
                        @else
                          <span class="chip warn">Belum dipublikasikan</span> {{ $jenis }}
                        @endif
                      </li>
                    @endforeach
                  </ul>
                @endif
              </li>
            @endforeach
          </ol>
        </section>

        <section class="card">
          <div class="split">
            <h2>Rincian RAB &amp; Alokasi Dana</h2>
            <span class="chip {{ $proyek->labelClass() }}">
              @if ($proyek->selisihHarga() !== null)
                {{ $proyek->selisihHarga() > 0 ? '+' : '' }}{{ $proyek->selisihHarga() }}% ·
              @endif{{ $proyek->labelHarga() }}
            </span>
          </div>

          <div class="rab-grid">
            <div class="rab-box">
              <span>Total Anggaran (Pagu)</span>
              <strong>{{ Fmt::rp($proyek->pagu) }}</strong>
            </div>
            <div class="rab-box">
              <span>Sudah Dicairkan ({{ $proyek->persen() }}%)</span>
              <strong class="teal">{{ Fmt::rp($terserap) }}</strong>
            </div>
            <div class="rab-box">
              <span>{{ $retensi > 0 ? 'Ditahan / Belum Cair' : 'Belum Dicairkan' }}</span>
              <strong>{{ Fmt::rp($belumCair + $retensi) }}</strong>
            </div>
          </div>

          @if ($proyek->ssh && $proyek->harga_satuan)
            <div class="pair">
              <div>
                <span class="mute small">Volume &amp; Harga Satuan Proyek</span>
                <strong class="big">{{ Fmt::full($proyek->harga_satuan) }} /{{ $proyek->satuan ?? $proyek->ssh->satuan }}</strong>
                @if ($proyek->volume !== null)
                  <span class="mute small">
                    Volume: {{ rtrim(rtrim(number_format((float) $proyek->volume, 2, ',', '.'), '0'), ',') }} {{ $proyek->satuan ?? $proyek->ssh->satuan }}
                  </span>
                @endif
              </div>
              <div>
                <span class="mute small">Standar Satuan Harga (Acuan)</span>
                <strong class="big teal">{{ Fmt::full($proyek->ssh->harga) }} /{{ $proyek->ssh->satuan }}</strong>
                <span class="mute small">{{ $proyek->ssh->uraian }}</span>
              </div>
            </div>
            @php($selisih = $proyek->selisihHarga())
            @if ($selisih !== null)
              <div class="rab-note {{ $proyek->labelClass() === 'warn' ? 'warn' : '' }}">
                @if ($selisih <= 0)
                  <strong>Penjelasan sederhana:</strong> Harga satuan proyek ini lebih rendah atau sama dengan standar acuan ({{ $selisih }}%).
                @elseif ($selisih <= config('jejakdana.ambang_wajar'))
                  <strong>Penjelasan sederhana:</strong> Harga satuan proyek masih dalam batas wajar (+{{ $selisih }}% dari standar acuan).
                @else
                  <strong>Perlu perhatian warga:</strong> Harga satuan lebih tinggi {{ $selisih }}% dari standar acuan. Ini sinyal awal untuk dicek bersama, bukan vonis, karena bisa dipengaruhi spesifikasi khusus di lapangan.
                @endif
              </div>
            @endif
          @elseif ($proyek->ssh)
            <p class="mute" style="margin-top:8px">Acuan standar harga: {{ $proyek->ssh->uraian }} ({{ Fmt::full($proyek->ssh->harga) }} /{{ $proyek->ssh->satuan }}). Harga satuan proyek belum diisi.</p>
          @else
            <p class="mute" style="margin-top:8px">Proyek ini berupa paket kegiatan menyeluruh, sehingga anggaran tidak dipecah per satuan ukuran.</p>
          @endif
        </section>

        <section class="card">
          <h2>Klaim pelaksana vs kondisi lapangan</h2>
          <p class="mute small" style="margin-top:0">Bandingkan laporan progres dari pelaksana dengan bukti foto dan catatan warga di lokasi.</p>
          <div class="vs">
            <div class="box">
              <span class="vs-label">Klaim Pelaksana</span>
              <div class="mute small">{{ $proyek->pelaksana->nama }}</div>
              <p>{{ $proyek->klaim ?? 'Belum ada klaim yang dipublikasikan.' }}</p>
            </div>
            <div class="stack">
              @forelse ($bukti as $l)
                <div class="box {{ $l->kesesuaian === 'tidak_sesuai' ? 'flagbox' : '' }}">
                  <div class="split">
                    <div>
                      <span class="vs-label">Kondisi Lapangan</span>
                      <div class="mute small">Bukti warga · {{ $l->pelaporPublik() }} · {{ $l->created_at->format('d/m/Y') }}</div>
                    </div>
                    <span class="chip {{ $l->kesesuaian === 'sesuai' ? 'ok' : 'warn' }}">{{ $l->kesesuaianLabel() }}</span>
                  </div>
                  <p>{{ $l->catatan }}</p>
                  @if ($l->foto)
                    <a href="{{ asset('storage/' . $l->foto) }}" target="_blank" rel="noopener"><img class="foto"
                        src="{{ asset('storage/' . $l->foto) }}" alt="Foto bukti warga" loading="lazy"></a>
                  @endif
                  @if ($l->jawaban)
                    <p class="jawab"><b>Jawaban kelurahan:</b> {{ $l->jawaban }}</p>
                  @endif
                </div>
              @empty
                <div class="box">
                  <span class="vs-label">Kondisi Lapangan</span>
                  <p class="mute">Belum ada bukti warga yang terverifikasi untuk proyek ini.</p>
                </div>
              @endforelse
              @if ($menunggu > 0)
                <p class="mute small">{{ $menunggu }} laporan lain sedang menunggu verifikasi.</p>
              @endif
            </div>
          </div>
        </section>
      </div>

      <aside class="stack sisi">
        <section class="card">
          <h2>Ringkasan proyek</h2>
          <dl class="kv">
            <dt>Pagu</dt>
            <dd>{{ Fmt::rp($proyek->pagu) }}</dd>
            <dt>Terserap</dt>
            <dd>{{ Fmt::rp($terserap) }} ({{ $proyek->persen() }}%)</dd>
            @if ($retensi > 0)
              <dt>Retensi ditahan</dt>
              <dd>{{ Fmt::rp($retensi) }}</dd>
            @endif
            <dt>Pelaksana</dt>
            <dd>{{ $proyek->pelaksana->nama }}</dd>
            <dt>Lokasi</dt>
            <dd>{{ $proyek->lokasi }}</dd>
          </dl>
          <div class="bar" aria-hidden="true"><i style="width: {{ min(100, $proyek->persen()) }}%"></i></div>
          @if ($proyek->lat && $proyek->lng)
            <a class="btn-map" style="width:100%;margin-top:12px" href="{{ route('peta', ['proyek' => $proyek->slug]) }}">
              <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z" />
                <circle cx="12" cy="9.5" r="2.5" />
              </svg>
              Buka titik di Peta
            </a>
          @endif
        </section>

        <section class="card">
          <h2>Jadwal pencairan (Termin)</h2>
          @foreach ($proyek->termin as $t)
            <div class="trow">
              <div class="t-ket">
                <strong>{{ $t->keterangan ?? 'Termin ' . $t->urutan }}</strong>
                @if ($t->tanggal)
                  <span class="mute small">Dibayar {{ $t->tanggal->format('d/m/Y') }}</span>
                @endif
              </div>
              <b>{{ Fmt::rp($t->nilai) }}</b>
              <span class="chip {{ $t->status === 'dibayar' ? 'ok' : 'warn' }}">
                {{ ['dibayar' => 'Dibayar', 'ditahan' => 'Ditahan', 'belum' => 'Belum cair'][$t->status] }}
              </span>
            </div>
          @endforeach
        </section>

        <section class="card">
          <h2>Lihat kondisi di lapangan?</h2>
          <p class="mute small">Kirim catatan dan foto untuk proyek ini agar bisa dibandingkan bersama.</p>
          <a class="btn block" href="{{ route('laporan.create', ['proyek' => $proyek->slug]) }}">Kirim bukti warga</a>
        </section>
      </aside>
    </div>
  </div>

  <script>
    (function() {
      var sisi = document.querySelector('#proyek-detail .sisi');
      if (!sisi) return;

      function atur() {
        if (window.innerWidth < 1025) {
          sisi.style.top = '';
          return;
        }
        sisi.style.top = Math.min(16, window.innerHeight - sisi.offsetHeight - 16) + 'px';
      }
      window.addEventListener('resize', atur);
      window.addEventListener('load', atur);
      atur();
    })();
  </script>
@endsection
