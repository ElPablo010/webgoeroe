@props(['section' => null, 'content' => []])

@php
    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $sectors  = collect($content['sectors'] ?? [])
        ->filter(fn ($s) => filled($s['key'] ?? null) && filled($s['label'] ?? null))
        ->map(fn ($s) => [
            'key'   => (string) $s['key'],
            'label' => (string) $s['label'],
            'average' => \App\Http\Controllers\OmzetcheckController::averageOutOfTen($s['close_rate'] ?? null),
            'value' => (float) ($s['client_value'] ?? 2000),
        ])
        ->values();
    $first    = $sectors->first();
    $config   = [
        'sectors'  => $sectors,
        'sector'   => $first['key'] ?? '',
        'visitors' => (float) ($content['default_visitors'] ?? 500),
        'leads'    => (float) ($content['default_leads'] ?? 5),
        'won'      => $first['average'] ?? 3,
        'value'    => $first['value'] ?? 2000,
        'target'   => (float) ($content['target_rate'] ?? 3),
    ];
    // Gate: eerst voornaam + e-mail, dan pas het resultaat (aan te passen per blok).
    $requireContact = (bool) ($content['require_contact'] ?? true);
    $config['unlocked'] = ! $requireContact;
    $config['endpoint'] = route('omzetcheck.store');
    $config['section'] = $section?->getKey();
    $ctaHref  = \Webgoeroe\Core\Support\Url::resolveCtaHref($content, '');
    // Nooit een knop zonder werkende bestemming: een conceptpagina of een anker dat niet (zichtbaar) op de pagina staat.
    if (($content['link_type'] ?? null) === 'page' && ! empty($content['page_id'])
        && ! \Webgoeroe\Core\Core::model('page')::query()->whereKey($content['page_id'])->where('published', true)->exists()) {
        $ctaHref = '';
    } elseif (str_starts_with($ctaHref, '#') && ! str_starts_with($ctaHref, '#form-') && $section?->sectionable) {
        $onPage = $section->sectionable->sections->contains(
            fn ($s) => empty($s->content['hidden']) && ($s->content['section_id'] ?? null) === substr($ctaHref, 1)
        );
        $ctaHref = $onPage ? $ctaHref : '';
    }
    $ctaLabel = ($content['cta_label'] ?? '') ?: 'Plan mijn gratis scan';
    $numCls   = 'w-20 sm:w-24 rounded-lg border border-slate-300 bg-white px-3 py-2 text-right text-lg font-semibold text-slate-900 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none';
    $inputCls = 'mt-2 block w-full min-w-0 rounded-xl border border-slate-300 bg-white px-4 py-3 text-lg font-semibold text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200';
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-5xl px-6 py-20 md:py-24">
        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-4 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        <div
            data-reveal
            x-data="{
                ...@js($config),
                first_name: '', email: '', phone: '', site_url: '', website: '', startedAt: Date.now(), sending: false, error: '',
                // Naam en e-mail uit de gate meegeven aan de agenda (voorinvullen).
                ctaUrl(base) {
                    // Een anker op de pagina zelf (#scan) laten we ongemoeid: een query erachter breekt de sprong.
                    if (! this.unlocked || ! this.email || base.startsWith('#')) return base;
                    const p = new URLSearchParams({ first_name: this.first_name, email: this.email });
                    return base + (base.includes('?') ? '&' : '?') + p.toString();
                },
                get current_sector() { return this.sectors.find(s => s.key === this.sector) },
                get sectorLabel() { return this.current_sector?.label ?? this.sector },
                get average() { return this.current_sector?.average ?? 3 },
                get averageValue() { return this.current_sector?.value ?? 2000 },
                // 0 aanvragen of 0 klanten: dan weet je je percentage niet (zelfde regel als OmzetcheckController).
                get usesAverage() { return Number(this.leads) <= 0 || Number(this.won) <= 0 },
                get closeRate() { return (this.usesAverage ? this.average : Math.min(10, Math.max(0, Number(this.won)))) * 10 },
                async submit() {
                    this.error = '';
                    if (! (Number.isInteger(this.won) && this.won >= 0 && this.won <= 10)) { this.error = 'Vul in hoeveel van 10 aanvragen klant worden (0 tot 10).'; return; }
                    if (! (Number(this.value) > 0)) { this.error = 'Vul de waarde van een klant in (meer dan € 0).'; return; }
                    if (! this.site_url.trim()) { this.error = 'Vul je website in.'; return; }
                    this.sending = true;
                    const tracking = window.wgTracking ? window.wgTracking.payload() : null;
                    try {
                        const r = await fetch(this.endpoint, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                            body: JSON.stringify({
                                first_name: this.first_name, email: this.email, phone: this.phone, site_url: this.site_url, website: this.website, elapsed: Date.now() - this.startedAt,
                                section: this.section, sector: this.sectorLabel, sector_key: this.sector, visitors: this.visitors, leads: this.leads,
                                won: this.won, value: this.value, target: this.target, tracking: tracking
                            })
                        });
                        if (r.ok && ! r.redirected) {
                            this.unlocked = true;
                            if (window.wgTracking) window.wgTracking.fire('Lead', tracking);
                            this.$dispatch('omzetcheck-unlocked', { first_name: this.first_name, email: this.email });
                            // De eigen agenda van de core neemt dit over (voorinvullen).
                            this.$dispatch('booking-prefill', { first_name: this.first_name, email: this.email, phone: this.phone });
                            return;
                        }
                        const j = await r.json().catch(() => ({}));
                        this.error = Object.values(j.errors ?? {}).flat()[0] ?? 'Er ging iets mis. Probeer het opnieuw.';
                    } catch (e) {
                        this.error = 'Er ging iets mis. Probeer het opnieuw.';
                    } finally { this.sending = false }
                },
                init() {
                    // ?sector=<sleutel> (Meta-ads per sector) kiest meteen die sector.
                    const fromUrl = new URLSearchParams(window.location.search).get('sector');
                    if (fromUrl && this.sectors.some(s => s.key === fromUrl)) this.pick(fromUrl);
                },
                pick(key) {
                    const s = this.sectors.find(s => s.key === key);
                    if (! s) return;
                    this.sector = s.key; this.won = s.average; this.value = s.value;
                },
                get current() { return this.visitors > 0 ? Math.max(0, this.leads) / this.visitors * 100 : 0 },
                get goal() { return this.current >= this.target ? this.current * 2 : this.target },
                get extraLeads() { return Math.max(0, this.visitors) * (this.goal - this.current) / 100 },
                get yearly() { return this.extraLeads * this.closeRate / 100 * Math.max(0, this.value) * 12 },
                fmt(n) { return new Intl.NumberFormat('nl-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(n) },
                num(n, d = 0) { return new Intl.NumberFormat('nl-BE', { maximumFractionDigits: d }).format(n) }
            }"
            class="grid gap-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 md:grid-cols-2 md:p-10"
        >
            <div class="min-w-0 space-y-6">
                @if ($sectors->isNotEmpty())
                    <label class="block min-w-0 text-sm font-semibold text-slate-800">Wat doe je?
                        <select x-model="sector" @change="pick(sector)" class="{{ $inputCls }} cursor-pointer">
                            @foreach ($sectors as $s)
                                <option value="{{ $s['key'] }}">{{ $s['label'] }}</option>
                            @endforeach
                        </select>
                    </label>
                @endif
                <div class="divide-y divide-slate-200 rounded-2xl border border-slate-200">
                    <label class="flex min-w-0 items-center justify-between gap-4 px-4 py-3">
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-slate-800">Websitebezoekers per maand</span>
                            <span class="block text-sm text-slate-500">Zie Google Analytics, of schat het</span>
                        </span>
                        <span class="flex shrink-0 items-center gap-1.5 text-sm text-slate-500">
                            <span class="w-3 text-right"></span><input type="number" min="0" inputmode="numeric" x-model.number="visitors" class="{{ $numCls }}"><span class="w-3"></span>
                        </span>
                    </label>
                    <label class="flex min-w-0 items-center justify-between gap-4 px-4 py-3">
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-slate-800">Aanvragen per maand</span>
                            <span class="block text-sm text-slate-500">Via formulier, mail of telefoon</span>
                        </span>
                        <span class="flex shrink-0 items-center gap-1.5 text-sm text-slate-500">
                            <span class="w-3 text-right"></span><input type="number" min="0" inputmode="numeric" x-model.number="leads" class="{{ $numCls }}"><span class="w-3"></span>
                        </span>
                    </label>
                    <label class="grid min-w-0 grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 px-4 py-3">
                        <span class="min-w-0 text-sm font-semibold text-slate-800">Van 10 aanvragen, hoeveel worden er klant?</span>
                        <span class="flex shrink-0 sm:row-span-2 items-center gap-1.5 text-sm text-slate-500">
                            <span class="w-3 text-right"></span><input type="number" min="0" max="10" step="1" required inputmode="numeric" x-model.number="won" class="{{ $numCls }}"><span class="w-3"></span>
                        </span>
                        <span class="col-span-2 min-w-0 text-sm text-slate-500 sm:col-span-1">Gemiddeld in jouw sector: <span x-text="average"></span>. Weet je het niet? Laat het zo staan.</span>
                    </label>
                    <label class="grid min-w-0 grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 px-4 py-3">
                        <span class="min-w-0 text-sm font-semibold text-slate-800">Waarde per klant</span>
                        <span class="flex shrink-0 sm:row-span-2 items-center gap-1.5 text-sm text-slate-500">
                            <span class="w-3 text-right">€</span><input type="number" min="1" required inputmode="numeric" x-model.number="value" class="{{ $numCls }}"><span class="w-3"></span>
                        </span>
                        <span class="col-span-2 min-w-0 text-sm text-slate-500 sm:col-span-1">Gemiddeld in jouw sector: <span class="whitespace-nowrap" x-text="fmt(averageValue)"></span></span>
                    </label>
                </div>
            </div>

            <div class="min-w-0">
            @if ($requireContact)
                <form x-show="! unlocked" @submit.prevent="submit()" class="flex h-full min-w-0 flex-col justify-center rounded-2xl bg-primary-50 p-6 ring-1 ring-primary-100 sm:p-8">
                    <p class="text-lg font-bold text-slate-900">Je resultaat is klaar</p>
                    <p class="mt-1 text-sm text-slate-600">Waar mogen we het naartoe sturen? Je ziet het meteen op het scherm en krijgt het ook per mail.</p>
                    <label class="mt-5 block min-w-0 text-sm font-semibold text-slate-800">Voornaam
                        <input type="text" x-model="first_name" required maxlength="80" autocomplete="given-name" class="{{ $inputCls }}">
                    </label>
                    <label class="mt-4 block min-w-0 text-sm font-semibold text-slate-800">E-mail
                        <input type="email" x-model="email" required maxlength="191" autocomplete="email" class="{{ $inputCls }}">
                    </label>
                    <label class="mt-4 block min-w-0 text-sm font-semibold text-slate-800">Gsm
                        <input type="tel" x-model="phone" required maxlength="30" autocomplete="tel" inputmode="tel" class="{{ $inputCls }}">
                    </label>
                    <label class="mt-4 block min-w-0 text-sm font-semibold text-slate-800">Website
                        <input type="text" x-model="site_url" aria-required="true" maxlength="255" autocomplete="url" inputmode="url" placeholder="jouwbedrijf.be" class="{{ $inputCls }}">
                    </label>
                    <input type="text" x-model="website" tabindex="-1" autocomplete="off" aria-hidden="true" class="absolute -left-[9999px] h-0 w-0 opacity-0">
                    <p x-show="error" x-text="error" class="mt-3 text-sm text-rose-600" role="alert"></p>
                    <button type="submit" :disabled="sending"
                            class="mt-6 inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60">
                        <span x-show="! sending">Toon mijn resultaat</span><span x-show="sending">Even geduld...</span>
                    </button>
                    <p class="mt-3 text-center text-sm text-slate-500">Geen spam. Afmelden kan altijd.</p>
                </form>
            @endif
            <div x-show="unlocked" @if ($requireContact) style="display:none" @endif class="flex h-full min-w-0 flex-col justify-center rounded-2xl bg-primary-50 p-6 text-center ring-1 ring-primary-100 sm:p-8">
                <p class="text-lg font-semibold text-slate-800">{{ ($content['result_intro'] ?? '') ?: 'Je loopt nu naar schatting' }}</p>
                <p class="mt-2 text-5xl font-extrabold tracking-tight text-primary-700 sm:text-6xl" x-text="fmt(yearly)" aria-live="polite"></p>
                <p class="mt-1 text-lg font-semibold text-slate-800">{{ ($content['result_period'] ?? '') ?: 'per jaar mis.' }}</p>
                @php
                    $resultText = ($content['result_text'] ?? '') ?: 'Dat komt omdat je website onderweg bezoekers verliest die klant hadden kunnen worden. In een gratis websitescan tonen we je waar het lek zit en hoe we het dichten.';
                    $resultLines = preg_split('/\R/', trim($resultText));
                @endphp
                <p class="mt-5 text-base text-slate-600">
                    @foreach ($resultLines as $line)
                        @php $parts = explode('{aantal}', $line, 2); @endphp
                        {{ $parts[0] }}@if (count($parts) > 1)<span class="font-semibold text-slate-900" x-text="num(extraLeads, 1)"></span>{{ $parts[1] }}@endif
                        @if (! $loop->last)<br>@endif
                    @endforeach
                </p>

                @if ($ctaHref !== '')
                    <a href="{{ $ctaHref }}" :href="ctaUrl(@js($ctaHref))"
                       class="mx-auto mt-8 inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700">{{ $ctaLabel }}</a>
                @endif
                <p x-show="usesAverage" class="mt-6 text-xs text-slate-500">We rekenen erop dat <span x-text="average"></span> op de 10 aanvragen bij jou klant <span x-text="average === 1 ? 'wordt' : 'worden'"></span>. Dit is het sectorgemiddelde.</p>
            </div>
            </div>
        </div>

        @if (! empty($content['disclaimer']))
            <p class="mt-5 text-center text-sm text-slate-500">{{ $content['disclaimer'] }}</p>
        @endif
    </div>
</x-site.sections.wrapper>
