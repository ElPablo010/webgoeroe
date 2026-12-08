@props(['section' => null, 'content' => []])

@php
    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $problems = $content['problems'] ?? [];
    $journey  = $content['journey'] ?? [];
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

        <x-site.partials.journey :steps="$journey" :spaced="! empty($problems)" />

        <div class="grid auto-rows-fr gap-5 md:grid-cols-2">
            @foreach ($problems as $index => $problem)
                <div
                    data-reveal
                    style="animation-delay: {{ min($index, 5) * 70 }}ms"
                    class="flex flex-col rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200"
                >
                    @if (! empty($problem['icon']))
                        @php $iconComponent = 'lucide-' . str_replace(['_', ' '], '-', strtolower($problem['icon'])); @endphp
                        <div class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-primary-100 text-primary-700">
                            <x-dynamic-component :component="$iconComponent" class="h-5 w-5" />
                        </div>
                    @endif

                    <h3 class="text-lg font-bold text-slate-900">{{ $problem['title'] ?? '' }}</h3>

                    @if (! empty($problem['description']))
                        <p class="mt-3 flex-1 leading-relaxed text-slate-600">{{ $problem['description'] }}</p>
                    @endif

                    {{-- Indicaties: bewust stille chips, geen diensten-CTA's --}}
                    @if (! empty($problem['tags']))
                        <div class="mt-5 flex flex-wrap gap-2">
                            @foreach ($problem['tags'] as $tag)
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        @if (! empty($content['closing']))
            <div class="mx-auto mt-16 max-w-4xl text-center md:mt-20" data-reveal>
                <div class="text-xl leading-relaxed text-slate-600 [&_strong]:font-semibold [&_strong]:text-slate-900">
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
