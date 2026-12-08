@php
    /*
     * Keuzes met een prijs in het lichte design (core 0.69). Tegels zoals in /voorbeeld-pakketten.
     * Variabelen: $field, $model, $inputId, $formFields (de zichtbare velden), $formAnswers.
     */
    $formFields = $formFields ?? ($fields ?? []);
    $formAnswers = $formAnswers ?? (array) (($answers ?? [])[$id ?? 0] ?? []);
    $settings = $field['settings'] ?? [];
    $multiple = (bool) ($settings['multiple'] ?? false);
    $choices = \Webgoeroe\Core\Support\FormPricing::choices($field);
    $current = $formAnswers[$field['key']] ?? null;
    $visibleAnswers = \Webgoeroe\Core\Support\FormLogic::answersOf($formFields, $formAnswers);
    $wide = count($choices) + (! $multiple && filled($settings['none_label'] ?? null) ? 1 : 0) === 3;
    $tile = 'flex cursor-pointer items-center justify-between gap-2 rounded-xl border border-slate-300 bg-white px-4 py-3 text-[15px] font-semibold text-slate-800 transition hover:border-slate-400 has-[:checked]:border-primary-600 has-[:checked]:bg-primary-50 has-[:checked]:text-primary-800 has-[:focus-visible]:ring-2 has-[:focus-visible]:ring-primary-300';
@endphp
<fieldset>
    <legend class="text-sm font-semibold text-slate-700">
        {{ $field['label'] }}
        @if (filled($settings['hint'] ?? null))<span class="font-normal text-slate-500">({{ $settings['hint'] }})</span>@endif
    </legend>
    <div class="mt-2 grid gap-2 {{ $wide ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }}">
        @if (! $multiple && filled($settings['none_label'] ?? null))
            <label class="{{ $tile }}">
                <span class="flex items-center gap-2.5"><input type="radio" name="{{ $inputId }}" value="" @checked(blank($current)) wire:model.live="{{ $model }}" class="h-4 w-4 accent-primary-600">{{ $settings['none_label'] }}</span>
            </label>
        @endif
        @foreach ($choices as $choice)
            @php $price = \Webgoeroe\Core\Support\FormPricing::tile($field, $choice, $visibleAnswers); @endphp
            <label class="{{ $tile }}">
                <span class="flex items-start gap-2.5">
                    @if ($multiple)
                        <input type="checkbox" value="{{ $choice['label'] }}" @checked(in_array($choice['label'], (array) $current, true)) wire:model.live="{{ $model }}" class="mt-1 h-4 w-4 shrink-0 rounded accent-primary-600">
                    @else
                        <input type="radio" name="{{ $inputId }}" value="{{ $choice['label'] }}" @checked($current === $choice['label']) wire:model.live="{{ $model }}" class="mt-1 h-4 w-4 shrink-0 accent-primary-600">
                    @endif
                    <span class="flex flex-col">
                        <span>{{ $choice['label'] }}</span>
                        @if ($price['text'] !== '')
                            <span class="whitespace-nowrap text-sm font-medium {{ $price['free'] ? 'text-accent-700' : 'text-slate-500' }}">{{ $price['text'] }}</span>
                        @endif
                    </span>
                </span>
            </label>
        @endforeach
    </div>
    @error($model) <p class="mt-2 rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700">{{ $message }}</p> @enderror
    @error($model.'.*') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
</fieldset>
