{{-- VOORBEELD (lokaal): lichte homepage rond de cyclus (positionering). Bewust losstaand van de donkere layout; enkel te zien in local. --}}
@php
    $m = fn (string $f) => '/storage/website-media/'.$f;
    $foto = $m('01M59SJCJZEF7WFEJSRV91P37V');
    $cases = [
        ['title' => 'Raaminzicht: website redesign, van 5 naar 13 aanvragen per maand', 'tag' => 'Ramen & zonwering', 'img' => $m('01M2SK5C3SCZFW4G6Z639ZNNS7').'.webp', 'href' => '/cases/raam-inzicht-website-redesign-verdubbelt-aanvragen'],
        ['title' => 'Benefit-gedreven website voor coach en heler: bijna dubbel zoveel aanvragen', 'tag' => 'Coach & heler', 'img' => $m('01M54N1ADJH831CSZF3CAJN6R9').'.webp', 'href' => '/cases/benefit-gedreven-website-voor-coach-en-heler-brengt-bijna-dubbel-zoveel-aanvragen'],
        ['title' => 'Premium website met eigen webshop voor een ambachtelijke gindistillerie', 'tag' => 'Puffin Distillery', 'img' => $m('01M871N2819CNBTNK7FG8SZ3Q1').'.webp', 'href' => '/cases/premium-website-met-eigen-webshop-voor-ambachtelijke-gindistillerie'],
    ];
    $btn = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
    $btn2 = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400';
@endphp
<!DOCTYPE html>
<html lang="nl" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Voorbeeld homepage cyclus | De WebGoeroe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important} details>summary::-webkit-details-marker{display:none}</style>
</head>
<body class="bg-white text-slate-900 antialiased">

{{-- Header --}}
@include('pages.previews.partials.cyclus-header')

