<?php

use Illuminate\Support\Facades\Blade;

it('toont een info-icoon enkel bij punten met uitleg', function () {
    $html = Blade::render('<x-site.sections.packages :content="$content" />', ['content' => [
        'packages' => [[
            'name' => 'Basis',
            'features' => ['Met uitleg', 'Zonder uitleg'],
            'feature_hints' => [['feature' => 'Met uitleg', 'hint' => 'Dit doet het echt.']],
        ]],
    ]]);

    expect($html)
        ->toContain('Dit doet het echt.')
        ->toContain('aria-label="Meer uitleg"')
        ->toContain('role="tooltip"')
        ->and(substr_count($html, 'aria-label="Meer uitleg"'))->toBe(1)
        ->and($html)->toContain('Zonder uitleg');
});

it('rendert pakketten zonder uitleg exact als voorheen', function () {
    $html = Blade::render('<x-site.sections.packages :content="$content" />', ['content' => [
        'packages' => [['name' => 'Basis', 'features' => ['Eén punt']]],
    ]]);

    expect($html)->toContain('Eén punt')->not->toContain('Meer uitleg')->not->toContain('role="tooltip"');
});
