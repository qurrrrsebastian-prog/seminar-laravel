@php
    // Partial logo reusable. Param: $class (utility ukuran), $invert (untuk background gelap), $fallbackText.
    $logoClass = $class ?? 'h-10 w-auto';
    $invert = $invert ?? false;
    $fbText = $fallbackText ?? 'BUDI LUHUR';
@endphp
<img src="{{ asset('images/logo-budi-luhur.png') }}?v=2"
     alt="Logo Universitas Budi Luhur"
     loading="eager"
     class="{{ $logoClass }}{{ $invert ? ' brightness-0 invert' : '' }}"
     onerror="this.style.display='none';this.nextElementSibling.style.display='inline-flex';">
<span style="display:none"
      class="items-center whitespace-nowrap font-bold tracking-wide {{ $invert ? 'text-white' : 'text-primary' }}">{{ $fbText }}</span>
