{{-- VOORBEELD (lokaal): pagina Pakketten in het lichte design (websitepakketten + advertentiepakketten). Enkel te zien in local. --}}
@php
    $foto = '/storage/website-media/01M59SJCJZEF7WFEJSRV91P37V';
    $btn = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
    $btn2 = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400';

    // [naam, prijs, website, intro, [[titel, uitleg], ...], looptijd, highlight]
    $website = [
        ['Basis', '47', 'Website €2.500', null, [
            ['Gevonden worden (SEO)', 'Klanten vinden jou, niet je concurrent'],
            ['Aanvragen via je website', 'Bezoekers worden aanvragen'],
            ['Online afspraken boeken', 'Klanten boeken wanneer het hen past'],
            ['Google Reviews', 'Meer reviews, automatisch gevraagd'],
            ['Klantenbeheer (CRM)', 'Elke lead op één plek'],
            ['CMS, hosting en support', 'Zelf aanpassen, wij houden het draaiende'],
        ], 'Maandelijks opzegbaar', false],
        ['Groei', '197', 'Website €1.000', 'Alles van Basis, plus:', [
            ['Directe opvolging (sms, chat)', 'Elke aanvraag voelt zich meteen gehoord'],
            ['Ads-module', 'Zelf adverteren, landingspagina\'s en A/B-testing'],
            ['Social Media-module', 'Posts met AI en antwoorden in één inbox'],
            ['Offertesysteem', 'Geen offerte meer die wegglipt'],
        ], 'Minimum 12 maanden', true],
        ['Autopilot', '297', 'Website gratis', 'Alles van Groei, plus:', [
            ['AI-receptionist', '24/7 bereikbaar, geen lead meer verloren'],
            ['Alle extra modules gratis', 'Webshop, vastgoed, verhuur, reizen'],
        ], 'Minimum 12 maanden', false],
    ];

    // [naam, prijs, budget, [[tekst, inbegrepen], ...], highlight]
    $ads = [
        ['Start', '299', 'Advertentiebudget tot €900', [
            ['Tot 2 campagnes', true], ['Nakijken om de 2 weken', true], ['1 test per kwartaal', true], ['Maandrapport', true],
            ['Live dashboard', true], ['Geen strategiegesprek', false],
        ], false],
        ['Versnellen', '449', 'Advertentiebudget €900 tot €2.250', [
            ['Tot 4 campagnes', true], ['Wekelijks nakijken', true], ['1 test per maand', true], ['Maandrapport', true],
            ['Live dashboard', true], ['Strategiegesprek per kwartaal', true],
        ], true],
        ['Opschalen', '595', 'Advertentiebudget €2.250 tot €4.500', [
            ['Tot 6 campagnes', true], ['Wekelijks nakijken, budget 2x per week', true], ['2 tests per maand', true], ['Maandrapport', true],
            ['Live dashboard', true], ['Strategiegesprek per kwartaal', true],
        ], false],
        ['Pro', '895', 'Advertentiebudget €4.500 tot €9.000', [
            ['Tot 10 campagnes', true], ['2x per week nakijken', true], ['Doorlopend testen', true], ['Maandrapport en wekelijkse mail', true],
            ['Live dashboard', true], ['Strategiegesprek per kwartaal', true],
        ], false],
    ];
@endphp
<!DOCTYPE html>
<html lang="nl" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Voorbeeld pakketten | De WebGoeroe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important} details>summary::-webkit-details-marker{display:none}</style>
</head>
<body class="bg-white text-slate-900 antialiased">

{{-- Header --}}
@include('pages.previews.partials.cyclus-header')

<main>
{{-- Hero --}}
<section class="bg-gradient-to-b from-primary-100 via-primary-50 to-white">
    <div class="mx-auto max-w-4xl px-6 py-14 text-center md:py-20">
        <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-semibold tracking-wide text-primary-700 ring-1 ring-primary-200">
            <span class="h-1.5 w-1.5 rounded-full bg-primary-600"></span> Pakketten en prijzen
        </span>
        <h1 class="mt-6 text-balance text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl">
            Kies wat nu bij je past.<br><span class="text-primary-600">Groei door wanneer je klaar bent.</span>
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-600">
            Een pakket voor je website en alles eromheen, en een pakket als wij ook je advertenties beheren. Vaste prijzen, zonder verrassingen.
        </p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="#website" class="{{ $btn }}">Websitepakketten <x-lucide-arrow-down class="h-4 w-4" /></a>
            <a href="#advertenties" class="{{ $btn2 }}">Advertentiepakketten <x-lucide-arrow-down class="h-4 w-4" /></a>
        </div>
    </div>
