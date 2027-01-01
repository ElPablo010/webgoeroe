@props(['visual' => null, 'text' => null])

{{-- Getekend beeld bij een probleem. Puur illustratie: de tekst ernaast zegt hetzelfde, dus verborgen voor schermlezers. --}}
@php $lines = \App\Support\ProblemVisual::lines($visual, $text); @endphp

@if ($lines !== [])
    <div aria-hidden="true" class="ks-stage ks-bad ks-bad-{{ $visual }}">
        @switch($visual)
            @case('google')
                <div class="ks-win ks-serp">
                    <div class="ks-sbar"><x-lucide-search /><span>{{ $lines[0][0] }}</span></div>
                    @foreach ([$lines[1], $lines[2], $lines[3]] as $i => $line)
                        <div class="ks-res">
                            <span class="ks-thumb ks-thumb-{{ $i + 1 }}"><x-lucide-house /></span>
                            <span class="ks-grow"><strong>{{ $line[0] }}</strong><span class="ks-rate">{{ $line[1] }} <x-lucide-star /><x-lucide-star /><x-lucide-star /><x-lucide-star /><x-lucide-star /></span></span>
                            <em><x-lucide-phone />Bel</em>
                        </div>
                    @endforeach
                    <div class="ks-pager"><b>1</b><i>2</i><i class="ks-me">3</i></div>
                </div>
                <div class="ks-flag"><x-lucide-arrow-up />{{ $lines[4][0] }}</div>
                @break

            @case('website')
                <div class="ks-win ks-old">
                    <div class="ks-bar"><i></i><i></i><i></i><span>{{ $lines[0][0] }}</span></div>
                    <div class="ks-load"></div>
                    <div class="ks-oldbody">
                        <strong>{{ $lines[1][0] }}</strong>
                        <div class="ks-oldnav"><span></span><span></span><span></span><span></span></div>
                        <div class="ks-oldgrid"><div class="ks-broken"><x-lucide-image-off /></div><div class="ks-lines"><i></i><i></i><i></i><i></i></div></div>
                        <div class="ks-spin"><x-lucide-loader-circle />{{ $lines[2][0] }}</div>
                    </div>
                </div>
                <div class="ks-leave"><span class="ks-say">{{ $lines[3][0] }}</span><span class="ks-gone"><x-lucide-log-out />{{ $lines[4][0] }}</span></div>
                @break

            @case('messages')
                <div class="ks-lock">
                    <b>{{ $lines[0][0] }}</b>
                    @foreach (['phone-missed', 'message-circle', 'mail', 'message-circle'] as $i => $icon)
                        <div class="ks-note {{ in_array($i, [0, 3], true) ? 'ks-alert' : '' }}">
                            <span><x-dynamic-component :component="'lucide-'.$icon" /></span>
                            <span class="ks-grow"><small>{{ ['Telefoon', 'WhatsApp', 'Mail', 'WhatsApp'][$i] }}<i>{{ $lines[$i + 1][1] }}</i></small><strong>{{ $lines[$i + 1][0] }}</strong></span>
                        </div>
                    @endforeach
                </div>
                @break

            @case('quote')
                <div class="ks-talk">
                    <small>{{ $lines[0][1] }}</small>
                    <p class="c">{{ $lines[0][0] }}</p>
                    <p class="a">{{ $lines[1][0] }}</p>
                    <div class="ks-later"><span>{{ $lines[2][0] }}</span></div>
                    <p class="c">{{ $lines[3][0] }}</p>
                </div>
                <div class="ks-draft"><x-lucide-file-text /><span class="ks-grow"><strong>{{ $lines[4][0] }}</strong></span><span class="ks-tag r">{{ $lines[4][1] }}</span></div>
                @break

            @case('reviews')
                <div class="ks-duel">
                    @foreach ([$lines[0], $lines[1]] as $i => $line)
                        <div class="ks-prof {{ $i ? 'ks-lose' : 'ks-wins' }}">
                            <span class="ks-thumb ks-thumb-{{ $i ? 4 : 1 }}"><x-lucide-house /></span>
                            <strong>{{ $line[0] }}</strong>
                            <span class="ks-stars">@for ($s = 0; $s < 5; $s++)<x-lucide-star />@endfor</span>
                            <b>{{ $line[1] }}</b>
                            @if (! $i)<em><x-lucide-check />{{ $lines[2][0] }}</em>@endif
                        </div>
                    @endforeach
                </div>
                @break
        @endswitch
    </div>
@endif
