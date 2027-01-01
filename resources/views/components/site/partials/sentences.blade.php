@props(['text' => ''])
{{-- Elke zin van een titel op een eigen regel, zodat een regel nooit midden in twee zinnen breekt. --}}
@foreach (preg_split('/(?<=[.!?])\s+/u', trim((string) $text)) as $sentence)<span class="block text-balance">{{ $sentence }}</span> @endforeach
