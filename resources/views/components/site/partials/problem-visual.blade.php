@props(['visual' => null, 'text' => null])

{{-- Getekend beeldje bij een probleem. Puur illustratie: de kaarttekst zegt hetzelfde, dus verborgen voor schermlezers. --}}
@php $lines = \App\Support\ProblemVisual::lines($visual, $text); @endphp

@if ($lines !== [])
    <div aria-hidden="true" class="flex h-60 flex-col justify-center border-b border-slate-200 bg-slate-100 px-5 text-sm sm:px-8">
        <div class="mx-auto w-full max-w-sm">
            @switch($visual)
                @case('google')
                    <div class="flex items-center gap-2.5 rounded-full bg-white px-4 py-2.5 text-slate-700 shadow-sm ring-1 ring-slate-200">
                        <x-lucide-search class="h-4 w-4 shrink-0 text-slate-400" />
                        <span class="truncate">{{ $lines[0][0] }}</span>
                    </div>
                    @foreach ([$lines[1], $lines[2]] as $i => $line)
                        <div class="mt-2 flex items-center gap-3 rounded-xl bg-white px-4 py-2 shadow-sm ring-1 ring-slate-200">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-xs font-bold text-emerald-700">{{ $i + 1 }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate font-semibold text-slate-900">{{ $line[0] }}</span>
                                <span class="mt-1 block h-1.5 w-3/4 rounded-full bg-slate-200"></span>
                            </span>
                        </div>
                    @endforeach
                    <div class="mt-2 rounded-xl border-2 border-dashed border-red-300 px-4 py-2 text-center font-semibold text-red-700">{{ $lines[3][0] }}</div>
                    @break

                @case('website')
                    <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
                        <div class="flex items-center gap-1.5 border-b border-slate-200 px-4 py-2.5">
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-300"></span>
                            <span class="ml-2 truncate text-slate-500">{{ $lines[0][0] }}</span>
                        </div>
                        <div class="h-1.5 bg-slate-200"><div class="h-full w-2/5 bg-red-500 motion-safe:animate-pulse"></div></div>
                        <div class="space-y-2 px-4 py-4">
                            <span class="block h-2.5 w-2/3 rounded-full bg-slate-200"></span>
                            <span class="block h-2.5 w-1/2 rounded-full bg-slate-200"></span>
                        </div>
                    </div>
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-2xl rounded-tl-sm bg-white px-3.5 py-2 text-slate-700 shadow-sm ring-1 ring-slate-200">{{ $lines[1][0] }}</span>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-red-100 px-3 py-1.5 font-semibold text-red-700"><x-lucide-log-out class="h-4 w-4" />{{ $lines[2][0] }}</span>
                    </div>
                    @break

                @case('messages')
                    @foreach (['phone-missed', 'message-circle', 'file-text'] as $i => $icon)
                        <div class="{{ $i ? 'mt-2.5' : '' }} flex items-center gap-3 rounded-xl bg-white px-4 py-2.5 shadow-sm ring-1 ring-slate-200">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $i ? 'bg-slate-100 text-slate-600' : 'bg-red-100 text-red-700' }}">
                                <x-dynamic-component :component="'lucide-'.$icon" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 flex-1 truncate font-semibold {{ $i ? 'text-slate-900' : 'text-red-700' }}">{{ $lines[$i][0] }}</span>
                            @if ($lines[$i][1] !== '')<span class="shrink-0 text-slate-500">{{ $lines[$i][1] }}</span>@endif
                        </div>
                    @endforeach
                    @break

                @case('reviews')
                    <div class="grid grid-cols-2 gap-3">
                        @foreach ($lines as $i => $line)
                            <div class="rounded-xl px-3 py-5 text-center {{ $i ? 'border-2 border-dashed border-red-300' : 'bg-white shadow-sm ring-1 ring-slate-200' }}">
                                <span class="block font-semibold text-slate-900">{{ $line[0] }}</span>
                                <span class="mt-3 flex justify-center gap-0.5 {{ $i ? 'text-slate-300' : 'text-[#D9A441]' }}">
                                    @for ($s = 0; $s < 5; $s++)<x-lucide-star class="h-4 w-4 fill-current" stroke-width="1" />@endfor
                                </span>
                                <span class="mt-3 block text-base font-bold {{ $i ? 'text-red-700' : 'text-slate-900' }}">{{ $line[1] }}</span>
                            </div>
                        @endforeach
                    </div>
                    @break
            @endswitch
        </div>
    </div>
@endif
