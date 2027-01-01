@php
    use Webgoeroe\Core\Billing\Vat;

    /* Winkelmandje (core 0.138): $cart uit FormCheckout::plan(), $canPay = er kan nu online betaald worden. */
    $rates = collect($cart['lines'])->pluck('rate')->unique();
    $totalLabel = $canPay ? 'Nu te betalen' : ($cart['monthly'] ? 'Per maand' : 'Totaal');
@endphp
<div class="rounded-3xl bg-white p-6 text-slate-900 shadow-sm ring-1 ring-slate-200 sm:p-8" data-core-form-cart>
    <p class="text-lg font-bold">Je bestelling</p>
    <ul class="mt-4 space-y-2">
        @foreach ($cart['lines'] as $line)
            <li class="flex items-baseline justify-between gap-4">
                <span class="min-w-0"><span class="block font-semibold">{{ $line['label'] }}</span>@if ($line['name'] !== $line['label'])<span class="block text-sm text-slate-500">{{ $line['name'] }}</span>@endif</span>
                <span class="whitespace-nowrap font-semibold">{{ Vat::money($line['excl']) }}@if ($cart['monthly'])<span class="text-sm font-normal text-slate-500"> /maand</span>@endif</span>
            </li>
        @endforeach
    </ul>
    <dl class="mt-5 space-y-2 border-t border-slate-200 pt-5 text-[15px]" aria-live="polite">
        <div class="flex justify-between gap-4 text-slate-600"><dt>{{ $cart['monthly'] ? 'Per maand excl. btw' : 'Excl. btw' }}</dt><dd>{{ Vat::money($cart['excl']) }}</dd></div>
        <div class="flex justify-between gap-4 text-slate-600"><dt>Btw{{ $rates->count() === 1 ? ' '.str_replace(' ', '', Vat::label($rates->first())) : '' }}</dt><dd>{{ Vat::money($cart['vat']) }}</dd></div>
        <div class="flex justify-between gap-4 text-lg font-extrabold"><dt>{{ $totalLabel }}</dt><dd>{{ Vat::money($cart['total']) }}</dd></div>
    </dl>
    @if ($canPay && $cart['monthly'])
        <p class="mt-4 text-sm leading-relaxed text-slate-500">Je betaalt nu je eerste maand. Daarna gaat hetzelfde bedrag elke maand automatisch van je rekening.</p>
    @endif
</div>
