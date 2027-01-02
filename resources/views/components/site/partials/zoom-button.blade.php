@props(['src', 'alt' => ''])

{{-- Ligt over een afbeelding (ouder = relative); resources/js/zoom.js opent ze groot. --}}
<button type="button" class="ks-zoom" data-zoom="{{ $src }}" data-zoom-alt="{{ $alt }}" aria-label="Afbeelding vergroten{{ $alt !== '' ? ': '.$alt : '' }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7"/></svg>
</button>
