@props(['section' => null, 'content' => []])

@php
    $bg      = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $isFirst = $content['is_first'] ?? false;

    $query = \App\Models\CaseStudy::query()
        ->where('published', true)
        ->orderByDesc('featured')
        ->orderByDesc('updated_at');

    if (! empty($content['filter_industry'])) {
        $query->where('industry', $content['filter_industry']);
    }

    if (! empty($content['filter_tags'])) {
        foreach ((array) $content['filter_tags'] as $tag) {
            $query->whereJsonContains('tags', $tag);
        }
    }

    if (! empty($content['limit'])) {
        $query->limit((int) $content['limit']);
    }

    $cases = $query->get();
    $ctas  = $content['cta'] ?? [];
@endphp

<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">

        @if (! empty($content['heading']))
            <div class="mx-auto mb-12 max-w-3xl text-center">
                @if (! empty($content['eyebrow']))
                    <x-core::eyebrow :content="$content" class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600" />
                @endif
                @if ($isFirst)
                    <h1 class="mb-8 text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">{{ $content['heading'] }}</h1>
                @else
                    <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">{{ $content['heading'] }}</h2>
                @endif
                @if (! empty($content['intro']))
                    <div class="prose prose-lg mx-auto mt-5 prose-p:leading-relaxed prose-p:text-slate-600">{!! $content['intro'] !!}</div>
                @endif
            </div>
        @endif

        @if ($cases->isNotEmpty())
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($cases as $case)
                    <a
                        href="{{ $case->publicUrl() }}"
                        class="group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-0.5 hover:shadow-lg hover:ring-primary-300"
                    >
                        @if ($case->featured)
                            <div class="absolute right-3 top-3 z-10 rounded-full bg-primary-600 px-2.5 py-0.5 text-xs font-semibold text-white">
                                Uitgelicht
                            </div>
                        @endif

                        @if ($case->cover_url)
                            <div class="aspect-video w-full overflow-hidden">
                                <picture>
                                    <source srcset="{{ $case->cover_url }}" type="image/webp">
                                    <img
                                        src="{{ $case->cover_url }}"
                                        alt="{{ $case->cover_alt ?: $case->title }}"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.02]"
                                    >
                                </picture>
                            </div>
                        @else
                            <div class="aspect-video w-full bg-primary-100"></div>
                        @endif

                        <div class="flex flex-1 flex-col p-6">
                            @if ($case->industry)
                                <div class="mb-3 inline-flex items-center gap-1.5 self-start rounded-full bg-primary-100 px-2.5 py-0.5">
                                    <span class="text-xs font-semibold tracking-wide text-primary-700">{{ $case->industry }}</span>
                                </div>
                            @endif

                            <h3 class="text-lg font-bold text-slate-900">{{ $case->title }}</h3>

                            @if ($case->client)
                                <p class="mt-0.5 text-sm text-slate-500">{{ $case->client }}</p>
                            @endif

                            @if ($case->excerpt)
                                <p class="mt-3 line-clamp-3 flex-1 leading-relaxed text-slate-600">{{ $case->excerpt }}</p>
                            @endif

                            @if (! empty($case->tags))
                                <div class="mt-4 flex flex-wrap gap-1.5">
                                    @foreach ($case->tags as $tag)
                                        <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif

                            <div class="mt-5 flex items-center gap-1.5 text-sm font-semibold text-primary-700 transition-colors group-hover:text-primary-900">
                                Lees case study
                                <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        @if (! empty($ctas))
            <div class="mt-12 flex flex-col justify-center gap-3 sm:flex-row sm:flex-wrap">
                @foreach ($ctas as $cta)
                    @php $variant = $cta['variant'] ?? 'primary'; @endphp
                    @if ($variant === 'primary')
                        <a
                            href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700"
                        >{{ $cta['label'] ?? '' }}</a>
                    @else
                        <a
                            href="{{ \Webgoeroe\Core\Support\Url::resolveCtaHref($cta) }}"
                            class="inline-flex cursor-pointer items-center justify-center gap-2 rounded-full text-center border border-slate-300 bg-white px-7 py-3.5 text-[15px] font-semibold text-slate-800 transition hover:-translate-y-0.5 hover:border-slate-400"
                        >{{ $cta['label'] ?? '' }}</a>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</x-site.sections.wrapper>
