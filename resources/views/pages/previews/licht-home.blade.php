{{-- VOORBEELD (lokaal): lichte homepage. Bewust losstaand van de donkere layout; enkel te zien in local. --}}
@php
    $m = fn (string $f) => '/storage/website-media/'.$f;
    $foto = $m('01M59SJCJZEF7WFEJSRV91P37V');
    $cases = [
        ['title' => 'Raaminzicht: website redesign, van 5 naar 13 aanvragen per maand', 'tag' => 'Ramen & zonwering', 'img' => $m('01M2SK5C3SCZFW4G6Z639ZNNS7').'.webp', 'href' => '/cases/raam-inzicht-website-redesign-verdubbelt-aanvragen'],
        ['title' => 'Benefit-gedreven website voor coach en heler: bijna dubbel zoveel aanvragen', 'tag' => 'Coach & heler', 'img' => $m('01M54N1ADJH831CSZF3CAJN6R9').'.webp', 'href' => '/cases/benefit-gedreven-website-voor-coach-en-heler-brengt-bijna-dubbel-zoveel-aanvragen'],
        ['title' => 'Premium website met eigen webshop voor een ambachtelijke gindistillerie', 'tag' => 'Puffin Distillery', 'img' => $m('01M871N2819CNBTNK7FG8SZ3Q1').'.webp', 'href' => '/cases/premium-website-met-eigen-webshop-voor-ambachtelijke-gindistillerie'],
    ];
    $menu = [['Diensten', '#diensten'], ['Cases', '#cases'], ['Werkwijze', '#werkwijze'], ['Over ons', '#over'], ['Contact', '#contact']];
    $btn = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
    $btn2 = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400';
@endphp
<!DOCTYPE html>
<html lang="nl" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Voorbeeld lichte homepage | De WebGoeroe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important} details>summary::-webkit-details-marker{display:none}</style>
</head>
<body class="bg-white text-slate-900 antialiased">

{{-- Header --}}
<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-3.5">
        <a href="#" class="flex items-center gap-2.5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary-600 text-sm font-black text-white">W</span>
            <span class="whitespace-nowrap text-lg font-bold tracking-tight text-slate-900">De WebGoeroe</span>
        </a>
        <nav class="hidden items-center gap-1 lg:flex">
            @foreach ($menu as [$label, $href])
                <a href="{{ $href }}" class="rounded-lg px-3.5 py-2 text-[15px] font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-3">
            <a href="tel:+32456952554" class="hidden items-center gap-2 text-sm font-semibold text-slate-700 xl:inline-flex"><x-lucide-phone class="h-4 w-4 text-primary-600" />0456 95 25 54</a>
            <a href="#contact" class="{{ $btn }} whitespace-nowrap !px-4 !py-2 !text-sm sm:!px-5 sm:!py-2.5"><span class="sm:hidden">Gratis scan</span><span class="hidden sm:inline">Plan je Bottleneck Scan</span></a>
            <button @click="open = !open" class="cursor-pointer rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-label="Menu">
                <x-lucide-menu x-show="!open" class="h-6 w-6" />
                <x-lucide-x x-show="open" x-cloak class="h-6 w-6" />
            </button>
        </div>
    </div>
    <div x-show="open" x-cloak class="border-t border-slate-200 bg-white lg:hidden">
        <div class="mx-auto max-w-6xl space-y-1 px-6 py-4">
            @foreach ($menu as [$label, $href])
                <a href="{{ $href }}" @click="open = false" class="block rounded-lg px-3 py-3 text-base font-medium text-slate-700 hover:bg-slate-50">{{ $label }}</a>
            @endforeach
            <a href="#contact" @click="open = false" class="{{ $btn }} mt-3 w-full">Plan je Bottleneck Scan</a>
        </div>
    </div>
</header>

