<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;

/**
 * Omzetcheck-teksten v2 (16/12/2026) op /website-die-verkoopt en de variant met de
 * calculator direct onder de hero: nieuwe resultaattekst, knop en kleine lettertjes
 * in het blok conversion_calculator, nieuwe kop en intro in het agendablok #scan.
 */
return new class extends Migration
{
    private const SLUGS = ['website-die-verkoopt', 'website-die-verkoopt-calculator'];

    public function up(): void
    {
        foreach (Page::query()->whereIn('slug', self::SLUGS)->get() as $page) {
            foreach ($page->sections as $section) {
                $content = $section->content;

                if ($section->section_type === 'conversion_calculator') {
                    $content['result_text'] = "Dat zijn elke maand {aantal} aanvragen die nu bij je concurrent terechtkomen. En dat blijft zo, tot er iets aan je website verandert.\nHet goede nieuws: dit is op te lossen. In een gratis websitescan van 30 minuten tonen we je waar jouw website klanten laat liggen, en hoe wij dat voor je oplossen.";
                    $content['cta_label'] = 'Toon me hoe ik dit oplos';
                    $content['disclaimer'] = 'Schatting op basis van jouw cijfers en een haalbare conversie van 3%.';
                } elseif ($section->section_type === 'booking' && ($content['section_id'] ?? null) === 'scan') {
                    $content['heading'] = 'Stop met klanten verliezen aan je concurrent';
                    $content['intro'] = '<p>✓ We lichten je website vooraf door<br>✓ Je ziet waar je klanten verliest: in Google, in ChatGPT en op je site zelf<br>✓ We tonen je hoe wij dat oplossen, en wat het je oplevert<br>✓ 30 minuten, online en gratis</p><p>Elke maand dat je wacht, gaan die aanvragen naar iemand anders.</p>';
                } else {
                    continue;
                }

                $section->update(['content' => $content]);
            }
        }
    }

    public function down(): void
    {
        // Bewust leeg: de vorige teksten staan in de versiegeschiedenis van de pagina's.
    }
};
