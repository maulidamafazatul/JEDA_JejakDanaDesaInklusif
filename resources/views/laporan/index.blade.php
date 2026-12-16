@extends('layouts.app')
@section('title', 'Laporan warga')
@section('content')
  @php
    $terverifikasi = ['terverifikasi', 'ditindaklanjuti'];
    [$sudah, $belum] = $laporan->partition(fn($l) => in_array($l->status, $terverifikasi));
    $ikon = [
        'semua' => 'M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01',
        'belum' => 'M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
        'sudah' => 'M8 12l3 3 5-6M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z',
    ];
    $grup = [
        'semua' => ['Semua', $laporan],
        'belum' => ['Belum Terverifikasi', $belum],
        'sudah' => ['Sudah Terverifikasi', $sudah],
    ];
  @endphp

  <style>
    #daftar-laporan {
      --utama: #0f6b5c
    }

<<<<<<< HEAD
@include('partials.kembali', ['url' => route('beranda'), 'label' => 'Kembali ke Beranda'])
<div class="page-head">
    <h1 class="h1s">Pusat laporan warga</h1>
    <p class="lead">Pantau laporan kondisi lapangan dari warga dan tanggapan resmi kelurahan.</p>
</div>
<section class="metrics">
=======
    .lw-tabs {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
      margin: 12px 0 22px
    }

    .lw-tab {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      min-height: 52px;
      padding: 10px 16px;
      border: 1.5px solid #dbe5e3;
      border-radius: 8px;
      background: #fff;
      font: inherit;
      font-weight: 600;
      color: #42565c;
      cursor: pointer;
      transition: all .2s ease
    }

    .lw-tab:hover {
      border-color: var(--utama);
      color: var(--utama);
      transform: translateY(-1px);
      box-shadow: 0 6px 16px rgba(15, 107, 92, .12)
    }

    .lw-tab:focus-visible {
      outline: 3px solid #9fd6c9;
      outline-offset: 2px
    }

    .lw-tab[aria-selected="true"] {
      background: var(--utama);
      border-color: var(--utama);
      color: #fff;
      box-shadow: 0 8px 20px rgba(15, 107, 92, .25)
    }

    .lw-tab svg {
      width: 20px;
      height: 20px;
      flex: none
    }

    @media (max-width:640px) {
      .lw-tabs {
        grid-template-columns: 1fr
      }

      .lw-tab {
        justify-content: flex-start
      }
    }

    .lw-card {
      border: 1px solid #e8edec;
      border-left: 4px solid #1f9d82;
      border-radius: 12px;
      padding: 16px 20px;
      margin-bottom: 12px
    }

    .lw-card.tunggu {
      border-left-color: #e3a33b
    }

    .lw-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 12px;
      flex-wrap: wrap
    }

    .lw-badges {
      display: flex;
      gap: 8px;
      flex-wrap: wrap
    }

    .lw-kosong {
      text-align: center;
      padding: 32px
    }

    .lw-badges {
      align-items: center
    }

    #daftar-laporan .lw-label {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      box-sizing: border-box;
      height: 36px;
      min-width: 128px;
      padding: 0 14px;
      border: 1px solid;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 600;
      line-height: 1;
      white-space: nowrap
    }

    #daftar-laporan .lw-status {
      min-width: 210px
    }

    #daftar-laporan .lw-label.ok {
      background: #eef8f5;
      border-color: #b5ded3;
      color: #0c5c4e
    }

    #daftar-laporan .lw-label.warn {
      background: #fff7ea;
      border-color: #f1d29b;
      color: #7a4a08
    }

    .lw-label svg {
      width: 17px;
      height: 17px;
      flex: none
    }

    @media (max-width:640px) {
      .lw-badges {
        width: 100%
      }

      #daftar-laporan .lw-label,
      #daftar-laporan .lw-status {
        flex: 1;
        min-width: 0;
        white-space: normal
      }
    }

    .lw-pill {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      box-sizing: border-box;
      min-width: 210px;
      padding: 7px 18px 7px 7px;
      border: 1px solid;
      border-radius: 10px;
      line-height: 1.25
    }

    .lw-pill-ico {
      flex: none;
      display: grid;
      place-items: center;
      width: 38px;
      height: 38px;
      border-radius: 8px;
      color: #fff
    }

    .lw-pill-ico svg {
      width: 20px;
      height: 20px
    }

    .lw-pill-txt {
      display: flex;
      flex-direction: column;
      gap: 1px
    }

    .lw-pill-txt b {
      font-size: 14px;
      font-weight: 700
    }

    .lw-pill-txt small {
      font-size: 12px;
      font-weight: 500;
      opacity: .85
    }

    .lw-pill.ok {
      background: #eef8f5;
      border-color: #b5ded3;
      color: #0c5c4e
    }

    .lw-pill.ok .lw-pill-ico {
      background: #0f6b5c
    }

    .lw-pill.warn {
      background: #fff7ea;
      border-color: #f1d29b;
      color: #7a4a08
    }

    .lw-pill.warn .lw-pill-ico {
      background: #d9a21b
    }

    @media (max-width:640px) {
      .lw-pill {
        width: 100%
      }
    }

    .lw-balasan {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      margin-top: 14px;
      padding: 14px 16px;
      background: #eef8f5;
      border: 1px solid #b5ded3;
      border-radius: 8px;
      line-height: 1.6
    }

    .lw-balasan-ikon {
      flex: none;
      display: flex;
      align-items: center;
      justify-content: center;
      width: 36px;
      height: 36px;
      border-radius: 8px;
      background: #0f6b5c;
      color: #fff
    }

    .lw-balasan-ikon svg {
      width: 19px;
      height: 19px
    }

    .lw-balasan strong {
      display: block;
      margin-bottom: 2px;
      color: #0c5c4e
    }

    .lw-balasan p {
      margin: 0;
      color: #24393f
    }
  </style>

  <h1 class="h1s">Pusat laporan warga</h1>
  <section class="metrics">