<main>
{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-b from-primary-50 via-white to-white">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-14 md:py-20 lg:grid-cols-[1.05fr_0.95fr]">
        <div>
            <span class="inline-flex items-center gap-2 rounded-full bg-primary-100 px-4 py-1.5 text-xs font-semibold tracking-wide text-primary-700">
                <span class="h-1.5 w-1.5 rounded-full bg-primary-600"></span> Digitale groeipartner voor zelfstandigen en kmo's
            </span>
            <h1 class="mt-6 text-4xl font-extrabold leading-[1.08] tracking-tight text-slate-900 sm:text-5xl lg:text-6xl">
                Meer klanten.<br><span class="text-primary-600">Minder administratie.</span>
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-slate-600">
                Wij ontdekken waar jouw bedrijf vandaag klanten, omzet of tijd laat liggen, en bouwen het digitale systeem dat die bottleneck oplost.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="#contact" class="{{ $btn }}">Plan je Bottleneck Scan <x-lucide-arrow-right class="h-4 w-4" /></a>
                <a href="#cases" class="{{ $btn2 }}">Bekijk wat we bouwden</a>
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

{{-- Herken je dit --}}
<section class="py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-3xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Herken je dit?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Waar lekt jouw groei vandaag?</h2>
            <p class="mt-5 text-lg leading-relaxed text-slate-600">Soms bereik je te weinig potentiële klanten. Soms komen bezoekers niet in actie of worden leads niet goed opgevolgd. Vaak kosten interne processen onnodig veel tijd.</p>
            <p class="mt-3 text-lg font-semibold text-slate-900">Wij zoeken waar de grootste bottleneck zit en pakken die gericht aan.</p>
        </div>
        <ol class="mt-12 flex flex-wrap items-center justify-center gap-2 text-sm font-semibold sm:gap-3">
            @foreach (['Bezoeker', 'Website / funnel', 'Lead', 'Opvolging', 'Afspraak', 'Klant', 'Interne processen'] as $i => $s)
                <li class="flex items-center gap-2 sm:gap-3">
                    <span class="rounded-full border border-primary-200 bg-primary-50 px-4 py-2 text-primary-800">{{ $s }}</span>
                    @if (! $loop->last) <x-lucide-chevron-right class="h-4 w-4 text-slate-300" /> @endif
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- Diensten --}}
<section id="diensten" class="bg-slate-50 py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Wat wij voor je doen</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Eén partner, de hele keten</h2>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-2">
            @foreach ([
                ['globe', 'Meer aanvragen uit je website', 'Websites & Conversie', 'Zet meer bezoekers om in leads en klanten.', ['Websites op maat', "Landingpagina's & funnels", 'Conversie-optimalisatie', 'Analytics & tracking']],
                ['target', 'Meer relevante potentiële klanten', 'Leadgeneratie', 'Bereik de juiste doelgroep en zorg voor een voorspelbare instroom.', ['Meta & Google Ads', 'Campagnefunnels', 'SEO & content', 'Tracking & attributie']],
                ['phone-call', 'Meer klanten uit je leads', 'Sales Automation', 'Volg iedere lead sneller en consistenter op.', ['Speed-to-lead', 'AI-telefoonassistent', 'Automatische opvolging', 'CRM & pipelines']],
                ['workflow', 'Minder manueel werk', 'Business Automation', 'Automatiseer repetitieve processen en win tijd.', ['Systeemintegraties', 'Administratieve workflows', 'Rapportering & dashboards', 'Maatwerkapplicaties']],
            ] as [$icon, $kicker, $title, $text, $items])
                <article class="rounded-3xl bg-white p-8 shadow-sm ring-1 ring-slate-200 transition hover:shadow-lg">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-6 w-6" /></span>
                    <p class="mt-5 text-sm font-semibold text-primary-600">{{ $kicker }}</p>
                    <h3 class="mt-1 text-2xl font-bold">{{ $title }}</h3>
                    <p class="mt-2 text-slate-600">{{ $text }}</p>
                    <ul class="mt-5 grid gap-2 text-[15px] text-slate-700 sm:grid-cols-2">
                        @foreach ($items as $it)
                            <li class="flex items-center gap-2"><x-lucide-check class="h-4 w-4 shrink-0 text-emerald-600" />{{ $it }}</li>
                        @endforeach
                    </ul>
                    <a href="#contact" class="mt-6 inline-flex cursor-pointer items-center gap-1.5 text-[15px] font-semibold text-primary-700 hover:text-primary-900">Meer weten <x-lucide-arrow-right class="h-4 w-4" /></a>
                </article>
            @endforeach
        </div>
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

