@php
    use Webgoeroe\Core\Billing\Vat;

    $input  = 'w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200';
    $button = 'inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-center text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60';
    $card   = 'rounded-3xl bg-white p-6 text-slate-900 shadow-sm ring-1 ring-slate-200 sm:p-8';
    $euro   = fn (int $cents): string => '€'.preg_replace('/,00$/', '', number_format($cents / 100, 2, ',', '.'));
    $phone  = trim((string) ($content['phone'] ?? ''));
    $terms  = trim((string) ($content['terms_label'] ?? ''));

    $messages = [
        'paid'     => ['Bedankt, je bestelling is rond', ($content['thanks_text'] ?? null) ?: 'We bellen je om alles door te nemen en gaan dan aan de slag.'],
        'open'     => ['Je betaling is nog niet binnen', 'Net betaald? Dan krijg je een mail zodra ze binnen is. Nog niet betaald? Ga dan verder waar je gebleven was.'],
        'received' => ['We hebben je bestelling', 'Je hebt nog niets betaald. We bellen je om ze samen af te ronden.'],
        'callback' => ['We bellen je', 'Je zit nergens aan vast. We bellen je om je vragen te beantwoorden.'],
    ];

    $talkLabel = trim((string) ($content['talk_label'] ?? '')) ?: \App\Support\PackageBooking::TALK_LABEL;

    if ($onboarding) {
        $messages['paid'][1] = ($content['thanks_text'] ?? null) ?: 'Kies nu je moment voor het onboarding-gesprek. Daarna gaan wij aan de slag.';
    }

    // [veld, label, type, autocomplete, breedte, ook bij "bel mij eerst"]
    $fields = [
        ['first_name', 'Voornaam', 'text', 'given-name', 'sm:col-span-3', true],
        ['last_name', 'Achternaam', 'text', 'family-name', 'sm:col-span-3', false],
        ['phone', 'Gsm', 'tel', 'tel', 'sm:col-span-3', true],
        ['email', 'E-mail', 'email', 'email', 'sm:col-span-3', false],
        ['company', 'Bedrijfsnaam', 'text', 'organization', 'sm:col-span-3', false],
        ['vat_number', 'Ondernemingsnummer', 'text', 'off', 'sm:col-span-3', false],
        ['street', 'Straat en nummer', 'text', 'street-address', 'sm:col-span-6', false],
        ['postal_code', 'Postcode', 'text', 'postal-code', 'sm:col-span-2', false],
        ['city', 'Gemeente', 'text', 'address-level2', 'sm:col-span-4', false],
    ];
