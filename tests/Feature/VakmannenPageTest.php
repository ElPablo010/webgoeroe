<?php

use App\Filament\Schemas\Sections\CustomerStoryFields;
use App\Filament\Schemas\Sections\SystemPartsFields;
use App\Models\Page;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Filament\Resources\Pages\PageResource;
use Webgoeroe\Core\Livewire\Forms\CustomFormComponent;
use Webgoeroe\Core\Support\PageContent;

function renderSection(string $view, array $content): string
{
    return Blade::render("<x-site.sections.{$view} :content=\"\$content\" />", ['content' => $content]);
}

it('offers the blocks in the page builder', function (string $type) {
    expect(Core::blocks()->has($type))->toBeTrue();
})->with(['outcomes', 'customer_proof', 'system_parts', 'customer_story']);

it('shows every part of the system with its drawing and a caption that says it is an example', function () {
    $visuals = array_keys(SystemPartsFields::VISUALS);
    $html = renderSection('system-parts', [
        'heading' => 'Dit zit erin',
        'center' => 'Elke klant brengt de volgende',
        'parts' => array_map(fn ($v) => ['title' => "Deel {$v}", 'circle_label' => "Kort {$v}", 'visual' => $v], $visuals),
    ]);

    foreach ($visuals as $visual) {
        expect($html)->toContain("Deel {$visual}")->toContain("Kort {$visual}")
            ->toContain(SystemPartsFields::CAPTIONS[$visual]);
    }
    expect(substr_count($html, 'class="ks-stage'))->toBe(6);
});

it('renders a part without a drawing or with an unknown one', function () {
    expect(renderSection('system-parts', ['heading' => 'X', 'parts' => [['title' => 'A', 'visual' => 'onbekend'], ['title' => 'B']]]))
        ->toContain('A')->not->toContain('<figure');
});

it('shows the results, the dream question and the customer proof', function () {
    expect(renderSection('outcomes', ['heading' => 'H', 'items' => [['title' => 'Resultaat']], 'dream_heading' => 'Droomvraag?']))
        ->toContain('Resultaat')->toContain('Droomvraag?');
    expect(renderSection('customer-proof', ['heading' => 'H', 'quote' => 'Top <b>', 'name' => 'Klant']))
        ->toContain('"Top &lt;b&gt;"')->toContain('Klant')->not->toContain('<img');
});

it('shows a small line under the package name only when it is filled in', function () {
    $html = fn (array $package) => renderSection('packages', ['heading' => 'P', 'packages' => [['name' => 'Het klantensysteem'] + $package]]);

    expect($html(['subtitle' => 'WebGoeroe Groei']))->toContain('WebGoeroe Groei')
        ->and($html([]))->not->toContain('mt-0.5 text-sm font-medium text-slate-500');
});

it('keeps the existing look of steps and packages unless the new option is chosen', function () {
    $steps = ['heading' => 'Een. Twee.', 'steps' => [['title' => 'Stap']]];
    expect(renderSection('process-steps', $steps))->toContain('01')->not->toContain('ks-steps');
    expect(renderSection('process-steps', $steps + ['layout' => 'path']))->toContain('ks-steps')->not->toContain('01');

    $packages = ['heading' => 'P', 'packages' => [['name' => 'A']], 'cta_label' => 'Start nu', 'link_type' => 'url', 'href' => '#start', 'cta_note' => 'Opzegbaar'];
    expect(renderSection('packages', $packages))->toContain('Start nu')->not->toContain('Opzegbaar');
    expect(renderSection('packages', $packages + ['cta_position' => 'below']))->toContain('Start nu')->toContain('Opzegbaar');
});

it('uses the button text and phone line of the block, also after a re-render', function () {
    $form = Core::model('form')::query()->create([
        'name' => 'Contact', 'button_label' => 'Versturen',
        'fields' => [['key' => 'name', 'label' => 'Naam', 'type' => 'text', 'required' => true]],
    ]);
    $page = Page::query()->create(['title' => 'V', 'slug' => 'v-test', 'locale' => 'nl', 'published' => true]);
    $section = $page->sections()->create(['section_type' => 'form', 'position' => 0, 'content' => ['submit_label' => 'Start nu', 'call_phone' => '0456 95 25 54']]);

    Livewire::test(CustomFormComponent::class, ['formIds' => [$form->getKey()], 'sectionId' => $section->getKey()])
        ->assertSee('Start nu')->assertSee('tel:+32456952554', false)->assertDontSee('Versturen')
        ->call('submit')
        ->assertSee('Start nu');

    Livewire::test(CustomFormComponent::class, ['formIds' => [$form->getKey()]])
        ->assertSee('Versturen')->assertDontSee('Liever eerst even bellen');
});

it('toont de pijl na de laatste stap enkel als de schakelaar aan staat', function () {
    $render = fn (array $extra) => view('components.site.sections.process-steps', ['content' => [
        'heading' => 'Zo werkt het', 'layout' => 'path', 'steps' => [['title' => 'A'], ['title' => 'B']], ...$extra,
    ]])->render();

    expect($render([]))->not->toContain('ks-onward')
        ->and(substr_count($render(['continues' => true]), 'ks-onward'))->toBe(1);
});

