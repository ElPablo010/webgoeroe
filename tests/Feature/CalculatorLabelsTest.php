<?php

use Illuminate\Support\Facades\Blade;

function renderMissedCallsCalculator(array $content): string
{
    return Blade::render('<x-site.sections.calculator :content="$content" />', ['content' => $content]);
}

it('keeps the missed-call questions by default', function () {
    expect(renderMissedCallsCalculator(['heading' => 'Wat kost het?', 'missed_label' => null]))
        ->toContain('Gemiste oproepen per week')
        ->toContain('Hoeveel procent van die bellers werd klant? (%)');
});

it('shows custom questions when they are filled in', function () {
    expect(renderMissedCallsCalculator([
        'heading' => 'Wat kost het?',
        'missed_label' => 'Aanvragen per week waar je te laat op reageert',
        'rate_label' => 'Hoeveel procent daarvan wordt normaal klant? (%)',
    ]))
        ->toContain('Aanvragen per week waar je te laat op reageert')
        ->toContain('Hoeveel procent daarvan wordt normaal klant? (%)')
        ->not->toContain('Gemiste oproepen per week');
});
