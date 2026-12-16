@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Admin')

@push('head')
  <style>
    .ad-top {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-end;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 20px;
    }

    .ad-hello {
      margin: 0 0 4px;
      color: #5b6b78;
      font-size: .95rem;
    }

    .ad-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .ad-actions form {
      margin: 0;
    }

    .ad-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 10px 16px;
      font: inherit;
      font-size: .92rem;
      font-weight: 600;
      line-height: 1;
      border-radius: 999px;
      border: 1px solid rgba(18, 38, 58, .14);
      background: #fff;
      color: #12263a;
      text-decoration: none;
      cursor: pointer;
      transition: border-color .15s, background .15s, color .15s, box-shadow .15s;
    }

    .ad-btn svg {
      width: 17px;
      height: 17px;
      flex: none;
    }

    .ad-btn:hover {
      border-color: #0b6b5c;
      color: #0b6b5c;
      background: #f3f8f6;
      box-shadow: 0 4px 14px -8px rgba(11, 107, 92, .6);
    }

    .ad-btn.out:hover {
      border-color: #c0392b;
      color: #a52a1e;
      background: #fdf3f1;
      box-shadow: 0 4px 14px -8px rgba(192, 57, 43, .5);
    }

    .ad-btn:focus-visible {
      outline: 3px solid rgba(11, 107, 92, .3);
      outline-offset: 2px;
    }

    .ad-card {
      background: #fff;
      border: 1px solid rgba(18, 38, 58, .10);
      border-radius: 18px;
      padding: 22px 24px;
      margin-bottom: 18px;
      box-shadow: 0 1px 2px rgba(18, 38, 58, .04), 0 14px 36px -22px rgba(18, 38, 58, .25);
    }


    .ad-split {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px 16px;
    }

    .ad-split h2 {
      margin: 0;
      font-size: 1.1rem;
      color: #12263a;
    }

    .ad-title {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .ad-tile {
      width: 46px;
      height: 46px;
      flex: none;
      display: grid;
      place-items: center;
      border-radius: 14px;
      background: #0b6b5c;
      color: #fff;
      box-shadow: 0 8px 18px -10px rgba(11, 107, 92, .8);
    }

    .ad-tile svg {
      width: 23px;
      height: 23px;
    }

    .ad-bell {
      display: inline-flex;
      align-items: center;
      gap: 9px;
    }

    .ad-bell svg {
      width: 18px;
      height: 18px;
      flex: none;
    }

    .ad-h2 {
      margin: 0 0 6px;
      font-size: 1.1rem;
      color: #12263a;
    }

    .ad-list {
      margin: 12px -8px 0;
      display: grid;
    }

    .ad-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 6px 16px;
      padding: 14px 8px;
      border-top: 1px solid rgba(18, 38, 58, .08);
      border-radius: 10px;
      text-decoration: none;
      color: inherit;
      transition: background .15s;
    }

    .ad-row:first-child {
      border-top: 0;
    }

    .ad-row:hover {
      background: #f5f8f7;
    }

    .ad-row b {
      color: #12263a;
    }

    .ad-meta {
      display: flex;
      align-items: center;
      gap: 10px;
      color: #5b6b78;
      font-size: .9rem;
    }

    .ad-tahap {
      padding: 3px 10px;
      border-radius: 999px;
      background: #e8f3f0;
      color: #0b6b5c;
      font-size: .8rem;
      font-weight: 600;
      white-space: nowrap;
    }

    .ad-arrow {
      width: 16px;
      height: 16px;
      color: #9aa7b1;
      transition: transform .15s, color .15s;
    }

    .ad-row:hover .ad-arrow {
      transform: translateX(3px);
      color: #0b6b5c;
    }

    @media (max-width: 560px) {
      .ad-actions {
        width: 100%;
      }

      .ad-card {
        padding: 18px 16px;
      }
    }
  </style>
@endpush

@section('content')
  @include('partials.kembali', ['url' => route('beranda'), 'label' => 'Kembali ke Beranda'])

  <div class="page-head ad-top" style="margin-bottom:20px">
    <div>
      <p class="ad-hello" style="color:#42565c">Halo, {{ request()->attributes->get('admin')?->nama ?? 'Admin' }}</p>
      <h1 class="h1s" style="margin:0">Panel admin</h1>
    </div>
    <div class="ad-actions">
      <a class="ad-btn" href="{{ route('admin.akun') }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
          stroke-linejoin="round" aria-hidden="true">
          <circle cx="12" cy="8" r="4" />
          <path d="M4 20c0-3.5 3.6-6 8-6s8 2.5 8 6" />
        </svg>
        Akun
      </a>
      <form method="post" action="{{ route('admin.logout') }}">
        @csrf
        <button class="ad-btn out" type="submit">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3" />
            <path d="M10 17l5-5-5-5" />
            <path d="M15 12H4" />
          </svg>
          Logout
        </button>
      </form>
    </div>
  </div>

  <section class="ad-card">
    <div class="ad-split">
      <div class="ad-title">
        <span class="ad-tile" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <path d="M20 15a2.5 2.5 0 0 1-2.5 2.5H9l-4.5 3.5V7.5A2.5 2.5 0 0 1 7 5h10.5A2.5 2.5 0 0 1 20 7.5z" />
            <path d="M8.5 9.5h7" />
            <path d="M8.5 13h4.5" />
          </svg>
        </span>
        <h2>Laporan warga</h2>
      </div>
      <a class="btn ad-bell" href="{{ route('admin.laporan', ['status' => 'menunggu']) }}">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"
          stroke-linejoin="round" aria-hidden="true">
          <path d="M6 8a6 6 0 0 1 12 0c0 7 3 8.5 3 8.5H3S6 15 6 8" />
          <path d="M10.3 20a1.9 1.9 0 0 0 3.4 0" />
        </svg>
        {{ $menunggu }} menunggu verifikasi
      </a>
    </div>
  </section>

  <section class="ad-card">
    <div class="ad-split" style="margin-bottom:8px">
      <div>
        <h2 class="ad-h2" style="margin:0">Kelola proyek ({{ $proyek->count() }})</h2>
        <p class="mute small" style="margin:4px 0 0">Pilih proyek untuk memperbarui progres tahap, dokumen, RAB, atau pencairan dana.</p>
      </div>
      <a class="btn" href="{{ route('admin.proyek.create') }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="margin-right:6px">
          <line x1="12" y1="5" x2="12" y2="19" />
          <line x1="5" y1="12" x2="19" y2="12" />
        </svg>
        Tambah Proyek Baru
      </a>
    </div>
    <div class="ad-list">
      @forelse ($proyek as $p)
        <a class="ad-row" href="{{ route('admin.proyek', $p) }}">
          <div>
            <b>{{ $p->nama }}</b>
            <div class="mute small" style="margin-top:2px">
              {{ $p->bidang->nama ?? '-' }} · Terserap {{ Fmt::rp($p->terserap()) }} dari {{ Fmt::rp($p->pagu) }}
            </div>
          </div>
          <span class="ad-meta">
            <span class="ad-tahap">Tahap {{ $p->tahap_aktif }}</span>
            <span>{{ $p->pelaksana->nama }}</span>
            <svg class="ad-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M9 6l6 6-6 6" />
            </svg>
          </span>
        </a>
      @empty
        <p class="mute" style="padding:14px 8px;margin:0">Belum ada proyek. Klik "Tambah Proyek Baru" untuk memulai.</p>
      @endforelse
    </div>
  </section>
@endsection