</section>

{{-- Websitepakketten --}}
<section id="website" class="py-16 md:py-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Websitepakketten</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Je website en alles wat klanten oplevert</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">De website betaal je eenmalig, het pakket per maand. Hoe hoger het pakket, hoe minder je voor je website betaalt.</p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-3">
            @foreach ($website as [$naam, $prijs, $site, $intro, $punten, $looptijd, $hl])
                <article class="relative flex flex-col rounded-3xl bg-white p-8 {{ $hl ? 'shadow-xl shadow-primary-600/10 ring-2 ring-primary-600' : 'shadow-sm ring-1 ring-slate-200' }}">
                    @if ($hl) <span class="absolute -top-3 left-8 rounded-full bg-primary-600 px-3 py-1 text-xs font-bold text-white">Meest gekozen</span> @endif
                    <h3 class="text-lg font-bold {{ $hl ? 'text-primary-700' : 'text-slate-900' }}">{{ $naam }}</h3>
                    <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">€{{ $prijs }}<span class="text-base font-medium text-slate-500"> /maand</span></p>
                    <p class="mt-4 rounded-xl px-4 py-2.5 text-[15px] font-semibold {{ $site === 'Website gratis' ? 'bg-emerald-50 text-emerald-700' : ($hl ? 'bg-primary-50 text-primary-700' : 'bg-slate-100 text-slate-700') }}">{{ $site }}</p>
                    @if ($intro) <p class="mt-5 text-sm font-semibold text-slate-500">{{ $intro }}</p> @endif
                    <ul class="{{ $intro ? 'mt-3' : 'mt-5' }} flex-1 space-y-4">
                        @foreach ($punten as [$t, $d])
                            <li class="flex gap-3"><x-lucide-check class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" /><span><strong class="block text-[15px] text-slate-900">{{ $t }}</strong><span class="text-sm text-slate-500">{{ $d }}</span></span></li>
                        @endforeach
                    </ul>
                    <p class="mt-6 flex items-center gap-2 border-t border-slate-200 pt-5 text-sm text-slate-500"><x-lucide-calendar-check class="h-4 w-4 text-slate-400" /> {{ $looptijd }}</p>
                    <a href="#aanvraag" data-pakket="Website: {{ $naam }}" class="{{ $hl ? $btn : $btn2 }} mt-5 w-full">Kies {{ $naam }}</a>
                </article>
            @endforeach
        </div>

        {{-- Modules --}}
        <div class="mt-14 grid gap-6 lg:grid-cols-2">
            <div class="rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200">
                <h3 class="text-xl font-bold text-slate-900">Gratis erbij te kiezen</h3>
                <p class="mt-1 text-slate-600">Bij elk pakket, als je ze wil.</p>
                <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                    @foreach (['Basis', 'Groei', 'Autopilot'] as $t)
                        <div class="rounded-xl bg-white px-2 py-3 ring-1 ring-slate-200"><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $t }}</span><strong class="text-lg text-emerald-700">gratis</strong></div>
                    @endforeach
                </div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['newspaper', 'Blog', 'Artikelen op je site'],
                        ['briefcase', 'Cases', 'Je werk tonen'],
                        ['gift', 'Cadeaubonnen', 'Bonnen verkopen'],
                        ['mic', 'Podcast', 'Afleveringen op je site'],
                    ] as [$icon, $t, $d])
                        <div class="flex items-center gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                            <span><strong class="block text-[15px] text-slate-900">{{ $t }}</strong><span class="text-sm text-slate-500">{{ $d }}</span></span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200">
                <h3 class="text-xl font-bold text-slate-900">Extra modules</h3>
                <p class="mt-1 text-slate-600">Prijs per module per maand, afhankelijk van je pakket.</p>
                <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                    @foreach ([['Basis', '€100'], ['Groei', '€50'], ['Autopilot', 'gratis']] as [$t, $p])
                        <div class="rounded-xl bg-white px-2 py-3 ring-1 ring-slate-200"><span class="block text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $t }}</span><strong class="text-lg {{ $p === 'gratis' ? 'text-emerald-700' : 'text-slate-900' }}">{{ $p }}</strong></div>
                    @endforeach
                </div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach ([
                        ['shopping-cart', 'Webshop', 'Online verkopen'],
                        ['house', 'Vastgoed', 'Panden tonen'],
                        ['bed-double', 'Verhuur', 'Accommodatie boeken'],
                        ['map-pin', 'Reizen', 'Trips aanbieden'],
                    ] as [$icon, $t, $d])
                        <div class="flex items-center gap-3 rounded-2xl bg-white p-4 ring-1 ring-slate-200">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                            <span><strong class="block text-[15px] text-slate-900">{{ $t }}</strong><span class="text-sm text-slate-500">{{ $d }}</span></span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <p class="mt-6 text-center text-sm text-slate-500">AI-verbruik (chatbot en AI-receptionist) rekenen we apart aan, ook bij Autopilot.</p>
    </div>
