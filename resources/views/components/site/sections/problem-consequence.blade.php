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
                <h2 class="text-balance text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            @foreach ($problems as $index => $problem)
                <div
                    data-reveal
                    style="animation-delay: {{ min($index, 5) * 70 }}ms"
                    class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200"
                >
                    <x-site.partials.problem-visual :visual="$problem['visual'] ?? null" :text="$problem['visual_text'] ?? null" />

                    <div class="flex flex-1 flex-col p-6 sm:p-7">
                        <h3 class="text-xl font-bold text-slate-900">{{ $index + 1 }}. {{ $problem['title'] ?? '' }}</h3>
                        @if (! empty($problem['description']))
                            <p class="mt-3 leading-relaxed text-slate-600">{{ $problem['description'] }}</p>
                        @endif
                        @if (! empty($problem['consequence']))
                            <div class="mt-auto pt-5">
                                <p class="rounded-xl bg-red-50 px-4 py-3 leading-relaxed text-red-700"><strong class="font-bold">Gevolg:</strong> {{ $problem['consequence'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if ($closing)
            <div class="mx-auto mt-14 max-w-3xl text-balance text-center text-xl leading-relaxed text-slate-600 md:text-2xl [&_strong]:font-bold [&_strong]:text-slate-900" data-reveal>{!! $closing !!}</div>
        @endif
    </div>
</x-site.sections.wrapper>
