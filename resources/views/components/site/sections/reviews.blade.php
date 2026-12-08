@props(['section' => null, 'content' => []])

@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
    $items   = $content['items'] ?? [];
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">

        @if (! empty($content['heading']) || ! empty($content['eyebrow']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                @if (! empty($content['heading']))
                    @if ($isFirst)
                        <h1 class="mb-8 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                    @else
                        <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                    @endif
                @endif
            </div>
        @endif

        {{-- Altijd een slider (swipen, met scroll-snap): één review per scherm op
             een gsm, twee op een tablet, drie op brede schermen. Wat er niet
             naast past, schuif je erbij; de bolletjes tonen de posities. --}}
        <div
            x-data="{
                active: 0,
                positions: 1,
                step() {
                    const card = this.$refs.track.firstElementChild;
                    return card ? card.offsetWidth + parseFloat(getComputedStyle(this.$refs.track).columnGap || 0) : 1;
                },
                measure() {
                    const track = this.$refs.track;
                    const perView = Math.max(1, Math.round((track.clientWidth + parseFloat(getComputedStyle(track).columnGap || 0)) / this.step()));
                    this.positions = Math.max(1, track.children.length - perView + 1);
                    this.update();
                },
                update() {
                    const track = this.$refs.track;
                    const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
                    this.active = atEnd ? this.positions - 1 : Math.round(track.scrollLeft / this.step());
                },
                go(index) {
                    this.$refs.track.scrollTo({ left: index * this.step(), behavior: 'smooth' });
                },
            }"
            x-init="measure()"
            @resize.window.debounce.100ms="measure()"
        >
        <div
            x-ref="track"
            @scroll.debounce.50ms="update()"
            class="flex snap-x snap-mandatory gap-5 overflow-x-auto pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
        >
            @foreach ($items as $index => $item)
                <div
                    data-reveal-scale
                    style="animation-delay: {{ min($index, 5) * 70 }}ms"
                    class="flex w-full shrink-0 snap-start flex-col sm:w-[calc((100%-1.25rem)/2)] lg:w-[calc((100%-2.5rem)/3)] rounded-3xl bg-white p-7 shadow-sm ring-1 ring-slate-200"
                >

                    {{-- Sterren --}}
                    {{-- Leeg = 5 (oude items); 0 = geen sterren (quote zonder echte score). --}}
                    @php $stars = (int) ($item['rating'] ?? 5); @endphp
                    @if ($stars > 0)
                    <div class="mb-4 flex gap-1 text-[#D9A441]">
                        @for ($i = 0; $i < $stars; $i++)
                            <x-lucide-star class="h-4 w-4 fill-current" stroke-width="1" />
                        @endfor
                    </div>
                    @endif

                    {{-- Stat-titel: zet het resultaat in de kijker vóór de quote --}}
                    @if (! empty($item['highlight']))
                        <div class="mb-2 text-lg font-bold leading-snug text-primary-700">
                            {{ $item['highlight'] }}
                        </div>
                    @endif

                    <blockquote class="flex-1 text-[17px] leading-relaxed text-slate-700">
                        "{{ $item['quote'] ?? '' }}"
                    </blockquote>

                    <div class="mt-6 flex items-center gap-3">
                        @if (! empty($item['image']))
                            <img
                                src="{{ $item['image'] }}"
                                alt="{{ $item['name'] ?? '' }}"
                                class="h-12 w-12 rounded-full object-cover"
                                loading="lazy"
                            >
                        @else
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-primary-100 text-base font-bold text-primary-700">
                                {{ strtoupper(substr($item['name'] ?? 'A', 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="text-sm font-semibold text-slate-900">{{ $item['name'] ?? '' }}</div>
                            @if (! empty($item['role']))
                                <div class="text-sm text-slate-500">{{ $item['role'] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div x-show="positions > 1" x-cloak class="mt-6 flex items-center justify-center gap-4">
            <button
                type="button"
                @click="go(active - 1)"
                :disabled="active === 0"
                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border transition-colors disabled:cursor-not-allowed disabled:opacity-30 border-slate-300 text-slate-900 hover:bg-slate-100"
                aria-label="Vorige review"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <div class="flex items-center gap-2">
            <template x-for="index in positions" :key="index">
                <button
                    type="button"
                    @click="go(index - 1)"
                    :class="active === index - 1 ? 'w-6 bg-primary-600' : 'w-2 bg-slate-300'"
                    class="h-2 cursor-pointer rounded-full transition-all"
                    :aria-label="'Toon review ' + index"
                ></button>
            </template>
            </div>
            <button
                type="button"
                @click="go(active + 1)"
                :disabled="active === positions - 1"
                class="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border transition-colors disabled:cursor-not-allowed disabled:opacity-30 border-slate-300 text-slate-900 hover:bg-slate-100"
                aria-label="Volgende review"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
        </div>
    </div>
</x-site.sections.wrapper>
