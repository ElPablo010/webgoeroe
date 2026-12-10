@props([
    'content' => [],
    'class' => '',
    // Zelfde achtergrond als het vorige blok: bovenmarge weg, anders stapelen
    // twee paddings zich op (zie .wg-same-bg in app.css). Een blok dat dit zelf
    // regelt (cta) zet tighten op false.
    'tighten' => true,
])

@php
    $sectionId = $content['section_id'] ?? null;
    $sameBg = $tighten && ! empty($content['same_bg_as_previous']);
@endphp

<section
    @if (! empty($sectionId)) id="{{ $sectionId }}" @endif
    {{ $attributes->class([$class, 'wg-same-bg' => $sameBg]) }}
>
    {{ $slot }}
</section>
