@php
    /*
     * Prijsoverzicht in het lichte design (core 0.69): Eenmalig en Per maand, met openklapbare details.
     * Variabelen: $field, $formFields (de zichtbare velden), $formAnswers.
     */
    $formFields = $formFields ?? ($fields ?? []);
    $formAnswers = $formAnswers ?? (array) (($answers ?? [])[$id ?? 0] ?? []);
    $settings = $field['settings'] ?? [];
    $sum = \Webgoeroe\Core\Support\FormPricing::calculate($formFields, $formAnswers);
    $euro = fn ($amount) => \Webgoeroe\Core\Support\FormPricing::euro($amount);
    $groups = collect($sum['month'])->groupBy('group');
    $onceLabel = $settings['once_label'] ?: 'Eenmalig';
    $monthLabel = $settings['month_label'] ?: 'Per maand';
@endphp
<div class="rounded-xl bg-primary-50 px-4 py-4 text-[15px] text-slate-700" data-core-price-summary>
    <div class="grid grid-cols-2 gap-3">
        <p class="text-sm text-slate-600">{{ $onceLabel }}<strong class="block text-xl font-extrabold tracking-tight text-slate-900" data-total="once">{{ $euro($sum['once_total']) }}</strong></p>
        <p class="text-sm text-slate-600">{{ $monthLabel }}<strong class="block text-xl font-extrabold tracking-tight text-slate-900" data-total="month">{{ $euro($sum['month_total']) }}</strong></p>
    </div>
    @if (count($sum['once']) + count($sum['month']) > 1)
        <details class="group mt-3 border-t border-primary-200 pt-3">
            <summary class="flex cursor-pointer items-center justify-between gap-3 text-sm font-semibold text-primary-700">
                <span class="group-open:hidden">Bekijk de details</span><span class="hidden group-open:inline">Verberg de details</span>
                <x-lucide-chevron-down class="h-4 w-4 transition group-open:rotate-180" />
            </summary>
            <div class="mt-3 space-y-4">
                @if ($sum['once'])
                    <div>
                        <p class="flex justify-between gap-3 text-xs font-semibold uppercase tracking-wider text-primary-700"><span>{{ $onceLabel }}</span><span>{{ $euro($sum['once_total']) }}</span></p>
                        @foreach ($sum['once'] as $line)
                            <p class="mt-1 flex justify-between gap-3 text-sm"><span>{{ $line['label'] }}</span><span>{{ $line['amount'] ? $euro($line['amount']) : 'gratis' }}</span></p>
                        @endforeach
                    </div>
                @endif
                @foreach ($groups as $group => $lines)
                    <div>
                        <p class="flex justify-between gap-3 text-xs font-semibold uppercase tracking-wider text-primary-700"><span>{{ $monthLabel }}@if (filled($group)): {{ $group }}@endif</span><span>{{ $euro($lines->sum('amount')) }}</span></p>
                        @foreach ($lines as $line)
                            <p class="mt-1 flex justify-between gap-3 text-sm"><span>{{ $line['label'] }}</span><span>{{ $line['amount'] ? $euro($line['amount']) : 'gratis' }}</span></p>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </details>
    @endif
    @if (filled($settings['note'] ?? null))<p class="mt-3 text-xs text-slate-500">{{ $settings['note'] }}</p>@endif
</div>
