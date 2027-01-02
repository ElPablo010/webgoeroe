<?php

// Eenmalig: vakmannenpagina (concept) klaarzetten. Gebruik: php import.php <app-map> [--go]. Zonder --go: enkel controleren.
$app = rtrim($argv[1] ?? '', '/');
$go = in_array('--go', $argv, true);
require $app.'/vendor/autoload.php';
(require $app.'/bootstrap/app.php')->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Webgoeroe\Core\Agenda\Agenda;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Models\Billing\Product;
use Webgoeroe\Core\Services\WebsiteMediaService;
use Webgoeroe\Core\Support\CustomForm;
use Webgoeroe\Core\Support\PageContent;

$stop = function (string $why): never { fwrite(STDERR, "STOP: $why\n"); exit(1); };
$page = Core::model('page')::query()->where('slug', 'vakmannen-groei')->first() ?? $stop('pagina niet gevonden');
$page->published && $stop('pagina staat gepubliceerd');
foreach (['opstartgesprek', 'gratis-adviesgesprek'] as $key) {
    $type = Agenda::types()[$key] ?? $stop("agenda $key ontbreekt");
    $type->isPaid() && $stop("agenda $key is betalend");
}
$sections = json_decode((string) file_get_contents(__DIR__.'/secties-definitief.json'), true, flags: JSON_THROW_ON_ERROR);
echo 'Pagina ', $page->id, ', ', count($sections), " secties, concept\n";
if (! $go) { echo "Controle ok, niets gewijzigd\n"; exit; }

$media = [];
foreach (['overzicht-elektro-peeters', 'ontwerp-strak', 'ontwerp-stoer', 'ontwerp-warm'] as $name) {
    $file = $name.'.webp';
    $item = Core::model('website_media')::query()->where('original_filename', $file)->first()
        ?? app(WebsiteMediaService::class)->storeFromBinary((string) file_get_contents(__DIR__.'/'.$file), $file);
    $media['/storage/website-media/OPLADEN-'.$file] = $item->url;
    echo "Media $file: {$item->url}\n";
}

// Aparte diensten zonder opstartkost: "Website Groei" heeft er een van 1.000 euro.
$product = function (string $name, int $cents): int {
    $p = Product::query()->firstOrCreate(['name' => $name], ['price_excl_cents' => $cents, 'setup_excl_cents' => 0, 'vat_rate' => '21', 'active' => true, 'recurring' => true, 'interval_months' => 1]);
    echo "Dienst $name: {$p->id}\n";

    return (int) $p->id;
};
$half = fn (string $label, string $type, string $target): array => [...CustomForm::field($label, $type, true, target: $target), 'width' => 'half'];
$form = Core::model('form')::query()->firstOrCreate(['name' => 'Klantensysteem bestellen'], [
    'button_label' => 'Bestellen',
    // Eenmalig: enkel de eerste maand, zonder automatische inning.
    'payment' => ['enabled' => true, 'mode' => 'once'],
    'agenda' => ['enabled' => true, 'type' => 'opstartgesprek', 'talk_enabled' => true, 'talk_type' => 'gratis-adviesgesprek'],
    'fields' => [
        [...CustomForm::field('Jouw keuze', 'services', true), 'key' => 'dienst', 'settings' => ['multiple' => false, 'items' => [
            ['product_id' => $product('WebGoeroe Groei', 14700), 'label' => 'Het klantensysteem', 'line' => 'WebGoeroe Groei'],
            ['product_id' => $product('WebGoeroe Autopilot', 29700), 'label' => 'Het klantensysteem + telefoonassistent', 'line' => 'WebGoeroe Autopilot'],
        ]]],
        $half('Voornaam', 'text', 'first_name'), $half('Achternaam', 'text', 'last_name'),
        $half('Gsm', 'tel', 'phone'), $half('E-mail', 'email', 'email'),
        $half('Bedrijfsnaam', 'text', 'company'), $half('Ondernemingsnummer', 'text', 'vat_number'),
        CustomForm::field('Straat en nummer', 'text', true, target: 'street'),
        $half('Postcode', 'text', 'postal_code'), $half('Gemeente', 'text', 'city'),
        [...CustomForm::field('Voorwaarden', 'checkboxes', true), 'options' => ['Ik ga akkoord met de [algemene voorwaarden](/algemene-voorwaarden) en de maandelijkse betaling']],
    ],
]);
echo 'Formulier: ', $form->submissionType(), "\n";

array_walk_recursive($sections, function (&$value) use ($media, $form): void {
    $value = $media[$value] ?? ($value === 'INVULLEN-type-van-het-bestelformulier' ? $form->submissionType() : $value);
});
preg_match('/OPLADEN-|INVULLEN-/', (string) json_encode($sections)) && $stop('er staat nog een invulplek in de secties');
PageContent::ensureOriginal($page);
PageContent::replaceSections($page, $sections, source: 'mcp', note: 'Nieuwe vakmannenpagina via Claude');
$page->refresh();
echo 'Klaar: ', $page->sections()->count(), ' secties, gepubliceerd: ', $page->published ? 'JA' : 'nee', "\n";
