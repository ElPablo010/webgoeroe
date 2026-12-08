@props(['section' => null, 'content' => []])

@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $columns = (int) ($content['columns'] ?? 3);
    $colClass = match ($columns) {
        2 => 'sm:grid-cols-2',
        4 => 'sm:grid-cols-2 md:grid-cols-4',
        default => 'sm:grid-cols-2 md:grid-cols-3',
    };
    $items = $content['items'] ?? [];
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

        <div class="grid grid-cols-2 gap-3 {{ $colClass }}">
            @foreach ($items as $index => $item)
                @if (! empty($item['image']))
                    <picture>
                        <source srcset="{{ $item['image'] }}" type="image/webp">
                        <img
                            src="{{ $item['image'] }}"
                            alt="{{ $item['alt'] ?? '' }}"
                            data-reveal
                            style="animation-delay: {{ min($index, 7) * 50 }}ms"
                            class="aspect-square w-full rounded-xl object-cover"
                            loading="lazy"
                        >
                    </picture>
                @endif
            @endforeach
        </div>
    </div>
</x-site.sections.wrapper>
