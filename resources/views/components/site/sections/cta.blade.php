@props(['section' => null, 'content' => []])

@php
    $bgKey   = $content['background'] ?? 'primary';
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($bgKey);
    $isFirst = $content['is_first'] ?? false;
    // De pagina vergelijkt met de standaardachtergrond als er niets gekozen is,
    // maar dit blok valt dan terug op 'primary'. Enkel inkorten als de echte
    // achtergrond dezelfde is, anders kleeft het blok tegen de vorige sectie.
    $sameBg  = ! empty($content['same_bg_as_previous'])
        && ($bgKey === (\Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::default()) || ! empty($content['background']));
    $ctas    = $content['ctas'] ?? [];
    $note    = $content['note'] ?? '';
    // Optionele afbeelding: tekst links, beeld rechts (op gsm erboven).
    // Zonder afbeelding blijft het blok gecentreerd zoals altijd.
    $image    = $content['image'] ?? [];
    $hasImage = ! empty($image['src']);
@endphp

<x-site.sections.wrapper :content="$content" :tighten="false" class="{{ $bg }}">
    <div class="px-6 {{ $sameBg ?'pt-0 pb-20 md:pb-24' : 'py-20 md:py-24' }}">

        {{-- Afsluitend paars CTA-blok --}}
        <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-primary-600 px-8 py-14 text-white shadow-2xl shadow-primary-600/30 {{ $hasImage ? 'text-center md:px-12 md:text-left' : 'text-center md:px-16' }}">
            <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>

            <div class="{{ $hasImage ? 'relative grid items-center gap-10 md:grid-cols-[1.1fr_0.9fr]' : 'relative' }}">
            <div>
            {{-- Eyebrow --}}
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" class="mb-3 text-xs font-semibold uppercase tracking-[0.18em] text-primary-100" />
            @endif

            {{-- Heading --}}
            @if (! empty($content['heading']))
                @if ($isFirst)
                    <h1 class="text-4xl font-extrabold tracking-tight text-white md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
            @endif

            {{-- Intro --}}
            @if (! empty($content['intro']))
                <div class="prose prose-lg mt-4 max-w-2xl text-primary-50 {{ $hasImage ? 'mx-auto md:mx-0' : 'mx-auto' }} prose-p:leading-relaxed prose-p:text-primary-50 prose-a:text-white prose-strong:text-white">
                    {!! $content['intro'] !!}
                </div>
            @endif

            {{-- Knoppen --}}
            @if (! empty($ctas))
                <div class="relative mt-8 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:flex-wrap sm:items-center {{ $hasImage ? 'md:justify-start' : '' }}">
                    @foreach ($ctas as $cta)
                        @php $variant = $cta['variant'] ?? 'primary'; @endphp

                        @if ($variant === 'primary')
                            <a
                                href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-white px-8 py-4 text-base font-bold text-primary-700 shadow-lg transition hover:-translate-y-0.5"
                            >
                                {{ $cta['label'] ?? '' }}
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        @else
                            <a
                                href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}"
                                class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center border border-white/40 px-8 py-4 text-base font-semibold text-white transition hover:bg-white/10"
                            >{{ $cta['label'] ?? '' }}</a>
                        @endif
                    @endforeach
                </div>
            @endif

            {{-- Extra regel met link naar een pagina ("Liever zelf leren? Bekijk onze AI-coaching.").
                 Een link naar een concept-pagina blijft weg: geen dode links. --}}
            @foreach ($content['extra_lines'] ?? [] as $line)
                @php
                    $linkPage  = ($line['link_type'] ?? 'page') === 'page' && ! empty($line['page_id']) ? \App\Models\Page::find($line['page_id']) : null;
                    $lineShown = ! empty($line['label']) && (($line['link_type'] ?? 'page') !== 'page' || ($linkPage && $linkPage->published));
                @endphp
                @if ($lineShown)
                    <p class="relative mt-6 text-sm text-primary-100">
                        @if (! empty($line['text'])){{ $line['text'] }} @endif<a href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($line) }}" class="cursor-pointer font-semibold text-white underline decoration-white/40 underline-offset-4 transition-colors hover:decoration-white">{{ $line['label'] }}</a>
                    </p>
                @endif
            @endforeach

            {{-- Note / caption --}}
            @if (! empty($note))
                <p class="relative mt-5 text-sm text-primary-100">{{ $note }}</p>
            @endif
            </div>

            @if ($hasImage)
                <div class="relative order-first md:order-last">
                    <img
                        src="{{ $image['src'] }}"
                        alt="{{ $image['alt'] ?? '' }}"
                        class="relative aspect-[4/3] w-full rounded-2xl object-cover shadow-xl ring-4 ring-white/20"
                        loading="lazy"
                    >
                </div>
            @endif
            </div>
        </div>
    </div>
</x-site.sections.wrapper>
