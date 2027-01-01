@props(['visual' => null])

{{-- Getekend voorbeeld bij een onderdeel van het systeem. Puur illustratie: de tekst ernaast zegt hetzelfde. --}}
@switch($visual)
    @case('google')
        <div class="ks-stage"><div class="ks-search"><x-lucide-search aria-hidden="true" /><span>dakwerker in de buurt</span></div>
            <div class="ks-win ks-map"><svg viewBox="0 0 560 210" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="560" height="210" fill="#e8eef5"/><path d="M0 150c90-30 150 20 250-10s190-60 310-20v90H0z" fill="#d5ecd9"/><path d="M-10 60 200 95 570 40M120-10l60 230M330-10l-30 230M460-10l40 230M-10 180l580-40" stroke="#fff" stroke-width="12" fill="none"/><path d="M-10 118c120-20 180 30 300 0s180-40 280-20" stroke="#bfdbfe" stroke-width="14" fill="none"/><g fill="#94a3b8"><path d="M110 78a13 13 0 0 1 26 0c0 10-13 22-13 22s-13-12-13-22z"/><path d="M440 132a13 13 0 0 1 26 0c0 10-13 22-13 22s-13-12-13-22z"/></g><path d="M262 82a26 26 0 0 1 52 0c0 20-26 44-26 44s-26-24-26-44z" fill="#7c3aed"/><circle cx="288" cy="82" r="10" fill="#fff"/></svg>
            <div class="ks-hit"><span><strong>Jouw bedrijf</strong><small>Dakwerker in jouw regio</small></span><span class="ks-btns"><em class="ks-call"><x-lucide-phone aria-hidden="true" />Bel nu</em><u>Website</u></span></div></div>
            <div class="ks-card ks-ai"><span class="ks-av"><x-lucide-sparkles aria-hidden="true" /></span><span><small>Vraag aan AI: wie herstelt mijn dak in de buurt?</small><p><strong>Jouw bedrijf</strong> herstelt hellende en platte daken in jouw regio.</p></span></div>
            </div>
        @break

    @case('website')
        <div class="ks-stage ks-site"><div class="ks-win"><div class="ks-bar"><i></i><i></i><i></i><span>jouwbedrijf.be</span></div>
            <div class="ks-nav"><b>Jouw bedrijf</b><em class="ks-call"><x-lucide-phone aria-hidden="true" />Bel nu</em><u>Vraag je offerte</u></div>
            <div class="ks-hero"><svg viewBox="0 0 560 300" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><rect width="560" height="300" fill="#dbeafe"></rect><path d="M0 235 90 190l80 30 110-50 120 45 160-40v125H0z" fill="#bfdbfe"></path><path d="M300 300V175h210v125z" fill="#fff"></path><path d="M270 185 405 78l135 107z" fill="#5b21b6"></path><path d="M313 158h184M341 136h128M368 114h74" stroke="#8b5cf6" stroke-width="3"></path><path d="M455 92h26v42l-26-20z" fill="#b45309"></path><rect x="330" y="205" width="48" height="44" rx="3" fill="#a5b4fc"></rect><path d="M354 205v44M330 227h48" stroke="#fff" stroke-width="3"></path><rect x="425" y="215" width="46" height="85" rx="3" fill="#4c1d95"></rect><path d="M286 300 340 150M304 300l54-140M298 268h19M309 236h20M321 204h20M332 172h20" stroke="#d97706" stroke-width="4" fill="none"></path></svg><div class="ks-hc"><strong>Een dak dat jaren meegaat</strong><p>Dakwerken in jouw regio</p><div class="ks-btns"><em class="ks-call"><x-lucide-phone aria-hidden="true" />Bel nu</em><u>Vraag je offerte</u></div></div></div>
            <div class="ks-svc"><span>Hellend dak</span><span>Plat dak</span><span>Herstelling</span></div></div>
            <div class="ks-gsm"><b>Jouw bedrijf</b><div class="ks-gh"><svg viewBox="0 0 560 300" preserveAspectRatio="xMidYMax slice" aria-hidden="true"><rect width="560" height="300" fill="#dbeafe"></rect><path d="M0 235 90 190l80 30 110-50 120 45 160-40v125H0z" fill="#bfdbfe"></path><path d="M300 300V175h210v125z" fill="#fff"></path><path d="M270 185 405 78l135 107z" fill="#5b21b6"></path><path d="M313 158h184M341 136h128M368 114h74" stroke="#8b5cf6" stroke-width="3"></path><path d="M455 92h26v42l-26-20z" fill="#b45309"></path><rect x="330" y="205" width="48" height="44" rx="3" fill="#a5b4fc"></rect><path d="M354 205v44M330 227h48" stroke="#fff" stroke-width="3"></path><rect x="425" y="215" width="46" height="85" rx="3" fill="#4c1d95"></rect><path d="M286 300 340 150M304 300l54-140M298 268h19M309 236h20M321 204h20M332 172h20" stroke="#d97706" stroke-width="4" fill="none"></path></svg></div><strong>Een dak dat jaren meegaat</strong><small>Dakwerken in jouw regio</small><span class="ks-bub"><x-lucide-message-circle aria-hidden="true" /></span><div class="ks-gb"><em class="ks-call"><x-lucide-phone aria-hidden="true" />Bel nu</em><u>Offerte</u></div></div>
            </div>
        @break

    @case('chat')
        <div class="ks-stage ks-center"><div class="ks-phone"><div class="ks-ph-h"><span class="ks-av"><x-lucide-message-circle aria-hidden="true" /></span><span><strong>Jouw bedrijf</strong><small>Digitale assistent</small></span></div>
            <div class="ks-msgs"><time>Zondag 20:47</time><p class="c">Mijn dak lekt aan de schouw. Doen jullie dat?</p><p class="a">Ja, lekken aan een schouw herstellen we. In welke gemeente is het?</p><p class="c">Lier</p><p class="a">Daar werken we. Laat je naam en nummer achter, dan bellen we je morgen.</p></div></div>
            <div class="ks-toast"><x-lucide-mail-check aria-hidden="true" /><span><strong>We hebben je aanvraag goed ontvangen</strong><small>Mail naar je klant, zondag 20:49</small></span></div>
            </div>
        @break

    @case('requests')
        <div class="ks-stage"><div class="ks-card ks-list"><div class="ks-ch"><strong>Aanvragen</strong><span class="ks-tag r">2 wachten op jou</span></div>
            <div class="ks-li w"><span class="ks-av">AP</span><span><strong>An P.</strong><small>Lek aan de schouw, via chat</small></span><span class="ks-tag p">Nieuw</span></div>
            <div class="ks-li w"><span class="ks-av">TM</span><span><strong>Tom M.</strong><small>Nieuw dak, via website</small></span><span class="ks-tag p">Nieuw</span></div>
            <div class="ks-li"><span class="ks-av">LV</span><span><strong>Lies V.</strong><small>Plat dak, via telefoon</small></span><span class="ks-tag y">Offerte verstuurd</span></div>
            <div class="ks-li"><span class="ks-av">KD</span><span><strong>Karim D.</strong><small>Dakgoot, via website</small></span><span class="ks-tag g">Klant</span></div>
            </div></div>
        @break

    @case('quote')
        <div class="ks-stage"><div class="ks-card ks-off"><div class="ks-ch"><span><strong>Offerte voor Tom&nbsp;M.</strong><small>Sjabloon: hellend dak</small></span><span class="ks-tag y">Nog te tekenen</span></div>
            <dl><div><dt>Oude pannen afbreken</dt><dd>€ 1.200</dd></div><div><dt>Nieuwe pannen leggen</dt><dd>€ 12.400</dd></div><div><dt>Dakgoot vervangen</dt><dd>€ 950</dd></div><div class="t"><dt>Totaal excl. btw</dt><dd>€ 14.550</dd></div></dl>
            <div class="ks-sign"><svg viewBox="0 0 180 50" aria-hidden="true"><path d="M8 34c14-26 24-30 24-14s-14 22-6 20 18-22 24-20-6 16 2 16 12-16 18-16-2 14 6 14 14-18 20-16 0 14 8 12 26-12 62-10" fill="none" stroke="#1e293b" stroke-width="2.5" stroke-linecap="round"/></svg><em>Teken online</em></div></div>
            <div class="ks-toast ks-rem"><x-lucide-bell aria-hidden="true" /><span><strong>Herinnering vertrekt vanzelf</strong><small>Zolang je klant niet getekend heeft</small></span></div>
            </div>
        @break

    @case('review')
        <div class="ks-stage"><div class="ks-flow">
            <div class="ks-card ks-one"><span><strong>Karim D.</strong><small>Dakgoot, klus klaar</small></span><em>Vraag een review</em></div>
            <div class="ks-arrow"><x-lucide-arrow-down aria-hidden="true" /></div>
            <div class="ks-card"><small>Mail naar je klant</small><strong>Tevreden over ons werk?</strong><p>Laat het weten op Google. Het duurt één minuutje.</p></div>
            <div class="ks-arrow"><x-lucide-arrow-down aria-hidden="true" /></div>
            <div class="ks-card ks-rev"><div class="ks-stars"><x-lucide-star aria-hidden="true" /><x-lucide-star aria-hidden="true" /><x-lucide-star aria-hidden="true" /><x-lucide-star aria-hidden="true" /><x-lucide-star aria-hidden="true" /></div><strong>Nieuwe review op Google</strong><p>Hier komt wat je klant over je schrijft.</p></div>
            </div></div>
        @break

@endswitch
