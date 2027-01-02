@php
    /*
     * Diensten om te bestellen (core 0.142), in de stijl van WebGoeroe: naam voor de bezoeker,
     * het lijntje eronder en de prijs. Variabelen: $field, $model, $inputId.
     */
    $multiple = ! empty($field['settings']['multiple']);
    $current = array_map('strval', (array) data_get($this, $model));
    $choices = \Webgoeroe\Core\Forms\Fields\ServicesField::choices($field);
    $monthly = \Webgoeroe\Core\Support\FormCheckout::monthly($form ?? null);
@endphp
<div class="grid gap-3 {{ count($choices) === 2 ? 'sm:grid-cols-2' : '' }}" @unless ($multiple) role="radiogroup" aria-label="{{ $field['label'] }}" @endunless>
    @foreach ($choices as $choice)
        @php
            $product = $choice['product'];
            $per = $monthly ? '/maand' : ($product->recurring ? \Webgoeroe\Core\Billing\Interval::label((int) $product->interval_months) : '');
        @endphp
        <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-300 bg-white p-4 text-slate-900 transition hover:border-slate-400 has-[:checked]:border-primary-600 has-[:checked]:bg-primary-50 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary-300">
            <input type="{{ $multiple ? 'checkbox' : 'radio' }}" name="{{ $inputId }}" value="{{ $choice['id'] }}" wire:model.live="{{ $model }}"
                   @checked(in_array((string) $choice['id'], $current, true))
                   class="mt-1 h-4 w-4 shrink-0 cursor-pointer accent-primary-600">
            <span class="min-w-0">
                <span class="block font-bold">{{ $choice['label'] }}</span>
                @if (filled($choice['line']))<span class="block text-sm text-slate-500">{{ $choice['line'] }}</span>@endif
                <span class="mt-1 block font-semibold">{{ preg_replace('/,00$/', '', \Webgoeroe\Core\Billing\Vat::money((int) $product->price_excl_cents)) }} @if ($per !== '')<span class="text-sm font-normal text-slate-500">{{ $per }}</span>@endif</span>
            </span>
        </label>
    @endforeach
</div>
