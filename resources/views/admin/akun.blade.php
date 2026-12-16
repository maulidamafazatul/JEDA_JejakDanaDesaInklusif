@extends('layouts.app')
@section('title', 'Admin: akun')

@php
  $lain = $admins->where('id', '!=', $saya->id)->where('status', 'aktif');
  $menunggu = $admins->where('status', 'menunggu');
  $bukaTambah = old('nama') !== null || old('username') !== null || old('email') !== null;
  $bukaSandi = $errors->has('password_lama') || $errors->has('password');
@endphp

@push('head')
  <style>
    .ak-wrap {
      max-width: 560px;
      margin: 0 auto;
    }

    .ak-back {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-bottom: 14px;
      color: #5b6b78;
      font-size: .92rem;
      text-decoration: none;
    }

    .ak-back:hover {
      color: #0b6b5c;
    }

    .ak-card {
      background: #fff;
      border: 1px solid rgba(18, 38, 58, .10);
      border-radius: 20px;
      padding: 32px 28px 26px;
      box-shadow: 0 1px 2px rgba(18, 38, 58, .04), 0 18px 48px -22px rgba(18, 38, 58, .28);
    }

    .ak-head {
      text-align: center;
      margin-bottom: 24px;
    }

    .ak-avatar {
      width: 72px;
      height: 72px;
      margin: 0 auto 14px;
      border-radius: 50%;
      display: grid;
      place-items: center;
      font-size: 1.8rem;
      font-weight: 700;
      color: #fff;
      background: #0b6b5c;
      box-shadow: 0 10px 24px -10px rgba(11, 107, 92, .8);
    }

    .ak-title {
      margin: 0 0 2px;
      font-size: 1.05rem;
      font-weight: 600;
      color: #5b6b78;
      letter-spacing: .02em;
    }

    .ak-name {
      margin: 0;
      font-size: 1.5rem;
      line-height: 1.25;
      color: #12263a;
    }

    .ak-user {
      margin: 2px 0 0;
      color: #5b6b78;
    }

    .ak-flash {
      margin-bottom: 16px;
      padding: 11px 14px;
      border-radius: 12px;
      background: #e8f3f0;
      border: 1px solid #bfdcd5;
      color: #0a5448;
      font-size: .92rem;
    }

    .ak-err {
      margin-bottom: 16px;
      padding: 11px 14px;
      border-radius: 12px;
      background: #fdf1ef;
      border: 1px solid #f1c9c3;
      color: #8a2a1c;
      font-size: .92rem;
    }

    .ak-group {
      display: grid;
      gap: 10px;
    }

    details.ak-box {
      border: 1px solid rgba(18, 38, 58, .12);
      border-radius: 14px;
      background: #fff;
      transition: border-color .15s, box-shadow .15s;
    }

    details.ak-box[open] {
      border-color: #0b6b5c;
      box-shadow: 0 8px 24px -16px rgba(11, 107, 92, .6);
    }

    details.ak-box>summary {
      list-style: none;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 14px 16px;
      cursor: pointer;
      font-weight: 600;
      color: #12263a;
      border-radius: 14px;
    }

    details.ak-box>summary::-webkit-details-marker {
      display: none;
    }

    details.ak-box>summary:hover {
      background: #f5f8f7;
    }

    details.ak-box>summary:focus-visible {
      outline: 3px solid rgba(11, 107, 92, .3);
      outline-offset: 2px;
    }

    .ak-sum {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .ak-sum svg {
      width: 20px;
      height: 20px;
      color: #0b6b5c;
      flex: none;
    }

    .ak-chev {
      width: 18px;
      height: 18px;
      color: #9aa7b1;
      transition: transform .2s;
      flex: none;
    }

    details.ak-box[open] .ak-chev {
      transform: rotate(180deg);
      color: #0b6b5c;
    }

    .ak-form {
      display: grid;
      gap: 14px;
      padding: 4px 16px 18px;
    }

    .ak-field {
      display: grid;
      gap: 6px;
      font-weight: 600;
      font-size: .88rem;
      color: #1d3246;
    }

    .ak-field input {
      width: 100%;
      box-sizing: border-box;
      padding: 11px 14px;
      font: inherit;
      font-weight: 400;
      color: #12263a;
      background: #f7f9f8;
      border: 1px solid #cfd8d5;
      border-radius: 12px;
      transition: border-color .15s, box-shadow .15s, background .15s;
    }

    .ak-field input:focus {
      outline: none;
      background: #fff;
      border-color: #0b6b5c;
      box-shadow: 0 0 0 4px rgba(11, 107, 92, .15);
    }

    .ak-hint {
      font-weight: 400;
      color: #7a8893;
      font-size: .8rem;
    }

    .ak-fe {
      font-weight: 400;
      color: #a52a1e;
      font-size: .85rem;
    }

    .ak-two {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
    }

    .ak-save {
      padding: 12px 16px;
      font: inherit;
      font-weight: 600;
      color: #fff;
      background: #0b6b5c;
      border: 0;
      border-radius: 12px;
      cursor: pointer;
      transition: background .15s;
    }

    .ak-save:hover {
      background: #095a4d;
    }

    .ak-save:focus-visible {
      outline: 3px solid rgba(11, 107, 92, .35);
      outline-offset: 2px;
    }

    .ak-lain {
      margin-top: 24px;
      padding-top: 18px;
      border-top: 1px solid rgba(18, 38, 58, .08);
    }

    .ak-lain h2 {
      margin: 0 0 8px;
      font-size: .8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: .06em;
      color: #7a8893;
    }

    .ak-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 9px 0;
    }

    .ak-row span small {
      color: #7a8893;
      margin-left: 4px;
    }

    .ak-del {
      padding: 6px 12px;
      font: inherit;
      font-size: .85rem;
      font-weight: 600;
      color: #a52a1e;
      background: transparent;
      border: 1px solid rgba(192, 57, 43, .3);
      border-radius: 999px;
      cursor: pointer;
    }

    .ak-del:hover {
      background: #fdf3f1;
      border-color: #c0392b;
    }

    @media (max-width: 520px) {
      .ak-card {
        padding: 26px 18px 20px;
      }

      .ak-two {
        grid-template-columns: 1fr;
      }
    }
  </style>