<main>
{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-b from-primary-100 via-primary-50 to-white">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-14 md:py-20 lg:grid-cols-[1.05fr_0.95fr]">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-semibold tracking-wide text-primary-700 ring-1 ring-primary-200">
                <span class="h-1.5 w-1.5 rounded-full bg-primary-600"></span> Digitale groeipartner voor zelfstandigen en kmo's
            </span>
            <h1 class="mt-6 text-balance text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-[2.6rem] lg:text-[2.85rem] xl:text-5xl">
                Een volle agenda.<br><span class="text-primary-600">Wij regelen alles wat daarvoor <span class="whitespace-nowrap">nodig is.</span></span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                Krijg klanten op automatische piloot, met je website, advertenties, opvolging en reviews in één systeem.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="#contact" class="{{ $btn }}">Plan je Bottleneck Scan <x-lucide-arrow-right class="h-4 w-4" /></a>
                <a href="#cyclus" class="{{ $btn2 }}">Bekijk hoe het werkt</a>
            </div>
            <p class="mt-4 flex items-center gap-2 text-sm text-slate-500"><x-lucide-check class="h-4 w-4 text-emerald-600" /> Gratis · ± 30 minuten · geen verplichtingen</p>

            <div class="mt-10 flex items-center gap-4 border-t border-slate-200 pt-6">
                <img src="{{ $foto }}.webp" alt="Het team van De WebGoeroe" class="h-14 w-14 rounded-full object-cover object-[30%_30%] ring-2 ring-white shadow">
                <div class="text-sm leading-snug">
                    <div class="flex items-center gap-1 text-amber-400" aria-label="Sterren">
                        @for ($i = 0; $i < 5; $i++) <x-lucide-star class="h-4 w-4 fill-current" /> @endfor
                        <span class="ml-2 rounded bg-amber-50 px-1.5 py-0.5 text-[11px] font-semibold text-amber-700">PLACEHOLDER: Google-score + aantal reviews</span>
                    </div>
                    <p class="mt-1 text-slate-600"><strong class="text-slate-900">Het team van De WebGoeroe</strong>, jouw vaste aanspreekpunt, van eerste gesprek tot resultaat.</p>
                </div>
            </div>
        </div>

        <div class="relative">
            <div class="absolute -inset-4 rounded-[2rem] bg-primary-200/50 blur-2xl"></div>
            <picture>
                <source srcset="{{ $foto }}.webp" type="image/webp">
                <img src="{{ $foto }}.jpg" alt="De WebGoeroe aan het werk op kantoor in Itegem" class="relative aspect-[4/3] w-full rounded-3xl object-cover shadow-2xl shadow-primary-900/20 ring-1 ring-slate-900/5" fetchpriority="high">
            </picture>
            <div class="absolute -bottom-5 left-4 right-4 flex items-center gap-3 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-900/5 sm:left-auto sm:right-6 sm:max-w-[290px]">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700"><x-lucide-phone-call class="h-5 w-5" /></span>
                <p class="text-sm leading-snug text-slate-700"><strong class="block text-slate-900">Direct contact met ons</strong>Geen ticketsysteem, geen tussenpersonen.</p>
            </div>
        </div>
    </div>
</section>

{{-- Klanten --}}
<section class="border-y border-slate-200 bg-slate-50 py-9">
    <div class="mx-auto max-w-6xl px-6">
        <p class="text-center text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Zij gingen ons voor <span class="ml-2 rounded bg-amber-50 px-1.5 py-0.5 normal-case tracking-normal text-amber-700">PLACEHOLDER: namen vervangen door echte klantlogo's</span></p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-x-10 gap-y-4 text-lg font-bold text-slate-400">
            @foreach (['Raaminzicht', 'Ark van Noë', 'Golden Palm Collection', 'Bailando Latino', 'Puffin Distillery', 'Subtiel Meesterschap', 'Marc Degreef'] as $n)
                <span>{{ $n }}</span>
            @endforeach
        </div>
    </div>
</section>

{{-- Vergelijking --}}
<section class="py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Herken je dit?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">De meeste bureaus doen maar één stuk</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">De ene bouwt je website, de andere doet je advertenties, en de opvolging van je aanvragen blijft bij jou liggen. Elk stuk werkt op zich, maar niemand zorgt dat het samen klanten oplevert.</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200">
                <p class="text-sm font-semibold uppercase tracking-wider text-slate-500">Eén bureau per stuk</p>
                <h3 class="mt-2 text-2xl font-bold text-slate-900">Jij dicht zelf de gaten</h3>
                <ul class="mt-6 space-y-4 text-[17px] text-slate-600">
                    @foreach ([
                        'Je webbouwer levert een mooie site, maar niemand brengt er bezoekers naartoe.',
                        'Je advertentiebureau stuurt bezoekers naar een pagina die ze niet overtuigt.',
                        'Opvolging doet geen van beide: die komt bij jou terecht, dus aanvragen blijven liggen.',
                        'Loopt het niet, dan wijst het ene bureau naar het andere. Niemand is verantwoordelijk voor het resultaat.',
                    ] as $t)
                        <li class="flex gap-3"><x-lucide-x class="mt-1 h-5 w-5 shrink-0 text-rose-500" /><span>{{ $t }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-3xl bg-white p-8 shadow-xl shadow-primary-600/10 ring-2 ring-primary-600">
                <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">De WebGoeroe</p>
                <h3 class="mt-2 text-2xl font-bold text-slate-900">Eén partner voor het geheel</h3>
                <ul class="mt-6 space-y-4 text-[17px] text-slate-700">
                    @foreach ([
                        'Eén team voor je website, je advertenties, je opvolging en je reviews.',
                        'Alles zit in één systeem, dus we zien van eerste klik tot klant wat werkt.',
                        'Elke stap is afgestemd op de volgende, zonder gaten ertussen.',
                        'Eén aanspreekpunt, verantwoordelijk voor wat telt: nieuwe klanten.',
                    ] as $t)
                        <li class="flex gap-3"><x-lucide-check class="mt-1 h-5 w-5 shrink-0 text-emerald-600" /><span>{{ $t }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- Cyclus --}}
@php
    $stappen = [
        ['search', 'Gevonden worden', 'Mensen die zoeken wat jij doet, komen bij jou uit: via Google, AI-assistenten, advertenties en social media.', 'Leadgeneratie', '/leadgeneratie'],
        ['mouse-pointer-click', 'Aanvraag', 'Je website overtuigt de bezoeker en maakt het makkelijk om een aanvraag te doen of een afspraak te boeken.', 'Websites & Conversie', '/websites-conversie'],
        ['phone-call', 'Altijd bereikbaar', 'Onze AI-assistent neemt elke oproep en elke chat op, dag en nacht. Geen gemiste oproep, geen gemiste lead.', 'AI-assistent', '/ai-telefoonassistent'],
        ['message-circle', 'Opvolging', 'Elke aanvraag wordt opgevolgd tot er een offerte of afspraak is, zonder dat jij eraan moet denken.', 'Sales Automation', '/sales-automation'],
        ['handshake', 'Klant', 'Uit meer aanvragen komen meer klanten, en je ziet in één overzicht waar ze vandaan komen.', 'Sales Automation', '/sales-automation'],
        ['star', 'Review', 'Tevreden klanten krijgen automatisch de vraag om een review. Meer reviews betekent beter gevonden worden.', 'Sales Automation', '/sales-automation'],
    ];
    $n = count($stappen);
@endphp
<section id="cyclus" class="bg-slate-100 py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Wat wij voor je doen</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Een cyclus die zichzelf versterkt</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">Klanten krijgen is geen losse website of losse campagne. Het zijn zes stappen die op elkaar volgen, en elke nieuwe klant maakt de volgende ronde sterker.</p>
        </div>

        <div class="mt-12">
            {{-- Cirkel --}}
            <div class="relative mx-auto aspect-square w-full max-w-[520px]">
                <svg viewBox="0 0 400 400" class="absolute inset-0 h-full w-full" aria-hidden="true">
                    <circle cx="200" cy="200" r="150" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="2 9" stroke-linecap="round" class="text-primary-300" />
                    @for ($i = 0; $i < $n; $i++)
                        @php $a = -90 + ($i + 0.5) * (360 / $n); $x = 200 + 150 * cos(deg2rad($a)); $y = 200 + 150 * sin(deg2rad($a)); @endphp
                        <polygon points="-7,-6 7,0 -7,6" transform="translate({{ round($x, 1) }} {{ round($y, 1) }}) rotate({{ $a + 90 }})" class="fill-primary-500" />
                    @endfor
                </svg>
                <div class="absolute left-1/2 top-1/2 flex h-[42%] w-[42%] -translate-x-1/2 -translate-y-1/2 flex-col items-center justify-center rounded-full bg-primary-600 p-4 text-center text-white shadow-xl shadow-primary-600/30">
                    <x-lucide-refresh-cw class="h-6 w-6 text-primary-200" />
                    <p class="mt-2 text-sm font-bold leading-tight sm:text-base">Elke klant brengt de volgende</p>
                </div>
                @foreach ($stappen as $i => [$icon, $label])
                    @php $a = -90 + $i * (360 / $n); $l = 50 + 37.5 * cos(deg2rad($a)); $t = 50 + 37.5 * sin(deg2rad($a)); @endphp
                    <div class="absolute -translate-x-1/2 -translate-y-1/2" style="left: {{ round($l, 2) }}%; top: {{ round($t, 2) }}%">
                        <div class="flex items-center gap-2 whitespace-nowrap rounded-full bg-white py-1 pl-1 pr-2.5 text-[12px] font-bold text-slate-900 shadow-lg ring-1 ring-slate-200 sm:py-1.5 sm:pl-1.5 sm:pr-3.5 sm:text-sm">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-600 text-xs font-black text-white">{{ $i + 1 }}</span>{{ $label }}
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Stappen --}}
            <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($stappen as $i => [$icon, $label, $text, $pijler, $href])
                    <li class="flex">
                        <a href="{{ $href }}" class="group flex w-full cursor-pointer flex-col rounded-2xl bg-white p-6 ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-lg hover:ring-primary-300">
                            <span class="flex items-center gap-3">
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                                <strong class="text-lg text-slate-900">{{ $i + 1 }}. {{ $label }}</strong>
                            </span>
                            <span class="mt-3 block flex-1 leading-relaxed text-slate-600">{{ $text }}</span>
                            <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-primary-700">{{ $pijler }} <x-lucide-arrow-right class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" /></span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
