<?php

use App\Models\FormSubmission;
use Webgoeroe\Core\Forms\FormPayload;

/** Detailvenster van een aanvraag: de omzetcheck in drie groepen, andere types zoals voorheen. */
function omzetcheckSubmission(array $data = []): FormSubmission
{
    return FormSubmission::create([
        'type' => 'omzetcheck',
        'data' => [
            'first_name' => 'Testa', 'email' => 'testa@voorbeeld.test', 'phone' => '0470 00 00 00',
            'website' => 'https://voorbeeld.test', 'sector' => 'Bouw & renovatie',
            'visitors' => 500, 'leads' => 0, 'close' => 1, 'value' => 700,
            'yearly' => 252, 'amount' => '€ 252', 'extra_leads' => '3',
            'herkomst' => 'meta | testcampagne',
            'attribution' => ['utm_source' => 'meta', 'utm_campaign' => 'testcampagne'],
            ...$data,
        ],
        'page_url' => 'https://voorbeeld.test/omzetcheck?fbclid=abc123',
    ]);
}

function submissionView(FormSubmission $submission): string
{
    return view('core::filament.form-submissions.view', ['record' => $submission->refresh()])->render();
}

it('toont een omzetcheck in drie groepen met de echte vragen en opmaak', function () {
    $html = submissionView(omzetcheckSubmission());
    $text = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('#<details.*?</details>#s', '', $html))));

    expect($text)->toContain(
        'Contact Voornaam Testa E-mail testa@voorbeeld.test',
        'Gsm 0470 00 00 00 Website https://voorbeeld.test',
        'Wat Testa invulde Wat doe je? Bouw &amp; renovatie Websitebezoekers per maand 500 Aanvragen per maand 0 Hoeveel % wordt klant 1% Waarde per klant € 700',
        'Resultaat dat Testa te zien kreeg Loopt naar schatting mis € 252 per jaar Extra aanvragen mogelijk 3 per maand',
    )
        ->not->toContain('Yearly', 'Attribution', 'utm_source', '{', 'fbclid', 'Herkomst', 'Overige');
});

it('zet herkomst, advertentie en pagina leesbaar onder Bron', function () {
    $html = submissionView(omzetcheckSubmission());

    preg_match('#<details.*?</details>#s', $html, $details);

    expect($details[0])->toContain('Herkomst', 'meta | testcampagne', 'Advertentiebron', 'Campagne', 'Pagina', 'fbclid=abc123')
        ->not->toContain('{', 'utm_');
});

it('werkt voor een oudere aanvraag zonder alle velden en houdt onbekende velden zichtbaar', function () {
    $submission = FormSubmission::create(['type' => 'omzetcheck', 'data' => ['email' => 'oud@voorbeeld.test', 'visitors' => '1500', 'oud_veld' => 'blijft']]);
    $html = submissionView($submission);

    expect($html)->toContain('Wat de bezoeker invulde', '1.500', 'Overige', 'blijft')
        ->not->toContain('Resultaat dat');
});

it('laat een contactaanvraag zoals ze was', function () {
    $submission = FormSubmission::create([
        'type' => 'contact',
        'data' => ['first_name' => 'Testa', 'message' => 'Hallo', 'value' => '5'],
        'page_url' => 'https://voorbeeld.test/contact',
    ]);
    $html = submissionView($submission);

    expect($html)->toContain('Voornaam', 'Bericht', 'Value', 'https://voorbeeld.test/contact')
        ->not->toContain('data-submission-group', 'Waarde per klant');
});

it('verandert niets aan wat doorgestuurd wordt', function () {
    $answers = collect(FormPayload::buildForType(omzetcheckSubmission())['answers'])->keyBy('key');

    expect($answers['value']['label'])->toBe('Value')
        ->and($answers['close']['text'])->toBe('1')
        ->and($answers->keys()->all())->toContain('yearly', 'attribution');
});

it('toont het antwoord op 10 en het sectorgemiddelde, zonder het percentage te herhalen', function () {
    $html = submissionView(omzetcheckSubmission(['won' => 0, 'close' => 0, 'sector_average_used' => 3]));
    $text = trim(preg_replace('/\s+/', ' ', strip_tags($html)));

    expect($text)->toContain('Van 10 aanvragen, hoeveel worden er klant? 0 op 10', 'Gerekend met sectorgemiddelde 3 op 10')
        ->not->toContain('Hoeveel % wordt klant', 'Overige');
});
