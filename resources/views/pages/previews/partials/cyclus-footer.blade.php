{{-- VOORBEELD (lokaal): gedeelde footer van de lichte voorbeeldpagina's. --}}
@php
    $diensten = [
        ['Leadgeneratie', 'Meer relevante potentiële klanten', '/leadgeneratie', 'target'],
        ['Websites & Conversie', 'Meer aanvragen uit je website', '/websites-conversie', 'mouse-pointer-click'],
        ['Sales Automation', 'Meer klanten uit je leads', '/sales-automation', 'phone-call'],
        ['Business Automation', 'Apps en automatisaties op maat', '/business-automation', 'workflow'],
    ];
    // Pakketten en de homepage bestaan enkel als lokaal voorbeeld.
    $menu = [['Pakketten', '/voorbeeld-pakketten'], ['Cases', '/cases'], ['Over ons', '/over-ons']];
    $navLink = 'whitespace-nowrap rounded-lg px-3 py-2 text-[15px] font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900';
    $btn = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-full bg-primary-600 px-7 py-3.5 text-[15px] font-semibold text-white shadow-lg shadow-primary-600/25 transition hover:-translate-y-0.5 hover:bg-primary-700';
@endphp
<footer class="border-t border-slate-200 bg-slate-50 text-slate-600">
    <div class="mx-auto max-w-6xl px-6 py-14">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="/voorbeeld-cyclus" class="flex items-center gap-2.5"><span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-primary-600 text-sm font-black text-white">W</span><span class="text-lg font-bold text-slate-900">De WebGoeroe</span></a>
                <p class="mt-4 text-sm leading-relaxed">Eén partner voor alles wat nodig is om klanten te krijgen, en voor software op maat.</p>
            </div>
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Diensten</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach ($diensten as [$l, $sub, $href])<li><a href="{{ $href }}" class="hover:text-primary-700">{{ $l }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Info</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="/cases" class="hover:text-primary-700">Cases</a></li>
                    <li><a href="/blog" class="hover:text-primary-700">Inzichten</a></li>
                    <li><a href="/privacyverklaring" class="hover:text-primary-700">Privacyverklaring</a></li>
                    <li><a href="/cookiebeleid" class="hover:text-primary-700">Cookiebeleid</a></li>
                </ul>
            </div>
            <div>
                <h3 class="mb-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Contact</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="mailto:hello@dewebgoeroe.be" class="flex items-center gap-2 hover:text-primary-700"><x-lucide-mail class="h-4 w-4 shrink-0 text-primary-600" />hello@dewebgoeroe.be</a></li>
                    <li><a href="tel:+32456952554" class="flex items-center gap-2 hover:text-primary-700"><x-lucide-phone class="h-4 w-4 shrink-0 text-primary-600" />+32 (0)456 95 25 54</a></li>
                    <li class="flex items-start gap-2"><x-lucide-map-pin class="mt-0.5 h-4 w-4 shrink-0 text-primary-600" />Hallaarstraat 57C, 2222 Itegem</li>
                </ul>
            </div>
        </div>
        <div class="mt-12 flex flex-col items-center gap-3 border-t border-slate-200 pt-6 text-xs text-slate-500 sm:flex-row sm:justify-between">
            <span>© {{ now()->year }} De WebGoeroe (El Pablo BV, BTW BE 0778.515.367). Alle rechten voorbehouden.</span>
            <button type="button" class="flex cursor-pointer items-center gap-1.5 hover:text-slate-700"><x-lucide-settings class="h-3.5 w-3.5" /> Cookie-instellingen</button>
        </div>
    </div>
</footer>