</section>

{{-- Advertentiepakketten --}}
<section id="advertenties" class="bg-slate-100 py-16 md:py-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Advertentiepakketten</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Wij beheren je advertenties</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">Je kiest Meta Ads of Google Ads, de prijs is voor beide dezelfde. Wil je beide? Dan betaal je €299 per maand extra.</p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ($ads as [$naam, $prijs, $budget, $punten, $hl])
                <article class="flex flex-col rounded-3xl bg-white p-7 {{ $hl ? 'shadow-xl shadow-primary-600/10 ring-2 ring-primary-600' : 'shadow-sm ring-1 ring-slate-200' }}">
                    <h3 class="text-lg font-bold {{ $hl ? 'text-primary-700' : 'text-slate-900' }}">{{ $naam }}</h3>
                    <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">€{{ $prijs }}<span class="text-base font-medium text-slate-500"> /maand</span></p>
                    <p class="mt-4 rounded-xl px-4 py-2.5 text-sm font-semibold {{ $hl ? 'bg-primary-50 text-primary-700' : 'bg-slate-100 text-slate-700' }}">{{ $budget }}</p>
                    <ul class="mt-5 flex-1 space-y-2.5 text-[15px]">
                        @foreach ($punten as [$t, $ja])
                            @if ($ja)
                                <li class="flex gap-2 text-slate-700"><x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />{{ $t }}</li>
                            @else
                                <li class="flex gap-2 text-slate-400"><x-lucide-minus class="mt-0.5 h-4 w-4 shrink-0" />{{ $t }}</li>
                            @endif
                        @endforeach
                    </ul>
                    <a href="#aanvraag" data-pakket="Advertenties: {{ $naam }}" class="{{ $hl ? $btn : $btn2 }} mt-6 w-full !px-5">Kies {{ $naam }}</a>
                </article>
            @endforeach
        </div>

        {{-- Voorwaarden --}}
        <div class="mt-8 grid gap-4 md:grid-cols-3">
            @foreach ([
                ['rocket', 'Opstart: €250 eenmalig', 'We zetten je account en je meting op of kijken je bestaande account na, en maken een plan voor de eerste 90 dagen.'],
                ['wallet', 'Budget rechtstreeks betaald', 'Je advertentiebudget betaal je zelf aan Google of Meta, zonder opslag van ons.'],
                ['calendar-check', 'Maandelijks opzegbaar', 'Met 30 dagen opzegtermijn. We factureren maandelijks vooraf.'],
            ] as [$icon, $t, $d])
                <div class="flex gap-4 rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                    <div><h3 class="font-bold text-slate-900">{{ $t }}</h3><p class="mt-1 text-[15px] leading-relaxed text-slate-600">{{ $d }}</p></div>
                </div>
            @endforeach
        </div>
        <p class="mt-6 text-center text-sm text-slate-500">Prijzen per maand, excl. btw.</p>
    </div>
</section>

