@extends('layouts.app')
@section('title', 'Daftar staf kelurahan')

@push('head')
  <style>
    .lg-wrap {
      min-height: calc(100vh - 260px);
      display: grid;
      place-items: center;
      padding: 32px 16px 48px;
    }

    .lg-card {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border: 1px solid rgba(18, 38, 58, .10);
      border-radius: 20px;
      padding: 36px 32px 28px;
      box-shadow: 0 1px 2px rgba(18, 38, 58, .04), 0 18px 48px -18px rgba(18, 38, 58, .22);
    }

    .lg-head {
      text-align: center;
      margin-bottom: 26px;
    }

    .lg-mark {
      width: 52px;
      height: 52px;
      margin: 0 auto 16px;
      border-radius: 14px;
      background: #0b6b5c;
      color: #fff;
      display: grid;
      place-items: center;
      box-shadow: 0 8px 20px -8px rgba(11, 107, 92, .7);
    }

    .lg-mark svg {
      width: 26px;
      height: 26px;
    }

    .lg-title {
      margin: 0 0 6px;
      font-size: 1.6rem;
      line-height: 1.2;
      color: #12263a;
    }

    .lg-sub {
      margin: 0;
      color: #5b6b78;
      font-size: .95rem;
      line-height: 1.5;
    }

    .lg-form {
      display: grid;
      gap: 16px;
    }

    .lg-field {
      display: grid;
      gap: 6px;
      font-weight: 600;
      font-size: .9rem;
      color: #1d3246;
    }

    .lg-input {
      position: relative;
    }

    .lg-input input {
      width: 100%;
      box-sizing: border-box;
      padding: 12px 14px;
      font: inherit;
      font-weight: 400;
      color: #12263a;
      background: #f7f9f8;
      border: 1px solid #cfd8d5;
      border-radius: 12px;
      transition: border-color .15s, box-shadow .15s, background .15s;
    }

    .lg-input input:focus {
      outline: none;
      background: #fff;
      border-color: #0b6b5c;
      box-shadow: 0 0 0 4px rgba(11, 107, 92, .15);
    }

    .lg-input.has-toggle input {
      padding-right: 48px;
    }

    .lg-toggle {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      border: 0;
      background: transparent;
      color: #5b6b78;
      display: grid;
      place-items: center;
      padding: 7px;
      border-radius: 8px;
      cursor: pointer;
      transition: color .15s, background .15s;
    }

    .lg-toggle:hover {
      color: #0b6b5c;
      background: rgba(11, 107, 92, .08);
    }

    .lg-toggle:focus-visible {
      outline: 2px solid #0b6b5c;
    }

    .lg-toggle svg {
      width: 20px;
      height: 20px;
    }

    .lg-error {
      display: flex;
      gap: 10px;
      align-items: flex-start;
      padding: 11px 14px;
      margin-bottom: 4px;
      border-radius: 12px;
      background: #fdf1ef;
      border: 1px solid #f1c9c3;
      color: #8a2a1c;
      font-size: .9rem;
      line-height: 1.45;
    }

    .lg-btn {
      margin-top: 4px;
      width: 100%;
      padding: 13px 16px;
      font: inherit;
      font-weight: 600;
      font-size: 1rem;
      color: #fff;
      background: #0b6b5c;
      border: 0;
      border-radius: 12px;
      cursor: pointer;
      transition: background .15s, transform .05s;
    }

    .lg-btn:hover {
      background: #095a4d;
    }

    .lg-btn:active {
      transform: translateY(1px);
    }

    .lg-btn:focus-visible {
      outline: 3px solid rgba(11, 107, 92, .35);
      outline-offset: 2px;
    }

    .lg-foot {
      margin-top: 22px;
      padding-top: 18px;
      border-top: 1px solid rgba(18, 38, 58, .08);
      text-align: center;
      font-size: .88rem;
      color: #5b6b78;
    }

    .lg-foot a {
      color: #0b6b5c;
      font-weight: 600;
      text-decoration: none;
    }

    .lg-foot a:hover {
      text-decoration: underline;
    }

    .lg-note {
      margin: 0;
      padding: 12px 14px;
      border-radius: 12px;
      background: #f1f5f4;
      color: #44525e;
      font-size: .85rem;
      line-height: 1.5;
    }

    @media (max-width: 480px) {
      .lg-card {
        padding: 28px 20px 22px;
        border-radius: 16px;
      }
    }
  </style>
@endpush

@section('content')
  @include('partials.kembali', ['url' => route('admin.login'), 'label' => 'Kembali ke Halaman Masuk'])
  <div class="lg-wrap">
    <div class="lg-card">
      <div class="lg-head">
        <div class="lg-mark" aria-hidden="true">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
            stroke-linejoin="round">
            <rect x="4" y="10.5" width="16" height="10" rx="2.5" />
            <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" />
            <circle cx="12" cy="15.5" r="1.2" fill="currentColor" />
          </svg>
        </div>
        <h1 class="lg-title">Daftar akun staf</h1>
        <p class="lg-sub">Lengkapi data diri Anda. Akun aktif setelah disetujui staf kelurahan.</p>
      </div>

      <form class="lg-form" method="post" action="{{ route('admin.register.post') }}">
        @csrf

        @if ($errors->any())
          <div class="lg-error" role="alert"><span>{{ $errors->first() }}</span></div>
        @endif

        <label class="lg-field" for="rg-nama">Nama lengkap
          <span class="lg-input"><input id="rg-nama" name="nama" value="{{ old('nama') }}" required autofocus maxlength="60" placeholder="mis. Budi Santoso"></span>
        </label>
        <label class="lg-field" for="rg-email">Email
          <span class="lg-input"><input id="rg-email" type="email" name="email" value="{{ old('email') }}" required maxlength="80" autocomplete="email" placeholder="nama@email.com"></span>
        </label>
        <label class="lg-field" for="rg-user">Username
          <span class="lg-input"><input id="rg-user" name="username" value="{{ old('username') }}" required maxlength="40" autocomplete="username" placeholder="mis. budi"></span>
        </label>

        <p class="lg-note">Semua staf memakai <b>kata sandi bersama</b>. Setelah akun disetujui, masuk dengan username di atas dan kata sandi bersama (tanyakan ke staf kelurahan).</p>

        <button class="lg-btn" type="submit">Daftar akun</button>
      </form>

      <p class="lg-foot">Sudah punya akun? <a href="{{ route('admin.login') }}">Masuk di sini</a></p>
    </div>
  </div>
@endsection

