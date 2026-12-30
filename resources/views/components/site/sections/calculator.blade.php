@props(['section' => null, 'content' => []])

@php
    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $missed   = (float) ($content['default_missed'] ?? 5);
    $value    = (float) ($content['default_value'] ?? 800);
    $rate     = (float) ($content['default_rate'] ?? 30);
    $price    = (float) ($content['monthly_price'] ?? 0);
    $missedLabel = ($content['missed_label'] ?? null) ?: 'Gemiste oproepen per week';
    $rateLabel   = ($content['rate_label'] ?? null) ?: 'Hoeveel procent van die bellers werd klant? (%)';
    $ctaHref  = \Webgoeroe\Core\Support\Url::resolveCtaHref($content, '');
    $inputCls = 'mt-2 w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-lg font-semibold text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200';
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
                missed: {{ $missed }}, value: {{ $value }}, rate: {{ $rate }}, price: {{ $price }},
                get payback() { return this.price > 0 ? this.monthly / this.price : 0 },
                get weekly() { return Math.max(0, this.missed) * Math.max(0, this.value) * Math.min(100, Math.max(0, this.rate)) / 100 },
                get monthly() { return this.weekly * 52 / 12 },
                get yearly() { return this.weekly * 52 },
                fmt(n) { return new Intl.NumberFormat('nl-BE', { style: 'currency', currency: 'EUR', maximumFractionDigits: 0 }).format(n) }
            }"
            class="grid gap-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200 md:grid-cols-2 md:p-10"
        >
            <div class="space-y-6">
                <label class="block text-sm font-semibold text-slate-800">{{ $missedLabel }}
                    <input type="number" min="0" inputmode="numeric" x-model.number="missed" class="{{ $inputCls }}">
                </label>
                <label class="block text-sm font-semibold text-slate-800">Gemiddelde waarde van een opdracht (€)
                    <input type="number" min="0" inputmode="numeric" x-model.number="value" class="{{ $inputCls }}">
                </label>
                <label class="block text-sm font-semibold text-slate-800">{{ $rateLabel }}
                    <input type="number" min="0" max="100" inputmode="numeric" x-model.number="rate" class="{{ $inputCls }}">
                </label>
            </div>

            <div class="flex flex-col justify-center rounded-2xl bg-primary-50 p-8 text-center ring-1 ring-primary-100">
                <p class="text-sm font-medium text-slate-600">Je laat ongeveer liggen per maand</p>
                <p class="mt-2 text-4xl font-extrabold tracking-tight text-primary-700 sm:text-5xl" x-text="fmt(monthly)" aria-live="polite"></p>
                <p class="mt-4 text-sm text-slate-600">Per jaar: <span class="font-semibold text-slate-900" x-text="fmt(yearly)"></span></p>

                @if ($price > 0)
                    <div class="mt-6 border-t border-primary-100 pt-6">
                        <p class="text-sm text-slate-600">Tegenover <span class="font-semibold text-slate-900" x-text="fmt(price)"></span> per maand voor onze assistent</p>
                        <p class="mt-2 text-lg font-bold text-primary-700" x-show="payback >= 1" x-text="'Dat is ' + payback.toLocaleString('nl-BE', { maximumFractionDigits: 1 }) + ' keer terugverdiend'"></p>
                        <p class="mt-2 text-sm text-slate-600" x-show="payback < 1">Levert één opdracht je meer op dan <span x-text="fmt(price)"></span>? Dan verdien je het terug met één klant per maand.</p>
                    </div>
                @endif

                @if (! empty($content['cta_label']) && $ctaHref !== '')
                    <a href="{{ $ctaHref }}"
                       class="mx-auto mt-8 inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700">{{ $content['cta_label'] }}</a>
                @endif
            </div>
        </div>

        @if (! empty($content['disclaimer']))
            <p class="mt-5 text-center text-sm text-slate-500">{{ $content['disclaimer'] }}</p>
        @endif
    </div>
</x-site.sections.wrapper>