{{-- Uitleg --}}
<section class="py-16 md:py-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Wat betekent dat?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Wat we elke maand voor je doen</h2>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl bg-white p-8 ring-1 ring-slate-200">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-lucide-search-check class="h-5 w-5" /></span>
                <h3 class="mt-4 text-xl font-bold text-slate-900">Nakijken is onderhoud</h3>
                <p class="mt-2 leading-relaxed text-slate-600">We kijken welke zoekopdrachten geld kostten zonder resultaat, schrappen slechte zoekwoorden, passen biedingen en budget aan en controleren of alles nog werkt. Zo blijft je campagne gezond.</p>
            </div>
            <div class="rounded-3xl bg-white p-8 ring-1 ring-slate-200">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700"><x-lucide-flask-conical class="h-5 w-5" /></span>
                <h3 class="mt-4 text-xl font-bold text-slate-900">Testen is verbeteren</h3>
                <p class="mt-2 leading-relaxed text-slate-600">We zetten twee versies van een advertentie naast elkaar en kijken welke meer aanvragen oplevert. De winnaar blijft, de verliezer verdwijnt.</p>
            </div>
        </div>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['megaphone', 'Campagnes', 'Een groep advertenties met een eigen doel, bijvoorbeeld één per dienst. Meer budget betekent meer campagnes tegelijk.'],
                ['file-text', 'Maandrapport', 'De resultaten van de maand en de volgende stappen, bij elk pakket.'],
                ['layout-dashboard', 'Live dashboard', 'Een pagina waar je op elk moment je cijfers ziet: uitgegeven bedrag, klikken, aanvragen en kost per aanvraag.'],
                ['messages-square', 'Strategiegesprek', 'Elk kwartaal een gesprek over de grote lijn: loopt het zoals gepland, en moeten doelen of budget bijgestuurd worden?'],
            ] as [$icon, $t, $d])
                <div class="rounded-2xl bg-white p-6 ring-1 ring-slate-200">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                    <h3 class="mt-4 font-bold text-slate-900">{{ $t }}</h3>
                    <p class="mt-1 text-[15px] leading-relaxed text-slate-600">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Reviews --}}
<section class="bg-slate-100 py-16 md:py-20">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Reviews</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Zo beoordelen klanten ons</h2>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['9 extra afspraken in één maand', 'Vroeger miste ik op de werf elke dag oproepen. Nu neemt de AI-assistent alles aan en plant hij zelf afspraken in, ook buiten mijn werkuren.', 'Kevin D.', 'Elektricien, Antwerpen'],
                ['Van 3 naar 14 aanvragen per maand', 'Zelfde advertentiebudget, bijna vijf keer meer aanvragen. En ze passen veel beter bij wat we doen.', 'Sofie V.', 'Zaakvoerder, bouwbedrijf Mechelen'],
                ['Opvolging van 40% naar 85%', 'Offertes opvolgen kostte me elke week een avond. Nu doet het systeem dat automatisch, die tijd gaat weer naar het atelier.', 'Joris M.', 'Schrijnwerker, Gent'],
            ] as [$resultaat, $quote, $naam, $rol])
                <figure class="flex flex-col rounded-3xl bg-white p-7 shadow-sm ring-1 ring-slate-200">
                    <div class="flex gap-1 text-[#D9A441]">@for ($i = 0; $i < 5; $i++) <x-lucide-star class="h-4 w-4 fill-current" stroke-width="1" /> @endfor</div>
                    <p class="mt-4 text-lg font-bold text-primary-700">{{ $resultaat }}</p>
                    <blockquote class="mt-2 flex-1 text-[17px] leading-relaxed text-slate-700">“{{ $quote }}”</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-primary-100 text-base font-bold text-primary-700">{{ mb_substr($naam, 0, 1) }}</span>
                        <span class="text-sm"><strong class="block text-slate-900">{{ $naam }}</strong><span class="text-slate-500">{{ $rol }}</span></span>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="bg-slate-50 py-16 md:py-20">
    <div class="mx-auto max-w-3xl px-6">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Veelgestelde vragen</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Goed om te weten</h2>
        </div>
        <div class="mt-10 space-y-3">
            @foreach ([
                ['Heb ik een websitepakket én een advertentiepakket nodig?', 'Nee, dat kies je los van elkaar. In het pakket Groei zit een Ads-module waarmee je zelf adverteert. Met een advertentiepakket nemen wij dat werk van je over.'],
                ['Waarom hangt de prijs van een advertentiepakket af van mijn budget?', 'Meer budget betekent meer klikken, meer zoekwoorden en meer cijfers om na te kijken, en een fout kost sneller geld. Het werk groeit dus mee met je budget.'],
                ['Kan ik later van pakket veranderen?', 'Ja. Alles zit in hetzelfde systeem, dus doorgroeien naar een volgend pakket kan zonder opnieuw te beginnen.'],
                ['Is het advertentiebudget inbegrepen in de prijs?', 'Nee. Je advertentiebudget betaal je rechtstreeks aan Google of Meta. Wij rekenen daar niets bovenop.'],
                ['Kan het systeem gekoppeld worden met mijn boekhoudsoftware?', 'Ja. Het systeem kan gekoppeld worden met je boekhoudsoftware. We bekijken samen met welk programma je werkt.'],
                ['Kan ik mijn website verbinden met AI-tools zoals Claude of ChatGPT?', 'Ja. Je kan je website verbinden met je favoriete AI-tool, zoals Claude of ChatGPT. Daarvoor is er een MCP beschikbaar: een koppeling waarmee je AI-tool rechtstreeks met je website werkt.'],
                ['Welk pakket past bij mij?', 'Dat bekijken we samen in een gratis adviesgesprek. We zoeken waar je vandaag klanten laat liggen en raden het pakket aan dat daar het meeste aan doet.'],
            ] as [$q, $a])
                <details class="group rounded-2xl bg-white p-5 ring-1 ring-slate-200 open:shadow-md">
                    <summary class="flex cursor-pointer items-center justify-between gap-4 text-[17px] font-semibold text-slate-900">{{ $q }}<x-lucide-plus class="h-5 w-5 shrink-0 text-primary-600 transition group-open:rotate-45" /></summary>
                    <p class="mt-3 leading-relaxed text-slate-600">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- Aanvraag --}}
