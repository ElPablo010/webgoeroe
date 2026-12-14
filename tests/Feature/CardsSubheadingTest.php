<?php

use Illuminate\Support\Facades\Blade;

it('toont een punt dat met "# " begint als tussentitel zonder vinkje', function () {
    $html = Blade::render('<x-site.sections.cards :content="$content" />', ['content' => [
        'cards' => [['title' => 'Extra modules', 'features' => ['# Gratis bij Autopilot', 'Webshop']]],
    ]]);

    expect($html)
        ->toContain('first:pt-0">Gratis bij Autopilot</li>')
        ->not->toContain('# Gratis')
        ->toContain('Webshop');
});
