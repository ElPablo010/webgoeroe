@props(['section' => null, 'content' => []])

@php
    use App\Filament\Schemas\Sections\CustomerStoryFields as Story;

    $bg       = \Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground::classes($content['background'] ?? null);
    $steps    = array_values(array_filter($content['steps'] ?? [], fn ($s) => ! empty($s['title']) && isset(Story::SCREENS[$s['screen'] ?? ''])));
    $customer = trim((string) ($content['customer'] ?? '')) ?: Story::CUSTOMER;
    $job      = trim((string) ($content['job'] ?? '')) ?: Story::JOB;
    $message  = trim((string) ($content['message'] ?? '')) ?: Story::MESSAGE;
@endphp

@if ($steps !== [])
<x-site.sections.wrapper :content="$content" class="{{ $bg }}">
    <div class="mx-auto max-w-6xl px-6 py-20 md:py-24">
        {{-- Speelt één keer af zodra het in beeld komt; een klik op een stap neemt het over. --}}
        <div class="ks-story" x-data="{
                step: 0, timer: null,
                stop() { clearInterval(this.timer); this.timer = null },
                pick(i) {
                    this.stop(); this.step = i;
                    // Op gsm staat het toestel boven de stappen: haal het terug in beeld.
                    if (this.$refs.phone.getBoundingClientRect().top < 0) this.$refs.phone.scrollIntoView({ behavior: 'smooth', block: 'start' });
                },
                play() {
                    if (this.timer || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.timer = setInterval(() => { this.step < {{ count($steps) - 1 }} ? this.step++ : this.stop() }, 3500);
                },
                init() {
                    const seen = new IntersectionObserver((e) => { if (e[0].isIntersecting) { seen.disconnect(); this.play() } }, { threshold: 0.5 });
                    seen.observe(this.$refs.phone);
                },
                destroy() { this.stop() },
            }">
            <div class="ks-story-h">
                @if (! empty($content['eyebrow']))<p class="ks-story-e">{{ $content['eyebrow'] }}</p>@endif
                @if (! empty($content['heading']))<h2>{{ $content['heading'] }}</h2>@endif
                @if (! empty($content['intro']))<div class="ks-story-i">{!! $content['intro'] !!}</div>@endif
            </div>
            <ol>
                @foreach ($steps as $i => $item)
                    <li><button type="button" x-on:click="pick({{ $i }})" aria-current="{{ $i === 0 ? 'step' : 'false' }}" x-bind:aria-current="step === {{ $i }} ? 'step' : 'false'">
                        @if (! empty($item['time']))<time>{{ $item['time'] }}</time>@endif
                        <span><strong>{{ $item['title'] }}</strong>@if (! empty($item['description']))<small>{{ $item['description'] }}</small>@endif</span>
                    </button></li>
                @endforeach
            </ol>
            <figure x-ref="phone">
                <div class="ks-story-p" aria-hidden="true">
                    @foreach ($steps as $i => $item)
                        <div x-show="step === {{ $i }}" @if ($i) x-cloak @endif>
                            <span class="ks-story-w">{{ in_array($item['screen'], Story::CUSTOMER_SCREENS, true) ? 'Gsm van '.$customer : 'Jouw gsm' }}</span>
                            <div class="ks-story-g"><x-site.partials.story-screen :screen="$item['screen']" :customer="$customer" :job="$job" :message="$message" /></div>
                        </div>
                    @endforeach
                </div>
                <figcaption>Voorbeeld, fictieve klant</figcaption>
            </figure>
        </div>
    </div>
</x-site.sections.wrapper>
@endif