@php $veld = 'mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-[15px] text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200'; @endphp
<section id="aanvraag" class="bg-primary-50 py-16 md:py-20">
    <div class="mx-auto grid max-w-6xl gap-8 px-6 lg:grid-cols-[0.9fr_1.1fr] lg:grid-rows-[auto_1fr] lg:gap-x-14">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Klaar om te starten?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Start met je pakket</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">Laat je gegevens achter, dan zetten wij alles in gang.</p>
            <ol class="mt-8 space-y-6">
                @foreach ([
                    ['Wij nemen contact op', 'Binnen één werkdag bellen we je om je aanvraag te overlopen.'],
                    ['We plannen een startgesprek', 'Samen stemmen we alles af, zodat het pakket past bij jouw bedrijf.'],
                    ['Je krijgt een voorschotfactuur', 'Daarna gaan we meteen voor je aan de slag.'],
                ] as $i => [$t, $d])
                    <li class="flex gap-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-600 text-sm font-black text-white">{{ $i + 1 }}</span>
                        <div><h3 class="font-bold text-slate-900">{{ $t }}</h3><p class="mt-0.5 leading-relaxed text-slate-600">{{ $d }}</p></div>
                    </li>
                @endforeach
            </ol>
        </div>

        <div class="rounded-3xl bg-white p-7 shadow-xl shadow-primary-600/10 ring-1 ring-slate-200 sm:p-9 scroll-mt-24 self-start lg:col-start-2 lg:row-span-2 lg:row-start-1">
            @php
                $tegel = 'flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-[15px] font-semibold text-slate-800 transition hover:border-slate-400 has-[:checked]:border-primary-600 has-[:checked]:bg-primary-50 has-[:checked]:text-primary-800 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary-300';
                $kop = 'text-sm font-semibold text-slate-700';
            @endphp
            <form id="aanvraag-form" novalidate>
                {{-- Voortgang --}}
                <ol class="mb-7 grid grid-cols-3 gap-2 text-center text-xs font-semibold sm:text-sm">
                    @foreach (['Pakketten', 'Extra\'s', 'Gegevens'] as $i => $t)
                        <li data-stap-label data-actief="{{ $i === 0 ? 'ja' : 'nee' }}" class="whitespace-nowrap rounded-full bg-slate-100 px-1 py-2 text-slate-500 data-[actief=ja]:bg-primary-600 data-[actief=ja]:text-white data-[actief=klaar]:bg-primary-100 data-[actief=klaar]:text-primary-700">{{ $i + 1 }}. {{ $t }}</li>
                    @endforeach
                </ol>

                {{-- Stap 1: pakketten --}}
                <div data-stap class="space-y-6">
                    <fieldset>
                        <legend class="{{ $kop }}">Websitepakket</legend>
                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            <label class="{{ $tegel }}"><span class="flex items-center gap-2.5"><input type="radio" name="website" value="" checked class="h-4 w-4 accent-primary-600">Geen</span></label>
                            @foreach ($website as [$naam, $prijs])
                                <label class="{{ $tegel }}"><span class="flex items-center gap-2.5"><input type="radio" name="website" value="{{ $naam }}" class="h-4 w-4 accent-primary-600">{{ $naam }}</span><span class="text-sm font-medium text-slate-500">€{{ $prijs }} /maand</span></label>
                            @endforeach
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend class="{{ $kop }}">Advertentiepakket</legend>
                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            <label class="{{ $tegel }} sm:col-span-2"><span class="flex items-center gap-2.5"><input type="radio" name="advertenties" value="" checked class="h-4 w-4 accent-primary-600">Geen</span></label>
                            @foreach ($ads as [$naam, $prijs])
                                <label class="{{ $tegel }}"><span class="flex items-center gap-2.5"><input type="radio" name="advertenties" value="{{ $naam }}" class="h-4 w-4 accent-primary-600">{{ $naam }}</span><span class="text-sm font-medium text-slate-500">€{{ $prijs }} /maand</span></label>
                            @endforeach
                        </div>
                    </fieldset>
                    <fieldset id="aanvraag-kanaal" hidden>
                        <legend class="{{ $kop }}">Waar wil je adverteren?</legend>
                        <div class="mt-2 grid gap-2 sm:grid-cols-3">
                            @foreach ([['Meta Ads', null], ['Google Ads', null], ['Beide', '+ €299 /maand']] as $i => [$k, $extra])
                                <label class="{{ $tegel }} {{ $extra ? '!flex-col !items-start !gap-0.5' : '' }}"><span class="flex items-center gap-2.5"><input type="radio" name="kanaal" value="{{ $k }}" @checked($i === 0) class="h-4 w-4 accent-primary-600">{{ $k }}</span>@if ($extra)<span class="pl-[26px] text-xs font-medium text-slate-500">{{ $extra }}</span>@endif</label>
                            @endforeach
                        </div>
                    </fieldset>
                    <p id="aanvraag-fout" hidden class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">Kies minstens één pakket om verder te gaan.</p>
                    <button type="button" data-volgende class="{{ $btn }} w-full">Volgende <x-lucide-arrow-right class="h-4 w-4" /></button>
                </div>

                {{-- Stap 2: extra's --}}
                <div data-stap hidden class="space-y-6">
                    <div id="aanvraag-extras" class="space-y-6">
                        <fieldset>
                            <legend class="{{ $kop }}">Gratis erbij <span class="font-normal text-slate-500">(vink aan wat je wil)</span></legend>
                            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                @foreach (['Blog', 'Cases', 'Cadeaubonnen', 'Podcast'] as $e)
                                    <label class="{{ $tegel }}"><span class="flex items-center gap-2.5"><input type="checkbox" name="extras" value="{{ $e }}" class="h-4 w-4 rounded accent-primary-600">{{ $e }}</span><span class="text-sm font-medium text-emerald-700">gratis</span></label>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="{{ $kop }}">Extra modules</legend>
                            <div class="mt-2 grid gap-2 sm:grid-cols-2">
                                @foreach (['Webshop', 'Vastgoed', 'Verhuur', 'Reizen'] as $e)
                                    <label class="{{ $tegel }}"><span class="flex items-center gap-2.5"><input type="checkbox" name="extras" value="{{ $e }}" class="h-4 w-4 rounded accent-primary-600">{{ $e }}</span><span data-modprijs class="text-sm font-medium text-slate-500"></span></label>
                                @endforeach
                            </div>
                        </fieldset>
                    </div>
                    <div class="flex gap-3">
                        <button type="button" data-vorige class="{{ $btn2 }} !px-6">Vorige</button>
                        <button type="button" data-volgende class="{{ $btn }} flex-1">Volgende <x-lucide-arrow-right class="h-4 w-4" /></button>
                    </div>
                </div>

                {{-- Stap 3: gegevens --}}
                <div data-stap hidden>
                    <div class="rounded-xl bg-primary-50 px-4 py-4 text-[15px] text-slate-700">
                        <div class="grid grid-cols-2 gap-3">
                            <p class="text-sm text-slate-600">Eenmalig<strong id="aanvraag-eenmalig" class="block text-xl font-extrabold tracking-tight text-slate-900"></strong></p>
                            <p class="text-sm text-slate-600">Per maand<strong id="aanvraag-maand" class="block text-xl font-extrabold tracking-tight text-slate-900"></strong></p>
                        </div>
                        <details class="group mt-3 border-t border-primary-200 pt-3">
                            <summary class="flex cursor-pointer items-center justify-between gap-3 text-sm font-semibold text-primary-700">
                                <span class="group-open:hidden">Bekijk de details</span><span class="hidden group-open:inline">Verberg de details</span>
                                <x-lucide-chevron-down class="h-4 w-4 transition group-open:rotate-180" />
                            </summary>
                            <div id="aanvraag-details" class="mt-3 space-y-4"></div>
                        </details>
                        <p class="mt-3 text-xs text-slate-500">Bedragen excl. btw.</p>
                    </div>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <label class="block text-sm font-semibold text-slate-700">Voornaam
                            <input type="text" name="voornaam" required autocomplete="given-name" class="{{ $veld }}">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Achternaam
                            <input type="text" name="achternaam" required autocomplete="family-name" class="{{ $veld }}">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Telefoon
                            <input type="tel" name="telefoon" required autocomplete="tel" class="{{ $veld }}">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">E-mail
                            <input type="email" name="email" required autocomplete="email" class="{{ $veld }}">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Bedrijf
                            <input type="text" name="bedrijf" required autocomplete="organization" class="{{ $veld }}">
                        </label>
                        <label class="block text-sm font-semibold text-slate-700">Website <span class="font-normal text-slate-500">(optioneel)</span>
                            <input type="text" name="url" inputmode="url" autocomplete="url" placeholder="www.jouwbedrijf.be" class="{{ $veld }}">
                        </label>
                    </div>
                    <div class="mt-6 flex gap-3">
                        <button type="button" data-vorige class="{{ $btn2 }} !px-6">Vorige</button>
                        <button type="submit" class="{{ $btn }} flex-1 !px-5">Vraag aan <x-lucide-arrow-right class="h-4 w-4" /></button>
                    </div>
                    <p class="mt-3 text-center text-sm text-slate-500">Je betaalt nog niets. Wij bellen je binnen één werkdag.</p>
                </div>
            </form>
            <div id="aanvraag-bedankt" hidden class="py-10 text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-700"><x-lucide-check class="h-7 w-7" /></span>
                <h3 class="mt-5 text-2xl font-bold text-slate-900">Bedankt, je aanvraag is binnen</h3>
                <p class="mt-2 text-slate-600">Wij bellen je binnen één werkdag om alles in gang te zetten.</p>
                <p class="mt-4"><span class="rounded bg-amber-50 px-1.5 py-0.5 text-xs font-semibold text-amber-700">VOORBEELD: er wordt nog niets verstuurd</span></p>
            </div>
        </div>

        <div id="contact" class="lg:col-start-1 lg:row-start-2 scroll-mt-28 self-start rounded-2xl bg-white p-6 ring-1 ring-primary-200">
            <h3 class="text-lg font-bold text-slate-900">Twijfel je nog welk pakket bij je past?</h3>
            <p class="mt-1 leading-relaxed text-slate-600">Plan een gratis adviesgesprek. We bekijken samen wat jouw bedrijf nodig heeft, zonder verplichtingen.</p>
            <a href="/gratis-adviesgesprek" class="{{ $btn2 }} mt-4 w-full whitespace-nowrap !px-4 !text-sm sm:w-auto sm:!px-7 sm:!text-[15px]">Plan een gratis adviesgesprek <x-lucide-arrow-right class="h-4 w-4" /></a>
        </div>
    </div>
</section>
</main>

{{-- Footer --}}
@include('pages.previews.partials.cyclus-footer')
<script data-keep>
(function () {
    var form = document.getElementById('aanvraag-form');
    if (!form) return;
    var kaart = form.parentElement;
    var stappen = [].slice.call(form.querySelectorAll('[data-stap]'));
    var labels = [].slice.call(form.querySelectorAll('[data-stap-label]'));
    var modprijs = { Basis: '€100 /maand', Groei: '€50 /maand', Autopilot: 'gratis' };
    // Bedragen voor de samenvatting: [per maand, website eenmalig, extra module per maand].
    var sitePrijs = { Basis: [47, 2500, 100], Groei: [197, 1000, 50], Autopilot: [297, 0, 0] };
    var adsPrijs = { Start: 299, Versnellen: 449, Opschalen: 595, Pro: 895 };
    var modules = ['Webshop', 'Vastgoed', 'Verhuur', 'Reizen'];
    var tweedeKanaal = 299, opstartAds = 250;
    function euro(n) { return '€' + String(n).replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
    var huidig = 0;
    function waarde(naam) { var r = form.querySelector('input[name="' + naam + '"]:checked'); return r ? r.value : ''; }
    function kies(naam, w) { var r = form.querySelector('input[name="' + naam + '"][value="' + w + '"]'); if (r) r.checked = true; }
    function werkBij() {
        var site = waarde('website'), ads = waarde('advertenties');
        document.getElementById('aanvraag-kanaal').hidden = !ads;
        form.querySelectorAll('[data-modprijs]').forEach(function (s) {
            s.textContent = modprijs[site] || '';
            s.className = 'text-sm font-medium ' + (site === 'Autopilot' ? 'text-emerald-700' : 'text-slate-500');
        });
        if (site || ads) document.getElementById('aanvraag-fout').hidden = true;
        var rijenEenmalig = [], rijenWeb = [], rijenAds = [];
        if (site) {
            rijenEenmalig.push(['Website (' + site + ')', sitePrijs[site][1]]);
            rijenWeb.push(['Websitepakket ' + site, sitePrijs[site][0]]);
            form.querySelectorAll('input[name="extras"]:checked').forEach(function (c) {
                rijenWeb.push([c.value, modules.indexOf(c.value) > -1 ? sitePrijs[site][2] : 0]);
            });
        }
        if (ads) {
            rijenEenmalig.push(['Opstart advertenties', opstartAds]);
            rijenAds.push(['Advertentiepakket ' + ads + ' (' + (waarde('kanaal') === 'Beide' ? 'Meta Ads' : waarde('kanaal')) + ')', adsPrijs[ads]]);
            if (waarde('kanaal') === 'Beide') rijenAds.push(['Tweede kanaal (Google Ads)', tweedeKanaal]);
        }
        function som(rijen) { return rijen.reduce(function (s, r) { return s + r[1]; }, 0); }
        function rij(links, rechts, klasse) {
            var el = document.createElement('p'), a = document.createElement('span'), b = document.createElement('span');
            el.className = 'flex justify-between gap-3 ' + klasse;
            a.textContent = links; b.textContent = rechts;
            el.appendChild(a); el.appendChild(b);
            return el;
        }
        function blok(titel, rijen) {
            var el = document.createElement('div');
            el.appendChild(rij(titel, euro(som(rijen)), 'text-xs font-semibold uppercase tracking-wider text-primary-700'));
            rijen.forEach(function (r) { el.appendChild(rij(r[0], r[1] ? euro(r[1]) : 'gratis', 'mt-1 text-sm')); });
            return el;
        }
        var details = document.getElementById('aanvraag-details');
        details.textContent = '';
        var eenvoudig = rijenEenmalig.length <= 1 && rijenWeb.length + rijenAds.length <= 1;
        details.parentNode.hidden = eenvoudig;
        if (eenvoudig) details.parentNode.open = false;
        if (rijenEenmalig.length) details.appendChild(blok('Eenmalig', rijenEenmalig));
        if (rijenWeb.length) details.appendChild(blok('Per maand: website', rijenWeb));
        if (rijenAds.length) details.appendChild(blok('Per maand: advertenties', rijenAds));
        document.getElementById('aanvraag-eenmalig').textContent = euro(som(rijenEenmalig));
        document.getElementById('aanvraag-maand').textContent = euro(som(rijenWeb) + som(rijenAds));
    }
    function toon(i, scroll) {
        huidig = i;
        stappen.forEach(function (s, n) { s.hidden = n !== i; });
        // Stap 2 (extra's) hoort bij een websitepakket: zonder websitepakket slaan we die over.
        labels.forEach(function (l, n) { l.dataset.actief = n === i ? 'ja' : (n < i && !(n === 1 && !waarde('website')) ? 'klaar' : 'nee'); });
        werkBij();
        if (scroll) kaart.scrollIntoView({ block: 'start' });
    }
    function volgende() {
        if (huidig === 0 && !waarde('website') && !waarde('advertenties')) { document.getElementById('aanvraag-fout').hidden = false; return; }
        toon(huidig === 0 && !waarde('website') ? 2 : huidig + 1, true);
    }
    form.addEventListener('change', werkBij);
    form.querySelectorAll('[data-volgende]').forEach(function (b) { b.addEventListener('click', volgende); });
    form.querySelectorAll('[data-vorige]').forEach(function (b) { b.addEventListener('click', function () { toon(huidig === 2 && !waarde('website') ? 0 : huidig - 1, true); }); });
    document.querySelectorAll('[data-pakket]').forEach(function (a) {
        a.addEventListener('click', function (e) {
            var d = a.dataset.pakket.split(': ');
            kies(d[0] === 'Website' ? 'website' : 'advertenties', d[1]);
            toon(0, false);
            // Op een smal scherm meteen naar het formulier zelf, niet naar de uitleg erboven.
            if (window.innerWidth < 1024) { e.preventDefault(); kaart.scrollIntoView({ block: 'start' }); }
        });
    });
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (huidig < 2) { volgende(); return; }
        if (!form.checkValidity()) { form.reportValidity(); return; }
        form.hidden = true;
        document.getElementById('aanvraag-bedankt').hidden = false;
        kaart.scrollIntoView({ block: 'start' });
    });
    werkBij();
})();
</script>
</body>
</html>
