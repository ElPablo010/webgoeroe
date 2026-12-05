@php
    $header = \Webgoeroe\Core\Support\SiteHeader::current();
    $menu = \App\Models\Menu::where('location', 'main')->with('items.children.page', 'items.page')->first();
    // Een menu-item naar een concept-pagina blijft verborgen tot de pagina gepubliceerd is.
    $menu?->items->each(fn ($item) => $item->setRelation('children', $item->children->filter(fn ($child) => $child->page_id === null || $child->page?->published)->values()));
    $cta = $header['cta'] ?? [];
    $navLink = 'whitespace-nowrap rounded-lg px-3 py-2 text-[15px] font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900';
    $btn = 'cursor-pointer items-center justify-center whitespace-nowrap rounded-full bg-primary-600 font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
@endphp

{{-- Header: witte balk die bovenaan blijft staan (licht design). --}}
<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-3.5">

        {{-- Logo --}}
        <a href="/" class="flex shrink-0 items-center gap-2.5">
            @if (! empty($header['logo']))
                <img src="{{ $header['logo'] }}" alt="{{ $header['name'] }}" class="h-9 w-auto">
            @else
                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary-600 text-sm font-black text-white">W</span>
            @endif
            <span class="whitespace-nowrap text-lg font-bold tracking-tight text-slate-900">{{ $header['name'] }}</span>
        </a>

        {{-- Desktop nav --}}
        @if ($menu)
            <nav class="hidden items-center gap-1 lg:flex">
                @foreach ($menu->items as $item)
                    @if ($item->children->isNotEmpty())
                        <div class="relative" x-data="{ sub: false }" @click.outside="sub = false" @mouseenter="sub = true" @mouseleave="sub = false">
                            <button type="button" class="{{ $navLink }} inline-flex cursor-pointer items-center gap-1.5" @click="sub = !sub" aria-haspopup="true" :aria-expanded="sub">
                                {{ $item->label }}
                                <x-lucide-chevron-down class="h-4 w-4 transition" ::class="sub ? 'rotate-180' : ''" />
                            </button>
                            <div
                                x-show="sub"
                                x-cloak
                                x-transition:enter="transition ease-out duration-100"
                                x-transition:enter-start="opacity-0 -translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="absolute left-0 top-full z-50 min-w-[240px] pt-2"
                            >
                                <div class="rounded-2xl bg-white p-2 shadow-xl ring-1 ring-slate-200">
                                    @foreach ($item->children as $child)
                                        <a
                                            href="{{ $child->resolvedHref() }}"
                                            @if ($child->target_blank) target="_blank" rel="noopener" @endif
                                            class="block cursor-pointer whitespace-nowrap rounded-xl px-4 py-2.5 text-[15px] font-medium text-slate-700 transition hover:bg-slate-50 hover:text-primary-700"
                                        >{{ $child->label }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @else
                        <a
                            href="{{ $item->resolvedHref() }}"
                            @if ($item->target_blank) target="_blank" rel="noopener" @endif
                            class="{{ $navLink }}"
                        >{{ $item->label }}</a>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="flex items-center gap-2 sm:gap-3">
            {{-- Login (Filament-admin); ook op mobiel zichtbaar, naast de hamburger --}}
            <a
                href="{{ route('login') }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-900"
                aria-label="Inloggen"
                title="Inloggen"
            >
                <x-lucide-circle-user-round class="h-5 w-5" />
            </a>

            @if (! empty($cta['label']))
                <a href="{{ $cta['href'] ?? '/' }}" class="{{ $btn }} hidden px-5 py-2.5 text-sm lg:inline-flex">{{ $cta['label'] }}</a>
            @endif

            {{-- Mobile hamburger --}}
            <button @click="open = !open" class="cursor-pointer rounded-lg p-2 text-slate-700 transition hover:bg-slate-100 lg:hidden" aria-label="Menu">
                <x-lucide-menu x-show="!open" class="h-6 w-6" />
                <x-lucide-x x-show="open" x-cloak class="h-6 w-6" />
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        class="max-h-[calc(100vh-4rem)] overflow-y-auto border-t border-slate-200 bg-white lg:hidden"
    >
        <div class="mx-auto max-w-6xl space-y-1 px-6 py-4">
            @if ($menu)
                @foreach ($menu->items as $item)
                    <a
                        href="{{ $item->resolvedHref() }}"
                        @if ($item->target_blank) target="_blank" rel="noopener" @endif
                        class="block rounded-lg px-3 py-3 text-base font-medium text-slate-800 hover:bg-slate-50"
                        @click="open = false"
                    >{{ $item->label }}</a>
                    @foreach ($item->children as $child)
                        <a
                            href="{{ $child->resolvedHref() }}"
                            @if ($child->target_blank) target="_blank" rel="noopener" @endif
                            class="block rounded-lg py-2.5 pl-7 pr-3 text-[15px] text-slate-600 hover:bg-slate-50"
                            @click="open = false"
                        >{{ $child->label }}</a>
                    @endforeach
                @endforeach
            @endif
            @if (! empty($cta['label']))
                <a href="{{ $cta['href'] ?? '/' }}" class="{{ $btn }} mt-3 flex w-full px-7 py-3.5 text-[15px]">{{ $cta['label'] }}</a>
            @endif
        </div>
    </div>
</header>
