@use('App\Support\Fmt')
@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <p class="mute">Kelurahan {{ config('jejakdana.kelurahan') }} · Kec. {{ config('jejakdana.kecamatan') }} · TA {{ config('jejakdana.tahun') }}</p>
    <h1>Setiap rupiah <br>punya jejak.</br></h1>
    <p class="lead">Ikuti setiap proyek dari rencana sampai uji publik, lalu bandingkan dengan kondisi di lapangan.</p>
    <div class="row">
        <a class="btn" href="{{ route('proyek.index') }}">Jelajahi proyek</a>
    </div>
</section>

<section class="metrics" aria-label="Ringkasan anggaran">
    <div class="card"><span class="mute">Total pagu</span><strong class="big">{{ Fmt::rp($pagu) }}</strong></div>
    <div class="card"><span class="mute">Terserap</span><strong class="big teal">{{ Fmt::rp($real) }} <small>{{ $pagu ? round($real / $pagu * 100) : 0 }}%</small></strong></div>
    <div class="card"><span class="mute">Sisa anggaran</span><strong class="big">{{ Fmt::rp($pagu - $real) }}</strong></div>
</section>

<section class="cols">
    <div class="card">
        <h2>Serapan per bidang</h2>
        @foreach ($bidang as $b)
            <div class="brow">
                <span>{{ $b->nama }}</span>
                <div class="bar" role="img" aria-label="{{ $b->persen() }} persen"><i style="width: {{ $b->persen() }}%"></i></div>
                <b>{{ $b->persen() }}%</b>
            </div>
        @endforeach
        <p class="mute small">Angka bidang mencakup seluruh kegiatan kelurahan. Daftar proyek di bawah hanya sebagian darinya.</p>
    </div>
    <div class="card">
        <h2>Perlu perhatian</h2>
        @forelse ($perhatian as $p)
            <a class="alert" href="{{ route('proyek.show', $p) }}">
                <strong>{{ $p->nama }}</strong>
                <span class="small">
                    @if ($p->labelHarga() === 'Perlu Tinjauan') Harga satuan {{ $p->selisihHarga() > 0 ? '+' : '' }}{{ $p->selisihHarga() }}% dari standar. @endif
                    @if ($p->tidak_sesuai > 0) {{ $p->tidak_sesuai }} laporan warga: tidak sesuai. @endif
                </span>
            </a>
        @empty
            <p class="mute">Belum ada proyek yang perlu perhatian.</p>
        @endforelse
    </div>
</section>

<section class="card">
    <h2>Posisi {{ $proyek->count() }} proyek menurut tahap</h2>
    <div class="stages">
        @foreach (config('jejakdana.tahap') as $n => $nama)
            <a class="stage" href="{{ route('proyek.index', ['tahap' => $n]) }}">
                <span class="mute">Tahap {{ $n }} · {{ $nama }}</span>
                <b>{{ $perTahap[$n] ?? 0 }}</b>
            </a>
        @endforeach
    </div>
</section>
@endsection
