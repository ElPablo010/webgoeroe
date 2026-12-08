@props(['section' => null, 'content' => []])

@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $stats   = $content['stats'] ?? [];
    $colClass = match (count($stats)) {
        1 => 'md:grid-cols-1 max-w-xs mx-auto',
        2 => 'sm:grid-cols-2',
        3 => 'sm:grid-cols-3',
        default => 'sm:grid-cols-2 lg:grid-cols-4',
    };
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">

        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                @if ($isFirst)
                    <h1 class="mb-8 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        @if (! empty($stats))
            <div class="grid gap-8 {{ $colClass }}">
                @foreach ($stats as $index => $stat)
                    <div data-reveal style="animation-delay: {{ min($index, 5) * 80 }}ms" class="text-center">
                        <div data-count-up class="text-5xl font-extrabold tracking-tight text-primary-700 md:text-6xl">
                            {{ $stat['value'] ?? '' }}
                        </div>
                        <p class="mt-2 text-base font-semibold text-slate-900">{{ $stat['label'] ?? '' }}</p>
                        @if (! empty($stat['sublabel']))
                            <p class="mt-1 text-sm text-slate-500">{{ $stat['sublabel'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
