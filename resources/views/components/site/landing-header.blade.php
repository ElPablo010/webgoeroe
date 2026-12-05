{{-- Header van een landingspagina: enkel het logo, zonder link of menu, zodat
     de bezoeker niet wegklikt. Een gewone witte balk boven de pagina. --}}
@php
    $header = \Webgoeroe\Core\Support\SiteHeader::current();
@endphp

<div class="flex justify-center border-b border-slate-200/80 bg-white px-5 py-3.5">
    <span class="flex items-center gap-2.5">
        @if (! empty($header['logo']))
            <img src="{{ $header['logo'] }}" alt="{{ $header['name'] }}" class="h-9 w-auto">
        @else
            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary-600 text-sm font-black text-white">W</span>
        @endif
        <span class="text-lg font-bold tracking-tight text-slate-900">{{ $header['name'] }}</span>
    </span>
</div>
