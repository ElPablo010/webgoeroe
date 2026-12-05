{{--
    Cookie-consent banner + voorkeuren-paneel. Puur client-side (Alpine): de
    keuze wordt bewaard in een cookie `cookie_consent` (180 dagen). Toekomstige
    tracking-scripts (Google Analytics, Facebook Pixel, LinkedIn Insight Tag, …)
    checken vóór het laden `window.cookieConsent.has('analytics' | 'marketing')`,
    of luisteren naar het `cookie-consent-changed` window-event.

    Heropenen vanaf elders (bv. de "Cookie-instellingen"-link in de footer):
    window.dispatchEvent(new CustomEvent('open-cookie-preferences'))

    compact: op landingspagina's één korte regel zonder titel en icoon, zodat
    de banner half zo hoog is en het formulier niet afdekt.
--}}
@props(['compact' => false])
<div
    x-data="{
        open: false,
        detailed: false,
        prefs: { analytics: true, marketing: true },

        init() {
            const stored = this.readConsent();
            if (stored) {
                this.prefs.analytics = !! stored.analytics;
                this.prefs.marketing = !! stored.marketing;
                this.applyConsent(stored);
            } else {
                this.open = true;
            }

            window.addEventListener('open-cookie-preferences', () => {
                this.detailed = true;
                this.open = true;
            });
        },

        readConsent() {
            const match = document.cookie.match(/(?:^|; )cookie_consent=([^;]*)/);
            if (! match) return null;
            try {
                return JSON.parse(decodeURIComponent(match[1]));
            } catch (e) {
                return null;
            }
        },

        applyConsent(consent) {
            window.cookieConsent = {
                functional: true,
                analytics: !! consent.analytics,
                marketing: !! consent.marketing,
                has(category) {
                    return category === 'functional' ? true : !! this[category];
                },
            };
            window.dispatchEvent(new CustomEvent('cookie-consent-changed', { detail: window.cookieConsent }));
        },

        saveConsent(consent) {
            const value = encodeURIComponent(JSON.stringify(consent));
            const maxAge = 60 * 60 * 24 * 180; // 180 dagen
            document.cookie = `cookie_consent=${value}; max-age=${maxAge}; path=/; samesite=lax`;
            this.applyConsent(consent);
            this.open = false;
            // Pas resetten nadat de banner is uitgeschoven, anders zie je het
            // voorkeuren-paneel eerst apart wegvallen tijdens de leave-transitie.
            setTimeout(() => this.detailed = false, 300);
        },

        acceptAll() {
            this.prefs.analytics = true;
            this.prefs.marketing = true;
            this.saveConsent({ functional: true, analytics: true, marketing: true });
        },

        rejectAll() {
            this.prefs.analytics = false;
            this.prefs.marketing = false;
            this.saveConsent({ functional: true, analytics: false, marketing: false });
        },

        savePreferences() {
            this.saveConsent({ functional: true, analytics: this.prefs.analytics, marketing: this.prefs.marketing });
        },
    }"
    x-show="open"
    x-cloak
    x-transition:enter="transition-opacity ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-in duration-300"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed inset-x-0 bottom-0 z-[100] flex justify-center px-4 pb-4 sm:px-6"
    role="dialog"
    aria-modal="true"
    aria-label="Cookievoorkeuren"
