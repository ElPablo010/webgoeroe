{{-- Footer van een landingspagina: enkel de verplichte juridische links, in een
     nieuw tabblad zodat de bezoeker de landingspagina niet verlaat. --}}
@php
    $header = \Webgoeroe\Core\Support\SiteHeader::current();
    $links  = [
        'Privacybeleid' => '/privacybeleid',
        'Cookiebeleid'  => '/cookiebeleid',
    ];
@endphp

<footer class="border-t border-slate-200 bg-slate-50">
    <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-6 py-8 text-xs text-slate-500 sm:flex-row">
        <span>© {{ date('Y') }} {{ $header['name'] }}</span>
        <nav class="flex gap-5">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" target="_blank" rel="noopener" class="cursor-pointer transition hover:text-slate-800">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</footer>
