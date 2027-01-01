@props(['section' => null, 'content' => []])

@php
    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $parts    = array_values(array_filter($content['parts'] ?? [], fn ($p) => ! empty($p['title'])));
    $circle   = array_values(array_filter(array_map(fn ($p) => $p['circle_label'] ?? null, $parts)));
    // Staat er iets enkel in de cirkel, dan zouden de nummers van de rijen niet meer kloppen met de cirkel.
    $rows     = array_values(array_filter($parts, fn ($p) => empty($p['circle_only'])));
    $numbered = $circle !== [] && count($rows) === count($parts);
    $loopText = trim((string) ($content['loop_text'] ?? ''));
    $captions = \App\Filament\Schemas\Sections\SystemPartsFields::CAPTIONS;
    $closing  = trim(strip_tags((string) ($content['closing'] ?? ''))) !== '' ? $content['closing'] : null;
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        <div class="mx-auto max-w-3xl text-center">
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
            @endif
            @if (! empty($content['heading']))
                <h2 class="text-balance text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
            @endif
            @if (! empty($content['intro']))
                <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
            @endif
        </div>

        @if ($circle !== [])
            <div class="mt-12"><x-site.partials.cycle-circle :labels="$circle" :center="$content['center'] ?? null" /></div>
        @endif

        <div class="ks-rows">
            @foreach ($rows as $i => $part)
                @php $visual = array_key_exists($part['visual'] ?? '', $captions) ? $part['visual'] : null; @endphp
                <article class="ks-row {{ $i % 2 ? 'ks-flip' : '' }} {{ $loop->last ? 'ks-trail-last' : '' }}">
                    <div class="ks-t">
                        @if ($numbered)<b class="ks-no">{{ $i + 1 }}</b>@endif
                        <h3>{{ $part['title'] }}</h3>
                        @if (! empty($part['description']))<p>{{ $part['description'] }}</p>@endif
                    </div>
                    @if ($visual)
                        <figure class="ks-v">
                            <div aria-hidden="true"><x-site.partials.system-visual :visual="$visual" /></div>
                            <figcaption>{{ $captions[$visual] }}</figcaption>
                        </figure>
                    @endif
                    @if (! $loop->last || $loopText !== '')<x-site.partials.trail />@endif
                </article>
            @endforeach
            @if ($loopText !== '' && $rows !== [])<x-site.partials.trail-loop :text="$loopText" />@endif
            @if ($closing)<div class="ks-end">{!! $closing !!}</div>@endif
        </div>
    </div>
</x-site.sections.wrapper>
