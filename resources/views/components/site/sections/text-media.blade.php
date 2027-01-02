@props(['section' => null, 'content' => []])

@php
    $bg        = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst   = $content['is_first'] ?? false;
    $mediaType = $content['media_type'] ?? 'image';
    $mediaSide = $content['media_side'] ?? 'right';
    $ctas      = $content['ctas'] ?? [];
    $textOrder  = $mediaSide === 'left' ? 'md:order-2' : 'md:order-1';
    $mediaOrder = $mediaSide === 'left' ? 'md:order-1' : 'md:order-2';

    // Normaliseer media-URLs: voeg /storage/ toe als de opgeslagen waarde
    // enkel een pad is (zonder leading slash of protocol) — veiligheidsnet
    // voor het geval de URL niet correct werd opgeslagen via de admin.
    $normUrl = function (?string $url): ?string {
        if (blank($url)) return null;
        if (str_starts_with($url, '/') || str_starts_with($url, 'http')) return $url;
        return '/storage/' . $url;
    };

    $mediaSrc = $normUrl($content['media']['src'] ?? null);
    // Eén afbeelding: op desktop volgt ze exact de hoogte van de tekstkolom
    // (absoluut in haar kolom), zodat een hoge foto het blok niet uitrekt.
    $singleImage = $mediaType !== 'video' && $mediaType !== 'images' && filled($mediaSrc);
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-24{{ $singleImage ? ' md:items-stretch' : '' }}">

        {{-- Tekst --}}
        <div class="{{ $textOrder }}{{ $singleImage ? ' md:self-center' : '' }}">
            @if (! empty($content['eyebrow']))
                <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
            @endif
            @if (! empty($content['heading']))
                @if ($isFirst)
                    <h1 class="mb-8 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
            @endif
            @if (! empty($content['intro']))
                <div class="prose prose-lg mt-5 max-w-none prose-p:leading-relaxed prose-p:text-slate-600{{ ! empty($content['list_checks']) ? ' ks-checks' : '' }}">{!! $content['intro'] !!}</div>
            @endif
            @if (! empty($ctas))
                <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                    @foreach ($ctas as $cta)
                        @php
                            $btnClass = match ($cta['variant'] ?? 'primary') {
                                'secondary', 'ghost' => 'border border-slate-300 bg-white text-slate-800 hover:border-slate-400',
                                default => 'bg-primary-600 text-white shadow-lg shadow-primary-600/25 hover:bg-primary-700',
                            };
                        @endphp
                        <a
                            href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center px-7 py-3.5 text-[15px] font-semibold transition hover:-translate-y-0.5 {{ $btnClass }}"
                        >{{ $cta['label'] ?? '' }}</a>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Media --}}
        <div class="{{ $mediaOrder }}{{ $singleImage ? ' relative md:min-h-[18rem]' : '' }}">
            @if ($mediaType === 'video' && ! empty($content['video_url']))
                @php
                    preg_match('/(?:youtu\.be\/|youtube\.com(?:\/embed\/|\/v\/|\/watch\?v=|\/watch\?.+&v=))([\w-]+)/', $content['video_url'], $m);
                    $ytId = $m[1] ?? null;
                @endphp
                @if ($ytId)
                    <div class="aspect-video overflow-hidden rounded-2xl shadow-lg">
                        <iframe
                            src="https://www.youtube.com/embed/{{ $ytId }}"
                            class="h-full w-full"
                            frameborder="0"
                            allowfullscreen
                            loading="lazy"
                        ></iframe>
                    </div>
                @else
                    <video src="{{ $content['video_url'] }}" controls class="w-full rounded-2xl shadow-lg" loading="lazy"></video>
                @endif
            @elseif ($mediaType === 'images')
                <div class="grid grid-cols-2 gap-3">
                    @foreach ($content['images'] ?? [] as $img)
                        @php $imgSrc = $normUrl($img['src'] ?? null); @endphp
                        @if ($imgSrc)
                            <picture>
                                <source srcset="{{ $imgSrc }}" type="image/webp">
                                <img src="{{ $imgSrc }}" alt="{{ $img['alt'] ?? '' }}" class="w-full rounded-xl object-cover" loading="lazy">
                            </picture>
                        @endif
                    @endforeach
                </div>
            @elseif ($mediaSrc)
                <picture class="block md:absolute md:inset-0 md:h-full md:w-full">
                    <source srcset="{{ $mediaSrc }}" type="image/webp">
                    <img
                        src="{{ $mediaSrc }}"
                        alt="{{ $content['media']['alt'] ?? '' }}"
                        class="w-full rounded-2xl object-cover shadow-lg md:h-full"
                        loading="lazy"
                    >
                </picture>
                @if (! empty($content['zoom']))
                    <x-site.partials.zoom-button :src="$mediaSrc" :alt="$content['media']['alt'] ?? ''" />
                @endif
            @else
                <div class="aspect-video w-full rounded-2xl bg-slate-100"></div>
            @endif
        </div>
    </div>
</x-site.sections.wrapper>
