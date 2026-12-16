@php
  $fallbackUrl = $url ?? route('beranda');
  $labelText = $label ?? 'Kembali';
@endphp
<div class="back-bar">
  <a class="btn-back" href="{{ $fallbackUrl }}"
     onclick="if (window.history.length > 1 && document.referrer && document.referrer.indexOf(window.location.host) !== -1) { window.history.back(); return false; }">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M15 18l-6-6 6-6" />
    </svg>
    <span>{{ $labelText }}</span>
  </a>
</div>
