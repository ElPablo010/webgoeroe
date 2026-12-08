@props(['section' => null, 'content' => []])

{{-- Lekkencheck in de stijl van deze site. De vragen, het resultaat en de logica:
     App\Livewire\LeadCheckForm en livewire/lead-check.blade.php. --}}
@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-3xl px-6 py-20 md:py-24">
        <div class="text-center">
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
            @endif
            @if (! empty($content['heading']))
                @if ($isFirst)
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
            @endif
            @if (! empty($content['intro']))
                <div class="prose prose-lg mx-auto mt-5 max-w-2xl prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
            @endif
        </div>

        <div class="mt-10 text-left">
            @if ($section?->getKey())
                @livewire(\App\Support\LeadCheck::COMPONENT, ['sectionId' => $section->getKey()], key('lead-check-'.$section->getKey()))
            @endif
        </div>
    </div>
</x-site.sections.wrapper>
