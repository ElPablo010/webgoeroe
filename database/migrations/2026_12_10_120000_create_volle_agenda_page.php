<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Webgoeroe\Core\Support\SplitTest;

/**
 * Landingspagina /volle-agenda voor coaches en therapeuten (campagne "volle agenda", 10/12/2026),
 * met een A/B-test op hetzelfde adres:
 *  - A: rechtstreeks naar de gratis kennismaking (geen Bottleneck Scan: het probleem is al
 *    gekend, het gesprek toont het systeem en de prijs; keuze Pieter 10/12/2026).
 *  - B: eerst de agendacheck (blok Lekkencheck), daarna de kennismaking.
 * Enkel via Meta-advertenties: landingsmodus, noindex. Wij-vorm. Belooft enkel wat in Basis zit
 * (vindbaarheid, website, online boeken, één overzicht, reviews) plus de
 * AI-telefoonassistent (los aanbod, bestaat): geen sms of offertemodule.
 * De agenda is een kopie van die op /website-die-verkoopt. Bestaat de pagina al, of ontbreekt
 * /website-die-verkoopt (lege testdatabase), dan gebeurt er niets.
 */
return new class extends Migration
{
    private const SLUG = 'volle-agenda';

    public function up(): void
    {
        $source = Page::query()->where('slug', 'website-die-verkoopt')->first();

        if (Page::query()->where('slug', self::SLUG)->exists() || ! $source) {
            return;
        }

        $booking = $source->sections->firstWhere('section_type', 'booking');

        $page = Page::query()->create([
            'title' => 'Volle agenda (coaches en therapeuten)',
            'slug' => self::SLUG,
            'locale' => 'nl',
            'published' => true,
            'is_landing' => true,
            'meta_title' => 'Eindelijk een volle agenda | De WebGoeroe',
            'meta_description' => 'Voor coaches en therapeuten: een website alleen vult je agenda niet. Wij bouwen het hele systeem, van gevonden worden tot een geboekte afspraak.',
            'meta_robots' => 'noindex, nofollow',
        ]);

        $sections = [
            ['hero', $this->hero(variantB: false)],
            ['text', $this->recognition()],
            ['problem_recognition', $this->problems()],
            ['process_steps', $this->system()],
            ['text_media', $this->proof()],
            ['text_media', $this->about()],
        ];

        // De kennismaking sluit de pagina af: na de FAQ is de agenda de laatste oproep.
        $sections[] = ['faq', $this->faq()];

        if ($booking) {
            $sections[] = ['booking', $this->booking($booking->content)];
        }

        foreach ($sections as $position => [$type, $content]) {
            $page->sections()->create(['section_type' => $type, 'position' => $position, 'content' => $content]);
        }

        // Variant B: andere hero en de agendacheck meteen eronder.
        $variant = SplitTest::makeVariant($page->fresh());
        $variant->forceFill(['title' => 'Volle agenda (variant B: agendacheck)'])->save();

        foreach ($variant->sections as $section) {
            if ($section->position >= 1) {
                $section->update(['position' => $section->position + 1]);
            }
        }

        $variant->sections->firstWhere('section_type', 'hero')?->update(['content' => $this->hero(variantB: true)]);
        $variant->sections()->create(['section_type' => 'lead_check', 'position' => 1, 'content' => $this->agendaCheck()]);
    }

    public function down(): void
    {
        $page = Page::query()->where('slug', self::SLUG)->first();

        if (! $page) {
            return;
        }

        Page::query()->where('variant_of', $page->id)->get()->each(function (Page $variant): void {
            $variant->sections()->delete();
            $variant->delete();
        });

        $page->sections()->delete();
        $page->delete();
    }

    private function defaults(array $content): array
    {
        return [
            'section_id' => null,
            'swap_with' => null,
            'swap_label' => null,
            'swap_hidden' => false,
            ...$content,
        ];
    }

    private function hero(bool $variantB): array
    {
        return $this->defaults([
            'eyebrow' => 'Voor coaches en therapeuten',
            'heading' => $variantB
                ? 'Hoeveel cliënten mis je elke maand, zonder dat je het merkt?'
                : 'Eindelijk een volle agenda. Zonder dat je er elke dag mee bezig bent.',
            'subtitle' => $variantB
                ? '<p>Je bent goed in wat je doet. Toch zit je agenda de ene maand vol en de andere niet. Doe de agendacheck en zie in 2 minuten waar je cliënten verliest.</p>'
                : '<p>Een website alleen vult je agenda niet. Wij bouwen het hele systeem: mensen vinden je, boeken zelf een afspraak en niemand valt nog tussen de mazen.</p>',
            'ctas' => [[
                'href' => $variantB ? '#agendacheck' : '#kennismaking',
                'label' => $variantB ? 'Doe de agendacheck' : 'Plan een gratis kennismaking',
                'variant' => 'primary',
                'link_type' => 'url',
            ]],
            'cta_note' => $variantB ? 'Gratis, 2 minuten, meteen resultaat' : 'Gratis, 30 minuten, online',
            'height' => 'compact',
            'image' => ['src' => null, 'alt' => null],
            'image_layout' => 'side',
            'video_url' => null,
            'form_type' => null,
        ]);
    }

    private function recognition(): array
    {
        return $this->defaults([
            'eyebrow' => 'Herkenbaar?',
            'heading' => 'Herken je dit?',
            'background' => 'dark',
            'body' => '<ul>'
                .'<li><p>De ene maand zit je agenda vol, de volgende heb je gaten en weet je niet waarom.</p></li>'
                .'<li><p>Bijna al je cliënten komen via mond-tot-mond. Valt dat even stil, dan valt alles stil.</p></li>'
                .'<li><p>Iemand belt terwijl je met een cliënt bezig bent. Tegen dat je terugbelt, heeft die al iemand anders gevonden.</p></li>'
                .'<li><p>Mensen laten weten dat ze "erover nadenken", en je hoort er nooit meer iets van.</p></li>'
                .'<li><p>\'s Avonds zit je nog mails te beantwoorden en afspraken te plannen, in plaats van uit te rusten.</p></li>'
                .'<li><p>Je weet dat je iets met marketing zou moeten doen, maar je hebt er geen tijd of zin in.</p></li>'
                .'</ul>'
                .'<p><strong>Aan je vakmanschap ligt het niet. Er ontbreekt een systeem dat je agenda voor je vult.</strong></p>',
        ]);
    }

    private function problems(): array
    {
        $item = fn (string $icon, string $title, string $description) => ['icon' => $icon, 'tags' => [], 'title' => $title, 'description' => $description];

        return $this->defaults([
            'section_id' => 'waarom',
            'eyebrow' => 'Waarom het misloopt',
            'heading' => 'Waarom een website alleen je agenda niet vult',
            'intro' => '<p>Een mooie website is een begin. Maar tussen "iemand zoekt hulp" en "die persoon zit in je praktijk" zitten nog heel wat stappen. Op elke stap haken mensen af.</p>',
            'background' => 'light',
            'problems' => [
                $item('search', 'Je wordt niet gevonden', 'Wie in jouw regio zoekt naar een coach of therapeut, vindt je collega op Google of in ChatGPT. Niet jou.'),
                $item('help-circle', 'Bezoekers herkennen zich niet', 'Je site legt je methode uit, maar je bezoeker zoekt zijn eigen probleem. Herkent hij dat niet meteen, dan klikt hij weg.'),
                $item('calendar', 'Een afspraak maken kost moeite', 'Bellen, mailen, wachten op een antwoord. Wie twijfelt, haakt bij elke extra stap af.'),
                $item('phone', 'Je bent onbereikbaar tijdens sessies', 'Je kan niet opnemen als je met een cliënt bezig bent. Wie hulp zoekt en geen gehoor krijgt, probeert de volgende.'),
                $item('mail', 'Niemand volgt op', 'Wie interesse toont maar niet meteen boekt, hoor je nooit meer. Niet omdat die niet wil, maar omdat het leven tussenkomt.'),
                $item('star', 'Tevreden cliënten laten geen sporen na', 'Zonder reviews moet een nieuwe bezoeker je op je woord geloven. Terwijl je cliënten maar wat graag over je vertellen.'),
            ],
            'journey' => [],
            'closing' => null,
            'page_id' => null,
            'cta_label' => null,
            'link_type' => null,
        ]);
    }

    private function system(): array
    {
        return $this->defaults([
            'section_id' => 'systeem',
            'eyebrow' => 'Het hele systeem',
            'heading' => 'Van eerste zoekopdracht tot geboekte afspraak',
            'intro' => '<p>Wij bouwen niet zomaar een website. Wij bouwen de hele cirkel die je agenda vult, en die zichzelf versterkt.</p>',
            'background' => 'light',
            'steps' => [
                ['title' => 'Gevonden worden', 'description' => 'Wie in jouw regio hulp zoekt, vindt jou: op Google, op Google Maps en in AI-zoekmachines zoals ChatGPT.'],
                ['title' => 'Een website die overtuigt', 'description' => 'Je bezoeker herkent meteen zijn eigen vraag, ziet dat jij kan helpen en weet wat de volgende stap is.'],
                ['title' => 'Zelf online boeken', 'description' => 'Nieuwe cliënten kiezen zelf een moment in je agenda, ook \'s avonds of als jij in een sessie zit. Geen telefoontjes heen en weer.'],
                ['title' => 'Je telefoon wordt altijd opgenomen', 'description' => 'Zit je in een sessie? Dan neemt onze telefoonassistent op, beantwoordt vragen en boekt meteen een afspraak in je agenda. Geen gemiste oproepen meer.'],
                ['title' => 'Niemand valt tussen de mazen', 'description' => 'Elke aanvraag komt in één overzicht terecht. Je ziet wie contact opnam, wie boekte en wie je nog moet opvolgen.'],
                ['title' => 'Reviews die nieuwe cliënten overtuigen', 'description' => 'Na een sessie vraagt het systeem tevreden cliënten om een Google-review. Zo word je nog beter gevonden, en begint de cirkel opnieuw.'],
            ],
            'closing' => null,
            'page_id' => null,
            'cta_label' => null,
            'link_type' => null,
        ]);
    }

    private function proof(): array
    {
        return $this->defaults([
            'eyebrow' => 'Wat dat oplevert',
            'heading' => 'Marc, coach en heler: bijna twee keer zoveel aanvragen',
            'intro' => '<p>Marc Degreef begeleidt mensen naar emotioneel en spiritueel welzijn. Zijn cliënten kwamen vooral via mond-tot-mond. Via zijn website kwamen er zelden meer dan een paar aanvragen per maand binnen.</p>'
                .'<p>Wij herschreven zijn website rond wat zijn cliënten zoeken, niet rond zijn methodes. Nieuwe cliënten boeken nu zelf een kennismaking in zijn agenda.</p>'
                .'<p><strong>Sinds de nieuwe website krijgt Marc bijna twee keer zoveel aanvragen, en staat hij hoger in Google.</strong></p>',
            'media' => ['src' => '/storage/website-media/01M54N1ADJH831CSZF3CAJN6R9.webp', 'alt' => 'Homepage van marcdegreef.be, de website van coach en heler Marc Degreef'],
            'media_link' => ['page_id' => null, 'link_type' => null],
            'media_side' => 'right',
            'media_type' => 'image',
            'ctas' => [],
            'background' => 'dark',
        ]);
    }

    private function about(): array
    {
        return $this->defaults([
            'eyebrow' => 'Wie wij zijn',
            'heading' => 'Niet zomaar een webbouwer.',
            'intro' => '<p>Wij zijn je strategische partner voor een volle agenda. We denken veel verder dan een website: waar het om draait, is dat je nieuwe cliënten krijgt op automatische piloot.</p>'
                .'<p>Zo kan jij je focussen op je praktijk, in plaats van je zorgen te maken over volgende maand.</p>',
            'media' => ['src' => '/storage/website-media/01M59SJCJZEF7WFEJSRV91P37V.webp', 'alt' => 'Pieter Van Looy, oprichter De WebGoeroe'],
            'media_link' => ['page_id' => null, 'link_type' => null],
            'media_side' => 'left',
            'media_type' => 'image',
            'ctas' => [],
            'background' => 'light',
        ]);
    }

    private function booking(array $copy): array
    {
        return [
            ...$copy,
            // Eigen Calendly-type voor deze campagne (aangemaakt 10/12/2026): 30 min, Meet, eigen vragen.
            'url' => 'https://calendly.com/dewebgoeroe/gratis-kennismaking',
            'section_id' => 'kennismaking',
            'eyebrow' => 'Gratis kennismaking',
            'heading' => 'Zie hoe jouw agenda volloopt',
            'intro' => '<p>✓ Een gesprek van 30 minuten, online<br>✓ We tonen hoe het systeem werkt voor jouw praktijk<br>✓ Je ziet wat het je kan opleveren<br>✓ Je krijgt een voorstel met een vaste prijs</p>'
                .'<p>Geen verplichtingen: je beslist pas als je alles weet.</p>',
            'background' => 'primary',
        ];
    }

    private function faq(): array
    {
        $q = fn (string $question, string $answer) => ['question' => $question, 'answer' => "<p>{$answer}</p>"];

        return $this->defaults([
            'section_id' => 'faq',
            'eyebrow' => null,
            'heading' => 'Veelgestelde vragen',
            'intro' => null,
            'background' => 'light',
            'items' => [
                $q('Mijn cliënten komen via mond-tot-mond. Heb ik dit wel nodig?', 'Mond-tot-mond is goud waard, maar je hebt het niet in de hand. Ook wie je via een vriend leert kennen, kijkt eerst op je website. Wij zorgen dat die persoon dan ook echt boekt, en dat er daarnaast nieuwe mensen bijkomen.'),
                $q('Werk ik dan niet te afstandelijk als mensen online boeken?', 'Integendeel. Wie twijfelt om te bellen, kan nu in alle rust een moment kiezen. Het persoonlijke contact begint gewoon bij de eerste afspraak.'),
                $q('Ik heb al een website. Kunnen jullie daarop verder bouwen?', 'Nee, en dat is net de kracht. Online boeken, je aanvragen in één overzicht, de telefoonassistent en de reviews werken alleen samen als alles op één systeem draait. Daarom bouwen we je website opnieuw op ons eigen platform. Je huidige teksten en beelden nemen we waar het kan mee.'),
                $q('Ik ben niet technisch. Lukt dat wel?', 'Je hoeft niets technisch te doen. Wij bouwen en onderhouden alles. Teksten aanpassen kan je wel zelf, als je dat wil.'),
                $q('Wat kost dat?', 'Dat hangt af van wat je praktijk nodig heeft. In de kennismaking krijg je een voorstel met een vaste prijs, zodat je vooraf weet waar je aan toe bent.'),
                $q('Hoe snel staat het er?', 'Meestal binnen een paar weken. In de kennismaking krijg je een concrete planning.'),
            ],
        ]);
    }

    private function agendaCheck(): array
    {
        $q = fn (string $key, string $question, string $role, array $options, array $extra = []) => [
            'key' => $key, 'question' => $question, 'role' => $role, 'input' => 'choice',
            'options' => array_map(fn ($o) => ['label' => $o[0], 'value' => $o[1]], $options),
            ...$extra,
        ];

        return $this->defaults([
            'section_id' => 'agendacheck',
            'eyebrow' => 'Agendacheck voor coaches en therapeuten',
            'heading' => 'Hoeveel cliënten glippen er elke maand door je vingers?',
            'intro' => '<p>Beantwoord 8 korte vragen en zie meteen hoeveel omzet je laat liggen, en waar dat lek zit. Het duurt 2 minuten.</p>',
            'background' => 'dark',
            'questions' => [
                $q('clientwaarde', 'Wat is een nieuwe cliënt gemiddeld waard, alle sessies samen?', 'value', [['Minder dan €300', 200], ['€300 tot €800', 550], ['€800 tot €2.000', 1300], ['Meer dan €2.000', 3000]]),
                $q('aanvragen', 'Hoeveel nieuwe aanvragen krijg je per maand (telefoon, mail, berichten)?', 'volume', [['0 tot 2', 2], ['3 tot 5', 4], ['6 tot 10', 8], ['Meer dan 10', 14]], ['period' => 'month']),
                $q('slotratio', 'Van 10 mensen die contact opnemen, hoeveel worden cliënt?', 'close_rate', [['1 tot 3', 20], ['4 tot 6', 50], ['7 of meer', 75], ['Geen idee', 40]]),
                $q('online_boeken', 'Kan een nieuwe cliënt op je website meteen zelf een afspraak boeken?', 'leak_leads', [['Ja, rechtstreeks in mijn agenda', 0], ['Nee, via een formulier of mail', 15], ['Nee, enkel door te bellen', 25]], [
                    'leak_label' => 'Online boeken', 'leak_tag' => 'lek-online-boeken',
                    'advice' => 'Wie twijfelt, wil niet bellen of op een antwoord wachten. Laat nieuwe cliënten zelf een moment kiezen in je agenda, ook \'s avonds.',
                ]),
                $q('bereikbaarheid', 'Wat gebeurt er als iemand belt terwijl je met een cliënt bezig bent?', 'leak_leads', [['Iemand anders neemt op', 0], ['Voicemail, ik bel dezelfde dag terug', 5], ['Voicemail, ik bel later terug', 10], ['Ze moeten zelf opnieuw proberen', 20]], [
                    'leak_label' => 'Bereikbaarheid tijdens sessies', 'leak_tag' => 'lek-bereikbaarheid',
                    'info' => 'Iemand die hulp zoekt, neemt vaak pas na lang twijfelen contact op. Krijgt die geen gehoor, dan is de moed snel weer weg.',
                    'advice' => 'Wie je niet bereikt, belt de volgende op zijn lijstje. Geef bellers een alternatief: een link om meteen zelf te boeken.',
                ]),
                $q('reactiesnelheid', 'Hoe snel antwoord je op een mail of bericht van iemand nieuw?', 'leak_clients', [['Binnen het uur', 0], ['Dezelfde dag', 10], ['De volgende dag of later', 20]], [
                    'leak_label' => 'Reactiesnelheid', 'leak_tag' => 'lek-reactie',
                    'info' => 'Bedrijven die binnen het uur reageren, hebben bijna 7 keer meer kans op een echt gesprek dan wie een uur langer wacht (Harvard Business Review, 2011).',
                    'advice' => 'Hoe langer iemand wacht, hoe groter de kans dat die al bij iemand anders zit. Zorg dat elke aanvraag meteen een antwoord krijgt, ook als jij bezig bent.',
                ]),
                $q('opvolging', 'Wat doe je met mensen die interesse tonen maar nog niet boeken?', 'leak_clients', [['Ik volg ze zelf op', 0], ['Soms, als ik eraan denk', 10], ['Niets, ze komen wel terug als ze willen', 20]], [
                    'leak_label' => 'Opvolging van twijfelaars', 'leak_tag' => 'lek-opvolging',
                    'advice' => 'Twijfelen is normaal bij een persoonlijke stap. Een vriendelijk bericht na een paar dagen helpt veel mensen over de drempel.',
                ]),
                $q('reviews', 'Vraag je tevreden cliënten om een Google-review?', 'leak_leads', [['Altijd', 0], ['Soms', 5], ['Nooit', 10]], [
                    'leak_label' => 'Reviews', 'leak_tag' => 'lek-reviews',
                    'advice' => 'Nieuwe cliënten kiezen op vertrouwen. Reviews van mensen zoals zij doen meer dan elke tekst over jezelf.',
                ]),
            ],
            'mode' => 'amount',
            'default_value' => 550,
            'default_volume' => 4,
            'default_close_rate' => 40,
            'max_close_rate' => 90,
            'max_loss' => 35,
            'low_factor' => 50,
            'result_period' => 'year',
            'price' => null,
            'price_text' => null,
            'gate_heading' => 'Waar mogen we je resultaat naartoe sturen?',
            'gate_text' => 'Je ziet je resultaat meteen, met per lek een tip die je zelf kan toepassen.',
            'phone_required' => false,
            'gate_button' => 'Toon mijn resultaat',
            'privacy_note' => 'We gebruiken je gegevens enkel om je verder te helpen. Geen spam.',
            'result_heading' => '{voornaam}, je laat naar schatting {laag_jaar} tot {hoog_jaar} per jaar liggen.',
            'result_heading_score' => '{voornaam}, {score} van de {totaal} punten zijn in orde.',
            'result_text' => 'Dat is geld van mensen die je wilden contacteren, maar bij iemand anders terechtkwamen. Je grootste lek: {grootste_lek}.',
            'disclaimer' => 'Een voorzichtige schatting op basis van je antwoorden. Geen belofte, wel een goed beeld van waar je cliënten verliest.',
            'cta_label' => 'Toon me hoe ik dit oplos',
            'link_type' => 'url',
            'href' => '#kennismaking',
            'ghl' => ['tags' => ['agendacheck-ingevuld', 'campagne-volle-agenda'], 'source' => 'Meta – Agendacheck coaches'],
            // Dezelfde algemene resultaatvelden in GHL als de lekkencheck (aangemaakt 07/11/2026).
            'ghl_result' => [
                'result_year' => 'zy6ZouJ87Xh0JJsOT2PN',
                'lost_clients' => 'UbTsyUpDpiyzYXbvUCut',
                'top_leak' => '64qSy7SnVtjKKoIvcIOy',
                'top_leak_advice' => 'XvbueypCJ1VX8zur1PBo',
                'leaks' => 'ndaGvccdMEoRefPl5lwo',
            ],
        ]);
    }
};