>>>>>>> origin/main
    <div class="card"><span class="mute">Total laporan</span><strong class="big">{{ $total }}</strong></div>
    <div class="card"><span class="mute">Sesuai</span><strong class="big teal">{{ $sesuai }}</strong></div>
    <div class="card"><span class="mute">Tidak Sesuai</span><strong class="big warnt">{{ $tidak }}</strong>
    </div>
  </section>

  <section class="card" id="daftar-laporan">
    <div class="split">
      <h2>Daftar laporan</h2>
    </div>

    @if ($laporan->isEmpty())
      <div class="empty">
        <p class="mute">Belum ada laporan. Jadilah yang pertama mengirim bukti lapangan.</p><a class="btn"
          href="{{ route('laporan.create') }}">Lapor temuan</a>
      </div>
    @else
      <div class="lw-tabs" role="tablist">
        @foreach ($grup as $key => [$label, $data])
          <button type="button" class="lw-tab" role="tab" data-tab="{{ $key }}"
            aria-selected="{{ $loop->first ? 'true' : 'false' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path d="{{ $ikon[$key] }}" />
            </svg>
            {{ $label }}
          </button>
        @endforeach
      </div>

      @foreach ($grup as $key => [$label, $data])
        <div role="tabpanel" data-panel="{{ $key }}" @unless ($loop->first) hidden @endunless>
          @forelse ($data as $l)
            @php $ok = in_array($l->status, $terverifikasi); @endphp
            <article class="lw-card {{ $ok ? '' : 'tunggu' }}">
              <div class="lw-row">
                <div>
                  <b>{{ $l->pelaporPublik() }}</b>
                  <div class="mute small">{{ $l->created_at->format('d/m/Y') }} · <a
                      href="{{ route('proyek.show', $l->proyek) }}">{{ $l->proyek->nama }}</a></div>
                </div>
                <div class="lw-badges">
                  @php $sesuaiLaporan = $l->kesesuaian === 'sesuai'; @endphp
                  <div class="lw-pill {{ $sesuaiLaporan ? 'ok' : 'warn' }}">
                    <span class="lw-pill-ico">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path
                          d="{{ $sesuaiLaporan ? 'M8 12l3 3 5-6M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z' : 'M12 8v5M12 16.5h.01M10.3 3.9L2.6 17.2A2 2 0 0 0 4.3 20h15.4a2 2 0 0 0 1.7-2.8L13.7 3.9a2 2 0 0 0-3.4 0z' }}" />
                      </svg>
                    </span>
                    <span class="lw-pill-txt">
                      <b>{{ $l->kesesuaianLabel() }}</b>
                      <small>{{ $l->statusLabel() }}</small>
                    </span>
                  </div>
                </div>
              </div>
              @if ($l->jawaban)
                <div class="lw-balasan small">
                  <span class="lw-balasan-ikon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                      stroke-linejoin="round" aria-hidden="true">
                      <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                  </span>
                  <div>
                    <strong>Tanggapan kelurahan</strong>
                    <p>{{ $l->jawaban }}</p>
                  </div>
                </div>
              @endif
            </article>
          @empty
            <p class="mute lw-kosong">Belum ada laporan di kategori ini.</p>
          @endforelse
        </div>
      @endforeach
    @endif
  </section>

  <script>
    (function() {
      var root = document.getElementById('daftar-laporan');
      root.querySelectorAll('.lw-tab').forEach(function(tab) {
        tab.addEventListener('click', function() {
          root.querySelectorAll('.lw-tab').forEach(function(t) {
            t.setAttribute('aria-selected', t === tab);
          });
          root.querySelectorAll('[data-panel]').forEach(function(p) {
            p.hidden = p.dataset.panel !== tab.dataset.tab;
          });
        });
      });
    })();
  </script>
@endsection