{{-- Reviews --}}
<section class="bg-primary-50 py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Wat zeggen klanten?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Hun ervaring, in hun eigen woorden</h2>
            <p class="mx-auto mt-4 inline-block rounded-lg bg-amber-50 px-3 py-1.5 text-sm font-medium text-amber-800 ring-1 ring-amber-200">PLACEHOLDER: echte quotes, namen en foto's van klanten nog aan te leveren (de oude Kevin D./Sofie V./Joris M. zijn bewust niet overgenomen).</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([1, 2, 3] as $n)
                <figure class="flex flex-col rounded-3xl border-2 border-dashed border-primary-200 bg-white p-7">
                    <div class="flex gap-0.5 text-amber-400">@for ($i = 0; $i < 5; $i++) <x-lucide-star class="h-5 w-5 fill-current" /> @endfor</div>
                    <blockquote class="mt-4 flex-1 text-lg leading-relaxed text-slate-400">“Hier komt een korte, echte quote van een klant over wat er veranderd is.”</blockquote>
                    <figcaption class="mt-6 flex items-center gap-3">
                        <span class="flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 text-slate-400"><x-lucide-user class="h-6 w-6" /></span>
                        <span class="text-sm"><strong class="block text-slate-500">Naam klant</strong><span class="text-slate-400">Functie, bedrijf</span></span>
                    </figcaption>
                </figure>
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

{{-- Werkwijze --}}
<section id="werkwijze" class="bg-slate-50 py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Onze werkwijze</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Van bottleneck naar resultaat</h2>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach ([
                ['01', 'Wij analyseren', 'Wij bekijken je volledige commerciële proces en zoeken waar je vandaag leads, klanten, omzet of tijd laat liggen.'],
                ['02', 'Wij bouwen', 'Wij pakken de grootste bottleneck aan met wat nodig is: website, funnel, AI, automation of maatwerk.'],
                ['03', 'Wij meten & verbeteren', 'Wij meten wat het oplevert en optimaliseren verder waar extra winst mogelijk is.'],
            ] as [$nr, $t, $d])
                <div class="rounded-3xl bg-white p-8 ring-1 ring-slate-200">
                    <span class="text-4xl font-black text-primary-200">{{ $nr }}</span>
                    <h3 class="mt-3 text-xl font-bold">{{ $t }}</h3>
                    <p class="mt-2 leading-relaxed text-slate-600">{{ $d }}</p>
                </div>
            @endforeach
        </div>
        <p class="mt-10 text-center text-lg font-semibold text-slate-800">Wij bouwen wat nodig is. Niet wat toevallig op een prijslijst staat.</p>
    </div>
</section>

