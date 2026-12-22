@props(['section' => null, 'content' => []])

@php
    $isFirst = $content['is_first'] ?? false;
    $items = array_values(array_filter($content['items'] ?? [], fn ($i) => ! empty($i['title'])));
    $ctas = array_values(array_filter($content['ctas'] ?? [], fn ($c) => ! empty($c['label'])));
    $icon = fn (?string $name) => 'lucide-'.str_replace(['_', ' '], '-', strtolower((string) $name));

    // Donkerblauw heeft zijn eigen kleuren. Alle andere keuzes krijgen de lichte kleuren;
    // op Donkerpaars zet .wg-bg-deep die zelf om (app.css).
    $background = \App\Filament\Schemas\Sections\FeatureBandFields::background($content['background'] ?? null);
    $navy = $background === \App\Filament\Schemas\Sections\FeatureBandFields::DARK_BLUE;
    $classes = $navy ? 'bg-slate-900 text-white' : \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($background);
@endphp

{{-- Tekst en tegels. De verticale ruimte zit op het eerste kind, zodat .wg-same-bg ze kan inkorten. --}}
<x-site.sections.wrapper :content="$content" :class="$classes">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-20 md:py-24 lg:grid-cols-[0.9fr_1.1fr]">
        <div>
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" :class="'mb-3 text-sm font-semibold uppercase tracking-wider '.($navy ? 'text-primary-300' : 'text-primary-700')" />
            @endif
            @if (! empty($content['heading']))
                @if ($isFirst)
                    <h1 class="text-4xl font-extrabold tracking-tight md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
            @endif
            @if (! empty($content['intro']))
                <div @class(['prose prose-lg mt-5 prose-p:leading-relaxed', 'prose-invert prose-p:text-slate-300' => $navy])>{!! $content['intro'] !!}</div>
            @endif
            @if ($ctas !== [])
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @foreach ($ctas as $cta)
                        @if (($cta['variant'] ?? 'primary') === 'primary')
                            <a href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}" class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700">{{ $cta['label'] }} <x-lucide-arrow-right class="h-4 w-4" /></a>
                        @else
                            <a href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}" @class(['inline-flex cursor-pointer items-center justify-center gap-2 rounded-full border px-7 py-3.5 text-center text-[15px] font-semibold transition', 'border-white/25 text-white hover:bg-white/10' => $navy, 'border-slate-300 text-slate-900 hover:bg-slate-500/10' => ! $navy])>{{ $cta['label'] }}</a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($items as $i => $item)
                <div @class(['rounded-2xl p-6 ring-1', 'bg-white/5 ring-white/10' => $navy, 'bg-white text-slate-900 shadow-sm ring-slate-200' => ! $navy]) data-reveal style="animation-delay: {{ min($i, 5) * 70 }}ms">
                    @if (! empty($item['icon']))
                        <span @class(['flex h-11 w-11 items-center justify-center rounded-xl', 'bg-primary-500/20 text-primary-300' => $navy, 'bg-primary-50 text-primary-700' => ! $navy])><x-dynamic-component :component="$icon($item['icon'])" class="h-5 w-5" /></span>
                    @endif
                    <h3 class="mt-4 text-lg font-bold">{{ $item['title'] }}</h3>
                    @if (! empty($item['description']))
                        <p @class(['mt-1 leading-relaxed', 'text-slate-300' => $navy, 'text-slate-600' => ! $navy])>{{ $item['description'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</x-site.sections.wrapper>
