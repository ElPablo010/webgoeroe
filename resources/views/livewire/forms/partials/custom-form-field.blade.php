@php
    /*
     * Eén veld in de stijl van WebGoeroe. Variabelen: $id (formulier), $field,
     * $context ('inline', 'bar' of 'modal': zo krijgen ids nooit een dubbel).
     */
    $model = "answers.{$id}.{$field['key']}";
    $inputId = "cf-{$id}-{$field['key']}-{$context}";
    $input = 'w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-200';
    $custom = \Webgoeroe\Core\Core::formFields()->get($field['type']);
    // Hangt een ander veld van dit antwoord af (voorwaarde), dan meteen bijwerken (core 0.69).
    $live = collect($fields ?? [])->contains(fn ($other) => ($other['show_if']['field'] ?? null) === $field['key']);
    $wire = $live ? 'wire:model.live' : 'wire:model';
    // Met een btw-nummer is de bedrijfsnaam verplicht: dan verschijnt ook het sterretje (core 0.142).
    $vatKey = ($field['target'] ?? null) === 'company' && ! $field['required']
        ? (collect($fields ?? [])->firstWhere('target', 'vat_number')['key'] ?? null)
        : null;
@endphp
<div wire:key="field-{{ $id }}-{{ $field['key'] }}-{{ $context }}" class="{{ $field['width'] === 'half' ? '' : 'sm:col-span-2' }}">
    @if ($custom && $custom::ownsLabel())
        @include($custom::view(), ['field' => $field, 'model' => $model, 'inputId' => $inputId, 'classes' => $input, 'context' => $context, 'live' => $live, 'formId' => $id, 'formFields' => $fields ?? [], 'formAnswers' => (array) ($answers[$id] ?? [])])
    @elseif ($field['type'] === 'checkboxes')
        <p class="mb-1.5 block text-sm font-semibold text-slate-800">
            {{ $field['label'] }} @if ($field['required'])<x-core::required class="text-rose-600" />@elseif ($vatKey)<x-core::required class="text-rose-600" x-show="String($wire.answers[{{ $id }}]?.['{{ $vatKey }}'] ?? '').trim() !== ''" x-cloak />@endif
        </p>
        <div class="grid gap-2 {{ count($field['options']) > 1 ? 'sm:grid-cols-2' : '' }}">
            @foreach ($field['options'] as $option)
                <label class="flex cursor-pointer items-start gap-3 rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-800 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50">
                    <input type="checkbox" value="{{ $option }}" {!! $wire !!}="{{ $model }}" class="mt-1 h-4 w-4 shrink-0 cursor-pointer rounded border-slate-300 bg-white text-primary-600 focus:ring-primary-200">
                    @if (str_contains((string) $option, ']('))
                        {{-- Een link in de keuze als [tekst](/pagina), bv. bij de algemene voorwaarden. Opent in een nieuw tabblad. --}}
                        <span class="[&_a]:font-semibold [&_a]:text-primary-700 [&_a]:underline [&_a]:underline-offset-2">{!! str_replace('<a ', '<a target="_blank" rel="noopener" ', str($option)->inlineMarkdown(['html_input' => 'escape', 'allow_unsafe_links' => false])) !!}</span>
                    @else
                        {{ $option }}
                    @endif
                </label>
            @endforeach
        </div>
    @else
        @if ($custom && $custom::hasOptions() && ! $custom::ownsLabel())
            <p class="mb-1.5 block text-sm font-semibold text-slate-800">
                {{ $field['label'] }} @if ($field['required'])<x-core::required class="text-rose-600" />@elseif ($vatKey)<x-core::required class="text-rose-600" x-show="String($wire.answers[{{ $id }}]?.['{{ $vatKey }}'] ?? '').trim() !== ''" x-cloak />@endif
            </p>
        @else
            <label for="{{ $inputId }}" class="mb-1.5 block text-sm font-semibold text-slate-800">
                {{ $field['label'] }} @if ($field['required'])<x-core::required class="text-rose-600" />@elseif ($vatKey)<x-core::required class="text-rose-600" x-show="String($wire.answers[{{ $id }}]?.['{{ $vatKey }}'] ?? '').trim() !== ''" x-cloak />@endif
            </label>
        @endif

        @if ($custom)
            @include($custom::view(), ['field' => $field, 'model' => $model, 'inputId' => $inputId, 'classes' => $input, 'context' => $context, 'live' => $live])
        @elseif ($field['type'] === 'textarea')
            <textarea id="{{ $inputId }}" rows="4" wire:model="{{ $model }}" placeholder="{{ $field['placeholder'] }}" class="{{ $input }}"></textarea>
        @elseif ($field['type'] === 'select')
            <select id="{{ $inputId }}" {!! $wire !!}="{{ $model }}" class="{{ $input }}">
                <option value="">Maak een keuze</option>
                @foreach ($field['options'] as $option)
                    <option value="{{ $option }}">{{ $option }}</option>
                @endforeach
            </select>
        @elseif ($field['type'] === 'file')
            <input id="{{ $inputId }}" type="file" multiple wire:model="{{ $model }}"
                   accept=".pdf,.jpg,.jpeg,.png,.webp,.heic,.doc,.docx,.xls,.xlsx"
                   class="block w-full cursor-pointer rounded-xl border border-dashed border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-600 file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-primary-100 file:px-4 file:py-1.5 file:text-sm file:font-semibold file:text-primary-700">
            <p class="mt-1 text-sm text-slate-500" wire:loading.remove wire:target="{{ $model }}">Pdf, foto, Word of Excel, max. 10 MB per bestand.</p>
            <p class="mt-1 text-sm text-primary-600" wire:loading wire:target="{{ $model }}">Bezig met uploaden…</p>
        @else
            {{-- Website als tekst: type="url" weigert "www.bedrijf.be" zonder https:// en blokkeert dan stil het versturen. --}}
            <input id="{{ $inputId }}" type="{{ $field['type'] === 'url' ? 'text' : $field['type'] }}" @if ($field['type'] === 'url') inputmode="url" autocomplete="url" @endif wire:model="{{ $model }}" placeholder="{{ $field['placeholder'] }}"
                   @if ($field['type'] === 'email') autocomplete="email" @elseif ($field['type'] === 'tel') autocomplete="tel" @elseif ($field['key'] === 'name') autocomplete="name" @endif
                   class="{{ $input }}">
        @endif
    @endif

    @error($model) <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    @error($model.'.*') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
</div>
