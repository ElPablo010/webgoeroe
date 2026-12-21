@props(['section' => null, 'content' => []])

@php
    $image    = $content['image'] ?? [];
    $ctas     = $content['ctas'] ?? [];
    $hasImage = ! empty($image['src']);
    // Gekoppeld formulier (core 0.20): volledig, of beknopt met de rest in een popup.
    $formType      = $content['form_type'] ?? null;
    $formComponent = filled($formType) ? \Webgoeroe\Core\Core::formTypes()->component($formType) : null;
    // 'side' = beeld naast de tekst (tekst links). Ontbrekende keuze = achtergrond,
    // zoals hero's altijd werkten.
    $side     = $hasImage && ($content['image_layout'] ?? 'background') === 'side';
    $bgImage  = $hasImage && ! $side;
    // Video naast de tekst: YouTube/Vimeo als embed, een ander bestand als <video>.
    $videoUrl   = $side ? trim((string) ($content['video_url'] ?? '')) : '';
    $videoEmbed = null;
    $videoFile  = null;
    if ($videoUrl !== '') {
        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:embed\/|shorts\/|watch\?(?:.*&)?v=))([\w-]{6,})/', $videoUrl, $m)) {
            $videoEmbed = 'https://www.youtube-nocookie.com/embed/'.$m[1].'?rel=0';
        } elseif (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $videoUrl, $m)) {
            $videoEmbed = 'https://player.vimeo.com/video/'.$m[1].'?dnt=1';
        } else {
            $videoFile = $videoUrl;
        }
    }
    // Foto naast de tekst (geen video): op desktop volgt de foto exact de hoogte
    // van de tekstkolom. De foto staat dan absoluut in haar kolom, zodat een hoge
    // foto de rij nooit langer maakt dan de tekst.
    $sideImage = $side && ! $videoEmbed && ! $videoFile;
    // Hoogte: compact = enkel de inhoud, medium = ± 60% van het scherm,
    // tall = bijna schermvullend (met scroll-indicator). Onbekend/leeg = tall.
    $height   = in_array($content['height'] ?? null, ['compact', 'medium', 'tall'], true) ? $content['height'] : 'tall';
    $sectionHeight = match ($height) {
        'compact' => 'items-center',
        'medium'  => 'min-h-[55vh] items-center',
        default   => 'min-h-[calc(100vh-4.5rem)] items-center',
    };
    // De menubalk staat boven de hero (niet meer erover), dus geen extra ruimte bovenaan.
    $innerPadding = match ($height) {
        'compact' => 'py-10 md:py-20',
        'medium'  => 'py-16 md:py-24',
        default   => 'py-20 md:py-28',
    };
    // Lange titels (± 48+ tekens) één maat kleiner, zodat ze op twee regels blijven.
    $longHeading  = mb_strlen(trim((string) ($content['heading'] ?? ''))) >= 48;
    $headingSize  = $side
        ? 'sm:text-[2.6rem] lg:text-[2.85rem] xl:text-5xl'
        : ($longHeading ? 'md:text-5xl' : 'md:text-5xl lg:text-6xl');
    // Compact = voor advertentiepagina's: op een gsm moeten titel, tekst en knop
    // samen in het eerste scherm passen.
    $compact      = $height === 'compact';
    $headingBase  = $compact ? 'text-[2rem]' : 'text-4xl';
    $eyebrowGap   = $compact ? 'mb-4 md:mb-6' : 'mb-6';
    $subtitleGap  = $compact ? 'mt-4 text-base md:mt-6 md:text-lg' : 'mt-6 text-lg';
    $ctaGap       = $compact ? 'mt-6 md:mt-8' : 'mt-8';
    $btn  = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
    $btn2 = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400';
@endphp

<section
    @if (! empty($content['section_id'])) id="{{ $content['section_id'] }}" @endif
    class="relative flex overflow-hidden bg-gradient-to-b from-primary-100 via-primary-50 to-white {{ $sectionHeight }}"
