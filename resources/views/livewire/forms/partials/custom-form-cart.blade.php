@php
    use Webgoeroe\Core\Billing\Vat;

    /* Winkelmandje (core 0.142): $cart uit FormCheckout::plan(), $canPay = er kan nu online betaald worden. */
    $rates = collect($cart['lines'])->pluck('rate')->unique();
    $setup = $cart['setup_excl'] > 0;
    $totalLabel = $canPay ? 'Nu te betalen' : ($cart['monthly'] && ! $setup ? 'Per maand' : 'Totaal');
@endphp
<div class="rounded-3xl bg-white p-6 text-slate-900 shadow-sm ring-1 ring-slate-200 sm:p-8" data-core-form-cart>
    <p class="text-lg font-bold">Je bestelling</p>
    <ul class="mt-4 space-y-2">
        @foreach ($cart['lines'] as $line)
            <li class="flex items-baseline justify-between gap-4">
                <span class="min-w-0"><span class="block font-semibold">{{ $line['label'] }}</span>@if ($line['name'] !== $line['label'])<span class="block text-sm text-slate-500">{{ $line['name'] }}</span>@endif</span>
                <span class="whitespace-nowrap font-semibold">{{ Vat::money($line['excl']) }}@if ($cart['monthly'])<span class="text-sm font-normal text-slate-500"> /maand</span>@endif</span>
            </li>
            @if ($line['setup'] > 0)
                <li class="flex items-baseline justify-between gap-4 text-slate-600"><span>{{ $line['label'] }}: opstartkost (eenmalig)</span><span class="whitespace-nowrap">{{ Vat::money($line['setup']) }}</span></li>
            @endif
        @endforeach
    </ul>
    <dl class="mt-5 space-y-2 border-t border-slate-200 pt-5 text-[15px]" aria-live="polite">
        <div class="flex justify-between gap-4 text-slate-600"><dt>{{ $cart['monthly'] && ! $setup ? 'Per maand excl. btw' : 'Excl. btw' }}</dt><dd>{{ Vat::money($cart['excl'] + $cart['setup_excl']) }}</dd></div>
        <div class="flex justify-between gap-4 text-slate-600"><dt>Btw{{ $rates->count() === 1 ? ' '.str_replace(' ', '', Vat::label($rates->first())) : '' }}</dt><dd>{{ Vat::money($cart['vat'] + $cart['setup_vat']) }}</dd></div>
        <div class="flex justify-between gap-4 text-lg font-extrabold"><dt>{{ $totalLabel }}</dt><dd>{{ Vat::money($cart['total']) }}</dd></div>
        @if ($cart['monthly'] && $setup)
            <div class="flex justify-between gap-4 text-slate-600"><dt>Daarna per maand</dt><dd>{{ Vat::money($cart['excl'] + $cart['vat']) }}</dd></div>
        @endif
    </dl>
    @if ($canPay && $cart['monthly'])
        {{-- 'invoice' = "Maandelijks via factuur" (core 0.143); bedragen wisselen door verbruik, dus geen "hetzelfde bedrag". --}}
        <p class="mt-4 text-sm leading-relaxed text-slate-500">
            {{ $setup ? 'Je betaalt nu je eerste maand en de opstartkost.' : 'Je betaalt nu je eerste maand.' }}
            {{ ($cart['invoice'] ?? false) ? 'Daarna krijg je elke maand een factuur, met 14 dagen om te betalen.' : 'Daarna gaat het maandbedrag elke maand automatisch van je rekening.' }}
        </p>
    @endif
</div>
