@props(['section' => null, 'content' => []])

@php
    $bg    = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $items = array_values(array_filter($content['items'] ?? [], fn ($i) => ! empty($i['title'])));
    $icon  = fn (?string $name) => 'lucide-'.str_replace(['_', ' '], '-', strtolower($name ?: 'check'));
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        <div class="ks-ch2">
            <div class="ks-side">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                @if (! empty($content['heading']))
                    <h2 class="text-balance text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
                @if (! empty($content['intro']))
                    <div class="ks-get">{!! $content['intro'] !!}</div>
                @endif
            </div>
            <ul class="ks-gain">
                @foreach ($items as $i => $item)
                    <li data-reveal style="animation-delay: {{ min($i, 5) * 60 }}ms">
                        <span><x-dynamic-component :component="$icon($item['icon'] ?? null)" aria-hidden="true" /></span>
                        <div><strong>{{ $item['title'] }}</strong>@if (! empty($item['description']))<p>{{ $item['description'] }}</p>@endif</div>
                    </li>
                @endforeach
            </ul>
        </div>
        @if (! empty($content['dream_heading']))
            <div class="ks-dream" data-reveal>
                <h3>{{ $content['dream_heading'] }}</h3>
                @if (! empty($content['dream_text']))<p>{{ $content['dream_text'] }}</p>@endif
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
