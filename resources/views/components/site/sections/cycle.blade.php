@props(['section' => null, 'content' => []])

@php
    $bg = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $steps = array_values(array_filter($content['steps'] ?? [], fn ($s) => ! empty($s['title'])));
    $n = count($steps);
    $icon = fn (?string $name) => 'lucide-'.str_replace(['_', ' '], '-', strtolower((string) $name));
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        <div class="mx-auto max-w-3xl text-center">
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
            @endif
            @if (! empty($content['heading']))
                @if ($isFirst)
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
            @endif
            @if (! empty($content['intro']))
                <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
            @endif
        </div>

        @if ($n > 0)
            <div class="mt-12">
                {{-- Cirkel --}}
                <x-site.partials.cycle-circle :labels="array_column($steps, 'title')" :center="$content['center'] ?? null" />

                {{-- Stappen --}}
                <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($steps as $i => $step)
                        @php $href = \Webgoeroe\Core\Support\Url::resolveCtaHref($step, ''); $tag = $href !== '' ? 'a' : 'div'; @endphp
                        <li class="flex" data-reveal style="animation-delay: {{ min($i, 5) * 60 }}ms">
                            <{{ $tag }} @if ($tag === 'a') href="{{ $href }}" @endif class="group flex w-full flex-col rounded-2xl bg-white p-6 ring-1 ring-slate-200 {{ $tag === 'a' ? 'cursor-pointer transition hover:-translate-y-0.5 hover:shadow-lg hover:ring-primary-300' : '' }}">
                                <span class="flex items-center gap-3">
                                    @if (! empty($step['icon']))
                                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-dynamic-component :component="$icon($step['icon'])" class="h-5 w-5" /></span>
                                    @endif
                                    <strong class="text-lg text-slate-900">{{ $i + 1 }}. {{ $step['title'] }}</strong>
                                </span>
                                @if (! empty($step['description']))
                                    <span class="mt-3 block flex-1 leading-relaxed text-slate-600">{{ $step['description'] }}</span>
                                @endif
                                @if (! empty($step['cta_label']) && $tag === 'a')
                                    <span class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-primary-700">{{ $step['cta_label'] }} <x-lucide-arrow-right class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" /></span>
                                @endif
                            </{{ $tag }}>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