>
    @if ($bgImage)
        {{-- Achtergrondafbeelding, sterk verzacht zodat de tekst leesbaar blijft --}}
        <picture>
            <source srcset="{{ $image['src'] }}" type="image/webp">
            <img
                src="{{ $image['src'] }}"
                alt="{{ $image['alt'] ?? '' }}"
                class="absolute inset-0 h-full w-full object-cover opacity-[0.14]"
                style="object-position: {{ $image['position'] ?? 'center 50%' }};"
                fetchpriority="high"
            >
        </picture>
        <div class="absolute inset-0 bg-gradient-to-b from-primary-50/70 via-white/40 to-white"></div>
    @endif

    <div class="relative mx-auto w-full max-w-6xl px-6 {{ $innerPadding }}">
        {{-- Met beeld naast de tekst: twee kolommen, tekst links uitgelijnd. --}}
        <div class="{{ $side ? 'grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr]'.($sideImage ? ' lg:items-stretch' : '') : 'mx-auto max-w-4xl text-center' }}">
        <div class="{{ $side ? 'text-left'.($sideImage ? ' lg:self-center' : '') : '' }}">

            @if (! empty($content['eyebrow']))
                <div class="{{ $eyebrowGap }} inline-flex animate-hero-enter items-center gap-2 rounded-full bg-white px-4 py-1.5 text-xs font-semibold tracking-wide text-primary-700 ring-1 ring-primary-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-primary-600"></span>
                    <span>{{ $content['eyebrow'] }}</span>
                </div>
            @endif

            @if (! empty($content['heading']))
                <h1 class="animate-hero-enter text-balance {{ $headingBase }} font-extrabold leading-[1.08] tracking-tight text-slate-900 [animation-delay:110ms] {{ $headingSize }}">
                    {!! nl2br(e($content['heading'])) !!}@if (! empty($content['heading_accent']))<br><span class="text-primary-600">{{ $content['heading_accent'] }}</span>@endif
                </h1>
            @endif

            @if (! empty($content['subtitle']))
                <div class="{{ $side ? 'max-w-xl' : 'mx-auto max-w-2xl' }} {{ $subtitleGap }} animate-hero-enter leading-relaxed text-slate-600 [animation-delay:210ms] [&_a]:text-primary-700 [&_a]:underline [&_strong]:font-semibold [&_strong]:text-slate-900">
                    {!! $content['subtitle'] !!}
                </div>
            @endif

            @if (! empty($ctas))
                <div class="{{ $ctaGap }} flex animate-hero-enter flex-col {{ $side ? 'sm:justify-start' : 'sm:justify-center' }} gap-3 [animation-delay:300ms] sm:flex-row sm:flex-wrap">
                    @foreach ($ctas as $cta)
                        @php $variant = $cta['variant'] ?? 'primary'; @endphp
                        <a href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}" class="{{ in_array($variant, ['ghost', 'secondary'], true) ? $btn2 : $btn }}">{{ $cta['label'] ?? '' }}</a>
                    @endforeach
                </div>
            @endif

            @if (! empty($content['cta_note']))
                <p class="mt-4 flex animate-hero-enter items-center gap-2 text-sm text-slate-500 [animation-delay:340ms] {{ $side ? 'justify-start' : 'justify-center' }}"><x-lucide-check class="h-4 w-4 shrink-0 text-accent-600" /> {{ $content['cta_note'] }}</p>
            @endif

            @if (! empty($content['trust_name']) || ! empty($content['trust_text']) || ! empty($content['trust_score']))
                {{-- Vertrouwensregel: foto, Google-score en één zin --}}
                <div class="mt-10 flex animate-hero-enter items-center gap-4 border-t border-slate-200 pt-6 text-left [animation-delay:380ms] {{ $side ? '' : 'mx-auto max-w-xl' }}">
                    @if (! empty($content['trust_image']))
                        <img src="{{ $content['trust_image'] }}" alt="{{ $content['trust_name'] ?? '' }}" class="h-14 w-14 shrink-0 rounded-full object-cover shadow ring-2 ring-white">
                    @endif
                    <div class="text-sm leading-snug">
                        @if (! empty($content['trust_score']))
                            <div class="flex items-center gap-1 text-[#D9A441]" aria-label="{{ $content['trust_score'] }} op 5 op Google">
                                @for ($i = 0; $i < 5; $i++) <x-lucide-star class="h-4 w-4 fill-current" stroke-width="1" /> @endfor
                                <span class="ml-2 font-semibold text-slate-900">{{ $content['trust_score'] }}</span>
                                @if (! empty($content['trust_count']))<span class="text-slate-500">· {{ $content['trust_count'] }} Google-reviews</span>@endif
                            </div>
                        @endif
                        <p class="mt-1 text-slate-600">@if (! empty($content['trust_name']))<strong class="text-slate-900">{{ $content['trust_name'] }}</strong>@endif{{ ! empty($content['trust_name']) && ! empty($content['trust_text']) ? ', ' : '' }}{{ $content['trust_text'] ?? '' }}</p>
                    </div>
                </div>
            @endif

            @if ($formComponent)
                <div class="{{ $side ? '' : 'mx-auto ' }}mt-10 max-w-3xl animate-hero-enter rounded-3xl bg-white p-6 text-left text-slate-900 shadow-xl shadow-primary-900/10 ring-1 ring-slate-200 [animation-delay:360ms]">
                    @livewire($formComponent, [...\Webgoeroe\Core\Core::formTypes()->params($formType, $content, $section), 'layout' => ($content['form_mode'] ?? 'brief') === 'full' ? 'inline' : 'brief'], key('hero-form-'.($section?->getKey() ?? $formType)))
                </div>
            @endif
        </div>

        @if ($side)
            <div class="relative animate-hero-enter [animation-delay:250ms]{{ $sideImage ? ' lg:min-h-[20rem]' : '' }}">
                <div class="pointer-events-none absolute -inset-4 rounded-[2rem] bg-primary-200/50 blur-2xl"></div>
                @if ($videoEmbed)
                    <div class="relative aspect-video w-full overflow-hidden rounded-3xl shadow-2xl shadow-primary-900/20 ring-1 ring-slate-900/5">
                        <iframe src="{{ $videoEmbed }}" title="{{ $image['alt'] ?? 'Video' }}" class="absolute inset-0 h-full w-full" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                @elseif ($videoFile)
                    <video src="{{ $videoFile }}" controls playsinline poster="{{ $image['src'] }}" class="relative w-full rounded-3xl shadow-2xl shadow-primary-900/20 ring-1 ring-slate-900/5"></video>
                @else
                <img
                    src="{{ $image['src'] }}"
                    alt="{{ $image['alt'] ?? '' }}"
                    class="relative h-auto max-h-[75vh] w-full rounded-3xl object-cover shadow-2xl shadow-primary-900/20 ring-1 ring-slate-900/5 lg:absolute lg:inset-0 lg:h-full lg:max-h-none lg:w-full"
                    fetchpriority="high"
                >
                @endif
                @if (! empty($content['badge_title']))
                    <div class="absolute -bottom-5 left-4 right-4 z-10 flex items-center gap-3 rounded-2xl bg-white p-4 shadow-xl ring-1 ring-slate-900/5 sm:left-auto sm:right-6 sm:max-w-[290px]">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-accent-100 text-accent-700"><x-lucide-phone-call class="h-5 w-5" /></span>
                        <p class="text-sm leading-snug text-slate-700"><strong class="block text-slate-900">{{ $content['badge_title'] }}</strong>{{ $content['badge_text'] ?? '' }}</p>
                    </div>
                @endif
            </div>
        @endif
        </div>
    </div>

    @if ($height === 'tall')
        {{-- Scroll-down indicator: laat zien dat er meer content onder de hero volgt --}}
        <button
            type="button"
            onclick="this.closest('section').nextElementSibling?.scrollIntoView({ behavior: 'smooth' })"
            class="absolute inset-x-0 bottom-6 z-10 hidden animate-hero-enter cursor-pointer flex-col items-center gap-2 text-slate-400 transition-colors [animation-delay:500ms] hover:text-primary-600 md:flex"
            aria-label="Scroll naar beneden"
        >
            <span class="flex h-9 w-6 items-start justify-center rounded-full border-2 border-current p-1.5">
                <span class="h-1.5 w-1.5 animate-scroll-dot rounded-full bg-current"></span>
            </span>
        </button>
    @endif
</section>