@endpush

@section('content')
  <div class="ak-wrap">
    @include('partials.kembali', ['url' => route('admin.index'), 'label' => 'Kembali ke Panel Admin'])

    <section class="ak-card">
      <div class="ak-head">
        <div class="ak-avatar" aria-hidden="true">
          {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($saya->nama, 0, 1)) }}</div>
        <h1 class="ak-title">Akun saya</h1>
        <p class="ak-name">{{ $saya->nama }}</p>
        <p class="ak-user">{{ '@' . $saya->username }}</p>
      </div>

      @if (session('status'))
        <div class="ak-flash" role="status">{{ session('status') }}</div>
      @endif
      @error('hapus')
        <div class="ak-err" role="alert">{{ $message }}</div>
      @enderror

      <div class="ak-group">
        {{-- Ganti kata sandi --}}
        <details class="ak-box" name="akun" @if ($bukaSandi) open @endif>
          <summary>
            <span class="ak-sum">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <rect x="4" y="10.5" width="16" height="10" rx="2.5" />
                <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" />
              </svg>
              Ganti kata sandi bersama
            </span>
            <svg class="ak-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 9l6 6 6-6" />
            </svg>
          </summary>
          <form class="ak-form" method="post" action="{{ route('admin.akun.password') }}">
            @csrf @method('PATCH')
            <p class="ak-hint">Kata sandi ini dipakai oleh semua staf. Setelah diganti, semua staf harus memakai yang baru.</p>
            <label class="ak-field">Kata sandi lama
              <input type="password" name="password_lama" required autocomplete="current-password">
              @error('password_lama')
                <span class="ak-fe">{{ $message }}</span>
              @enderror
            </label>
            <label class="ak-field">Kata sandi baru <span class="ak-hint">minimal 8 karakter</span>
              <input type="password" name="password" required autocomplete="new-password">
              @if ($bukaSandi)
                @error('password')
                  <span class="ak-fe">{{ $message }}</span>
                @enderror
              @endif
            </label>
            <label class="ak-field">Ulangi kata sandi baru
              <input type="password" name="password_confirmation" required autocomplete="new-password">
            </label>
            <button class="ak-save" type="submit">Simpan kata sandi</button>
          </form>
        </details>

        {{-- Tambah admin --}}
        <details class="ak-box" name="akun" @if ($bukaTambah) open @endif>
          <summary>
            <span class="ak-sum">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <circle cx="10" cy="8" r="4" />
                <path d="M3 20c0-3.3 3.1-5.5 7-5.5" />
                <path d="M18 14v6M15 17h6" />
              </svg>
              Tambah staf
            </span>
            <svg class="ak-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M6 9l6 6 6-6" />
            </svg>
          </summary>
          <form class="ak-form" method="post" action="{{ route('admin.akun.store') }}">
            @csrf
            <div class="ak-two">
              <label class="ak-field">Nama
                <input name="nama" value="{{ old('nama') }}" maxlength="60" required>
                @error('nama')
                  <span class="ak-fe">{{ $message }}</span>
                @enderror
              </label>
              <label class="ak-field">Username
                <input name="username" value="{{ old('username') }}" maxlength="40" required autocomplete="off">
                @error('username')
                  <span class="ak-fe">{{ $message }}</span>
                @enderror
              </label>
            </div>
            <label class="ak-field">Email <span class="ak-hint">opsional</span>
              <input type="email" name="email" value="{{ old('email') }}" maxlength="80" autocomplete="off">
              @error('email')
                <span class="ak-fe">{{ $message }}</span>
              @enderror
            </label>
            <button class="ak-save" type="submit">Tambah staf</button>
          </form>
        </details>
      </div>

      @if ($menunggu->isNotEmpty())
        <div class="ak-lain">
          <h2>Menunggu persetujuan</h2>
          @foreach ($menunggu as $a)
            <div class="ak-row">
              <span><b>{{ $a->nama }}</b><small>{{ '@' . $a->username }}{{ $a->email ? ' · '.$a->email : '' }}</small></span>
              <span style="display:flex;gap:8px">
                <form method="post" action="{{ route('admin.akun.setujui', $a) }}">@csrf<button class="ak-save" type="submit" style="padding:6px 14px">Setujui</button></form>
                <form method="post" action="{{ route('admin.akun.destroy', $a) }}" onsubmit="return confirm('Tolak pendaftaran {{ $a->username }}?')">@csrf @method('DELETE')<button class="ak-del" type="submit">Tolak</button></form>
              </span>
            </div>
          @endforeach
        </div>
      @endif

      {{-- Admin lain: hanya tampil kalau ada, supaya akun lain tetap bisa dihapus --}}
      @if ($lain->isNotEmpty())
        <div class="ak-lain">
          <h2>Staf lain</h2>
          @foreach ($lain as $a)
            <div class="ak-row">
              <span><b>{{ $a->nama }}</b><small>{{ '@' . $a->username }}</small></span>
              <form method="post" action="{{ route('admin.akun.destroy', $a) }}"
                onsubmit="return confirm('Hapus staf {{ $a->username }}?')">
                @csrf @method('DELETE')
                <button class="ak-del" type="submit">Hapus</button>
              </form>
            </div>
          @endforeach
        </div>
      @endif
    </section>
  </div>
@endsection
