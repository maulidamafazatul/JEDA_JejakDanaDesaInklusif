@extends('layouts.app')
@section('title', 'Admin: laporan')
@section('content')
@include('partials.kembali', ['url' => route('admin.index'), 'label' => 'Kembali ke Panel Admin'])
<div class="page-head">
    <p class="breadcrumb"><a href="{{ route('admin.index') }}">Panel admin</a> <span aria-hidden="true">/</span> <span>Laporan</span></p>
    <h1 class="h1s">Verifikasi laporan</h1>
    <p class="lead">Periksa bukti lapangan warga, ubah status verifikasi, dan kirim tanggapan resmi kelurahan.</p>
</div>
<nav class="tabs" aria-label="Filter status">
    <a @class(['on' => ! $status]) href="{{ route('admin.laporan') }}">Semua</a>
    @foreach (\App\Models\Laporan::STATUS as $s)
        <a @class(['on' => $status === $s]) href="{{ route('admin.laporan', ['status' => $s]) }}">{{ ucfirst($s) }}</a>
    @endforeach
</nav>
@forelse ($laporan as $l)
    <form class="card form" method="post" action="{{ route('admin.laporan.update', $l) }}">
        @csrf @method('PATCH')
        <input type="hidden" name="laporan_id" value="{{ $l->id }}">
        <div class="split"><b>{{ $l->kode }} · {{ $l->nama_pelapor }}{{ $l->rw ? ', RW '.$l->rw : '' }}</b>
            <span class="chip {{ $l->kesesuaian === 'sesuai' ? 'ok' : 'warn' }}">{{ $l->kesesuaianLabel() }}</span></div>
        <p class="mute small">{{ $l->proyek->nama }} · {{ $l->created_at->format('d/m/Y H:i') }}</p>
        <p>{{ $l->catatan }}</p>
        @if ($l->foto)
            <a href="{{ route('laporan.foto', $l) }}" target="_blank" rel="noopener">
                <img class="foto" src="{{ route('laporan.foto', $l) }}" alt="Foto bukti dari {{ $l->nama_pelapor }}" loading="lazy"
                     onerror="this.alt='Foto tidak dapat dimuat. Klik untuk mencoba membuka langsung.'">
            </a>
        @else
            <p class="mute small">Tidak ada foto yang dilampirkan.</p>
        @endif
        <div class="two">
            <label>Status
                <select name="status">@foreach (\App\Models\Laporan::STATUS as $s)<option value="{{ $s }}" @selected($l->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
            </label>
            <label>Jawaban kelurahan
                <textarea name="jawaban" rows="2" maxlength="1000">{{ $l->jawaban }}</textarea>
            </label>
        </div>
        @if ($errors->has('jawaban') && (int) old('laporan_id') === $l->id)<span class="err">{{ $errors->first('jawaban') }}</span>@endif
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
            <button class="btn" type="submit">Simpan</button>
            <button class="btn ghost" type="button"
                onclick="this.form.elements.status.value='terverifikasi';this.form.requestSubmit()">Verifikasi cepat</button>
            <button class="btn ghost" type="button"
                onclick="if(confirm('Tolak laporan ini? Laporan tidak akan tampil di halaman publik.')){this.form.elements.status.value='ditolak';this.form.requestSubmit()}">Tolak</button>
        </div>
    </form>
@empty
    <div class="card empty"><p class="mute">Tidak ada laporan dengan status ini.</p></div>
@endforelse
@endsection