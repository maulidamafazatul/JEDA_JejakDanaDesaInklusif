@extends('layouts.app')
@section('title', 'Admin: akun')
@section('content')
<p class="mute small"><a href="{{ route('admin.index') }}">Panel admin</a> / Akun</p>
<h1 class="h1s">Akun admin</h1>

@error('hapus')<div class="errbox" role="alert">{{ $message }}</div>@enderror

<div class="detail">
<div class="stack">
    <section class="card">
        <h2>Daftar admin</h2>
        @foreach ($admins as $a)
            <div class="trow">
                <span><b>{{ $a->nama }}</b> <span class="mute small">{{ '@'.$a->username }}</span></span>
                @if ($a->id === $saya->id)
                    <span class="chip ok">Anda</span>
                @else
                    <form method="post" action="{{ route('admin.akun.destroy', $a) }}" onsubmit="return confirm('Hapus admin {{ $a->username }}?')">
                        @csrf @method('DELETE')
                        <button class="btn ghost" type="submit">Hapus</button>
                    </form>
                @endif
            </div>
        @endforeach
    </section>

    <form class="card form" method="post" action="{{ route('admin.akun.store') }}">
        @csrf
        <h2>Tambah admin</h2>
        <div class="two">
            <label>Nama
                <input name="nama" value="{{ old('nama') }}" maxlength="60" required>
                @error('nama')<span class="err">{{ $message }}</span>@enderror
            </label>
            <label>Username
                <input name="username" value="{{ old('username') }}" maxlength="40" required autocomplete="off">
                @error('username')<span class="err">{{ $message }}</span>@enderror
            </label>
        </div>
        <label>Kata sandi awal (minimal 8 karakter)
            <input type="password" name="password" required autocomplete="new-password">
            @error('password')<span class="err">{{ $message }}</span>@enderror
        </label>
        <button class="btn" type="submit">Tambah admin</button>
    </form>
</div>

<div class="stack">
    <form class="card form" method="post" action="{{ route('admin.akun.password') }}">
        @csrf @method('PATCH')
        <h2>Ganti kata sandi saya</h2>
        <label>Kata sandi lama
            <input type="password" name="password_lama" required autocomplete="current-password">
            @error('password_lama')<span class="err">{{ $message }}</span>@enderror
        </label>
        <label>Kata sandi baru (minimal 8 karakter)
            <input type="password" name="password" required autocomplete="new-password">
        </label>
        <label>Ulangi kata sandi baru
            <input type="password" name="password_confirmation" required autocomplete="new-password">
        </label>
        <button class="btn" type="submit">Simpan kata sandi</button>
    </form>
</div>
</div>
@endsection