</section>

{{-- Pakketten --}}
<section id="pakketten" class="py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Instappen</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">De hele cyclus, vanaf €47 per maand</h2>
                <p class="mt-4 text-lg leading-relaxed text-slate-600">Je kiest het pakket dat nu bij je past en groeit door wanneer je er klaar voor bent. Hoe hoger het pakket, hoe minder je voor je website betaalt.</p>
            </div>
            <a href="/voorbeeld-pakketten" class="inline-flex cursor-pointer items-center gap-1.5 whitespace-nowrap text-[15px] font-semibold text-primary-700 hover:text-primary-900">Bekijk de pakketten <x-lucide-arrow-right class="h-4 w-4" /></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['Basis', '47', 'Website €2.500', 'Gevonden worden en aanvragen binnenhalen.', ['Website die aanvragen oplevert', 'Gevonden worden in Google', 'Online afspraken boeken', 'Automatisch reviews vragen', 'Al je leads op één plek'], false],
                ['Groei', '197', 'Website €1.000', 'Alles van Basis, plus actief klanten aantrekken en opvolgen.', ['Directe opvolging via sms en chat', 'Zelf adverteren, met landingspagina\'s', 'Social media met AI', 'Offertes die niet meer wegglippen'], true],
                ['Autopilot', '297', 'Website gratis', 'Alles van Groei, plus dag en nacht bereikbaar.', ['AI-receptionist, 24/7', 'Alle extra modules inbegrepen', 'Webshop, vastgoed, verhuur of reizen'], false],
            ] as [$naam, $prijs, $site, $intro, $punten, $hl])
                <article class="relative flex flex-col rounded-3xl bg-white p-8 {{ $hl ? 'shadow-xl shadow-primary-600/10 ring-2 ring-primary-600' : 'shadow-sm ring-1 ring-slate-200' }}">
                    @if ($hl) <span class="absolute -top-3 left-8 rounded-full bg-primary-600 px-3 py-1 text-xs font-bold text-white">Meest gekozen</span> @endif
                    <h3 class="text-lg font-bold {{ $hl ? 'text-primary-700' : 'text-slate-900' }}">{{ $naam }}</h3>
                    <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">€{{ $prijs }}<span class="text-base font-medium text-slate-500"> /maand</span></p>
                    <p class="mt-4 rounded-xl px-4 py-2.5 text-[15px] font-semibold {{ $site === 'Website gratis' ? 'bg-emerald-50 text-emerald-700' : ($hl ? 'bg-primary-50 text-primary-700' : 'bg-slate-100 text-slate-700') }}">{{ $site }}</p>
                    <p class="mt-4 text-slate-600">{{ $intro }}</p>
                    <ul class="mt-5 space-y-2.5 text-[15px] text-slate-700">
                        @foreach ($punten as $p)
                            <li class="flex gap-2"><x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />{{ $p }}</li>
                        @endforeach
                    </ul>
                </article>
            @endforeach
        </div>
        <p class="mt-6 text-center text-sm text-slate-500">De website betaal je eenmalig, het pakket per maand.</p>
    </div>
