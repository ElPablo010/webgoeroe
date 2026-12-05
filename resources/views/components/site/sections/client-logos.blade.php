@props(['section' => null, 'content' => []])

@php $clients = array_values(array_filter($content['clients'] ?? [], fn ($c) => ! empty($c['name']))); @endphp

{{-- Klantenstrook: één rij die doorschuift (slider). De lijst staat er twee keer
     in, zodat de rij naadloos rondloopt; de tweede keer is verborgen voor schermlezers. --}}
@if ($clients !== [])
<x-site.sections.wrapper :content="$content" class="border-y border-slate-200 bg-slate-50 py-9">
    @if (! empty($content['heading']))
        <p class="px-6 text-center text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $content['heading'] }}</p>
    @endif
    <div class="wg-logo-slider mx-auto mt-6 max-w-6xl overflow-hidden">
        <div class="wg-logo-track flex w-max items-center" style="--wg-logo-duration: {{ max(20, count($clients) * 5) }}s">
            @foreach ([false, true] as $copy)
                <div class="flex shrink-0 items-center" @if ($copy) aria-hidden="true" @endif>
                    @foreach ($clients as $client)
                        @php $tag = ! empty($client['url']) ? 'a' : 'span'; @endphp
                        <{{ $tag }} @if ($tag === 'a') href="{{ $client['url'] }}" target="_blank" rel="noopener" @if ($copy) tabindex="-1" @endif @endif class="flex shrink-0 items-center px-7">
                            @if (! empty($client['logo']))
                                <img src="{{ $client['logo'] }}" alt="{{ $copy ? '' : $client['name'] }}" class="h-9 w-auto max-w-[150px] object-contain opacity-60 grayscale transition hover:opacity-100 hover:grayscale-0">
                            @else
                                <span class="whitespace-nowrap text-lg font-bold tracking-tight text-slate-400">{{ $client['name'] }}</span>
                            @endif
                        </{{ $tag }}>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</x-site.sections.wrapper>
@endif
