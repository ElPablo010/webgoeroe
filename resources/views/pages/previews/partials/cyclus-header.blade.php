{{-- VOORBEELD (lokaal): gedeelde header van de lichte voorbeeldpagina's. --}}
@php
    $diensten = [
        ['Leadgeneratie', 'Meer relevante potentiële klanten', '/leadgeneratie', 'target'],
        ['Websites & Conversie', 'Meer aanvragen uit je website', '/websites-conversie', 'mouse-pointer-click'],
        ['Sales Automation', 'Meer klanten uit je leads', '/sales-automation', 'phone-call'],
        ['Business Automation', 'Apps en automatisaties op maat', '/business-automation', 'workflow'],
    ];
    // Pakketten en de homepage bestaan enkel als lokaal voorbeeld.
    $menu = [['Pakketten', '/voorbeeld-pakketten'], ['Cases', '/cases'], ['Over ons', '/over-ons']];
    $navLink = 'whitespace-nowrap rounded-lg px-3 py-2 text-[15px] font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900';
    $btn = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
@endphp
<header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/95 backdrop-blur">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-3.5">
        <a href="/voorbeeld-cyclus" class="flex items-center gap-2.5">
            <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary-600 text-sm font-black text-white">W</span>
            <span class="whitespace-nowrap text-lg font-bold tracking-tight text-slate-900">De WebGoeroe</span>
        </a>
        <nav class="hidden items-center gap-1 lg:flex">
            <div class="group relative">
                <button type="button" class="{{ $navLink }} inline-flex cursor-pointer items-center gap-1.5" aria-haspopup="true">Diensten <x-lucide-chevron-down class="h-4 w-4 transition group-hover:rotate-180 group-focus-within:rotate-180" /></button>
                <div class="invisible absolute left-0 top-full z-50 w-[340px] pt-2 opacity-0 transition group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100">
                    <div class="rounded-2xl bg-white p-2 shadow-xl ring-1 ring-slate-200">
                        @foreach ($diensten as [$label, $sub, $href, $icon])
                            <a href="{{ $href }}" class="flex cursor-pointer items-center gap-3 rounded-xl p-3 transition hover:bg-slate-50">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700"><x-dynamic-component :component="'lucide-'.$icon" class="h-5 w-5" /></span>
                                <span><strong class="block text-[15px] text-slate-900">{{ $label }}</strong><span class="text-sm text-slate-500">{{ $sub }}</span></span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @foreach ($menu as [$label, $href])
                <a href="{{ $href }}" class="{{ $navLink }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-3">
            <a href="tel:+32456952554" class="hidden items-center gap-2 whitespace-nowrap text-sm font-semibold text-slate-700 xl:inline-flex"><x-lucide-phone class="h-4 w-4 text-primary-600" />0456 95 25 54</a>
            <a href="#contact" class="{{ $btn }} whitespace-nowrap !px-4 !py-2 !text-sm sm:!px-5 sm:!py-2.5"><span class="sm:hidden">Gratis scan</span><span class="hidden sm:inline">Plan je Bottleneck Scan</span></a>
            <button @click="open = !open" class="cursor-pointer rounded-lg p-2 text-slate-700 hover:bg-slate-100 lg:hidden" aria-label="Menu">
                <x-lucide-menu x-show="!open" class="h-6 w-6" />
                <x-lucide-x x-show="open" x-cloak class="h-6 w-6" />
            </button>
        </div>
    </div>
    <div x-show="open" x-cloak class="border-t border-slate-200 bg-white lg:hidden">
        <div class="mx-auto max-w-6xl space-y-1 px-6 py-4">
            <p class="px-3 pt-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Diensten</p>
            @foreach ($diensten as [$label, $sub, $href])
                <a href="{{ $href }}" class="block rounded-lg px-3 py-2.5 text-base font-medium text-slate-700 hover:bg-slate-50">{{ $label }}</a>
            @endforeach
            <div class="my-2 border-t border-slate-200"></div>
            @foreach ($menu as [$label, $href])
                <a href="{{ $href }}" @click="open = false" class="block rounded-lg px-3 py-3 text-base font-medium text-slate-700 hover:bg-slate-50">{{ $label }}</a>
            @endforeach
            <a href="#contact" @click="open = false" class="{{ $btn }} mt-3 w-full">Plan je Bottleneck Scan</a>
        </div>
    </div>
</header>