>
    <div @class([
        'w-full max-w-2xl rounded-2xl bg-white shadow-2xl shadow-slate-900/20 ring-1 ring-slate-200',
        'p-4' => $compact,
        'p-6' => ! $compact,
    ])>
        @if ($compact)
        <p class="text-[15px] text-slate-600">
            We gebruiken cookies voor statistieken en advertenties.
            <a href="/cookiebeleid" class="font-semibold text-primary-700 hover:text-primary-900">Cookiebeleid</a>
        </p>
        @else
        <div class="mb-3 flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary-100 text-primary-700">
                <x-lucide-cookie class="h-4.5 w-4.5" />
            </span>
            <div>
                <div class="font-bold text-slate-900">Wij respecteren jouw privacy</div>
                <p class="mt-1 text-[15px] leading-relaxed text-slate-600">
                    We gebruiken cookies om onze site goed te laten werken en, met jouw toestemming, om bezoekersstatistieken
                    te verzamelen. Lees ons <a href="/cookiebeleid" class="font-semibold text-primary-700 hover:text-primary-900">cookiebeleid</a> voor meer info.
                </p>
            </div>
        </div>
        @endif

        <div
            {{-- Geen eigen x-transition: het paneel moet mee in-/uitfaden met de
                 banner als geheel, niet als een tweede animatie erbovenop. --}}
            x-show="detailed"
            x-cloak
            class="mt-4 space-y-3 rounded-xl border border-slate-200 bg-slate-50 p-4"
        >
            <div class="flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-slate-800">Functionele cookies</div>
                    <div class="text-sm text-slate-500">Noodzakelijk voor de werking van de website</div>
                </div>
                <span class="text-sm font-medium text-slate-500">Altijd actief</span>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-slate-800">Analytische cookies</div>
                    <div class="text-sm text-slate-500">Helpen ons begrijpen hoe bezoekers de site gebruiken</div>
                </div>
                <button
                    type="button"
                    role="switch"
                    :aria-checked="prefs.analytics"
                    @click="prefs.analytics = ! prefs.analytics"
                    class="relative h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors"
                    :class="prefs.analytics ? 'bg-primary-600' : 'bg-slate-300'"
                >
                    <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white transition-transform" :class="prefs.analytics ? 'translate-x-5' : 'translate-x-0'"></span>
                </button>
            </div>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <div class="text-sm font-semibold text-slate-800">Marketing cookies</div>
                    <div class="text-sm text-slate-500">Worden gebruikt om gepersonaliseerde advertenties te tonen</div>
                </div>
                <button
                    type="button"
                    role="switch"
                    :aria-checked="prefs.marketing"
                    @click="prefs.marketing = ! prefs.marketing"
                    class="relative h-6 w-11 shrink-0 cursor-pointer rounded-full transition-colors"
                    :class="prefs.marketing ? 'bg-primary-600' : 'bg-slate-300'"
                >
                    <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white transition-transform" :class="prefs.marketing ? 'translate-x-5' : 'translate-x-0'"></span>
                </button>
            </div>
        </div>

        <div @class(['flex flex-wrap items-center justify-between', 'mt-3 gap-2' => $compact, 'mt-4 gap-3' => ! $compact])>
            <button
                type="button"
                @click="detailed = ! detailed"
                class="flex cursor-pointer items-center gap-1 text-sm font-semibold text-slate-600 transition-colors hover:text-slate-900"
            >
                <x-lucide-chevron-up x-show="detailed" class="h-4 w-4" />
                <x-lucide-chevron-down x-show="! detailed" class="h-4 w-4" />
                <span x-text="detailed ? 'Minder' : @js($compact ? 'Voorkeuren' : 'Voorkeuren aanpassen')"></span>
            </button>

            <div class="flex flex-wrap gap-2">
                <button x-show="detailed" type="button" @click="savePreferences()" @class(["cursor-pointer rounded-full border border-slate-300 bg-white text-sm font-semibold text-slate-800 transition hover:border-slate-400", "px-4 py-1.5" => $compact, "px-5 py-2" => ! $compact])>
                    Voorkeuren opslaan
                </button>
                <button type="button" @click="rejectAll()" @class(["cursor-pointer rounded-full border border-slate-300 bg-white text-sm font-semibold text-slate-800 transition hover:border-slate-400", "px-4 py-1.5" => $compact, "px-5 py-2" => ! $compact])>
                    Weigeren
                </button>
                <button type="button" @click="acceptAll()" @class(["cursor-pointer rounded-full bg-primary-600 text-sm font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:bg-primary-700", "px-4 py-1.5" => $compact, "px-5 py-2" => ! $compact])>
                    Accepteren
                </button>
            </div>
        </div>
    </div>
</div>