</section>

{{-- Cases --}}
<section id="cases" class="py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Resultaten die spreken voor zich</p>
                <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Echte websites, echte aanvragen</h2>
            </div>
            <a href="/cases" class="inline-flex cursor-pointer items-center gap-1.5 text-[15px] font-semibold text-primary-700 hover:text-primary-900">Alle cases <x-lucide-arrow-right class="h-4 w-4" /></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($cases as $c)
                <a href="{{ $c['href'] }}" class="group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-xl">
                    <div class="aspect-[16/10] overflow-hidden bg-slate-100">
                        <img src="{{ $c['img'] }}" alt="{{ $c['title'] }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-6">
                        <span class="text-xs font-semibold uppercase tracking-wider text-primary-600">{{ $c['tag'] }}</span>
                        <h3 class="mt-2 text-lg font-bold leading-snug text-slate-900">{{ $c['title'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- Maatwerk --}}
<section id="maatwerk" class="bg-slate-900 py-20 text-white md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 lg:grid-cols-[0.9fr_1.1fr]">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-300">Ook op maat</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Software die bij jouw bedrijf past</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-300">Klanten krijgen is één ding, ze vlot bedienen is het volgende. Kost je administratie te veel tijd of werkt je software niet samen? Dan bouwen wij wat er nog niet bestaat.</p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="/offerte-aanvragen" class="{{ $btn }}">Vraag een offerte aan <x-lucide-arrow-right class="h-4 w-4" /></a>
                <a href="/business-automation" class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-white/25 px-7 py-3.5 text-[15px] font-semibold text-white transition hover:bg-white/10">Meer over maatwerk</a>
            </div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ([
                ['app-window', 'Apps op maat', 'Een klantenzone, planningstool of intern platform, gebouwd rond jouw manier van werken.'],
                ['workflow', 'Automatisaties', 'Repetitief werk zoals facturen, planning en opvolging loopt vanzelf.'],
                ['plug', 'Koppelingen', 'Je boekhouding, CRM en andere software praten met elkaar.'],
                ['layout-dashboard', 'Dashboards', 'Je cijfers op één scherm, zonder zelf te moeten zoeken.'],
            ] as [$icon, $t, $d])
                <div class="rounded-2xl bg-white/5 p-6 ring-1 ring-white/10">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-primary-500/20 text-primary-300"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                    <h3 class="mt-4 text-lg font-bold">{{ $t }}</h3>
                    <p class="mt-1 leading-relaxed text-slate-300">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Over ons --}}