it('tells the customer story with one phone screen per step', function () {
    $screens = array_keys(CustomerStoryFields::SCREENS);
    $html = renderSection('customer-story', [
        'heading' => 'Zo gaat het',
        'customer' => 'Els',
        'steps' => array_map(fn ($s) => ['time' => '10u12', 'title' => "Stap {$s}", 'screen' => $s], $screens),
    ]);

    foreach ($screens as $screen) {
        expect($html)->toContain("Stap {$screen}");
    }
    expect(substr_count($html, 'ks-story-g'))->toBe(count($screens))
        ->and(substr_count($html, 'Gsm van Els'))->toBe(3)
        ->and(substr_count($html, 'Jouw gsm'))->toBe(2)
        ->and($html)->toContain(CustomerStoryFields::MESSAGE)->toContain('fictieve klant')
        ->and($html)->toContain('Vorige stap')->toContain('Volgende stap')
        ->and(substr_count($html, 'now: step ==='))->toBe(count($screens));
});

it('skips story steps without a known screen and hides an empty story', function () {
    expect(renderSection('customer-story', ['heading' => 'X', 'steps' => [['title' => 'A', 'screen' => 'onbekend']]]))->not->toContain('ks-story');
});

it('keeps a part in the circle without giving it a row', function () {
    $parts = [['title' => 'Rij een', 'circle_label' => 'Woord een'], ['title' => 'Rij twee', 'circle_label' => 'Woord twee', 'circle_only' => true]];
    expect(renderSection('system-parts', ['heading' => 'X', 'parts' => $parts]))
        ->toContain('Woord twee')->toContain('Rij een')->not->toContain('Rij twee')->not->toContain('ks-no');
});

it('shows a text list with check marks only when asked', function () {
    $content = ['heading' => 'X', 'intro' => '<ul><li>Punt</li></ul>'];
    expect(renderSection('text-media', $content))->not->toContain('ks-checks');
    expect(renderSection('text-media', [...$content, 'list_checks' => true]))->toContain('ks-checks')->toContain('Punt');
});

it('lets a visitor enlarge an image only when asked', function () {
    $media = ['heading' => 'X', 'media' => ['src' => '/storage/a.webp', 'alt' => 'Overzicht']];
    expect(renderSection('text-media', $media))->not->toContain('data-zoom');
    expect(renderSection('text-media', [...$media, 'zoom' => true]))->toContain('data-zoom="/storage/a.webp"')->toContain('Afbeelding vergroten: Overzicht');

    $cards = ['cards' => [['title' => 'Strak', 'media_type' => 'image', 'image' => '/storage/b.webp']]];
    expect(renderSection('cards', $cards))->not->toContain('data-zoom');
    expect(renderSection('cards', [...$cards, 'zoom' => true]))->toContain('data-zoom="/storage/b.webp"');
});

it('shows the system rows without a circle and closes the loop after the last row', function () {
    $content = ['parts' => [['title' => 'Gevonden worden'], ['title' => 'Reviews']]];
    $html = renderSection('system-parts', $content);
    expect($html)->not->toContain('ks-no')->not->toContain('ks-loop')
        ->and(substr_count($html, 'ks-trail-m'))->toBe(1);

    $html = renderSection('system-parts', [...$content, 'loop_text' => 'En die review overtuigt je volgende klant.']);
    expect($html)->toContain('ks-loop')->toContain('En die review overtuigt je volgende klant.')
        ->and(substr_count($html, 'ks-trail-m'))->toBe(2);
});

it('opens and saves the page in the admin with every block, hints included', function () {
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel('admin');
    $page = Page::create(['title' => 'Vakmannen', 'slug' => 'vakmannen-bewerken', 'published' => false]);
    PageContent::replaceSections($page, [
        ['type' => 'customer_proof', 'data' => ['heading' => 'Bewijs', 'image' => '/storage/website-media/case.webp', 'quote' => 'Top.', 'name' => 'Raaminzicht']],
        ['type' => 'customer_story', 'data' => ['heading' => 'Verhaal', 'steps' => [['time' => '10u12', 'title' => 'Sofie belt', 'screen' => 'call']]]],
        ['type' => 'packages', 'data' => ['heading' => 'Prijs', 'packages' => [[
            'name' => 'Het klantensysteem', 'price' => '€147', 'features' => ['Eén overzicht (CRM)'],
            'feature_hints' => [['feature' => 'Eén overzicht (CRM)', 'hint' => 'Alles op één plek.']],
        ]]]],
    ]);

    Livewire::test(PageResource::getPages()['edit']->getPage(), ['record' => $page->getKey()])
        ->call('save')->assertHasNoFormErrors();

    expect(PageContent::sections($page->refresh())[2]['data']['packages'][0]['feature_hints'][0]['hint'])->toBe('Alles op één plek.');
});
