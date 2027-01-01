@props(['section' => null, 'content' => []])

@php
    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $problems = array_values($content['problems'] ?? []);
    $closing  = trim(strip_tags((string) ($content['closing'] ?? ''))) !== '' ? $content['closing'] : null;
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl"><x-site.partials.sentences :text="$content['heading']" /></h2>
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        {{-- Grote rijen: tekst links en beeld rechts, daarna omgekeerd. Op gsm altijd tekst boven beeld. --}}
        <div class="ks-rows ks-problems">
            @foreach ($problems as $index => $problem)
                <article class="ks-row {{ $index % 2 ? 'ks-flip' : '' }}">
                    <div class="ks-t">
                        <b class="ks-no">{{ $index + 1 }}</b>
                        <h3>{{ $problem['title'] ?? '' }}</h3>
                        @if (! empty($problem['description']))
                            <p>{{ $problem['description'] }}</p>
                        @endif
                        @if (! empty($problem['consequence']))
                            <div class="ks-cost"><strong>Gevolg:</strong> {{ $problem['consequence'] }}</div>
                        @endif
                    </div>
                    @if (! empty($problem['visual']))
                        <div class="ks-v"><x-site.partials.problem-visual :visual="$problem['visual']" :text="$problem['visual_text'] ?? null" /></div>
                    @endif
                </article>
            @endforeach
        </div>

        @if ($closing)
            <div class="mx-auto mt-20 max-w-3xl text-balance text-center text-xl leading-relaxed text-slate-600 md:text-2xl [&_strong]:font-bold [&_strong]:text-slate-900" data-reveal>{!! $closing !!}</div>
        @endif
    </div>
</x-site.sections.wrapper>
