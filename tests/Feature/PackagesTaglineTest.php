<?php

use Illuminate\Support\Facades\Blade;

it('toont het voordeel van een pakket vet boven de korte uitleg', function () {
    $html = Blade::render('<x-site.sections.packages :content="$content" />', ['content' => [
        'packages' => [
            ['name' => 'Groei', 'tagline' => 'Reageer sneller dan je concurrent.', 'intro' => 'Alles van Basis, plus:'],
            ['name' => 'Basis', 'intro' => 'Gevonden worden.'],
        ],
    ]]);

    expect($html)
        ->toContain('<p class="mt-4 font-semibold text-slate-900">Reageer sneller dan je concurrent.</p>')
        ->toContain('<p class="mt-2 text-slate-600">Alles van Basis, plus:</p>')
        ->toContain('<p class="mt-4 text-slate-600">Gevonden worden.</p>');
});
