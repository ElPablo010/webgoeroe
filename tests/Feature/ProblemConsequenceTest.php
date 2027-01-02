<?php

use Illuminate\Support\Facades\Blade;
use Webgoeroe\Core\Core;

function renderProblemConsequence(array $content): string
{
    return Blade::render('<x-site.sections.problem-consequence :content="$content" />', ['content' => $content]);
}

it('is available in the page builder', function () {
    expect(Core::blocks()->has('problem_consequence'))->toBeTrue();
});

it('shows numbered problems with their consequence and the closing line', function () {
    expect(renderProblemConsequence([
        'heading' => 'Je loopt klanten mis',
        'problems' => [
            ['title' => 'Niet gevonden', 'description' => 'Uitleg', 'consequence' => 'die belt een ander.', 'visual' => 'google'],
            ['title' => 'Te laat', 'visual' => 'messages'],
            ['title' => 'Traag', 'visual' => 'website'],
            ['title' => 'Offerte blijft liggen', 'visual' => 'quote'],
            ['title' => 'Weinig reviews', 'visual' => 'reviews'],
        ],
        'closing' => '<p>Van voor af aan.</p>',
    ]))
        ->toContain('Niet gevonden')
        ->toContain('Gevolg:</strong> die belt een ander.')
        ->toContain('dakwerker in de buurt')
        ->toContain('Aanvraag voor een nieuw dak')
        ->toContain('Komt die offerte nog?')
        ->toContain('ks-flip')
        ->toContain('Pagina laadt nog...')
        ->toContain('40 reviews')
        ->toContain('Van voor af aan.');
});

it('uses custom picture texts and keeps the default for a missing line', function () {
    expect(renderProblemConsequence([
        'heading' => 'X',
        'problems' => [['title' => 'A', 'visual' => 'google', 'visual_text' => "loodgieter in Lier\n<b>Jan</b>"]],
    ]))
        ->toContain('loodgieter in Lier')
        ->toContain('&lt;b&gt;Jan&lt;/b&gt;')
        ->toContain('Jij staat hier')
        ->not->toContain('dakwerker in de buurt');
});

it('renders a card without a picture or consequence', function () {
    expect(renderProblemConsequence(['heading' => 'X', 'problems' => [['title' => 'A']]]))
        ->toContain('>A</h3>')
        ->not->toContain('Gevolg:')
        ->not->toContain('aria-hidden');
});
