<?php

use App\Models\Page;
use Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground;

/**
 * Achtergrond "Donkerpaars" (deep_purple) voor de hoofd-CTA/agenda-sectie.
 * De keuze komt uit config/core.php; .wg-bg-deep in app.css zet de lichte
 * sectieviews om naar licht op donker.
 */
it('biedt Donkerpaars aan als achtergrondkeuze voor elk blok', function () {
    expect(SectionBackground::options())
        ->toHaveKey('deep_purple')
        ->and(SectionBackground::options()['deep_purple'])->toBe('Donkerpaars')
        ->and(SectionBackground::isDark('deep_purple'))->toBeTrue()
        ->and(SectionBackground::classes('deep_purple'))
        ->toContain('bg-primary-950')
        ->toContain('wg-bg-deep')
        ->toContain('text-white');
});

it('laat de bestaande achtergronden ongemoeid', function () {
    expect(SectionBackground::default())->toBe('dark')
        ->and(array_keys(SectionBackground::options()))
        ->toBe(['dark', 'light', 'primary', 'white', 'transparent', 'deep_purple'])
        ->and(SectionBackground::isDark('dark'))->toBeFalse();
});

it('rendert de donkerpaarse achtergrond op de agenda- en CTA-sectie', function () {
    $page = Page::create(['title' => 'Afspraak', 'slug' => 'afspraak', 'locale' => 'nl', 'published' => true]);

    $page->sections()->create([
        'section_type' => 'booking',
        'position' => 0,
        'content' => [
            'heading' => 'Plan je gesprek',
            'provider' => 'calendly',
            'url' => 'https://calendly.com/voorbeeld/gesprek',
            'background' => 'deep_purple',
            'section_id' => 'agenda',
        ],
    ]);

    $page->sections()->create([
        'section_type' => 'cta',
        'position' => 1,
        'content' => [
            'heading' => 'Klaar om te starten?',
            'background' => 'deep_purple',
            'section_id' => 'afsluiter',
        ],
    ]);

    $html = $this->get('/afspraak')->assertOk()->assertSee('Plan je gesprek')->getContent();

    expect($html)
        ->toMatch('/<section[^>]*id="agenda"[^>]*class="[^"]*wg-bg-deep bg-primary-950 text-white/')
        ->toMatch('/<section[^>]*id="afsluiter"[^>]*class="[^"]*wg-bg-deep bg-primary-950 text-white/');
});

it('heeft de omzetting naar licht-op-donker in de stylesheet', function () {
    $css = file_get_contents(resource_path('css/app.css'));

    expect($css)
        ->toContain('.wg-bg-deep {')
        ->toContain('.wg-bg-deep :is(.bg-white')
        ->toContain('.wg-bg-deep .prose');
});
