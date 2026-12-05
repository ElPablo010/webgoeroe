<x-layouts.site
    :title="$seo['title']"
    :description="$seo['description']"
    :canonical="$seo['canonical']"
    :robots="$seo['robots']"
    :image="$seo['image']"
    :image-alt="$seo['imageAlt']"
    :image-width="$seo['imageWidth']"
    :image-height="$seo['imageHeight']"
    :type="$seo['type']"
    :schema="$seo['schema']"
    :page="null"
    :edit-url="route('filament.admin.resources.cases.edit', ['record' => $case])"
>
    @php $c = $case->content ?? []; @endphp

    @auth
        <a
            href="{{ route('filament.admin.resources.cases.edit', ['record' => $case, 'tab' => 'sections']) }}"
            class="fixed right-4 top-20 z-50 flex h-10 w-10 items-center justify-center rounded-full bg-primary-600 text-white shadow-lg transition hover:bg-primary-700"
            title="Bewerk deze case study"
            aria-label="Bewerk case study"
        >
            <x-lucide-square-pen class="h-4 w-4" />
        </a>
    @endauth

    {{-- ── HERO ──────────────────────────────────────────────────── --}}
    <section class="bg-white pt-10 md:pt-14">
        <div class="mx-auto max-w-4xl px-6 pb-12 pt-4">

            {{-- Terug-link --}}
            <a
                href="{{ route('case-studies.index') }}"
                class="mb-8 inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-primary-700 transition-colors hover:text-primary-900"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Alle case studies
            </a>

            {{-- Tags --}}
            @if (! empty($case->tags))
                <div class="mb-5 flex flex-wrap gap-2">
                    @foreach ($case->tags as $tag)
                        <span class="rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold text-primary-700">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- Titel --}}
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">
                {{ $case->title }}
            </h1>

            {{-- Excerpt --}}
            @if ($case->excerpt)
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600">
                    {{ $case->excerpt }}
                </p>
            @endif

            {{-- Meta-balk --}}
            @if ($case->client || $case->industry)
                <div class="mt-8 flex flex-wrap gap-6 border-t border-slate-200 pt-6 text-sm text-slate-500">
                    @if ($case->client)
                        <div>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-primary-600">Klant</span>
                            <span class="mt-0.5 block font-semibold text-slate-900">{{ $case->client }}</span>
                        </div>
                    @endif
                    @if ($case->industry)
                        <div>
                            <span class="block text-xs font-semibold uppercase tracking-wider text-primary-600">Sector</span>
                            <span class="mt-0.5 block font-semibold text-slate-900">{{ $case->industry }}</span>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Cover-afbeelding --}}
        @if ($case->cover_url)
            <div class="mx-auto max-w-5xl px-6 pb-0">
                <div class="overflow-hidden rounded-3xl bg-slate-100 shadow-sm ring-1 ring-slate-200">
                    <picture>
                        <source srcset="{{ $case->cover_url }}" type="image/webp">
                        <img
                            src="{{ $case->cover_url }}"
                            alt="{{ $case->cover_alt ?: $case->title }}"
                            class="w-full origin-center animate-image-zoom-out object-cover"
                            fetchpriority="high"
                        >
                    </picture>
                </div>
            </div>
        @endif
    </section>

    {{-- ── UITDAGING ─────────────────────────────────────────────── --}}
    @if (! empty($c['challenge']['body']))
        <section class="bg-white py-20 md:py-24">
            <div data-reveal class="mx-auto max-w-3xl px-6">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">De uitdaging</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Waar stonden we?</h2>
                <div class="prose prose-lg mt-6 max-w-none prose-p:leading-relaxed prose-p:text-slate-600">
                    {!! nl2br(e($c['challenge']['body'])) !!}
                </div>
            </div>
        </section>
    @endif

    {{-- ── PROJECTDOELEN ──────────────────────────────────────────── --}}
    @if (! empty($c['goals']))
        <section class="bg-slate-100 py-20 md:py-24">
            <div class="mx-auto max-w-3xl px-6">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">Projectdoelen</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Wat wilden we bereiken?</h2>
                <ol class="mt-8 space-y-4">
                    @foreach ($c['goals'] as $i => $goal)
                        @if (! empty($goal['text']))
                            <li data-reveal style="animation-delay: {{ min($i, 5) * 70 }}ms" class="flex items-start gap-4">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary-600 text-sm font-black text-white">
                                    {{ $i + 1 }}
                                </span>
                                <span class="pt-1.5 text-base leading-relaxed text-slate-700">{{ $goal['text'] }}</span>
                            </li>
                        @endif
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    {{-- ── AANPAK ─────────────────────────────────────────────────── --}}
    @if (! empty($c['approach']['steps']))
        <section class="bg-white py-20 md:py-24">
            <div class="mx-auto max-w-3xl px-6">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">Onze aanpak</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Hoe hebben we dit aangepakt?</h2>
                <div class="mt-10 space-y-10">
                    @foreach ($c['approach']['steps'] as $index => $step)
                        @if (! empty($step['title']))
                            <div data-reveal style="animation-delay: {{ min($index, 5) * 90 }}ms" class="relative pl-8">
                                <div class="absolute left-0 top-1.5 h-3 w-3 rounded-full bg-primary-600 ring-4 ring-primary-100"></div>
                                @if (! $loop->last)
                                    <div class="absolute left-[5px] top-5 h-full w-px bg-slate-200"></div>
                                @endif
                                <h3 class="text-lg font-bold text-slate-900">{{ $step['title'] }}</h3>
                                @if (! empty($step['body']))
                                    <p class="mt-2 leading-relaxed text-slate-600">{{ $step['body'] }}</p>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ── OPLOSSING ──────────────────────────────────────────────── --}}
    @if (! empty($c['solution']['body']))
        <section class="bg-slate-100 py-20 md:py-24">
            <div data-reveal class="mx-auto max-w-3xl px-6">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">De oplossing</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Wat hebben we gebouwd?</h2>
                <div class="prose prose-lg mt-6 max-w-none prose-p:leading-relaxed prose-p:text-slate-600">
                    {!! nl2br(e($c['solution']['body'])) !!}
                </div>

                @if (! empty($c['solution']['image_url']))
                    <div data-reveal-scale class="mt-10 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
                        <picture>
                            <source srcset="{{ $c['solution']['image_url'] }}" type="image/webp">
                            <img
                                src="{{ $c['solution']['image_url'] }}"
                                alt="{{ $c['solution']['image_alt'] ?? '' }}"
                                class="w-full"
                                loading="lazy"
                            >
                        </picture>
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ── RESULTAAT ──────────────────────────────────────────────── --}}
    @if (! empty($c['results']['metrics']) || ! empty($c['results']['intro']))
        <section class="bg-white py-20 md:py-24">
            <div class="mx-auto max-w-3xl px-6">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">Het resultaat</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Wat heeft het opgeleverd?</h2>

                @if (! empty($c['results']['intro']))
                    <p class="mt-5 text-lg leading-relaxed text-slate-600">{{ $c['results']['intro'] }}</p>
                @endif

                @if (! empty($c['results']['metrics']))
                    <div class="mt-10 grid gap-4 {{ count($c['results']['metrics']) === 3 ? 'grid-cols-1 sm:grid-cols-3' : 'grid-cols-2 sm:grid-cols-2' }}">
                        @foreach ($c['results']['metrics'] as $index => $metric)
                            @if (! empty($metric['label']) && ! empty($metric['value']))
                                <div data-reveal style="animation-delay: {{ min($index, 5) * 80 }}ms" class="min-w-0 rounded-2xl bg-white p-4 sm:p-6 shadow-sm ring-1 ring-slate-200">
                                    <div data-count-up class="break-words text-2xl font-extrabold tracking-tight text-primary-700 sm:text-4xl">{{ $metric['value'] }}</div>
                                    <div class="mt-1 text-sm text-slate-500">{{ $metric['label'] }}</div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    @endif

    {{-- ── GETUIGENIS ─────────────────────────────────────────────── --}}
    @if (! empty($c['testimonial']['quote']))
        <section class="bg-slate-100 py-20 md:py-24">
            <div data-reveal-scale class="mx-auto max-w-3xl px-6">
                <figure class="rounded-3xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200 md:p-12">
                    <svg class="mx-auto mb-6 h-10 w-10 text-primary-200" fill="currentColor" viewBox="0 0 32 32">
                        <path d="M9.352 4C4.456 7.456 1 13.12 1 19.36c0 5.088 3.072 8.064 6.624 8.064 3.36 0 5.856-2.688 5.856-5.856 0-3.168-2.208-5.472-5.088-5.472-.576 0-1.344.096-1.536.192.48-3.264 3.552-7.104 6.624-9.024L9.352 4zm16.512 0c-4.8 3.456-8.256 9.12-8.256 15.36 0 5.088 3.072 8.064 6.624 8.064 3.264 0 5.856-2.688 5.856-5.856 0-3.168-2.304-5.472-5.184-5.472-.576 0-1.248.096-1.44.192.48-3.264 3.456-7.104 6.528-9.024L25.864 4z"/>
                    </svg>
                    <blockquote class="text-xl font-medium leading-relaxed text-slate-900 md:text-2xl">
                        "{{ $c['testimonial']['quote'] }}"
                    </blockquote>
                    <div class="mt-8 flex items-center justify-center gap-4">
                        @if (! empty($c['testimonial']['avatar_url']))
                            <picture>
                                <source srcset="{{ $c['testimonial']['avatar_url'] }}" type="image/webp">
                                <img
                                    src="{{ $c['testimonial']['avatar_url'] }}"
                                    alt="{{ $c['testimonial']['name'] ?? '' }}"
                                    class="h-12 w-12 rounded-full object-cover ring-2 ring-slate-200"
                                    loading="lazy"
                                >
                            </picture>
                        @endif
                        <div class="text-left">
                            @if (! empty($c['testimonial']['name']))
                                <div class="font-semibold text-slate-900">{{ $c['testimonial']['name'] }}</div>
                            @endif
                            @if (! empty($c['testimonial']['role']))
                                <div class="text-sm text-slate-500">{{ $c['testimonial']['role'] }}</div>
                            @endif
                        </div>
                    </div>
                </figure>
            </div>
        </section>
    @endif

    {{-- ── REFLECTIE ──────────────────────────────────────────────── --}}
    @if (! empty($c['reflection']['body']))
        <section class="bg-white py-20 md:py-24">
            <div data-reveal class="mx-auto max-w-3xl px-6">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">Reflectie</p>
                <h2 class="text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Waarom werkte dit?</h2>
                <div class="prose prose-lg mt-6 max-w-none prose-p:leading-relaxed prose-p:text-slate-600">
                    {!! nl2br(e($c['reflection']['body'])) !!}
                </div>

                @if (! empty($c['reflection']['website_url']))
                    <a
                        href="{{ $c['reflection']['website_url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="mt-6 inline-flex cursor-pointer items-center gap-1.5 text-sm font-semibold text-primary-700 transition-colors hover:text-primary-900"
                    >
                        Bekijk het project
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                @endif
            </div>
        </section>
    @endif

    {{-- ── CTA ────────────────────────────────────────────────────── --}}
    {{-- CTA-banner: Instellingen → Cases of de eigen knoppen van deze case;
         ontwerp: vendor/core/components/cta-banner. --}}
    <x-core::cta-banner :cta="$cta" />

</x-layouts.site>
