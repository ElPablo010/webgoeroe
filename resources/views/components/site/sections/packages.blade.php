@props(['section' => null, 'content' => []])

@php
    $bg = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $packages = array_values(array_filter($content['packages'] ?? [], fn ($p) => ! empty($p['name'])));
    $href = \Webgoeroe\Core\Support\Url::resolveCtaHref($content, '');
    $below = ($content['cta_position'] ?? null) === 'below';
    $cols = match (count($packages)) { 1 => '', 2 => 'md:grid-cols-2', 4 => 'sm:grid-cols-2 xl:grid-cols-4', default => 'md:grid-cols-3' };
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        <div class="flex flex-col justify-between gap-4 {{ $below ? 'text-center' : 'md:flex-row md:items-end' }}">
            <div class="{{ $below ? 'mx-auto max-w-3xl text-balance' : 'max-w-2xl' }}">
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
                    <div class="prose prose-lg mt-4 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
            @if (! $below && ! empty($content['cta_label']) && $href !== '')
                <a href="{{ $href }}" class="inline-flex cursor-pointer items-center gap-1.5 whitespace-nowrap text-[15px] font-semibold text-primary-700 hover:text-primary-900">{{ $content['cta_label'] }} <x-lucide-arrow-right class="h-4 w-4" /></a>
            @endif
        </div>

        <div class="mt-10 grid gap-6 {{ $cols }}">
            @foreach ($packages as $i => $p)
                @php $hl = ! empty($p['featured']); @endphp
                <article data-reveal style="animation-delay: {{ min($i, 5) * 70 }}ms" class="relative flex flex-col rounded-3xl bg-white p-8 {{ $hl ? 'shadow-xl shadow-primary-600/10 ring-2 ring-primary-600' : 'shadow-sm ring-1 ring-slate-200' }}">
                    @if ($hl && ! empty($p['badge']))
                        <span class="absolute -top-3 left-8 rounded-full bg-primary-600 px-3 py-1 text-xs font-bold text-white">{{ $p['badge'] }}</span>
                    @endif
                    <h3 class="text-lg font-bold {{ $hl ? 'text-primary-700' : 'text-slate-900' }}">{{ $p['name'] }}</h3>
                    @if (! empty($p['subtitle']))
                        <p class="mt-0.5 text-sm font-medium text-slate-500">{{ $p['subtitle'] }}</p>
                    @endif
                    @if (! empty($p['price']))
                        <p class="mt-3 text-4xl font-extrabold tracking-tight text-slate-900">{{ $p['price'] }}@if (! empty($p['period']))<span class="text-base font-medium text-slate-500"> {{ $p['period'] }}</span>@endif</p>
                    @endif
                    @if (! empty($p['note']))
                        <p class="mt-4 rounded-xl px-4 py-2.5 text-[15px] font-semibold {{ ! empty($p['note_positive']) ? 'bg-accent-50 text-accent-700' : ($hl ? 'bg-primary-50 text-primary-700' : 'bg-slate-100 text-slate-700') }}">{{ $p['note'] }}</p>
                    @endif
                    @if (! empty($p['tagline']))
                        <p class="mt-4 font-semibold text-slate-900">{{ $p['tagline'] }}</p>
                    @endif
                    @if (! empty($p['intro']))
                        <p class="{{ empty($p['tagline']) ? 'mt-4' : 'mt-2' }} text-slate-600">{{ $p['intro'] }}</p>
                    @endif
                    @if (! empty($p['features']))
                        @php
                            $hints = collect($p['feature_hints'] ?? [])
                                ->filter(fn ($h) => is_array($h) && filled($h['feature'] ?? null) && filled($h['hint'] ?? null))
                                ->mapWithKeys(fn ($h) => [trim($h['feature']) => trim($h['hint'])]);
                        @endphp
                        <ul class="mt-5 space-y-2.5 text-[15px] text-slate-700">
                            @foreach ($p['features'] as $feature)
                                <li class="relative flex gap-2"><x-lucide-check class="mt-0.5 h-4 w-4 shrink-0 text-accent-600" /><span><x-core::info-tip contained :label="$feature" :text="$hints[trim((string) $feature)] ?? null" /></span></li>
                            @endforeach
                        </ul>
                    @endif
                    @if (! empty($p['term']))
                        <p class="mt-auto flex items-center gap-2 pt-6 text-sm font-medium text-slate-500"><x-lucide-calendar-check class="h-4 w-4 shrink-0" />{{ $p['term'] }}</p>
                    @endif
                    @if (! empty($content['choose_field']))
                        {{-- Kiest het pakket vooraf in het bestelformulier (browserevent van de core, 0.69). --}}
                        <div class="{{ empty($p['term']) ? 'mt-auto pt-8' : 'mt-5' }}">
                        <a href="#aanvraag" onclick="window.dispatchEvent(new CustomEvent('core-form-preset', { detail: { key: @js($content['choose_field']), value: @js($p['name']) } }))"
                           class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full px-7 py-3.5 text-[15px] font-semibold transition hover:-translate-y-0.5 {{ $hl ? 'border border-transparent bg-primary-600 text-white shadow-lg shadow-primary-600/25 hover:bg-primary-700' : 'border border-slate-300 bg-white text-slate-800 hover:border-slate-400' }}">Kies {{ $p['name'] }}</a>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>
        @if ($below && ! empty($content['cta_label']) && $href !== '')
            <div class="mt-12 text-center">
                <a href="{{ $href }}" class="inline-flex cursor-pointer items-center justify-center rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700" onclick="window.dispatchEvent(new Event('package-order'))">{{ $content['cta_label'] }}</a>
                @if (! empty($content['talk_label']))
                    <p class="mt-4"><a href="{{ $href }}" onclick="window.dispatchEvent(new Event('{{ \App\Support\PackageBooking::TALK_EVENT }}'))" class="cursor-pointer text-[15px] font-semibold text-primary-700 underline underline-offset-2 hover:text-primary-900">{{ $content['talk_label'] }}</a></p>
                @endif
                @if (! empty($content['cta_note']))<p class="mt-3.5 text-[15px] text-slate-600">{{ $content['cta_note'] }}</p>@endif
            </div>
        @endif
        @if (! empty($content['footnote']))
            <p class="{{ $below ? 'mt-1' : 'mt-6' }} text-center text-sm text-slate-500">{{ $content['footnote'] }}</p>
        @endif
    </div>
</x-site.sections.wrapper>
