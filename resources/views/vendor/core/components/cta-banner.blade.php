@props(['cta' => null])

{{--
    Afsluitende CTA-banner onder blogartikels en cases (CtaBanner uit de core;
    inhoud via Instellingen → Blog en Instellingen → Cases). Ontwerp van
    De WebGoeroe: paars blok, primaire knop wit, secundaire knop met rand.
--}}
@if ($cta)
<section class="px-6 pb-20 md:pb-24">
    <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[2rem] bg-primary-600 px-8 py-14 text-center text-white shadow-2xl shadow-primary-600/30 md:px-16">
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/10 blur-2xl"></div>

        <h2 class="relative text-3xl font-extrabold tracking-tight text-white sm:text-4xl">
            {{ $cta['title'] }}
        </h2>
        @if (! empty($cta['body']))
            <p class="relative mx-auto mt-4 max-w-2xl text-lg leading-relaxed text-primary-50">
                {{ $cta['body'] }}
            </p>
        @endif
        @if (! empty($cta['buttons']))
            <div class="relative mt-8 flex flex-col items-stretch justify-center gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                @foreach ($cta['buttons'] as $button)
                    <a
                        href="{{ $button['href'] }}"
                        @class([
                            'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center px-8 py-4 text-base transition',
                            'bg-white font-bold text-primary-700 shadow-lg hover:-translate-y-0.5' => $button['variant'] === 'primary',
                            'border border-white/40 font-semibold text-white hover:bg-white/10' => $button['variant'] !== 'primary',
                        ])
                    >
                        {{ $button['label'] }}
                        @if ($button['variant'] === 'primary')
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endif
