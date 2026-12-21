<?php

use App\Models\Page;
use Livewire\Livewire;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Livewire\Forms\CustomFormComponent;
use Webgoeroe\Core\Support\CustomForm;

// Bestelformulier op /pakketten (core 0.69): het herhaalbare inhoudsscript, de drie stappen, de
// voorwaarden en de totalen. Alles in de testomgeving: er gaat niets naar Make, Meta of GHL.

function seedOrderForm(): int
{
    if (! Page::where('slug', 'pakketten')->exists()) {
        $page = Page::create(['title' => 'Pakketten', 'slug' => 'pakketten', 'published' => true]);
        $page->sections()->create(['section_type' => 'packages', 'position' => 0, 'content' => ['section_id' => 'website', 'packages' => [['name' => 'Groei', 'price' => '197']]]]);
        $page->sections()->create(['section_type' => 'cta', 'position' => 1, 'content' => ['section_id' => 'aanvraag', 'heading' => 'Start']]);
    }

    ob_start();
    require base_path('../assets/herontwerp/inhoud/08-bestelformulier.php');
    ob_end_clean();

    return (int) Core::model('form')::query()->where('name', 'Bestelformulier')->value('id');
}

function orderComponentForSite(int $id)
{
    test()->travel(-1)->minutes();
    $component = Livewire::test(CustomFormComponent::class, ['formIds' => [$id]]);
    test()->travelBack();

    return $component;
}

it('zet het bestelformulier op de pagina en is herhaalbaar', function () {
    $id = seedOrderForm();
    $again = seedOrderForm();

    expect($again)->toBe($id)
        ->and(Core::model('form')::query()->where('name', 'Bestelformulier')->count())->toBe(1);

    $page = Page::where('slug', 'pakketten')->first();
    $form = $page->sections()->where('section_type', 'form')->get();

    expect($form)->toHaveCount(1)
        ->and($form->first()->content['form_type'])->toBe(CustomForm::type($id));

    $this->get('/pakketten')->assertOk()->assertSee('Start met je pakket')->assertSee('forms.custom-form', false);
});

it('toont nergens leverancier, inkoopprijzen of GoHighLevel in het formulier', function () {
    seedOrderForm();

    $html = strtolower($this->get('/pakketten')->assertOk()->getContent());

    expect($html)->not->toContain('gohighlevel')->not->toContain('inkoop')->not->toContain('marge');
});

it('geeft de vereiste totalen voor de drie scenario\'s', function () {
    $id = seedOrderForm();
    $sets = [
        [['websitepakket', 'Groei'], ['extra_modules', ['Webshop']]],
        [['websitepakket', 'Autopilot'], ['advertentiepakket', 'Versnellen'], ['kanaal', 'Beide'], ['extra_modules', ['Vastgoed']]],
        [['advertentiepakket', 'Start'], ['kanaal', 'Meta Ads']],
    ];
    $expected = [[1000, 247], [250, 1045], [250, 299]];

    foreach ($sets as $i => $answers) {
        $c = orderComponentForSite($id);
        foreach ($answers as [$key, $value]) {
            $c->set("answers.$id.$key", $value);
        }
        $c->call('next');
        if ($i < 2) {
            $c->assertSee('Stap 2 van 3')->call('next');
        } else {
            $c->assertSee('Stap 2 van 2');
        }
        $c->set("answers.$id.first_name", 'Test')->set("answers.$id.last_name", 'Persoon')->set("answers.$id.phone", '0470000000')
            ->set("answers.$id.email", "test{$i}@example.com")->set("answers.$id.company", 'Test BV')
            ->call('submit')->assertHasNoErrors()->assertSet('sent', true);

        $data = Core::model('form_submission')::query()->latest('id')->first()->data;
        expect($data['prijsoverzicht_eenmalig'])->toBe($expected[$i][0])
            ->and($data['prijsoverzicht_per_maand'])->toBe($expected[$i][1]);
    }
});

it('bewaart de gekozen pakketten en extra\'s bij de aanvraag', function () {
    $id = seedOrderForm();
    $c = orderComponentForSite($id);

    $c->set("answers.$id.websitepakket", 'Groei')->set("answers.$id.extra_modules", ['Webshop'])->call('next')->call('next')
        ->set("answers.$id.first_name", 'Test')->set("answers.$id.last_name", 'Persoon')->set("answers.$id.phone", '0470000000')
        ->set("answers.$id.email", 'test@example.com')->set("answers.$id.company", 'Test BV')
        ->call('submit')->assertHasNoErrors();

    $data = Core::model('form_submission')::query()->latest('id')->first()->data;

    expect($data['websitepakket'])->toBe('Groei')->and($data['extra_modules'])->toBe(['Webshop'])
        ->and($data['prijsoverzicht'])->toContain('€1.000')->toContain('€247');
});

it('vraagt minstens één pakket', function () {
    $id = seedOrderForm();

    orderComponentForSite($id)->call('next')->assertHasErrors(["answers.$id.websitepakket"]);
});
