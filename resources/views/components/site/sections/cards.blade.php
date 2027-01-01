@props(['section' => null, 'content' => []])

@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $columns = (int) ($content['columns'] ?? 3);
    $colClass = match ($columns) {
        2 => 'md:grid-cols-2',
        4 => 'sm:grid-cols-2 xl:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
    $groups     = \Webgoeroe\Core\Support\CardsTabs::groups($content);
    $hasTabs    = \Webgoeroe\Core\Support\CardsTabs::hasTabs($groups);
    $cards      = $groups[0]['cards'];
    $uid        = 'cards-'.\Illuminate\Support\Str::random(6);
    $journey    = $content['journey'] ?? [];
    $maxVisible = ! empty($content['max_visible']) ? (int) $content['max_visible'] : null;
    $hasMore    = $maxVisible && collect($groups)->contains(fn ($g) => count($g['cards']) > $maxVisible);
    $btn  = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
    $btn2 = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400';
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div
        x-data="{ expanded: false, tab: 0, count: {{ count($groups) }}, go(i) { this.tab = (i + this.count) % this.count; this.$nextTick(() => this.$refs['tab' + this.tab]?.focus()); } }"
        class="mx-auto max-w-6xl px-6 py-20 md:py-24"
    >
        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                @if ($isFirst)
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        {{-- Optionele klantreis boven de kaarten, bv. Lead → Opvolging → Klant --}}
        <x-site.partials.journey :steps="$journey" :spaced="$hasTabs || ! empty($cards)" />

        @if ($hasTabs)
            <div role="tablist" aria-label="{{ $content['heading'] ?? 'Tabs' }}" class="mb-6 flex flex-wrap justify-center gap-2"
                @keydown.right.prevent="go(tab + 1)" @keydown.left.prevent="go(tab - 1)"
                @keydown.home.prevent="go(0)" @keydown.end.prevent="go(count - 1)">
                @foreach ($groups as $gi => $group)
                    <button type="button" role="tab" id="{{ $uid }}-tab-{{ $gi }}" x-ref="tab{{ $gi }}"
                        aria-controls="{{ $uid }}-panel-{{ $gi }}"
                        :aria-selected="tab === {{ $gi }} ? 'true' : 'false'" :tabindex="tab === {{ $gi }} ? 0 : -1"
                        @click="tab = {{ $gi }}"
                        :class="tab === {{ $gi }} ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/25' : 'border border-slate-300 bg-white text-slate-800 hover:border-slate-400'"
                        class="cursor-pointer rounded-full px-6 py-2.5 text-[15px] font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2">{{ $group['name'] }}</button>
                @endforeach
            </div>
        @endif

        @foreach ($groups as $gi => $group)
        <div @if ($hasTabs) role="tabpanel" id="{{ $uid }}-panel-{{ $gi }}" aria-labelledby="{{ $uid }}-tab-{{ $gi }}" x-show="tab === {{ $gi }}" @if ($gi > 0) style="display: none" @endif @endif>
        @if ($hasTabs && $group['intro'])
            <p class="mx-auto mb-8 max-w-3xl text-center text-lg leading-relaxed text-slate-600">{{ $group['intro'] }}</p>
        @endif
        <div class="grid auto-rows-fr gap-5 {{ $colClass }}">
            @foreach ($group['cards'] as $index => $card)
                @php $isHidden = $hasMore && $index >= $maxVisible; @endphp
                <div
                    @if ($isHidden) x-show="expanded" @endif
                    data-reveal
                    style="animation-delay: {{ min($index, 5) * 70 }}ms"
                    class="group flex flex-col rounded-2xl bg-white p-7 shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:ring-primary-300"
                >
                    @if (($card['media_type'] ?? 'icon') === 'image' && ! empty($card['image']))
                        <div class="relative mb-5">
                            <picture>
                                <source srcset="{{ $card['image'] }}" type="image/webp">
                                <img src="{{ $card['image'] }}" alt="{{ $card['title'] ?? '' }}" class="aspect-video w-full rounded-xl object-cover">
                            </picture>
                            @if (! empty($content['zoom']))
                                <x-site.partials.zoom-button :src="$card['image']" :alt="$card['title'] ?? ''" />
                            @endif
                        </div>
                    @elseif (! empty($card['icon']))
                        @php $iconComponent = 'lucide-' . str_replace(['_', ' '], '-', strtolower($card['icon'])); @endphp
                        <div class="mb-5 inline-flex h-12 w-12 items-center justify-center rounded-xl bg-primary-100 text-primary-700">
                            <x-dynamic-component
                                :component="$iconComponent"
                                class="h-6 w-6"
                            />
                        </div>
                    @endif

                    <h3 class="text-lg font-bold text-slate-900">{{ $card['title'] ?? '' }}</h3>

                    @if (! empty($card['subtitle']))
                        {{-- Begint de ondertitel met een bedrag ("€2.500 eenmalig"), dan tonen we dat groot als prijs. --}}
                        @if (preg_match('/^\s*(€\s?[\d.,]+)(.*)$/u', $card['subtitle'], $price))
                            <p class="mt-3 text-slate-900">
                                <span class="text-4xl font-extrabold tracking-tight">{{ trim($price[1]) }}</span>
                                <span class="ml-1 text-base font-medium text-slate-500">{{ trim($price[2]) }}</span>
                            </p>
                        @else
                            <p class="mt-0.5 text-sm font-medium text-primary-600">{{ $card['subtitle'] }}</p>
                        @endif
                    @endif

                    @if (! empty($card['description']))
                        <p class="mt-3 leading-relaxed text-slate-600">{{ $card['description'] }}</p>
                    @endif

                    @if (! empty($card['features']))
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($card['features'] as $feature)
                                {{-- Een punt dat met "# " begint, is een tussentitel in de lijst. --}}
                                @if (str_starts_with($feature, '# '))
                                    <li class="pt-3 text-xs font-semibold uppercase tracking-wider text-primary-600 first:pt-0">{{ substr($feature, 2) }}</li>
                                    @continue
                                @endif
                                <li class="flex items-start gap-2 text-[15px] text-slate-700">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $feature }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @php $cardHref = \Webgoeroe\Core\Support\Url::resolveCtaHref($card, ''); @endphp
                    @if (! empty($card['cta_label']) && $cardHref !== '')
                        <a
                            href="{{ $cardHref }}"
                            class="mt-auto inline-flex cursor-pointer items-center gap-1.5 pt-6 text-sm font-semibold text-primary-700 transition-colors hover:text-primary-900"
                        >
                            {{ $card['cta_label'] }}
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
        </div>
        @endforeach

        @php
            $cardsFooter = trim(strip_tags((string) ($content['footer'] ?? ''))) !== '' ? $content['footer'] : null;
            $cardsCtas   = array_values(array_filter($content['ctas'] ?? [], fn ($cta) => ! empty($cta['label'])));
        @endphp
        @if ($cardsFooter)
            <div class="prose mx-auto mt-10 max-w-3xl text-center prose-p:leading-relaxed prose-p:text-slate-600 prose-strong:text-slate-900">{!! $cardsFooter !!}</div>
        @endif
        @if ($cardsCtas !== [])
            <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row sm:flex-wrap">
                @foreach ($cardsCtas as $cta)
                    <a href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}" class="{{ ($cta['variant'] ?? 'primary') === 'primary' ? $btn : $btn2 }}">{{ $cta['label'] }}</a>
                @endforeach
            </div>
        @endif

        @if ($hasMore)
            <div class="mt-10 text-center">
                <button
                    @click="expanded = !expanded"
                    x-text="expanded ? 'Minder tonen' : 'Toon meer'"
                    class="cursor-pointer rounded-full border border-slate-300 bg-white px-6 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-slate-400 hover:text-slate-900"
                ></button>
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
