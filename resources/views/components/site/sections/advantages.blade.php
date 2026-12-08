@props(['section' => null, 'content' => []])

@php
    $bg    = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $items = $content['items'] ?? [];
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        {{-- Voordelen: icoon-links layout, bewust opener dan de kaarten-grids --}}
        <div class="grid gap-x-10 gap-y-12 {{ count($items) === 3 ? 'md:grid-cols-3' : 'md:grid-cols-2' }}">
            @foreach ($items as $index => $item)
                <div
                    data-reveal
                    style="animation-delay: {{ min($index, 5) * 70 }}ms"
                    class="flex items-start gap-5"
                >
                    @if (! empty($item['icon']))
                        @php $iconComponent = 'lucide-' . str_replace(['_', ' '], '-', strtolower($item['icon'])); @endphp
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700">
                            <x-dynamic-component :component="$iconComponent" class="h-5 w-5" />
                        </div>
                    @endif

                    <div>
                        <h3 class="text-lg font-bold text-slate-900">{{ $item['title'] ?? '' }}</h3>

                        @if (! empty($item['description']))
                            <p class="mt-2 leading-relaxed text-slate-600">{{ $item['description'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if (! empty($content['closing']))
            <div class="mx-auto mt-16 max-w-4xl text-center md:mt-20" data-reveal>
                <div class="text-xl leading-relaxed text-slate-600 [&_strong]:font-bold [&_strong]:text-slate-900">
                    {!! $content['closing'] !!}
                </div>

                @php $ctaHref = \Webgoeroe\Core\Support\Url::resolveCtaHref($content, ''); @endphp
                @if (! empty($content['cta_label']) && $ctaHref !== '')
                                        <a
                        href="{{ $ctaHref }}"
                        class="mt-8 inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700"
                    >{{ $content['cta_label'] }}</a>
                @endif
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
