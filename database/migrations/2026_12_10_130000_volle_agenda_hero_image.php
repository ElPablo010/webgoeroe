<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Http\UploadedFile;
use Webgoeroe\Core\Services\WebsiteMediaService;

/**
 * Landingspagina /volle-agenda (A en variant B): beeld naast de tekst in de hero.
 * Een coach in gesprek met een cliënt, over de schouder van de cliënt (AI-gegenereerd,
 * Higgsfield; zakelijk, niet spiritueel). Beeld staat in de repo en komt zo live mee
 * in de library.
 *
 * Enkel voor een hero die nog geen beeld heeft; wat in de admin is aangepast blijft staan.
 */
return new class extends Migration
{
    private const SLUGS = ['volle-agenda', 'volle-agenda-variant-b'];

    private const IMAGE_SOURCE = 'resources/images/landing/hero-coach-sessie.jpg';

    private const ALT = 'Coach in een gesprek met een cliënt, glimlachend en aandachtig luisterend';

    public function up(): void
    {
        $heroes = Page::query()->whereIn('slug', self::SLUGS)->get()
            ->map(fn (Page $page) => $page->sections->firstWhere('section_type', 'hero'))
            ->filter(fn ($hero) => $hero && empty($hero->content['image']['src'] ?? null));

        $path = base_path(self::IMAGE_SOURCE);

        if ($heroes->isEmpty() || ! is_file($path)) {
            return;
        }

        try {
            $media = app(WebsiteMediaService::class)
                ->store(new UploadedFile($path, basename($path), 'image/jpeg', null, true));
        } catch (\Throwable) {
            return;
        }

        foreach ($heroes as $hero) {
            $content = $hero->content;
            $content['image'] = ['src' => $media->url, 'alt' => self::ALT];
            $content['image_layout'] = 'side';

            $hero->update(['content' => $content]);
        }
    }

    public function down(): void
    {
        // Bewust leeg: het beeld blijft in de library.
    }
};
