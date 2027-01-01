@props(['screen', 'customer', 'job', 'message'])

{{-- Eén gsm-scherm in het klantverhaal. Puur illustratie: de stap ernaast zegt hetzelfde. --}}
@switch($screen)
    @case('call')
        <div class="ks-sc ks-sc-call"><span class="ks-sc-av">JB</span><strong>Jouw bedrijf</strong><small>Geen antwoord</small><em><x-lucide-phone-missed aria-hidden="true" /></em></div>
        @break

    @case('message')
        <div class="ks-sc"><div class="ks-sc-h"><span class="ks-sc-av">JB</span><strong>Jouw bedrijf</strong></div>
            <div class="ks-sc-m"><p class="a">Dag! {{ $message }}</p><p class="c">{{ $job }}, in Lier. Doen jullie dat?</p></div></div>
        @break

    @case('request')
        <div class="ks-sc"><div class="ks-sc-n"><x-lucide-bell aria-hidden="true" /><span><strong>Nieuwe aanvraag</strong><small>{{ $customer }}, {{ $job }}</small></span></div>
            <b class="ks-sc-t">Aanvragen</b>
            <div class="ks-sc-l on"><strong>{{ $customer }}</strong><i>Nieuw</i><small>{{ $job }}, Lier</small></div>
            <div class="ks-sc-l"><strong>Tom</strong><i class="y">Offerte verstuurd</i><small>Via je website</small></div>
            <div class="ks-sc-l"><strong>Karim</strong><i class="g">Klant</i><small>Via de chat</small></div></div>
        @break

    @case('quote')
        <div class="ks-sc"><b class="ks-sc-t">Offerte</b><div class="ks-sc-o"><small>Voor {{ $customer }}</small><strong>{{ $job }}</strong><span><small>Totaal excl. btw</small><b>€ 8.450</b></span></div>
            <div class="ks-sc-s"><svg viewBox="0 0 180 50" aria-hidden="true"><path d="M8 34c14-26 24-30 24-14s-14 22-6 20 18-22 24-20-6 16 2 16 12-16 18-16-2 14 6 14 14-18 20-16 0 14 8 12 26-12 62-10" fill="none" stroke="#1e293b" stroke-width="2.5" stroke-linecap="round"/></svg></div>
            <div class="ks-sc-ok"><x-lucide-check aria-hidden="true" />Online getekend</div></div>
        @break

    @case('review')
        <div class="ks-sc"><b class="ks-sc-t">Klus klaar</b><div class="ks-sc-o"><strong>{{ $customer }}</strong><small>{{ $job }}</small><em>Vraag een review</em></div>
            <div class="ks-sc-o ks-sc-r"><div>@for ($i = 0; $i < 5; $i++)<x-lucide-star aria-hidden="true" />@endfor</div><strong>Nieuwe review op Google</strong><small>Van {{ $customer }}</small></div></div>
        @break
@endswitch
