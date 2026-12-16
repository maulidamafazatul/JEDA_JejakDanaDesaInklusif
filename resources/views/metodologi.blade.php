@extends('layouts.app')
@section('title', 'Metodologi')

@push('head')
  <style>
    .mt-wrap {
      width: 100%;
      max-width: none;
      margin: 0;
    }

    .mt-hero {
      max-width: none;
      margin-bottom: 24px;
    }

    .mt-eyebrow {
      margin: 0 0 8px;
      font-size: .8rem;
      font-weight: 700;
      letter-spacing: .08em;
      text-transform: uppercase;
      color: #0b6b5c;
    }

    .mt-hero h1 {
      margin: 0 0 10px;
    }

    .mt-lead {
      margin: 0;
      font-size: 1.02rem;
      line-height: 1.6;
      color: #2c3e47;
      max-width: 72ch;
    }

    .mt-sec {
      margin-top: 24px;
    }

    .mt-sec-head {
      margin-bottom: 22px;
      padding-bottom: 16px;
      border-bottom: 1px solid #e1eae7;
    }

    .mt-sec-head h2 {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 6px;
      font-size: 1.25rem;
      color: #12263a;
    }

    .mt-sec-head h2::before {
      content: "";
      flex: none;
      width: 5px;
      height: 20px;
      border-radius: 3px;
      background: #0b6b5c;
    }

    .mt-sec-head p {
      margin: 0;
      color: #2c3e47;
      line-height: 1.55;
      max-width: 72ch;
      font-size: .98rem;
    }

    /* ===== Kartu sumber data ===== */
    .mt-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
    }

    .mt-card {
      position: relative;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      gap: 10px;
      padding: 24px;
      background: #fff;
      border: 1px solid #d5e1dd;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .06);
      transition: transform .2s, box-shadow .2s;
    }

    .mt-card::before {
      content: '';
      position: absolute;
      inset: 0 0 auto 0;
      height: 4px;
      background: var(--ac, #0b6b5c);
    }

    .mt-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 28px rgba(16, 42, 52, .12);
    }

    .mt-card.simulasi {
      --ac: #d9a21b;
      --acbg: #fdf4dc;
      --acfg: #7a4300;
    }

    .mt-card.resmi {
      --ac: #2f7f9e;
      --acbg: #e5f1f6;
      --acfg: #184e63;
    }

    .mt-card.riil {
      --acbg: #e8f3f0;
      --acfg: #084c41;
    }

    .mt-ico {
      width: 46px;
      height: 46px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      background: var(--acbg);
      color: var(--acfg);
    }

    .mt-ico svg {
      width: 23px;
      height: 23px;
    }

    .mt-tag {
      align-self: flex-start;
      padding: 4px 12px;
      border-radius: 999px;
      background: var(--acbg);
      color: var(--acfg);
      font-size: .8rem;
      font-weight: 700;
    }

    .mt-card h3 {
      margin: 0;
      font-size: 1.15rem;
      color: #12263a;
    }

    .mt-card p {
      margin: 0;
      color: #2c3e47;
      line-height: 1.6;
      font-size: .95rem;
    }

    /* ===== Label harga ===== */
    .mt-panel {
      background: #fff;
      border: 1px solid #d5e1dd;
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .06);
    }

    .mt-scale {
      display: flex;
      height: 14px;
      border-radius: 999px;
      overflow: hidden;
      gap: 3px;
      margin-bottom: 10px;
    }

    .mt-scale i {
      display: block;
    }

    .mt-scale .s1 {
      flex: 25;
      background: #0b6b5c;
    }

    .mt-scale .s2 {
      flex: 35;
      background: #e0a82e;
    }

    .mt-scale .s3 {
      flex: 40;
      background: #c4543f;
    }

    .mt-ticks {
      display: flex;
      justify-content: space-between;
      font-size: .84rem;
      font-weight: 600;
      color: #3d4c56;
      margin-bottom: 20px;
      font-variant-numeric: tabular-nums;
    }

    .mt-levels {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 14px;
    }

    .mt-level {
      padding: 16px 18px;
      border-radius: 12px;
      background: #f7faf9;
      border: 1px solid #dde6e2;
    }

    .mt-pill {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: .82rem;
      font-weight: 700;
      background: var(--lb);
      color: var(--lf);
    }

    .mt-pill::before {
      content: '';
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--ld);
    }

    .mt-level.wajar {
      --lb: #e0f1ec;
      --lf: #084c41;
      --ld: #0b6b5c;
    }

    .mt-level.perhatian {
      --lb: #fdf1d3;
      --lf: #7a4300;
      --ld: #e0a82e;
    }

    .mt-level.tinjau {
      --lb: #fbe6e1;
      --lf: #8f2d1e;
      --ld: #c4543f;
    }

    .mt-level strong {
      display: block;
      margin: 12px 0 4px;
      font-size: 1.15rem;
      color: #12263a;
      font-variant-numeric: tabular-nums;
    }

    .mt-level p {
      margin: 0;
      font-size: .92rem;
      line-height: 1.55;
      color: #2c3e47;
    }

    /* ===== Aturan tahap ===== */
    .mt-steps {
      list-style: none;
      margin: 0;
      padding: 0;
    }

    .mt-step {
      position: relative;
      display: grid;
      grid-template-columns: 44px 1fr;
      gap: 0 18px;
      padding-bottom: 26px;
    }

    .mt-step:last-child {
      padding-bottom: 0;
    }

    .mt-step::before {
      content: '';
      position: absolute;
      left: 21px;
      top: 44px;
      bottom: 0;
      width: 2px;
      background: linear-gradient(#0b6b5c55, #0b6b5c15);
    }

    .mt-step:last-child::before {
      display: none;
    }

    .mt-n {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      background: #0b6b5c;
      color: #fff;
      font-weight: 700;
      box-shadow: 0 8px 18px -10px rgba(11, 107, 92, .9);
      z-index: 1;
    }

    .mt-step h3 {
      margin: 8px 0 10px;
      font-size: 1.05rem;
      color: #12263a;
    }

    .mt-docs {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin: 0;
    }

    .mt-doc {
      display: inline-flex;
      align-items: center;
      padding: 9px 20px;
      border-radius: 999px;
      background: linear-gradient(180deg, #ffffff, #f2f8f6);
      border: 1px solid rgba(11, 107, 92, .30);
      color: #0a5448;
      font-size: .88rem;
      font-weight: 600;
      line-height: 1.2;
      letter-spacing: .01em;
      box-shadow: 0 1px 2px rgba(18, 38, 58, .05), 0 8px 16px -12px rgba(11, 107, 92, .6);
      transition: background .15s, border-color .15s, color .15s, transform .15s, box-shadow .15s;
    }

    .mt-doc:hover {
      background: #0b6b5c;
      border-color: #0b6b5c;
      color: #fff;
      transform: translateY(-1px);
      box-shadow: 0 10px 20px -12px rgba(11, 107, 92, .9);
    }

    .mt-note {
      display: flex;
      gap: 12px;
      align-items: flex-start;
      margin-top: 26px;
      padding: 14px 16px;
      border-radius: 14px;
      background: #eef7f4;
      border: 1px solid rgba(11, 107, 92, .18);
      color: #1d3a35;
      font-size: .92rem;
      line-height: 1.55;
    }

    .mt-note svg {
      width: 20px;
      height: 20px;
      flex: none;
      margin-top: 1px;
      color: #0b6b5c;
    }

    @media (max-width: 900px) {

      .mt-grid,
      .mt-levels {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 520px) {
      .mt-panel {
        padding: 22px 18px;
      }

      .mt-step {
        grid-template-columns: 38px 1fr;
        gap: 0 14px;
      }

      .mt-n {
        width: 38px;
        height: 38px;
      }

      .mt-step::before {
        left: 18px;
        top: 38px;
      }
    }
  </style>
@endpush

@section('content')
  <div class="mt-wrap">
    @include('partials.kembali', ['url' => route('beranda'), 'label' => 'Kembali ke Beranda'])
    <header class="mt-hero page-head">
      <p class="mt-eyebrow">Metodologi</p>
      <h1 class="h1s">Dari mana data ini?</h1>
      <p class="mt-lead">Transparansi dimulai dari kejelasan sumber. Berikut asal data, cara membaca label harga, dan
        aturan tahap proyek di JejakDana.</p>
    </header>

    {{-- Sumber data --}}
    <section class="mt-grid" aria-label="Sumber data">
      <article class="mt-card riil">
        <div class="mt-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z" />
            <circle cx="12" cy="9.5" r="2.5" />
          </svg>
        </div>
        <span class="mt-tag">Riil</span>
        <h3>Wilayah</h3>
        <p>Nama kelurahan, kecamatan, alamat kantor, dan nama lingkungan mengacu sumber publik. Titik koordinat proyek
          masih perlu diverifikasi di peta.</p>
      </article>

      <article class="mt-card resmi">
        <div class="mt-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M12 3l9 4.5v1H3v-1z" />
            <path d="M5.5 11v6M10 11v6M14 11v6M18.5 11v6" />
            <path d="M3 20h18" />
          </svg>
        </div>
        <span class="mt-tag">Rujukan resmi</span>
        <h3>Regulasi</h3>
        <p>Dana Kelurahan Rp200 juta per kelurahan untuk TA 2026 (KMK 366/2025). Bidang sarana prasarana dan pemberdayaan
          mengacu Permendagri 130/2018.</p>
      </article>

      <article class="mt-card simulasi">
        <div class="mt-ico" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M9 3h6" />
            <path d="M10 3v6.2L4.8 18a2 2 0 0 0 1.7 3h11a2 2 0 0 0 1.7-3L14 9.2V3" />
            <path d="M7.5 15h9" />
          </svg>
        </div>
        <span class="mt-tag">Simulasi</span>
        <h3>Angka proyek</h3>
        <p>Pagu bidang, RAB, harga satuan, pelaksana, termin, dan laporan warga disusun untuk menguji fitur. Bukan data
          resmi kelurahan.</p>
      </article>
    </section>

    {{-- Label harga --}}
    <section class="mt-sec" aria-labelledby="mt-harga">
      <div class="mt-panel">
        <div class="mt-sec-head">
          <h2 id="mt-harga">Cara membaca label harga</h2>
          <p>Label dihitung dari selisih harga satuan proyek terhadap harga standar.</p>
        </div>
        <div class="mt-scale" aria-hidden="true"><i class="s1"></i><i class="s2"></i><i class="s3"></i></div>
        <div class="mt-ticks" aria-hidden="true">
          <span>0%</span>
          <span>{{ config('jejakdana.ambang_wajar') }}%</span>
          <span>{{ config('jejakdana.ambang_perhatian') }}%</span>
          <span>lebih tinggi</span>
        </div>
        <div class="mt-levels">
          <div class="mt-level wajar">
            <span class="mt-pill">Wajar</span>
            <strong>&le; {{ config('jejakdana.ambang_wajar') }}%</strong>
            <p>Selisih dengan standar {{ config('jejakdana.ambang_wajar') }}% atau kurang.</p>
          </div>
          <div class="mt-level perhatian">
            <span class="mt-pill">Perhatian</span>
            <strong>{{ config('jejakdana.ambang_wajar') }}% &ndash; {{ config('jejakdana.ambang_perhatian') }}%</strong>
            <p>Selisih di atas {{ config('jejakdana.ambang_wajar') }}% sampai {{ config('jejakdana.ambang_perhatian') }}%.
            </p>
          </div>
          <div class="mt-level tinjau">
            <span class="mt-pill">Perlu Tinjauan</span>
            <strong>&gt; {{ config('jejakdana.ambang_perhatian') }}%</strong>
            <p>Selisih di atas {{ config('jejakdana.ambang_perhatian') }}%. Ini sinyal awal untuk diperiksa, bukan vonis.
            </p>
          </div>
        </div>
      </div>
    </section>

    {{-- Aturan tahap --}}
    <section class="mt-sec" aria-labelledby="mt-tahap">
      <div class="mt-panel">
        <div class="mt-sec-head">
          <h2 id="mt-tahap">Aturan tahap proyek</h2>
          <p>Sebuah proyek hanya bisa pindah ke tahap berikutnya setelah dokumen wajib tahap itu dipublikasikan.</p>
        </div>
        <ol class="mt-steps">
          @foreach (config('jejakdana.dokumen_wajib') as $n => $docs)
            <li class="mt-step">
              <span class="mt-n" aria-hidden="true">{{ $n }}</span>
              <div>
                <h3>Tahap {{ $n }} &middot; {{ config('jejakdana.tahap')[$n] }}</h3>
                <div class="mt-docs">
                  @foreach ($docs as $d)
                    <span class="mt-doc">
                      {{ $d }}
                    </span>
                  @endforeach
                </div>
              </div>
            </li>
          @endforeach
        </ol>
        <div class="mt-note">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 11v5" />
            <circle cx="12" cy="7.8" r=".6" fill="currentColor" />
          </svg>
          <span>Dokumen yang belum tersedia akan diberi tanda &ldquo;Belum dipublikasikan&rdquo;</span>
        </div>
      </div>
    </section>
  </div>
@endsection
