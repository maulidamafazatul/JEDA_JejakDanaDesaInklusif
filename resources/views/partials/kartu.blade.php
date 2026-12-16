@use('App\Support\Fmt')
<a class="card proyek-card {{ $p->labelHarga() === 'Perlu Tinjauan' ? 'flag' : '' }}" href="{{ route('proyek.show', $p) }}">
    <span class="chip ok">Tahap {{ $p->tahap_aktif }} · {{ config('jejakdana.tahap')[$p->tahap_aktif] }}</span>
    <h3>{{ $p->nama }}</h3>
    <p class="mute small">{{ $p->pelaksana->nama }} · {{ $p->lokasi }}</p>
    @include('partials.jejak', ['aktif' => $p->tahap_aktif])
    <div class="bar" aria-hidden="true"><i style="width: {{ $p->persen() }}%"></i></div>
    <div class="split"><span>{{ Fmt::rp($p->terserap()) }} dari {{ Fmt::rp($p->pagu) }}</span><b>{{ $p->persen() }}%</b></div>
    <span class="chip {{ $p->labelClass() }}">Harga: {{ $p->labelHarga() }}</span>
</a>
