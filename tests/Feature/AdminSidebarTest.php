<?php

use Webgoeroe\Core\Enums\UserRole;
use Webgoeroe\SeoGrowth\Filament\Pages\SeoSettings;
use App\Models\User;
use Filament\Facades\Filament;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

/**
 * De zijbalk van het adminpanel: de groepsvolgorde en de uitlogknop.
 *
 * Allebei dingen die stilletjes sneuvelen. De volgorde valt terug op
 * "volgorde van ontdekken" zodra `navigationGroups()` wegvalt, en de uitlogknop
 * hangt aan een render hook die niemand opmerkt als hij niet meer vuurt.
 */
it('zet de groepen in een vaste volgorde, met Instellingen onderaan', function () {
    $groups = array_map(
        fn ($group) => is_string($group) ? $group : $group->getLabel(),
        Filament::getPanel('admin')->getNavigationGroups(),
    );

    // "Vindbaarheid" blijft in de lijst van de core voor sites op een oudere Groei-module; deze site toont "SEO".
    expect($groups)->toBe(['Website', 'Leads', 'Verkoop', 'Automatisaties', 'Advertenties', 'Social media', 'Telefoonassistent', 'Agenda', 'SEO', 'Vindbaarheid', 'Reviews', 'Instellingen']);
});

it('toont een uitlogknop onderaan de zijbalk', function () {
    actingAs(User::factory()->create(['role' => UserRole::SuperAdmin]));

    get(SeoSettings::getUrl())
        ->assertOk()
        ->assertSee('Uitloggen')
        ->assertSee(Filament::getPanel('admin')->getLogoutUrl(), false);
});

it('rendert de groepen in volgorde, met uitloggen als laatste', function () {
    actingAs(User::factory()->create(['role' => UserRole::SuperAdmin]));

    $html = get(SeoSettings::getUrl())->assertOk()->getContent();

    // Positie in de markup = positie op het scherm. Zo vangen we ook een render
    // hook die op de verkeerde plek hangt, wat een losse assertSee niet ziet.
    $at = fn (string $needle) => strpos($html, $needle);

    // "Uitloggen" staat twee keer op de pagina: ook in het accountmenu rechts­
    // boven. De zijbalk-knop is de laatste, dus strrpos in plaats van strpos.
    $logout = strrpos($html, 'Uitloggen');

    // Groepen uit de navigatie zelf: die woorden staan ook elders in de HTML.
    $groups = array_values(array_filter(array_map(
        fn ($group) => $group->getLabel(),
        filament()->getNavigation(),
    )));

    expect($groups)->toBe(['Website', 'Leads', 'Verkoop', 'Automatisaties', 'Agenda', 'SEO', 'Reviews', 'Instellingen'])
        ->and($at('Instellingen'))->toBeLessThan($logout);
});

it('toont die knop niet aan wie niet ingelogd is', function () {
    get(SeoSettings::getUrl())
        ->assertRedirect()
        ->assertDontSee('Uitloggen');
});
