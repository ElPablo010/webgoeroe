@props(['section' => null, 'content' => []])

@php
    $bg    = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $image = $content['image'] ?? [];
    $src   = is_array($image) ? ($image['src'] ?? null) : $image;
@endphp

<x-site.sections.wrapper :content="$content" class="ks-proof {{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        <div class="ks-proofhead">
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
            @endif
            <h2 class="text-balance text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] ?? '' }}</h2>
            @if (! empty($content['intro']))<div class="ks-proofintro">{!! $content['intro'] !!}</div>@endif
        </div>
        @if (! empty($content['quote']))
            <figure class="ks-case {{ $src ? '' : 'ks-noimg' }}" data-reveal>
                @if ($src)
                    <img src="{{ $src }}" alt="{{ (is_array($image) ? ($image['alt'] ?? '') : '') ?: 'Website van '.($content['name'] ?? '') }}" loading="lazy">
                @endif
                <div>
                    <blockquote>"{{ $content['quote'] }}"</blockquote>
                    <figcaption><strong>{{ $content['name'] ?? '' }}</strong>{{ $content['role'] ?? '' }}</figcaption>
                </div>
            </figure>
        @endif
        @if (! empty($content['second_quote']))
            <figure class="ks-quote">
                <blockquote>"{{ $content['second_quote'] }}"</blockquote>
                <figcaption><strong>{{ $content['second_name'] ?? '' }}</strong>{{ $content['second_role'] ?? '' }}</figcaption>
            </figure>
        @endif
    </div>
</x-site.sections.wrapper>