{{-- Waarom --}}
<section class="py-20 md:py-24">
    <div class="mx-auto max-w-6xl px-6">
        <div class="mx-auto max-w-2xl text-center">
            <p class="text-sm font-semibold uppercase tracking-wider text-primary-600">Waarom De WebGoeroe?</p>
            <h2 class="mt-3 text-3xl font-extrabold tracking-tight sm:text-4xl">Eerst denken, dan bouwen</h2>
        </div>
        <div class="mt-12 grid gap-x-10 gap-y-8 sm:grid-cols-2">
            @foreach ([
                ['brain', 'We denken eerst, bouwen daarna', 'Eerst zoeken we waar de grootste bottleneck zit, voor we een oplossing voorstellen.'],
                ['layers', 'Marketing én technologie onder één dak', 'Kennis van conversie, marketing, automatisering en development in één team.'],
                ['route', 'Van eerste klik tot interne processen', 'We bekijken de volledige keten: van bezoeker tot lead, klant en alles wat daarna gebeurt.'],
                ['trending-up', 'Resultaat boven technologie', 'Wat we bouwen moet bijdragen aan meer leads, meer klanten of minder manueel werk.'],
            ] as [$icon, $t, $d])
                <div class="flex gap-4">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-6 w-6" /></span>
                    <div><h3 class="text-lg font-bold">{{ $t }}</h3><p class="mt-1 leading-relaxed text-slate-600">{{ $d }}</p></div>
                </div>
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
                ['Moet ik mijn huidige website of systemen volledig vervangen?', 'Zeker niet. Als wat je vandaag gebruikt goed werkt, behouden we het. We vervangen of bouwen alleen wat nodig is om de bottleneck op te lossen.'],
                ['Wat kost een samenwerking met De WebGoeroe?', 'Dat hangt af van het probleem en de oplossing die nodig is. Na een eerste analyse kunnen we duidelijk aangeven wat we adviseren, wat de investering is en welke impact we verwachten.'],
                ['Hoe snel kan ik resultaat verwachten?', 'Dat verschilt per project. Een betere opvolging van leads kan snel effect hebben, terwijl SEO of grotere digitale projecten meer tijd vragen. We spreken vooraf af welke resultaten we willen verbeteren en hoe we die meten.'],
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
<footer class="border-t border-slate-200 bg-slate-50 text-slate-600">
    <div class="mx-auto max-w-6xl px-6 py-14">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="#" class="flex items-center gap-2.5"><span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary-600 text-sm font-black text-white">W</span><span class="text-lg font-bold text-slate-900">De WebGoeroe</span></a>
                <p class="mt-4 text-sm leading-relaxed">Jouw digitale groeipartner: meer klanten, minder administratie, meer overzicht.</p>
            </div>
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Diensten</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach (['Websites & Conversie', 'Leadgeneratie', 'Sales Automation', 'Business Automation'] as $l)<li><a href="#diensten" class="hover:text-primary-700">{{ $l }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Info</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="/cases" class="hover:text-primary-700">Cases</a></li>
                    <li><a href="/blog" class="hover:text-primary-700">Inzichten</a></li>
                    <li><a href="/privacyverklaring" class="hover:text-primary-700">Privacyverklaring</a></li>
                    <li><a href="/cookiebeleid" class="hover:text-primary-700">Cookiebeleid</a></li>
                </ul>
            </div>
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="mailto:hello@dewebgoeroe.be" class="flex items-center gap-2 hover:text-primary-700"><x-lucide-mail class="h-4 w-4 shrink-0 text-primary-600" />hello@dewebgoeroe.be</a></li>
                    <li><a href="tel:+32456952554" class="flex items-center gap-2 hover:text-primary-700"><x-lucide-phone class="h-4 w-4 shrink-0 text-primary-600" />+32 (0)456 95 25 54</a></li>
                    <li class="flex items-start gap-2"><x-lucide-map-pin class="mt-0.5 h-4 w-4 shrink-0 text-primary-600" />Hallaarstraat 57C, 2222 Itegem</li>
                </ul>
            </div>
        </div>
        <div class="mt-12 flex flex-col items-center gap-3 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row sm:justify-between">
            <span>© {{ now()->year }} De WebGoeroe (El Pablo BV, BTW BE 0778.515.367). Alle rechten voorbehouden.</span>
            <button type="button" class="flex cursor-pointer items-center gap-1.5 hover:text-slate-700"><x-lucide-settings class="h-3.5 w-3.5" /> Cookie-instellingen</button>
        </div>
    </div>
</footer>
</body>
</html>
