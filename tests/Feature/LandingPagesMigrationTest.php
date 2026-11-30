<?php

use App\Models\Page;
use App\Models\Setting;
use App\Support\LandingPages;
use Illuminate\Support\Facades\DB;

/**
 * De lijst `landing_pages` (oude instelling) gaat naar het vinkje `is_landing` van de core, zonder
 * iets te verliezen; down() zet de lijst terug.
 */
function movedLandingMigration(): object
{
    return require database_path('migrations/2026_11_30_120000_move_landing_pages_to_core.php');
}

it('zet de lijst landing_pages om naar het vinkje en kan terug', function () {
    $a = Page::create(['title' => 'A', 'slug' => 'a', 'published' => true]);
    $b = Page::create(['title' => 'B', 'slug' => 'b', 'published' => true]);
    $c = Page::create(['title' => 'C', 'slug' => 'c', 'published' => true]);

    DB::table('pages')->update(['is_landing' => false]);
    Setting::set(LandingPages::KEY, [$a->id, $c->id]);

    movedLandingMigration()->up();

    expect($a->fresh()->is_landing)->toBeTrue()
        ->and($b->fresh()->is_landing)->toBeFalse()
        ->and($c->fresh()->is_landing)->toBeTrue()
        // De lijst blijft bewaard.
        ->and(LandingPages::ids())->toBe([$a->id, $c->id]);

    // Terugweg: een pagina die ondertussen het vinkje kreeg, komt ook in de lijst.
    $b->update(['is_landing' => true]);
    Setting::set(LandingPages::KEY, []);

    movedLandingMigration()->down();

    expect(LandingPages::ids())->toEqualCanonicalizing([$a->id, $b->id, $c->id]);
});

it('laat de bestaande landingspagina\'s landingspagina na het migreren', function () {
    foreach (['website-die-verkoopt', 'website-die-verkoopt-calculator', 'speed-to-lead-elektriciens', 'lekkencheck-elektriciens'] as $slug) {
        $page = Page::query()->where('slug', $slug)->first();

        if ($page !== null) {
            expect($page->isLanding())->toBeTrue("{$slug} moet een landingspagina zijn");
        }
    }
});
