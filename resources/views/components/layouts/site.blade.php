@props([
    'title' => null,
    'description' => null,
    'canonical' => null,
    'robots' => 'index, follow',
    'image' => null,
    'imageAlt' => null,
    'imageWidth' => null,
    'imageHeight' => null,
    'type' => 'website',
    'schema' => [],
    'page' => null,
    'editUrl' => null,
])

@php
    // Site-brede structured data (LocalBusiness + WebSite) + pagina-specifieke nodes
    // in één @graph.
    $graph = array_merge(\Webgoeroe\Core\Support\Seo::globalGraph(), $schema ?? []);

    // Landingspagina (vinkje bij de pagina, core 0.63): geen menu en footer, de bezoeker blijft op de pagina.
    $isLanding = $page !== null && method_exists($page, 'isLanding') && $page->isLanding();
@endphp

<!DOCTYPE html>
{{-- Ankerlinks (#sectie-id) landen net onder de vaste menubalk. De ID staat op
     de sectie zelf; de landingsheader schuift mee, die heeft geen marge nodig. --}}
<html lang="nl" @class(['scroll-pt-24' => ! $isLanding])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <x-site.meta
        :title="$title"
        :description="$description"
        :canonical="$canonical"
        :robots="$robots"
        :image="$image"
        :image-alt="$imageAlt"
        :image-width="$imageWidth"
        :image-height="$imageHeight"
        :type="$type"
        :graph="$graph"
    />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Staat bewust vóór Alpine: de listener op cookie-consent-changed moet
         al klaarstaan wanneer de banner een eerder bewaarde keuze doorgeeft. --}}
    <x-seo-growth::site.analytics />
    <x-core::meta-pixel />
    <x-site.tracking-attribution />
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased">
    @if ($isLanding)
        <x-site.landing-header />
    @else
        <x-site.header />
    @endif

    {{-- Snelkoppeling naar het bewerkscherm: blog en cases geven hun eigen
         editUrl mee; pagina's en modules lopen via de bewerkknop van de core
         (0.21, enkel voor wie het admin-panel mag zien). --}}
    @if ($editUrl)
        @auth
            <a
                href="{{ $editUrl }}"
                class="fixed right-4 top-20 z-50 flex h-10 w-10 items-center justify-center rounded-full bg-primary-600 text-white shadow-lg transition hover:bg-primary-700"
                title="Bewerk deze pagina"
                aria-label="Bewerk pagina"
            >
                <x-lucide-square-pen class="h-4 w-4" />
            </a>
        @endauth
    @else
        <x-dynamic-component :component="\Webgoeroe\Core\Support\Views::component('site.admin-bar')" :page="$page" />
    @endif

    <main>
        {{ $slot }}
    </main>

    @if ($isLanding)
        <x-site.landing-footer />
    @else
        <x-site.footer />
    @endif
    <x-site.cookie-consent :compact="$isLanding" />

    {{-- Chatwidget: module webgoeroe/chat (Instellingen → Chatwidget), via middleware. --}}
</body>
</html>