<section id="over" class="py-20 md:py-24">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 lg:grid-cols-2">
        <div class="relative">
            <picture>
                <source srcset="{{ $m('01KWKNSQ2ABX8GNAAQ2KBJATXD') }}.webp" type="image/webp">
                <img src="{{ $m('01KWKNSQ2ABX8GNAAQ2KBJATXD') }}.jpg" alt="Het team van De WebGoeroe" loading="lazy" class="aspect-[4/5] w-full rounded-3xl object-cover object-[25%_35%] shadow-xl ring-1 ring-slate-900/5">
            </picture>
            <p class="absolute -bottom-3 left-4 rounded-full bg-white px-4 py-2 text-xs font-semibold text-slate-600 shadow ring-1 ring-slate-200">Foto: werkfoto, liefst vervangen door een teamfoto</p>
        </div>
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Wie je tegenover je hebt</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Wij zijn De WebGoeroe. Geen tussenpersonen, wel een directe lijn.</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">Bij De WebGoeroe praat je niet met een verkoper en daarna met iemand anders die het moet bouwen. Je praat met ons, van het eerste gesprek tot het resultaat.</p>
            <ul class="mt-6 space-y-3 text-[17px] text-slate-700">
                <li class="flex gap-3"><x-lucide-check-circle-2 class="mt-0.5 h-5 w-5 shrink-0 text-primary-600" /> Eerlijk: wij verkopen je geen dingen die je niet nodig hebt.</li>
                <li class="flex gap-3"><x-lucide-check-circle-2 class="mt-0.5 h-5 w-5 shrink-0 text-primary-600" /> Geen ticketsysteem: je belt of mailt ons gewoon.</li>
                <li class="flex gap-3"><x-lucide-check-circle-2 class="mt-0.5 h-5 w-5 shrink-0 text-primary-600" /> Lange termijn in plaats van eenmalige opdrachten.</li>
            </ul>
            <a href="#contact" class="{{ $btn }} mt-8">Plan je Bottleneck Scan</a>
        </div>
    </div>
</section>

