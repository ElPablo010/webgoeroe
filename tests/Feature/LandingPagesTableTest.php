<?php

use App\Models\Page;
use App\Models\User;
use Livewire\Livewire;
use Webgoeroe\Core\Filament\Resources\Pages\Pages\ListPages;

/**
 * Pagina's: het vinkje "Landingspagina" (core 0.63) en het filter op type, zodat je de
 * advertentiepagina's snel terugvindt.
 */
beforeEach(fn () => $this->actingAs(User::factory()->create()));

it('shows which pages are landing pages and filters on type', function () {
    $over = Page::create(['title' => 'Over ons', 'slug' => 'over-ons', 'published' => true]);
    $actie = Page::create(['title' => 'Website die verkoopt', 'slug' => 'actie', 'published' => true, 'is_landing' => true]);

    Livewire::test(ListPages::class)
        ->assertTableColumnStateSet('is_landing', true, $actie)
        ->assertTableColumnStateSet('is_landing', false, $over)
        ->filterTable('type', 'landing')
        ->assertCanSeeTableRecords([$actie])
        ->assertCanNotSeeTableRecords([$over])
        ->filterTable('type', 'page')
        ->assertCanSeeTableRecords([$over])
        ->assertCanNotSeeTableRecords([$actie]);
});
