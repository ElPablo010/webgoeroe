@php
    /*
     * Het formulier zelf in de stijl van WebGoeroe (logica volgt core 0.20+:
     * stappen met voortgangsbalk, eigen veldsoorten). Variabelen: $form, $forms,
     * $steps, $fields, $step, $active, $context ('inline' of 'modal').
     */
    $id = $form->getKey();
    $last = max(1, count($steps)) - 1;
    // Knoptekst en belregel van het blok waarin dit formulier staat (leeg = die van het formulier zelf).
    $blockTexts = \App\Support\FormBlockTexts::for($context === 'inline' ? ($this->sectionId ?? null) : null);
    // Bij een bestelling staat het bedrag op de knop.
    $ordering = $cart && $canPay;
    $submitLabel = $blockTexts['submit_label'] ?: ($form->button_label ?: 'Versturen');
    $submitLabel = $ordering ? ($submitLabel === 'Versturen' ? 'Bestellen' : $submitLabel).' en '.\Webgoeroe\Core\Billing\Vat::money($cart['total']).' betalen' : $submitLabel;
    $side = $cart && $cartSide && $context === 'inline';
    $visible = collect($fields)->filter(fn ($field) => count($steps) === 0 || (int) $field['step'] === $step + 1);
@endphp

@if ($forms->count() > 1)
    <div class="mb-6 grid grid-cols-2 gap-1 rounded-full border border-slate-200 bg-slate-100 p-1" role="tablist">
        @foreach ($forms as $index => $tab)
            <button type="button" role="tab" wire:click="show({{ $index }})" aria-selected="{{ $index === $active ? 'true' : 'false' }}"
                    class="cursor-pointer rounded-full px-4 py-2.5 text-sm font-semibold transition-colors {{ $index === $active ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                {{ $tab->tab_label ?: $tab->name }}
            </button>
        @endforeach
    </div>
@endif

@if ($cart)
    {{-- Winkelmandje: links van de gegevens in een breed blok ("Onder de tekst"), anders erboven. --}}
    <div class="{{ $side ? 'grid gap-6 lg:grid-cols-5 lg:items-start' : 'space-y-6' }}">
    <div class="{{ $side ? 'lg:sticky lg:top-28 lg:col-span-2' : '' }}" wire:key="cart-{{ $id }}-{{ $context }}">
        @include('livewire.forms.partials.custom-form-cart')
    </div>
    <div class="{{ $side ? 'rounded-3xl bg-white p-6 text-slate-900 shadow-sm ring-1 ring-slate-200 sm:p-8 lg:col-span-3' : '' }}">
@endif

{{-- Bij een bestelling gaat de advertentieherkomst mee (trackinghaakje van de core), voor de aankoop in Meta. --}}
<form @if ($paying) x-data wire:submit="submit(window.coreLeadTracking ? window.coreLeadTracking.payload() : null)" @else wire:submit="submit" @endif wire:key="custom-form-{{ $id }}-{{ $context }}" class="grid gap-4 sm:grid-cols-2">
    @if (count($steps) > 1)
        <div class="scroll-mt-24 sm:col-span-2" data-core-form-progress>
            <p class="mb-2 text-sm font-medium text-slate-700">
                {{ __('Stap :current van :total', ['current' => $step + 1, 'total' => count($steps)]) }}
                @if (filled($steps[$step]['title'] ?? null))<span class="text-slate-500">{{ $steps[$step]['title'] }}</span>@endif
            </p>
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-slate-200" role="progressbar" aria-valuemin="1" aria-valuemax="{{ count($steps) }}" aria-valuenow="{{ $step + 1 }}">
                <div class="h-full rounded-full bg-primary-600" style="width: {{ round((($step + 1) / count($steps)) * 100) }}%"></div>
            </div>
        </div>
    @endif

    {{-- Honeypot --}}
    <div class="hidden" aria-hidden="true">
        <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
    </div>

    @foreach ($visible as $field)
        @include('livewire.forms.partials.custom-form-field', ['id' => $id, 'field' => $field, 'context' => $context])
    @endforeach

    <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
        @if ($step > 0)
            <button type="button" wire:click="back" class="order-1 w-full cursor-pointer rounded-full sm:order-none sm:w-auto border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400">
                {{ __('Vorige') }}
            </button>
        @endif

        <button type="submit" wire:loading.attr="disabled" wire:target="submit,next"
                class="relative inline-flex {{ $blockTexts['call_phone'] && ! $talk ? 'flex-[1_1_220px]' : ($step > 0 ? 'w-full sm:w-auto sm:flex-1' : 'flex-1') }} cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60">
            @if ($step < $last)
                <span>{{ __('Volgende') }}</span>
            @else
                <x-core::busy-spinner target="submit" />
                <span>{{ $submitLabel }}</span>
            @endif
        </button>
        @if ($talk)
            {{-- Overleggen en bellen samen in één regel onder de knop (openTalk() staat in custom-form-flow). --}}
            <p class="order-2 mt-2 w-full text-center text-[15px] text-slate-600">
                <button type="button" x-on:click="openTalk()" class="cursor-pointer font-semibold text-primary-700 underline underline-offset-2 hover:text-primary-900">{{ \Webgoeroe\Core\Support\FormAgenda::TALK_LABEL }}</button>
                @if ($blockTexts['call_phone'])
                    Of bel <a href="{{ \App\Support\Phone::telHref($blockTexts['call_phone']) }}" class="cursor-pointer whitespace-nowrap font-semibold text-primary-700 hover:text-primary-900">{{ $blockTexts['call_phone'] }}</a>
                @endif
            </p>
        @elseif ($blockTexts['call_phone'])
            <a href="{{ \App\Support\Phone::telHref($blockTexts['call_phone']) }}" class="text-[15px] font-semibold text-primary-700 underline underline-offset-4 hover:text-primary-900">
                {{ $blockTexts['call_label'] ?: 'Liever eerst even bellen?' }}
                <span class="block text-sm font-medium text-slate-600">{{ $blockTexts['call_phone'] }}</span>
            </a>
        @endif
    </div>
</form>
@if ($cart)
    </div>
    </div>
@endif
