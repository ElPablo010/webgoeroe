<?php

use App\Filament\Schemas\Sections\FeatureBandFields;
use App\Models\Page;
use Webgoeroe\Core\Core;

/**
 * Blok "Tekst en tegels" (sleutel feature_band): eigen achtergrondkeuze met
 * Donkerblauw, en de ruimte tussen secties volgt die keuze.
 */
function textAndTilesHtml(array $tiles, array $next = [], array $before = []): string
{
    $page = Page::create(['title' => 'Tegels', 'slug' => 'tegels', 'locale' => 'nl', 'published' => true]);

    $page->sections()->create(['section_type' => 'text', 'position' => 0, 'content' => ['heading' => 'Vooraf', 'section_id' => 'vooraf'] + $before]);
    $page->sections()->create(['section_type' => 'feature_band', 'position' => 1, 'content' => ['heading' => 'Op maat', 'section_id' => 'maatwerk'] + $tiles]);
    $page->sections()->create(['section_type' => 'text', 'position' => 2, 'content' => ['heading' => 'Daarna', 'section_id' => 'daarna'] + $next]);

    return test()->get('/tegels')->assertOk()->getContent();
}

function sectionClasses(string $html, string $id): string
{
    preg_match('/<section[^>]*id="'.$id.'"[^>]*class="([^"]*)"/', $html, $matches);

    return $matches[1] ?? '';
}

it('houdt een bestaande sectie zonder keuze donkerblauw en geeft de sectie erna haar ruimte', function (array $content) {
    $html = textAndTilesHtml($content);

    expect(sectionClasses($html, 'maatwerk'))->toContain('bg-slate-900')->not->toContain('wg-same-bg')
        ->and(sectionClasses($html, 'daarna'))->not->toContain('wg-same-bg');
})->with([
    'sleutel ontbreekt' => [[]],
    'lege waarde' => [['background' => null]],
]);

it('gedraagt zich als een gewoon blok bij een lichte achtergrond', function () {
    $html = textAndTilesHtml(['background' => 'dark']);

    expect(sectionClasses($html, 'maatwerk'))->toContain('bg-white')->toContain('wg-same-bg')->not->toContain('bg-slate-900')
        ->and(sectionClasses($html, 'daarna'))->toContain('wg-same-bg');
});

it('geeft de sectie erna ruimte als de gekozen kleur verschilt', function () {
    $html = textAndTilesHtml(['background' => 'light']);

    expect(sectionClasses($html, 'maatwerk'))->toContain('bg-slate-100')->not->toContain('wg-same-bg')
        ->and(sectionClasses($html, 'daarna'))->not->toContain('wg-same-bg');
});

it('biedt Donkerblauw enkel bij dit blok aan', function () {
    $options = fn (string $type): array => Core::blocks()->describe($type)['fields'] ?? [];

    expect(json_encode($options('feature_band')))->toContain(FeatureBandFields::DARK_BLUE)
        ->and(json_encode($options('text')))->not->toContain(FeatureBandFields::DARK_BLUE)
        ->and(Core::blocks()->all()['feature_band']['label'])->toBe('Tekst en tegels');
});
