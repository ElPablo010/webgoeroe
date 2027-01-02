@props(['section' => null, 'content' => []])

@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $items   = $content['items'] ?? [];
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-3xl px-6 py-20 md:py-24">

        @if (! empty($content['heading']))
            <div class="mb-12 text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                @if ($isFirst)
                    <h1 class="mb-8 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        <div class="space-y-3" x-data="{ open: [] }">
            @foreach ($items as $index => $item)
                <div
                    data-reveal
                    style="animation-delay: {{ min($index, 5) * 60 }}ms"
                    class="overflow-hidden rounded-2xl bg-white ring-1 ring-slate-200 transition"
                    :class="open.includes({{ $index }}) ? 'shadow-md' : ''"
                >
                    <button
                        @click="open.includes({{ $index }}) ? open = open.filter(i => i !== {{ $index }}) : open.push({{ $index }})"
                        class="flex w-full cursor-pointer items-center justify-between gap-4 p-5 text-left text-[17px] font-semibold text-slate-900"
                    >
                        <span>{{ $item['question'] ?? '' }}</span>
                        <svg
                            :class="open.includes({{ $index }}) ? 'rotate-45' : ''"
                            class="h-5 w-5 shrink-0 text-primary-600 transition duration-200"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14M5 12h14"/>
                        </svg>
                    </button>
                    {{-- Elk item opent en sluit los: een open antwoord blijft staan
                         als je een ander aanklikt. x-collapse animeert enkel de hoogte,
                         dus de padding zit op de binnenste div: op het element zelf
                         schoot die op het einde van de animatie in één keer weg. --}}
                    <div
                        x-show="open.includes({{ $index }})"
                        x-cloak
                        x-collapse.duration.300ms
                    >
                        <div class="px-5 pb-5">
                            <div class="prose max-w-none prose-p:leading-relaxed prose-p:text-slate-600 [&>:first-child]:mt-0 [&>:last-child]:mb-0">{!! $item['answer'] ?? '' !!}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-site.sections.wrapper>