{{-- Reviews --}}
<section class="bg-slate-100 py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Wat zeggen klanten?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Hun ervaring, in hun eigen woorden</h2>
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
<section class="bg-slate-50 py-20 md:py-24">
    <div class="mx-auto max-w-3xl px-6">
        <div class="text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Veelgestelde vragen</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Alles wat je wil weten</h2>
        </div>
        <div class="mt-10 space-y-3">
            @foreach ([
                ['Hoe weet ik welke oplossing mijn bedrijf nodig heeft?', 'Dat hoef je vooraf niet te weten. We bekijken eerst waar je vandaag leads, klanten, omzet of tijd laat liggen. Pas daarna bepalen we welke oplossing de grootste impact kan hebben.'],
                ['Moet ik mijn huidige website of systemen volledig vervangen?', 'Zeker niet. Als wat je vandaag gebruikt goed werkt, behouden we het. We vervangen of bouwen alleen wat nodig is.'],
                ['Wat kost een samenwerking met De WebGoeroe?', 'Onze pakketten starten vanaf €47 per maand, met je website erbij. Voor maatwerk zoals apps en automatisaties maken we een offerte op maat.'],
                ['Hoe snel kan ik resultaat verwachten?', 'Dat verschilt per project. Een betere opvolging van leads kan snel effect hebben, terwijl SEO of grotere digitale projecten meer tijd vragen. We spreken vooraf af welke resultaten we willen verbeteren en hoe we die meten.'],
                ['Moet ik de hele cyclus in één keer nemen?', 'Nee. Je stapt in met het pakket dat nu bij je past. Alles zit in hetzelfde systeem, dus doorgroeien naar een volgend pakket kan zonder opnieuw te beginnen.'],
                ['Hoe starten we?', 'Met een vrijblijvend gesprek waarin we je huidige situatie en doelstellingen bekijken. We zoeken waar de grootste bottleneck zit en bepalen vervolgens of — en hoe — we je daarbij kunnen helpen.'],
            ] as [$q, $a])
                <details class="group rounded-2xl bg-white p-5 ring-1 ring-slate-200 open:shadow-md">
                    <summary class="flex cursor-pointer items-center justify-between gap-4 text-[17px] font-semibold text-slate-900">{{ $q }}<x-lucide-plus class="h-5 w-5 shrink-0 text-primary-600 transition group-open:rotate-45" /></summary>
                    <p class="mt-3 leading-relaxed text-slate-600">{{ $a }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- Afsluitende CTA --}}
<section id="contact" class="px-6 py-20 md:py-24">
    <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-primary-600 px-8 py-14 text-center text-white shadow-2xl shadow-primary-600/30 md:px-16">
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>
        <img src="{{ $foto }}.webp" alt="" class="mx-auto h-20 w-20 rounded-full object-cover object-[30%_30%] ring-4 ring-white/30">
        <p class="mt-5 text-xs font-semibold uppercase tracking-[0.18em] text-primary-100">Gratis · geen verplichtingen</p>
        <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Ontdek waar jouw groei vastloopt</h2>
        <p class="mx-auto mt-4 max-w-2xl text-lg leading-relaxed text-primary-50">In een vrijblijvend gesprek bekijken we samen met jou waar je vandaag leads, klanten, omzet of tijd laat liggen, en waar voor jouw bedrijf de grootste groeikans zit.</p>
        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="/bottleneck-scan" class="inline-flex cursor-pointer items-center justify-center rounded-full bg-white px-8 py-4 text-base font-bold text-primary-700 shadow-lg transition hover:-translate-y-0.5">Plan je Bottleneck Scan</a>
            <a href="/offerte-aanvragen" class="inline-flex cursor-pointer items-center justify-center rounded-full border border-white/40 px-8 py-4 text-base font-semibold text-white transition hover:bg-white/10">Vraag een offerte aan</a>
        </div>
        <p class="mt-5 text-sm text-primary-100">Vrijblijvend · ± 30 minuten · Persoonlijke analyse</p>
    </div>
</section>
</main>

{{-- Footer --}}
@include('pages.previews.partials.cyclus-footer')
</body>
</html>
