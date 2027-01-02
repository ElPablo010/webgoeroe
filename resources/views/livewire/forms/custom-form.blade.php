<div>
    {{-- Formulier van Website → Formulieren, in de stijl van het contactformulier.
         Logica volgt de core (0.20+). Weergaven ($layout): inline = in de pagina;
         brief = een beknopte balk die bij verzenden het volledige formulier als
         popup opent; popup = enkel de popup (knop of link naar #form-<id>). --}}
    @if ($layout === 'inline')
        @if ($form)
            @include('livewire.forms.partials.custom-form-flow', ['context' => 'inline'])
        @elseif ($sent)
            @include('livewire.forms.partials.custom-form-success')
        @endif
    @elseif ($form)
        @if ($layout === 'brief')
            @if ($sent)
                @include('livewire.forms.partials.custom-form-success')
            @else
                @php
                    $briefFields = collect($fields)->filter(fn ($field) => $field['brief']);
                @endphp
                <form wire:submit="expand" wire:key="custom-form-{{ $form->getKey() }}-bar" class="grid items-end gap-4 sm:grid-cols-2 lg:flex lg:flex-wrap">
                    @foreach ($briefFields as $field)
                        @include('livewire.forms.partials.custom-form-field', ['id' => $form->getKey(), 'field' => $field, 'context' => 'bar'])
                    @endforeach
                    <div>
                        <button type="submit" wire:loading.attr="disabled" wire:target="expand"
                                class="cursor-pointer rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60">
                            {{ $form->brief_label ?: __('Verder') }}
                        </button>
                    </div>
                </form>
            @endif
        @endif

        <div x-data
             style="display: none;"
             x-show="$wire.open"
             x-effect="document.body.classList.toggle('overflow-hidden', $wire.open)"
             @keydown.escape.window="$wire.open = false"
             @if ($layout === 'popup') @core-form-open.window="if ($event.detail.id == {{ $form->getKey() }}) $wire.open = true" @endif
             class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-slate-900/60 p-4 backdrop-blur-sm sm:items-center"
             role="dialog" aria-modal="true" aria-label="{{ $form->name }}" data-core-form-popup="{{ $form->getKey() }}">
            <div class="relative my-8 w-full max-w-2xl rounded-2xl bg-white p-6 text-left text-slate-900 shadow-2xl ring-1 ring-slate-200 sm:p-8" @click.outside="$wire.open = false"
                 x-data="{ agendaTitle: null }" x-on:core-form-view="agendaTitle = $event.detail.title">
                <button type="button" @click="$wire.open = false" class="absolute right-4 top-4 cursor-pointer rounded-full p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-900" aria-label="{{ __('Sluiten') }}">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h2 class="mb-6 text-xl font-bold text-slate-900" :class="agendaTitle ? 'px-8 text-center' : 'pr-8'" x-text="agendaTitle || @js($form->name)">{{ $form->name }}</h2>

                @include('livewire.forms.partials.custom-form-flow', ['context' => 'modal'])
            </div>
        </div>
    @endif

    @if ($layout !== 'inline')
        @script
        <script>
            @if ($layout === 'popup' && $form)
                if (window.location.hash === '#form-{{ $form->getKey() }}') $wire.open = true;
            @endif

            // Eén keer per pagina: elke link naar #form-<id> of knop met data-core-form="<id>" opent dat formulier.
            if (! window.coreFormTriggers) {
                window.coreFormTriggers = true;
                document.addEventListener('click', (event) => {
                    const trigger = event.target.closest('a[href^="#form-"], [data-core-form]');
                    if (! trigger) return;
                    const id = trigger.dataset.coreForm || trigger.getAttribute('href').replace('#form-', '');
                    event.preventDefault();
                    window.dispatchEvent(new CustomEvent('core-form-open', { detail: { id } }));
                });
            }
        </script>
        @endscript
    @endif

    @script
    <script>
        // Knoppen als "Kies Groei" (browserevent core-form-preset) kiezen een antwoord vooraf (core 0.69).
        window.addEventListener('core-form-preset', async (event) => {
            await $wire.preset(event.detail.key, event.detail.value);
            // Livewire laat de reeds aangeraakte keuzerondjes staan: zet ze gelijk met wat de server koos.
            $wire.$el.querySelectorAll('input[type=radio], input[type=checkbox]').forEach((input) => { input.checked = input.hasAttribute('checked'); });
        });
    </script>
    @endscript
</div>
