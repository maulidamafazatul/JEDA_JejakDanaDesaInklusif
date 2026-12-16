@extends('layouts.app')
@section('title', 'Jelajah proyek')
@section('content')
  <style>
    #jelajah .filters {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-end;
      gap: 14px;
      padding: 18px 20px;
      margin-bottom: 24px;
      background: #fff;
      border: 1px solid #e1eae7;
      border-radius: 14px;
      box-shadow: 0 6px 22px rgba(16, 42, 52, .05)
    }

    #jelajah .filters label {
      display: flex;
      flex-direction: column;
      gap: 6px;
      margin: 0;
      font-size: 13px;
      font-weight: 600;
      color: #42565c
    }

    #jelajah .filters .grow {
      flex: 1 1 240px
    }

    #jelajah .filters select,
    #jelajah .filters input {
      box-sizing: border-box;
      height: 44px;
      margin: 0;
      padding: 0 14px;
      border: 1px solid #cfded9;
      border-radius: 10px;
      background-color: #fff;
      font: inherit;
      font-weight: 400
    }

    #jelajah .filters select {
      padding-right: 36px
    }

    #jelajah .filters select:focus,
    #jelajah .filters input:focus {
      outline: 3px solid #9fd6c9;
      border-color: #0f6b5c
    }

    #jelajah .filters .btn {
      height: 44px;
      margin: 0;
      padding: 0 24px;
      border-radius: 10px
    }

    #jelajah .grid3>* {
      border-radius: 14px;
      transition: transform .2s ease, box-shadow .2s ease
    }

    #jelajah .grid3>*:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 28px rgba(16, 42, 52, .1)
    }

    @media (max-width:640px) {
      #jelajah .filters>* {
        flex: 1 1 100%
      }
    }
  </style>
  <div id="jelajah">
    @include('partials.kembali', ['url' => route('beranda'), 'label' => 'Kembali ke Beranda'])
    <div class="page-head">
      <h1 class="h1s">Jelajah proyek</h1>
      <p class="lead">Telusuri seluruh proyek kelurahan berdasarkan bidang, tahap pengerjaan, atau nama pelaksana.</p>
    </div>
    <form class="filters" method="get" action="{{ route('proyek.index') }}">
      <label>Bidang
        <select name="bidang">
          <option value="">Semua bidang</option>
          @foreach ($bidang as $b)
            <option value="{{ $b->id }}" @selected(($filter['bidang'] ?? null) == $b->id)>{{ $b->nama }}</option>
          @endforeach
        </select>
      </label>
      <label>Tahap
        <select name="tahap">
          <option value="">Semua tahap</option>
          @foreach (config('jejakdana.tahap') as $n => $nama)
            <option value="{{ $n }}" @selected(($filter['tahap'] ?? null) == $n)>Tahap {{ $n }} ·
              {{ $nama }}</option>
          @endforeach
        </select>
      </label>
      <label class="grow">Cari proyek
        <input type="search" name="q" value="{{ $filter['q'] ?? '' }}" placeholder="Nama proyek atau pelaksana"
          maxlength="80">
      </label>
      <button class="btn" type="submit">Terapkan</button>
    </form>

    @if ($proyek->isEmpty())
      <div class="card empty">
        <h2>Tidak ada proyek yang cocok</h2>
        <p class="mute">Ubah kata kunci atau pilih Semua bidang dan Semua tahap.</p>
        <a class="btn ghost" href="{{ route('proyek.index') }}">Hapus filter</a>
      </div>
    @else
      <div class="grid3">
        @foreach ($proyek as $p)
          @include('partials.kartu', ['p' => $p])
        @endforeach
      </div>
    @endif
  </div>
@endsection
