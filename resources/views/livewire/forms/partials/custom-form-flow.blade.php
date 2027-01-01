@php
    /*
     * Alles rond het formulier (volgt de partial `flow` van core 0.138): de terugkeer van de betaalpagina,
     * het gesprek vooraf, het formulier en de agenda erna. Een knop elders op de pagina opent het gesprek
     * vooraf met het browserevent `form-talk`, en `form-order` keert terug naar het formulier.
     */
    $id = $form->getKey();
    $state = $paymentState ?? null;
    $link = 'cursor-pointer font-semibold text-primary-700 underline underline-offset-2 hover:text-primary-900';
    $roles = collect($fields)->mapWithKeys(fn (array $field): array => in_array($field['target'], ['name', 'first_name', 'last_name', 'email', 'phone'], true) ? [$field['target'] => $field['key']]
        : ($field['type'] === 'email' ? ['email' => $field['key']] : []))->all();
@endphp
<div x-data="{
        talk: false,
        openTalk() {
            if (! @js((bool) $talk)) return;
            const roles = @js((object) $roles), detail = {};
            for (const role in roles) { detail[role] = $wire.answers[{{ $id }}]?.[roles[role]] ?? ''; }
            this.talk = true;
            window.dispatchEvent(new CustomEvent('booking-prefill', { detail }));
        },
    }" x-on:form-talk.window="openTalk()" x-on:form-order.window="talk = false" x-on:core-form-preset.window="talk = false" wire:key="flow-{{ $id }}-{{ $context }}">
    <div x-show="! talk" wire:key="flow-main-{{ $id }}-{{ $context }}">
        @if ($state === 'open')
            <div class="mx-auto max-w-2xl rounded-3xl bg-white p-6 text-center shadow-sm ring-1 ring-slate-200 sm:p-8" role="status" x-init="$el.scrollIntoView({ block: 'center' })">
                <p class="text-2xl font-extrabold text-primary-700">Je betaling is nog niet binnen</p>
                <p class="mt-3 leading-relaxed text-slate-600">Net betaald? Dan krijg je een mail zodra ze binnen is. Nog niet betaald? Ga dan verder waar je gebleven was.</p>
                @if ($checkoutUrl)
                    <a href="{{ $checkoutUrl }}" class="mt-6 inline-flex cursor-pointer items-center justify-center rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700">Verder naar betalen</a>
                @endif
            </div>
        @elseif ($sent)
            <div class="mx-auto max-w-2xl" @if ($state === 'paid') x-init="$el.scrollIntoView({ block: 'center' })" @endif>
                @include('livewire.forms.partials.custom-form-success', ['paid' => $state === 'paid', 'booking' => (bool) $after])
            </div>
        @else
            @if ($state === 'failed')
                <p class="mb-6 rounded-xl bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-700" role="alert" x-init="$el.scrollIntoView({ block: 'center' })">Je betaling is niet gelukt. Er is niets aangerekend. Probeer het gerust opnieuw.</p>
            @endif
            @include('livewire.forms.partials.custom-form-body', ['context' => $context])
        @endif

        @if ($talk && ! $sent && $state !== 'open')
            <p class="mt-6 text-center text-[15px]"><button type="button" x-on:click="openTalk()" class="{{ $link }}">{{ \Webgoeroe\Core\Support\FormAgenda::TALK_LABEL }}</button></p>
        @endif
    </div>

    @if ($talk)
        <div x-show="talk" x-cloak style="display: none" wire:key="flow-talk-{{ $id }}-{{ $context }}">
            <div class="mb-6 text-center">
                <p class="text-xl font-bold text-slate-900">Eerst even overleggen</p>
                <p class="mt-1 text-slate-600">Kies een moment dat jou past. Je zit nergens aan vast.</p>
            </div>
            <div wire:ignore>
                <x-dynamic-component :component="$talk['view']" step-tag="h3" :fields="$talk['fields']" :context="$talk['context']" />
            </div>
            <p class="mt-5 text-center text-[15px]"><button type="button" x-on:click="talk = false" class="{{ $link }}">{{ $paying ? 'Toch meteen bestellen' : 'Terug naar het formulier' }}</button></p>
        </div>
    @endif

    {{-- Staat al (verborgen) klaar: zo is het script van de agenda geladen voor ze nodig is. --}}
    @if ($after)
        <div class="mt-6" x-show="$wire.sent" @unless ($sent) style="display: none" @endunless wire:key="flow-after-{{ $id }}-{{ $context }}">
            <div wire:ignore>
                <x-dynamic-component :component="$after['view']" step-tag="h3" :fields="$after['fields']" :context="$after['context']" />
            </div>
        </div>
    @endif
</div>
