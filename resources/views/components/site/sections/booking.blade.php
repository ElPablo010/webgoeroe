@props(['section' => null, 'content' => []])

@php
    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst  = $content['is_first'] ?? false;
    $isHero   = ($content['layout'] ?? 'section') === 'hero';
    $benefits = $content['benefits'] ?? [];
    $height   = $content['height'] ?? '700';
    $provider = $content['provider'] ?? 'calendly';
    $url      = trim($content['url'] ?? '');
    $privacy  = trim((string) ($content['privacy_note'] ?? ''));
    // Vinkjes (✓) in de intro in de accentkleur: een vinkje = voordeel, zoals op de rest van de site.
    $intro    = str_replace('✓', '<span class="text-accent-600">✓</span>', (string) ($content['intro'] ?? ''));

    // Hero: de linkerkolom vertelt al wat de afspraak is — de widget toont
    // enkel de kalender. Voeg de embed-parameters zelf toe zodat een kale
    // Calendly-URL uit de admin ook goed rendert.
    if ($isHero && $url !== '' && $provider === 'calendly') {
        foreach ([
            'hide_event_type_details' => '1',
            'hide_gdpr_banner' => '1',
            'primary_color' => '7c3aed',
        ] as $param => $value) {
            if (! str_contains($url, $param.'=')) {
                $url .= (str_contains($url, '?') ? '&' : '?').$param.'='.$value;
            }
        }
    }

    // Cal.com: haal de calLink uit de URL (alles na cal.com/)
    $calLink = $provider === 'calcom' && $url
        ? ltrim(parse_url($url, PHP_URL_PATH), '/')
        : null;

    $ghlDisplay = $provider === 'ghl' ? ($content['ghl_display'] ?? 'iframe') : null;
    $ghlPopup = $ghlDisplay === 'popup';
    $ghlOwn = $ghlDisplay === 'own';
    $popupLabel = trim((string) ($content['popup_button_label'] ?? '')) ?: 'Kies een moment';

    $uid = 'cal-' . ($section?->id ?? uniqid());
@endphp

{{-- Twee opmaken:
     - hero:    boeking boven de fold — links de context, rechts meteen de
                kalender. Bewust géén extra CTA-knop: de kalender is de
                primaire conversie.
     - section: gecentreerde kop met de kalender eronder. --}}
