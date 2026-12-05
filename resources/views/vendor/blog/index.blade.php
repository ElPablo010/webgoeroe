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
>
    {{-- Hero header --}}
    <section class="bg-white py-16 md:py-20">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="mb-3 text-sm font-semibold uppercase tracking-wider text-primary-600">Inzichten &amp; tips</p>
                <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 md:text-5xl">Artikels</h1>
                <p class="mx-auto mt-5 max-w-xl text-lg leading-relaxed text-slate-600">
                    Praktische inzichten over websites, AI-tools en digitale groei — voor ondernemers die slim willen werken.
                </p>
            </div>
        </div>
    </section>

    {{-- Blog grid --}}
    <section class="bg-slate-100 py-20 md:py-24">
        <div class="mx-auto max-w-6xl px-6">
            @if ($posts->isEmpty())
                <p class="py-20 text-center text-slate-500">Nog geen gepubliceerde artikels.</p>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($posts as $index => $post)
                        <a
                            href="{{ $post->publicUrl() }}"
                            data-reveal
                            style="animation-delay: {{ min($index, 5) * 70 }}ms"
                            class="group relative flex flex-col overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:ring-primary-300"
                        >
                            @if ($post->featured)
                                <div class="absolute right-3 top-3 z-10 rounded-full bg-primary-600 px-2.5 py-0.5 text-xs font-semibold text-white">
                                    Uitgelicht
                                </div>
                            @endif

                            {{-- Cover-afbeelding --}}
                            @if ($post->cover_url)
                                <div class="aspect-video w-full overflow-hidden bg-slate-100">
                                    <picture>
                                        <source srcset="{{ $post->cover_url }}" type="image/webp">
                                        <img
                                            src="{{ $post->cover_url }}"
                                            alt="{{ $post->cover_alt ?: $post->title }}"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                        >
                                    </picture>
                                </div>
                            @else
                                <div class="aspect-video w-full bg-primary-50"></div>
                            @endif

                            <div class="flex flex-1 flex-col p-6">
                                {{-- Tags --}}
                                @if (! empty($post->tags))
                                    <div class="mb-3 flex flex-wrap gap-1.5">
                                        @foreach ($post->tags as $tag)
                                            <span class="rounded-full bg-primary-100 px-2.5 py-0.5 text-xs font-semibold text-primary-700">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <h2 class="text-lg font-bold leading-snug text-slate-900 line-clamp-2">{{ $post->title }}</h2>

                                {{-- Meta: datum + leestijd --}}
                                <div class="mt-2 flex items-center gap-3 text-sm text-slate-500">
                                    @if ($post->published_at)
                                        <span>{{ $post->published_at->translatedFormat('j F Y') }}</span>
                                        <span>·</span>
                                    @endif
                                    <span>{{ $post->readingTimeMinutes() }} min leestijd</span>
                                </div>

                                @if ($post->excerpt)
                                    <p class="mt-3 flex-1 text-[15px] leading-relaxed text-slate-600 line-clamp-3">{{ $post->excerpt }}</p>
                                @endif

                                <div class="mt-5 flex items-center gap-1.5 text-sm font-semibold text-primary-700 transition-colors group-hover:text-primary-900">
                                    Lees artikel
                                    <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
</x-layouts.site>
