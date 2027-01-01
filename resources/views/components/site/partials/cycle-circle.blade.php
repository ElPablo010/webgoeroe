@props(['labels' => [], 'center' => null])

{{-- De cirkel van de blokken Cyclus en Systeemonderdelen: genummerde stappen rond een middelpunt. --}}
@php $n = count($labels); @endphp

<div class="relative mx-auto aspect-square w-full max-w-[520px]">
    <svg viewBox="0 0 400 400" class="absolute inset-0 h-full w-full" aria-hidden="true">
        <circle cx="200" cy="200" r="150" fill="none" stroke="currentColor" stroke-width="2" stroke-dasharray="2 9" stroke-linecap="round" class="text-primary-300" />
        @for ($i = 0; $i < $n; $i++)
            @php $a = -90 + ($i + 0.5) * (360 / $n); $x = 200 + 150 * cos(deg2rad($a)); $y = 200 + 150 * sin(deg2rad($a)); @endphp
            <polygon points="-7,-6 7,0 -7,6" transform="translate({{ round($x, 1) }} {{ round($y, 1) }}) rotate({{ $a + 90 }})" class="fill-primary-500" />
        @endfor
    </svg>
    <div class="absolute left-1/2 top-1/2 flex h-[42%] w-[42%] -translate-x-1/2 -translate-y-1/2 flex-col items-center justify-center rounded-full bg-primary-600 p-4 text-center text-white shadow-xl shadow-primary-600/30">
        <x-lucide-refresh-cw class="h-6 w-6 text-primary-200" />
        @if (! empty($center))
            <p class="mt-2 text-sm font-bold leading-tight sm:text-base">{{ $center }}</p>
        @endif
    </div>
    @foreach ($labels as $i => $label)
        @php $a = -90 + $i * (360 / $n); $l = 50 + 37.5 * cos(deg2rad($a)); $t = 50 + 37.5 * sin(deg2rad($a)); @endphp
        <div class="absolute -translate-x-1/2 -translate-y-1/2" style="left: {{ round($l, 2) }}%; top: {{ round($t, 2) }}%">
            <div class="flex items-center gap-2 whitespace-nowrap rounded-full bg-white py-1 pl-1 pr-2.5 text-[12px] font-bold text-slate-900 shadow-lg ring-1 ring-slate-200 sm:py-1.5 sm:pl-1.5 sm:pr-3.5 sm:text-sm">
                <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary-600 text-xs font-black text-white">{{ $i + 1 }}</span>{{ $label }}
            </div>
        </div>
    @endforeach
</div>
