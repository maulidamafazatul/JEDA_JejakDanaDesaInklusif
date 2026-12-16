@extends('layouts.app')
@section('title', 'Lacak laporan')
@section('content')
@include('partials.kembali', ['url' => route('laporan.index'), 'label' => 'Kembali ke Laporan Warga'])
<div class="page-head">
    <h1 class="h1s">Lacak laporan</h1>
    <p class="lead">Masukkan kode pelacakan untuk melihat status verifikasi dan jawaban kelurahan.</p>
</div>
<form class="filters" method="get" action="{{ route('laporan.lacak') }}">
    <label class="grow">Kode laporan
        <input name="kode" value="{{ $kode }}" placeholder="JD-2026-0001" maxlength="20">
    </label>
    <button class="btn" type="submit">Lacak</button>
</form>

@if ($laporan)
    <section class="card">
        <div class="split"><h2>{{ $laporan->kode }}</h2><span class="chip {{ in_array($laporan->status, ['terverifikasi', 'ditindaklanjuti']) ? 'ok' : 'warn' }}">{{ $laporan->statusLabel() }}</span></div>
        <p class="mute small">Untuk proyek <a href="{{ route('proyek.show', $laporan->proyek) }}">{{ $laporan->proyek->nama }}</a> · dikirim {{ $laporan->created_at->format('d/m/Y') }}</p>
        <ol class="steps">
            @php($urut = ['menunggu', 'terverifikasi', 'ditindaklanjuti'])
            @foreach (['Dikirim', 'Terverifikasi admin', 'Ditindaklanjuti kelurahan'] as $i => $nama)
                <li class="{{ $laporan->status !== 'ditolak' && array_search($laporan->status, $urut) >= $i ? 'doneli' : '' }}">{{ $nama }}</li>
            @endforeach
        </ol>
        @if ($laporan->status === 'ditolak')<p class="mute">Laporan ini tidak dapat dipublikasikan karena belum memenuhi syarat verifikasi.</p>@endif
        @if ($laporan->jawaban)<p class="jawab"><b>Jawaban kelurahan:</b> {{ $laporan->jawaban }}</p>@endif
    </section>
@elseif ($kode !== '')
    <div class="card empty"><h2>Kode tidak ditemukan</h2><p class="mute">Periksa penulisan kode. Contoh yang benar: JD-2026-0001.</p></div>
@endif
@endsection
