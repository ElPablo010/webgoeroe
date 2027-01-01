@props(['section' => null, 'content' => []])

@php
    $bg    = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $steps = $content['steps'] ?? [];
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">@if (($content['layout'] ?? null) === 'path')<x-site.partials.sentences :text="$content['heading']" />@else{{ $content['heading'] }}@endif</h2>
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        @if (($content['layout'] ?? null) === 'path')
            {{-- Genummerde bolletjes met een stippellijn ertussen; op gsm onder elkaar. --}}
            <ol class="ks-steps {{ ! empty($content['continues']) ? 'ks-goes-on' : '' }}">
                @foreach ($steps as $index => $step)
                    <li><b>{{ $index + 1 }}</b><h3>{{ $step['title'] ?? '' }}</h3><p>{{ $step['description'] ?? '' }}</p>@if ($loop->last && ! empty($content['continues']))<span class="ks-onward" aria-hidden="true"></span>@endif</li>
                @endforeach
            </ol>
        @else
        {{-- Stappen: editorial nummers met doorlopende verbindingslijn --}}
        <div class="grid gap-12 md:grid-cols-3 md:gap-10">
            @foreach ($steps as $index => $step)
                <div data-reveal style="animation-delay: {{ min($index, 5) * 90 }}ms">
                    <div class="flex items-center gap-4">
                        <span class="text-5xl font-black leading-none text-primary-600">
                            {{ sprintf('%02d', $index + 1) }}
                        </span>
                        <div class="h-px flex-1 bg-slate-200"></div>
                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900">{{ $step['title'] ?? '' }}</h3>

                    @if (! empty($step['description']))
                        <p class="mt-3 leading-relaxed text-slate-600">{{ $step['description'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
        @endif

        @php
            $closing = trim(strip_tags((string) ($content['closing'] ?? ''))) !== '' ? $content['closing'] : null;
            $ctaHref = \Webgoeroe\Core\Support\Url::resolveCtaHref($content, '');
            $hasCta  = ! empty($content['cta_label']) && $ctaHref !== '';
        @endphp
        {{-- De knop hangt niet af van de afsluitende tekst: ook zonder tekst blijft hij staan. --}}
        @if ($closing || $hasCta)
            <div class="mx-auto {{ ($content['layout'] ?? null) === 'path' ? 'mt-12' : 'mt-16 md:mt-20' }} max-w-4xl text-center" data-reveal>
                @if ($closing)
                    <div class="text-xl leading-snug text-slate-600 md:text-2xl [&_strong]:font-bold [&_strong]:text-slate-900">
                        {!! $closing !!}
                    </div>
                @endif

                @if ($hasCta)
                                        <a
                        href="{{ $ctaHref }}"
                        class="{{ $closing ? 'mt-8 ' : '' }}inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700"
                    >{{ $content['cta_label'] }}</a>
                @endif
                @if (! empty($content['cta_note']))
                    <p class="mt-3.5 text-[15px] text-slate-600">{{ $content['cta_note'] }}</p>
                @endif
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