<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="{{ $isHero ? 'mx-auto max-w-6xl px-6 py-14 md:py-20' : 'mx-auto max-w-5xl px-6 py-20 md:py-24' }}">

        @if ($isHero)
            <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-14">

                <div class="lg:pt-6">
                    @if (! empty($content['badge']))
                        <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-primary-100 px-4 py-1.5">
                            <span class="h-1.5 w-1.5 rounded-full bg-primary-600"></span>
                            <span class="text-xs font-semibold uppercase tracking-wider text-primary-700">{{ $content['badge'] }}</span>
                        </div>
                    @endif

                    @if (! empty($content['heading']))
                        @if ($isFirst)
                            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                        @else
                            <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                        @endif
                    @endif

                    @if (! empty($content['intro']))
                        <div class="prose prose-lg mt-5 max-w-lg prose-p:leading-relaxed prose-p:text-slate-600">{!! $intro !!}</div>
                    @endif

                    @if (! empty($benefits))
                        <ul class="mt-8 space-y-3.5">
                            @foreach ($benefits as $benefit)
                                <li class="flex items-center gap-3 text-slate-700">
                                    <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-100">
                                        <svg class="h-3.5 w-3.5 text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </span>
                                    <span class="text-[15px] font-medium">{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    {{-- Met wie je afspreekt: een gezicht geeft vertrouwen op een boekingspagina. --}}
                    @if (filled($content['host_photo'] ?? null) || filled($content['host_text'] ?? null))
                        @php
                            $hostPhoto = $content['host_photo'] ?? null;
                            if (filled($hostPhoto) && ! str_starts_with($hostPhoto, '/') && ! str_starts_with($hostPhoto, 'http')) {
                                $hostPhoto = '/storage/' . $hostPhoto;
                            }
                        @endphp
                        <div class="mt-8 flex items-center gap-4">
                            @if (filled($hostPhoto))
                                <img src="{{ $hostPhoto }}" alt="{{ $content['host_text'] ?? '' }}" class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-white shadow" loading="lazy" style="object-position: {{ \Webgoeroe\Core\Models\WebsiteMedia::objectPositionForUrl($hostPhoto) ?? 'center' }};">
                            @endif
                            @if (filled($content['host_text'] ?? null))
                                <p class="text-[15px] font-medium text-slate-700">{{ $content['host_text'] }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <div>
        @elseif (! empty($content['eyebrow']) || ! empty($content['heading']) || ! empty($content['intro']) || ! empty($content['badge']) || ! empty($benefits))
            <div class="mb-10 text-center">
                @if (! empty($content['badge']))
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-primary-100 px-4 py-1.5">
                        <span class="h-1.5 w-1.5 rounded-full bg-primary-600"></span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-primary-700">{{ $content['badge'] }}</span>
                    </div>
                @endif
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
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-4 max-w-2xl prose-p:leading-relaxed prose-p:text-slate-600">
                        {!! $intro !!}
                    </div>
                @endif
                @if (! empty($benefits))
                    <ul class="mt-6 flex flex-wrap justify-center gap-x-6 gap-y-3">
                        @foreach ($benefits as $benefit)
                            <li class="flex items-center gap-2 text-slate-700">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-accent-100">
                                    <svg class="h-3.5 w-3.5 text-accent-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                <span class="text-[15px] font-medium">{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endif

                    @if ($provider === 'agenda')
                        {{-- Eigen agenda van de core (Instellingen → Agenda): geen derde partij. Het soort
                             afspraak (duur, mails) volgt `agenda_type` van dit blok. --}}
                        <x-dynamic-component
                            :component="\Webgoeroe\Core\Support\Views::section('booking-agenda')"
                            :section-id="$section?->id"
                            :step-tag="(! empty($content['heading']) && ! $isFirst) ? 'h3' : 'h2'"
                            :fields="\Webgoeroe\Core\Agenda\AgendaForm::fields($content)"
                            :methods="\Webgoeroe\Core\Agenda\Agenda::typeFor($content)->methodLabels()"
                            :note="$content['agenda_note'] ?? null"
                            :submit-label="$content['agenda_submit_label'] ?? null" />
                    @elseif (! $url)
                        <p class="text-center text-sm text-rose-600">Geen URL ingesteld.</p>
                    @elseif (\Webgoeroe\Core\Integrations\Scheduling\Tools::isOwn($content))
                        {{-- Eigen kalender op Calendly of Cal.com (core 0.57): vrije momenten en boeken via de API van de tool. --}}
                        <x-core::sections.booking-own :calendar-id="\Webgoeroe\Core\Http\Controllers\BookingController::calendarId($content)" :section-id="$section?->id" :fields="\Webgoeroe\Core\Support\BookingForm::fields($content)" :note="\Webgoeroe\Core\Http\Controllers\BookingController::note($content)" />
                    @elseif ($provider === 'ghl')
                        {{-- GoHighLevel-agenda (iframe). Naam en e-mail uit de omzetcheck vullen het
                             formulier voor: via ?first_name=…&email=… op de pagina-URL, of (zelfde
                             pagina) via het event omzetcheck-unlocked, zonder te herladen.
                             Bewust zonder GHL's form_embed.js: dat script verbergt de iframe en laat
                             hem lui laden, waardoor hij onderaan een pagina nooit laadde (eeuwig
                             "Kalender laden…"). Een gewone iframe met vaste hoogte laadt altijd. --}}
                        @php
                            $ghlParams = array_filter([
                                'first_name' => mb_substr((string) request()->query('first_name', ''), 0, 80),
                                'email' => filter_var(request()->query('email'), FILTER_VALIDATE_EMAIL) ?: null,
                            ]);
                            $ghlSrc = $url.($ghlParams ? (str_contains($url, '?') ? '&' : '?').http_build_query($ghlParams) : '');
                        @endphp
                        <link rel="preconnect" href="https://api.leadconnectorhq.com">
                        @if ($ghlOwn)
                            {{-- Eigen kalender: geen iframe, de site toont zelf de vrije momenten (BookingController van de core). --}}
                            <x-site.sections.booking-own :calendar-id="\Webgoeroe\Core\Http\Controllers\BookingController::calendarId($content)" :section-id="$section?->id" :fields="\Webgoeroe\Core\Support\BookingForm::fields($content)" :prefill="$ghlParams" :note="$content['calendar_note'] ?? null" />
                        @elseif ($ghlPopup)
                            {{-- Pop-up: de iframe laadt pas bij het openen en heeft zijn eigen scroll
                                 binnen het venster, dus de pagina zelf blijft rustig. Andere knoppen op
                                 de pagina kunnen hem openen met window.dispatchEvent(new Event('open-booking')). --}}
                            <div x-data="{
                                    open: false,
                                    src: @js($ghlSrc),
                                    loaded: false,
                                    prefill(d) {
                                        const u = new URL(this.src, window.location.href);
                                        if (d?.first_name) u.searchParams.set('first_name', d.first_name);
                                        if (d?.email) u.searchParams.set('email', d.email);
                                        this.src = u.toString();
                                    },
                                    show() { this.open = true; document.body.classList.add('overflow-hidden'); },
                                    close() { this.open = false; document.body.classList.remove('overflow-hidden'); }
                                }"
                                @omzetcheck-unlocked.window="prefill($event.detail)"
                                @open-booking.window="show()"
                                @keydown.escape.window="open && close()"
                                class="text-center">
                                <button type="button" @click="show()"
                                        class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-300">
                                    {{ $popupLabel }}
                                </button>

                                <template x-teleport="body">
                                    <div x-show="open" x-cloak x-transition.opacity
                                         class="fixed inset-0 z-[100] flex items-center justify-center bg-slate-900/60 p-3 sm:p-6"
                                         role="dialog" aria-modal="true" aria-label="Kies een moment voor je gesprek"
                                         @click.self="close()">
                                        <div class="relative flex max-h-full w-full max-w-3xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl">
                                            <button type="button" @click="close()" aria-label="Sluiten"
                                                    class="absolute right-3 top-3 z-10 inline-flex cursor-pointer h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200">
                                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                            <div class="relative min-h-[70vh] flex-1">
                                                <div x-show="! loaded" class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                                                    <svg class="h-6 w-6 animate-spin text-slate-300" fill="none" viewBox="0 0 24 24">
                                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                                                    </svg>
                                                    <span class="text-sm font-medium text-slate-400">Kalender laden…</span>
                                                </div>
                                                <template x-if="open">
                                                    <iframe :src="src" @load="loaded = true" title="Kies een moment voor je gesprek"
                                                            class="relative h-[85vh] w-full border-0"></iframe>
                                                </template>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        @else
                        <div x-data="{
                                src: @js($ghlSrc),
                                prefill(d) {
                                    const u = new URL(this.src, window.location.href);
                                    if (d?.first_name) u.searchParams.set('first_name', d.first_name);
                                    if (d?.email) u.searchParams.set('email', d.email);
                                    this.src = u.toString();
                                },
                                // Meldt de agenda dat de boeking gelukt is, dan staat de bevestiging bovenaan
                                // de iframe en scrollen we de pagina daarheen (anders zit ze achter de header).
                                onMessage(e) {
                                    if (! /(^|\.)(leadconnectorhq\.com|msgsndr\.com)$/.test(new URL(e.origin).hostname)) return;
                                    const text = typeof e.data === 'string' ? e.data : JSON.stringify(e.data ?? '');
                                    if (/book|schedul|confirm|success/i.test(text) && this.$el.getBoundingClientRect().top < 110) {
                                        this.$el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                                    }
                                }
                            }"
                            @omzetcheck-unlocked.window="prefill($event.detail)"
                            @message.window="onMessage($event)"
                            class="relative overflow-hidden rounded-2xl bg-white px-3 shadow-sm ring-1 ring-slate-200 sm:px-8" style="min-height:{{ $height }}px; scroll-margin-top:120px;">
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                                <svg class="h-6 w-6 animate-spin text-slate-300" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                                </svg>
                                <span class="text-sm font-medium text-slate-400">Kalender laden…</span>
                            </div>
                            <iframe src="{{ $ghlSrc }}" :src="src" title="Kies een moment voor je gesprek" class="relative w-full border-0"
                                    style="min-width:320px; height:{{ $height }}px;"></iframe>
                        </div>
                        @endif
                    @elseif ($provider === 'calcom' && $calLink)
                        {{-- Cal.com inline embed --}}
                        <div id="{{ $uid }}" class="w-full overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200" style="height:{{ $height }}px;"></div>
                        <script type="text/javascript">
                            (function (C, A, L) {
                                let p = function (a, ar) { a.q.push(ar); };
                                let d = C.document;
                                C.Cal = C.Cal || function () {
                                    let cal = C.Cal; let ar = arguments;
                                    if (!cal.loaded) { cal.ns = {}; cal.q = cal.q || []; d.head.appendChild(d.createElement("script")).src = A; cal.loaded = true; }
                                    if (ar[0] === L) { const api = function () { p(api, arguments); }; const namespace = ar[1]; api.q = api.q || []; typeof namespace === "string" ? (cal.ns[namespace] = api) && p(api, ar) : p(cal, ar); return; }
                                    p(cal, ar);
                                };
                            })(window, "https://app.cal.com/embed/embed.js", "init");
                            Cal("init", { origin: "https://cal.com" });
                            Cal("inline", {
                                elementOrSelector: "#{{ $uid }}",
                                calLink: "{{ $calLink }}",
                                config: { layout: "month_view" }
                            });
                        </script>
                    @else
                        {{-- Calendly inline embed in een witte skeleton-kaart: de kaart
                             (met afgeronde hoeken) staat er meteen, de laadindicator
                             zit achter de iframe en verdwijnt zodra Calendly schildert.
                             Preconnect scheelt DNS/TLS-tijd op de trage embed. --}}
                        <link rel="preconnect" href="https://assets.calendly.com" crossorigin>
                        <link rel="preconnect" href="https://calendly.com">
                        <div class="relative overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200" style="min-height:{{ $height }}px;">
                            <div class="absolute inset-0 flex flex-col items-center justify-center gap-3">
                                <svg class="h-6 w-6 animate-spin text-slate-300" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
                                </svg>
                                <span class="text-sm font-medium text-slate-400">Kalender laden…</span>
                            </div>
                            <div
                                class="calendly-inline-widget relative w-full"
                                data-url="{{ $url }}"
                                style="min-width:320px; height:{{ $height }}px;"
                            ></div>
                        </div>
                        <script src="https://assets.calendly.com/assets/external/widget.js" async></script>
                    @endif

                    @if (filled($content['after_text'] ?? null))
                        <div class="mx-auto mt-5 max-w-3xl space-y-2 text-center text-sm text-slate-500">
                            @foreach (preg_split('/\R{2,}/', trim((string) $content['after_text'])) as $paragraph)
                                <p>{{ trim($paragraph) }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if ($privacy !== '' && $provider !== 'agenda')
                        <p class="mt-4 text-center text-sm text-slate-500">{{ $privacy }}</p>
                    @endif

        @if ($isHero)
                </div>

            </div>
        @endif

    </div>
</x-site.sections.wrapper>
