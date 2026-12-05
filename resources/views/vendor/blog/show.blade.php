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
    :edit-url="route('filament.admin.resources.posts.edit', ['record' => $post])"
>
    @php
        // Verwerk de body: voeg id-attributen toe aan h2-headings voor de TOC
        // en stel de inhoudsopgave samen — alles server-side voor SEO-bots.
        $body = $post->body ?? '';
        $headings = [];
        $processedBody = preg_replace_callback(
            '/<h2([^>]*)>(.*?)<\/h2>/si',
            function ($m) use (&$headings) {
                $text = strip_tags($m[2]);
                $id   = \Illuminate\Support\Str::slug($text);
                // Zorg dat dubbele headings unieke IDs krijgen
                $count = count(array_filter($headings, fn ($h) => str_starts_with($h['id'], $id)));
                if ($count > 0) {
                    $id .= '-' . ($count + 1);
                }
                $headings[] = ['id' => $id, 'text' => $text];
                return '<h2' . $m[1] . ' id="' . e($id) . '">' . $m[2] . '</h2>';
            },
            $body,
        );
    @endphp

    {{-- Leesvoortgangsbalk (zie resources/js/reveal.js: initReadingProgress) --}}
    <div class="fixed inset-x-0 top-0 z-[60] h-[3px] bg-transparent">
        <div data-reading-progress class="h-full w-0 bg-primary-600 transition-[width] duration-100 ease-out"></div>
    </div>

    @auth
        <a
            href="{{ route('filament.admin.resources.posts.edit', ['record' => $post, 'tab' => 'sections']) }}"
            class="fixed right-4 top-20 z-50 flex h-10 w-10 items-center justify-center rounded-full bg-primary-600 text-white shadow-lg transition hover:bg-primary-700"
            title="Bewerk dit artikel"
            aria-label="Bewerk artikel"
        >
            <x-lucide-square-pen class="h-4 w-4" />
        </a>
    @endauth

    {{-- ── HERO ──────────────────────────────────────────────────── --}}
    <section class="bg-white pt-10 md:pt-14">
        <div class="mx-auto max-w-4xl px-6 pb-12 pt-4">

            {{-- Terug-link --}}
            <a
                href="{{ route('blog.index') }}"
                class="mb-8 inline-flex cursor-pointer items-center gap-2 text-sm font-semibold text-primary-700 transition-colors hover:text-primary-900"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>
                Terug naar blog
            </a>

            {{-- Tags --}}
            @if (! empty($post->tags))
                <div class="mb-5 flex flex-wrap gap-2">
                    @foreach ($post->tags as $tag)
                        <span class="rounded-full bg-primary-100 px-3 py-1 text-xs font-semibold text-primary-700">
                            {{ $tag }}
                        </span>
                    @endforeach
                </div>
            @endif

            {{-- Titel --}}
            <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">
                {{ $post->title }}
            </h1>

            {{-- Intro / excerpt --}}
            @if ($post->excerpt)
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-slate-600">
                    {{ $post->excerpt }}
                </p>
            @endif

            {{-- Meta-balk: auteur + datum + leestijd --}}
            <div class="mt-8 flex flex-wrap items-center gap-4 border-t border-slate-200 pt-6">
                @if ($post->author_avatar_url)
                    <picture>
                        <source srcset="{{ $post->author_avatar_url }}" type="image/webp">
                        <img
                            src="{{ $post->author_avatar_url }}"
                            alt="{{ $post->author_name }}"
                            class="h-10 w-10 rounded-full object-cover ring-2 ring-slate-200"
                        >
                    </picture>
                @else
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-primary-100 ring-2 ring-primary-200">
                        <span class="text-sm font-bold text-primary-700">
                            {{ mb_substr($post->author_name, 0, 1) }}
                        </span>
                    </div>
                @endif
                <div>
                    <div class="text-sm font-semibold text-slate-900">{{ $post->author_name }}</div>
                    <div class="mt-0.5 flex items-center gap-2 text-sm text-slate-500">
                        @if ($post->published_at)
                            <span>{{ $post->published_at->translatedFormat('j F Y') }}</span>
                            <span>·</span>
                        @endif
                        <span>{{ $post->readingTimeMinutes() }} min leestijd</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cover-afbeelding --}}
        @if ($post->cover_url)
            <div class="mx-auto max-w-5xl px-6 pb-0">
                <div class="overflow-hidden rounded-3xl bg-slate-100 shadow-sm ring-1 ring-slate-200">
                    <picture>
                        <source srcset="{{ $post->cover_url }}" type="image/webp">
                        <img
                            src="{{ $post->cover_url }}"
                            alt="{{ $post->cover_alt ?: $post->title }}"
                            class="w-full origin-center animate-image-zoom-out object-cover"
                            fetchpriority="high"
                        >
                    </picture>
                </div>
            </div>
        @endif
    </section>

    {{-- ── ARTIKEL + INHOUDSOPGAVE ──────────────────────────────── --}}
    <section class="bg-white py-16 md:py-24">
        <div class="mx-auto max-w-6xl px-6">
            <div class="grid gap-12 lg:grid-cols-[1fr_280px]">

                {{-- Artikeltekst --}}
                <div id="article-body" data-reading-progress-target class="min-w-0">
                    @if ($processedBody)
                        <div class="
                            prose prose-lg max-w-none

                            prose-headings:font-extrabold prose-headings:tracking-tight prose-headings:text-slate-900
                            prose-h2:mt-14 prose-h2:mb-4 prose-h2:text-2xl prose-h2:md:text-3xl
                            prose-h3:mt-8 prose-h3:mb-3 prose-h3:text-xl

                            prose-p:text-slate-700 prose-p:leading-relaxed

                            prose-a:text-primary-700 prose-a:no-underline prose-a:font-semibold
                            hover:prose-a:text-primary-900

                            prose-strong:text-slate-900 prose-strong:font-semibold

                            prose-ul:text-slate-700 prose-ol:text-slate-700
                            prose-li:my-1

                            prose-hr:border-slate-200

                            [&_blockquote]:not-italic
                            [&_blockquote]:my-10
                            [&_blockquote]:rounded-xl
                            [&_blockquote]:border-l-4
                            [&_blockquote]:border-primary-600
                            [&_blockquote]:bg-primary-50
                            [&_blockquote]:px-6
                            [&_blockquote]:py-5
                            [&_blockquote]:text-lg
                            [&_blockquote]:font-medium
                            [&_blockquote]:leading-relaxed
                            [&_blockquote]:text-slate-800
                            [&_blockquote_p]:my-0
                            [&_blockquote_p]:text-slate-800
                        ">
                            {!! $processedBody !!}
                        </div>
                    @endif

                    {{-- Auteurblok --}}
                    <div class="mt-16 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                        <p class="mb-4 text-sm font-semibold uppercase tracking-wider text-primary-600">Over de auteur</p>
                        <div class="flex items-start gap-4">
                            @if ($post->author_avatar_url)
                                <picture>
                                    <source srcset="{{ $post->author_avatar_url }}" type="image/webp">
                                    <img
                                        src="{{ $post->author_avatar_url }}"
                                        alt="{{ $post->author_name }}"
                                        class="h-14 w-14 shrink-0 rounded-full object-cover ring-2 ring-slate-200"
                                        loading="lazy"
                                    >
                                </picture>
                            @else
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-primary-100 ring-2 ring-primary-200">
                                    <span class="text-lg font-black text-primary-700">
                                        {{ mb_substr($post->author_name, 0, 1) }}
                                    </span>
                                </div>
                            @endif
                            <div>
                                <div class="font-bold text-slate-900">{{ $post->author_name }}</div>
                                @if ($post->author_bio)
                                    <p class="mt-1 text-[15px] leading-relaxed text-slate-600">{{ $post->author_bio }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sticky sidebar: inhoudsopgave --}}
                @if (count($headings) >= 2)
                    <aside class="hidden lg:block">
                        <div class="sticky top-24 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                            <p class="mb-4 text-sm font-semibold uppercase tracking-wider text-primary-600">In dit artikel</p>
                            <nav>
                                <ol class="space-y-2">
                                    @foreach ($headings as $heading)
                                        <li>
                                            <a
                                                href="#{{ $heading['id'] }}"
                                                class="block cursor-pointer text-sm leading-snug text-slate-600 transition-colors hover:text-primary-700"
                                            >
                                                {{ $heading['text'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ol>
                            </nav>
                        </div>
                    </aside>
                @endif
            </div>
        </div>
    </section>

    {{-- ── CTA BANNER ────────────────────────────────────────────── --}}
    {{-- Inhoud: Instellingen → Blog; ontwerp: vendor/core/components/cta-banner. --}}
    <x-core::cta-banner :cta="$cta" />

    {{-- ── GERELATEERDE ARTIKELS ──────────────────────────────────── --}}
    @if ($related->isNotEmpty())
        <section class="bg-slate-100 py-16 md:py-24">
            <div class="mx-auto max-w-6xl px-6">
                <h2 class="mb-10 text-3xl font-extrabold tracking-tight text-slate-900">Gerelateerde artikels</h2>
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $index => $rel)
                        <a
                            href="{{ $rel->publicUrl() }}"
                            data-reveal
                            style="animation-delay: {{ min($index, 5) * 70 }}ms"
                            class="group flex flex-col rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-0.5 hover:shadow-lg hover:ring-primary-300"
                        >
                            @if (! empty($rel->tags))
                                <div class="mb-3 flex flex-wrap gap-1.5">
                                    @foreach ($rel->tags as $tag)
                                        <span class="rounded-full bg-primary-100 px-2.5 py-0.5 text-xs font-semibold text-primary-700">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <h3 class="flex-1 text-lg font-bold leading-snug text-slate-900 line-clamp-2">{{ $rel->title }}</h3>
                            <div class="mt-3 flex items-center gap-2 text-sm text-slate-500">
                                @if ($rel->published_at)
                                    <span>{{ $rel->published_at->translatedFormat('j F Y') }}</span>
                                    <span>·</span>
                                @endif
                                <span>{{ $rel->readingTimeMinutes() }} min</span>
                            </div>
                            <div class="mt-4 flex items-center gap-1 text-sm font-semibold text-primary-700 transition-colors group-hover:text-primary-900">
                                Lees artikel
                                <svg class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

</x-layouts.site>
