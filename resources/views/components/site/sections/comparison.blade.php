@props(['section' => null, 'content' => []])

@php
    $bg = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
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
        <div class="mt-12 grid gap-6 md:grid-cols-2">
            <div class="rounded-3xl bg-slate-50 p-8 ring-1 ring-slate-200" data-reveal>
                @if (! empty($content['left_label']))<p class="text-sm font-semibold uppercase tracking-wider text-slate-500">{{ $content['left_label'] }}</p>@endif
                @if (! empty($content['left_title']))<h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $content['left_title'] }}</h3>@endif
                <ul class="mt-6 space-y-4 text-[17px] text-slate-600">
                    @foreach (($content['left_items'] ?? []) as $item)
                        <li class="flex gap-3"><x-lucide-x class="mt-1 h-5 w-5 shrink-0 text-rose-500" /><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-3xl bg-white p-8 shadow-xl shadow-primary-600/10 ring-2 ring-primary-600" data-reveal style="animation-delay: 80ms">
                @if (! empty($content['right_label']))<p class="text-sm font-semibold uppercase tracking-wider text-primary-600">{{ $content['right_label'] }}</p>@endif
                @if (! empty($content['right_title']))<h3 class="mt-2 text-2xl font-bold text-slate-900">{{ $content['right_title'] }}</h3>@endif
                <ul class="mt-6 space-y-4 text-[17px] text-slate-700">
                    @foreach (($content['right_items'] ?? []) as $item)
                        <li class="flex gap-3"><x-lucide-check class="mt-1 h-5 w-5 shrink-0 text-accent-600" /><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</x-site.sections.wrapper>