@endphp
<div>
    @if (isset($messages[$state]))
        <div class="{{ $card }} mx-auto max-w-2xl text-center" role="status" x-data x-init="$el.scrollIntoView({ block: 'center' })">
            <p class="text-2xl font-extrabold text-primary-700">{{ $messages[$state][0] }}</p>
            <p class="mt-3 leading-relaxed text-slate-600">{{ $messages[$state][1] }}</p>
            @if ($checkoutUrl)
                <a href="{{ $checkoutUrl }}" class="{{ $button }} mt-6 sm:w-auto">Verder naar betalen</a>
            @endif
        </div>
        @if ($onboarding)
            <div class="mt-6" wire:ignore>
                <x-dynamic-component :component="\Webgoeroe\Core\Support\Views::section('booking-agenda')" step-tag="h3"
                    :fields="$onboarding['fields']" :methods="$onboarding['methods']" :context="$onboarding['context']" />
            </div>
        @endif
    @elseif ($base === null)
        <p class="text-center text-sm text-slate-500">Dit blok heeft nog geen pakket met een prijs.</p>
    @else
        {{-- `talk`: het gesprek vooraf in plaats van de bestelling. De knop onder de prijzen opent het met hetzelfde event. --}}
        <div x-data="{ talk: false }" x-on:package-talk.window="talk = @js((bool) $talk)" x-on:core-form-preset.window="talk = false" x-on:package-order.window="talk = false">
        @if ($talk)
            <div x-show="talk" x-cloak>
                <div class="mb-6 text-center">
                    <p class="text-xl font-bold text-slate-900">Eerst even overleggen</p>
                    <p class="mt-1 text-slate-600">Kies een moment dat jou past. Je zit nergens aan vast.</p>
                </div>
                <div wire:ignore>
                <x-dynamic-component :component="\Webgoeroe\Core\Support\Views::section('booking-agenda')" step-tag="h3"
                    :fields="$talk['fields']" :methods="$talk['methods']" :context="$talk['context']" />
                </div>
                <p class="mt-5 text-center text-sm"><button type="button" x-on:click="talk = false" class="cursor-pointer font-semibold text-primary-700 underline underline-offset-2 hover:text-primary-900">Toch meteen bestellen</button></p>
            </div>
        @endif
        <form x-show="! talk" x-data="{
                f: @js([...array_fill_keys(\App\Livewire\PackageOrderForm::FIELDS, ''), 'addon' => false, 'terms' => false, 'callback' => false, 'website' => '']),
                sending: false,
                async send(form) {
                    if (form.dataset.sending) return;
                    form.dataset.sending = '1';
                    this.sending = true;
                    let leaving = false;
                    const hook = window.coreLeadTracking || window.wgTracking || null;
                    const tracking = hook ? hook.payload() : null;
                    const component = window.Livewire.find(this.$root.closest('[wire\\:id]').getAttribute('wire:id'));
                    try {
                        const result = await component.call('submit', this.f, tracking);
                        if (result && result.ok && hook) hook.fire('Lead', tracking);
                        if (result && result.url) { leaving = true; window.location.assign(result.url); }
                    } finally {
                        if (! leaving) { delete form.dataset.sending; this.sending = false; }
                    }
                },
            }"
            x-on:submit.prevent="send($el)"
            x-on:core-form-preset.window="if ($event.detail && $event.detail.key === @js(\App\Support\PackageOrder::PRESET_KEY)) { f.addon = $event.detail.value !== @js($base['name']); f.callback = false }"
            class="grid gap-6 lg:grid-cols-5 lg:items-start" novalidate>

            {{-- Pakket en totaal --}}
            <div class="{{ $card }} lg:sticky lg:top-28 lg:col-span-2">
                <div class="flex items-baseline justify-between gap-4">
                    <p class="text-lg font-bold">{{ $base['name'] }}</p>
                    <p class="whitespace-nowrap font-semibold">{{ $euro($base['excl']) }} <span class="text-sm font-normal text-slate-500">/maand</span></p>
                </div>

                @if ($full)
                    <label class="mt-5 flex cursor-pointer gap-3 rounded-xl border border-slate-300 bg-white p-4 transition hover:border-slate-400 has-[:checked]:border-primary-600 has-[:checked]:bg-primary-50">
                        <input type="checkbox" x-model="f.addon" class="mt-1 h-4 w-4 shrink-0 cursor-pointer rounded accent-primary-600">
                        <span>
                            <span class="font-semibold">{{ $content['addon_name'] }}</span>
                            <span class="whitespace-nowrap text-sm text-slate-500">+ {{ $euro($full['excl'] - $base['excl']) }} /maand</span>
                            @if (filled($content['addon_text'] ?? null))
                                <span class="mt-1 block text-sm leading-relaxed text-slate-600">{{ $content['addon_text'] }}</span>
                            @endif
                        </span>
                    </label>
                @endif

                @foreach (array_filter([[$base, '! f.addon'], $full ? [$full, 'f.addon'] : null]) as [$plan, $when])
                    <dl class="mt-6 space-y-2 border-t border-slate-200 pt-5 text-[15px]" x-show="{{ $when }}" @if ($plan['addon']) x-cloak @endif>
                        <div class="flex justify-between text-slate-600"><dt>Per maand excl. btw</dt><dd>{{ Vat::money($plan['excl']) }}</dd></div>
                        <div class="flex justify-between text-slate-600"><dt>Btw 21%</dt><dd>{{ Vat::money($plan['vat']) }}</dd></div>
                        <div class="flex justify-between text-lg font-extrabold"><dt>{{ $canPay ? 'Nu te betalen' : 'Per maand' }}</dt><dd>{{ Vat::money($plan['total']) }}</dd></div>
                    </dl>
                @endforeach

                <p class="mt-4 text-sm leading-relaxed text-slate-500">
                    @if ($canPay) Je betaalt nu je eerste maand. Daarna gaat hetzelfde bedrag elke maand automatisch van je rekening. @endif
                    Geen contractduur, maandelijks opzegbaar.
                </p>
            </div>

            {{-- Gegevens --}}
            <div class="{{ $card }} lg:col-span-3">
                @if ($state === 'failed')
                    <p class="mb-6 rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700" role="alert" x-init="$el.scrollIntoView({ block: 'center' })">Je betaling is niet gelukt. Er is niets aangerekend. Probeer het gerust opnieuw.</p>
                @endif

                <div class="hidden" aria-hidden="true">
                    <label>Laat dit veld leeg <input type="text" x-model="f.website" tabindex="-1" autocomplete="off"></label>
                </div>

                <div class="grid gap-4 sm:grid-cols-6">
                    @foreach ($fields as [$key, $label, $type, $autocomplete, $width, $always])
                        <div class="{{ $width }}" @unless ($always) x-show="! f.callback" @endunless>
                            <label for="po-{{ $key }}-{{ $sectionId }}" class="mb-1 block text-sm font-semibold text-slate-800">{{ $label }}</label>
                            <input id="po-{{ $key }}-{{ $sectionId }}" type="{{ $type }}" x-model="f.{{ $key }}" autocomplete="{{ $autocomplete }}"
                                   @if ($key === 'vat_number') placeholder="0123.456.789" @endif @if ($key === 'postal_code') inputmode="numeric" @endif
                                   @error($key) aria-invalid="true" aria-describedby="po-{{ $key }}-{{ $sectionId }}-error" @enderror class="{{ $input }}">
                            @error($key) <p id="po-{{ $key }}-{{ $sectionId }}-error" class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>

                @if ($terms !== '')
                    <div class="mt-5" x-show="! f.callback">
                        <label class="flex cursor-pointer gap-3 text-sm leading-relaxed text-slate-700">
                            <input type="checkbox" x-model="f.terms" class="mt-1 h-4 w-4 shrink-0 cursor-pointer rounded accent-primary-600">
                            <span>Ik ga akkoord met de <a href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($content, '#') }}" target="_blank" rel="noopener" class="cursor-pointer font-semibold text-primary-700 underline underline-offset-2">{{ $terms }}</a>{{ $canPay ? ' en met de maandelijkse inning' : '' }}.</span>
                        </label>
                        @error('terms') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                @endif

                @error('form') <p class="mt-5 rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700" role="alert">{{ $message }}</p> @enderror

                <button type="submit" :disabled="sending" class="{{ $button }} mt-6">
                    <span x-show="! sending && ! f.callback">{{ $canPay ? 'Bestellen en betalen' : 'Bestelling versturen' }}</span>
                    <span x-show="! sending && f.callback" x-cloak>Bel mij</span>
                    <span x-show="sending" x-cloak>Even geduld…</span>
                </button>

                <p class="mt-5 text-center text-sm text-slate-600">
                    @if ($talk)
                        <button type="button" x-on:click="talk = true" class="cursor-pointer font-semibold text-primary-700 underline underline-offset-2 hover:text-primary-900">{{ $talkLabel }}</button>
                    @else
                    <button type="button" x-on:click="f.callback = ! f.callback" class="cursor-pointer font-semibold text-primary-700 underline underline-offset-2 hover:text-primary-900">
                        <span x-show="! f.callback">Eerst een vraag? Laat je bellen</span>
                        <span x-show="f.callback" x-cloak>Toch meteen bestellen</span>
                    </button>
                    @endif
                    @if ($phone !== '')
                        {{ $talk ? 'Of bel' : 'of bel zelf' }} <a href="{{ \App\Support\Phone::telHref($phone) }}" class="cursor-pointer whitespace-nowrap font-semibold text-primary-700 hover:text-primary-900">{{ $phone }}</a>
                    @endif
                </p>
            </div>
        </form>
        </div>
    @endif
</div>
