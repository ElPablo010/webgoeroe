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
        {{-- Speelt één keer af zodra het in beeld komt; klikken, een pijl of vegen neemt het over. 5 seconden per stap, gelijk met ks-fill in de CSS. --}}
        <div class="ks-story" x-bind:class="{ 'ks-playing': playing }" x-data="{
                step: 0, last: {{ count($steps) - 1 }}, playing: false, timer: null, x: 0, y: 0,
                stop() { clearInterval(this.timer); this.playing = false },
                pick(i) { this.stop(); this.step = Math.min(Math.max(i, 0), this.last) },
                swipe(e) {
                    const dx = e.changedTouches[0].clientX - this.x, dy = e.changedTouches[0].clientY - this.y;
                    if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy) * 1.5) this.pick(this.step + (dx < 0 ? 1 : -1));
                },
                play() {
                    if (this.playing || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
                    this.playing = true;
                    this.timer = setInterval(() => { this.step < this.last ? this.step++ : this.stop() }, 5000);
                },
                init() {
                    const seen = new IntersectionObserver((e) => { if (e[0].isIntersecting) { seen.disconnect(); this.play() } }, { threshold: 0.5 });
                    seen.observe(this.$refs.phone);
                },
                destroy() { this.stop() },
            }"
            x-on:touchstart.passive="x = $event.touches[0].clientX; y = $event.touches[0].clientY" x-on:touchend="swipe($event)">
            <div class="ks-story-h">
                @if (! empty($content['eyebrow']))<p class="ks-story-e">{{ $content['eyebrow'] }}</p>@endif
                @if (! empty($content['heading']))<h2>{{ $content['heading'] }}</h2>@endif
                @if (! empty($content['intro']))<div class="ks-story-i">{!! $content['intro'] !!}</div>@endif
            </div>
            <div class="ks-story-b" aria-hidden="true">
                @foreach ($steps as $i => $item)
                    <i @class(['on now' => $i === 0]) x-bind:class="{ on: step >= {{ $i }}, now: step === {{ $i }} }"></i>
                @endforeach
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
                <button type="button" class="ks-story-a" aria-label="Vorige stap" disabled x-bind:disabled="step === 0" x-on:click="pick(step - 1)"><x-lucide-chevron-left aria-hidden="true" /></button>
                <button type="button" class="ks-story-a" aria-label="Volgende stap" x-bind:disabled="step === last" x-on:click="pick(step + 1)"><x-lucide-chevron-right aria-hidden="true" /></button>
            </figure>
        </div>
    </div>
</x-site.sections.wrapper>
@endif
