<?php

use App\Http\Controllers\OmzetcheckController;
use App\Models\FormSubmission;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Http;

/**
 * Gate op de omzetcheck: voornaam + e-mail → resultaat, inzending (lead) en,
 * via de GHL-koppeling van de core (ingesteld door de migratie
 * ghl_via_core_koppeling), contact in GoHighLevel: velden eerst, daarna de tags.
 */
beforeEach(function () {
    config([
        'services.gohighlevel.api_token' => 'test-token',
        'services.gohighlevel.location_id' => 'loc-1',
        'services.gohighlevel.base_url' => 'https://ghl.test',
    ]);
});

function omzetcheckPayload(array $overrides = []): array
{
    return array_merge([
        'first_name' => 'Jan',
        'email' => 'jan@voorbeeld.be',
        'phone' => '0470 12 34 56',
        'site_url' => 'jouwbedrijf.be',
        'sector' => 'Bouw & renovatie',
        'visitors' => 500,
        'leads' => 5,
        'close' => 30,
        'value' => 2000,
        'target' => 3,
    ], $overrides);
}

it('rekent zoals de calculator in de browser', function () {
    $r = OmzetcheckController::calculate(500, 5, 30, 2000, 3);

    expect(round($r['current'], 2))->toBe(1.0)
        ->and(round($r['goal'], 2))->toBe(3.0)
        ->and(round($r['extra_leads'], 2))->toBe(10.0)
        ->and(round($r['yearly']))->toBe(72000.0);
});

it('verdubbelt de conversie als die al boven het doel ligt', function () {
    $r = OmzetcheckController::calculate(1000, 50, 25, 8000, 3);

    expect(round($r['goal'], 2))->toBe(10.0)
        ->and(round($r['extra_leads'], 2))->toBe(50.0);
});

it('weigert een omzetcheck met 0 bij % klant of waarde per klant', function () {
    foreach (['close', 'value'] as $veld) {
        $this->postJson('/omzetcheck', omzetcheckPayload([$veld => 0]))
            ->assertStatus(422)->assertJsonValidationErrors([$veld]);
    }

    expect(FormSubmission::where('type', 'omzetcheck')->count())->toBe(0);
});

it('bewaart de inzending en zet het contact met velden en daarna de starttag in GHL', function () {
    Http::fake([
        'ghl.test/contacts/upsert' => Http::response(['contact' => ['id' => 'c-1']]),
        'ghl.test/contacts/c-1/tags' => Http::response(['tags' => ['omzetcheck-ingevuld']]),
    ]);

    $this->postJson('/omzetcheck', omzetcheckPayload())->assertOk()->assertJson(['ok' => true]);

    $submission = FormSubmission::where('type', 'omzetcheck')->sole();
    expect($submission->data['email'])->toBe('jan@voorbeeld.be')
        ->and($submission->data['yearly'])->toBe(72000)
        ->and($submission->ghl_contact_id)->toBe('c-1');

    $sent = Http::recorded()->map(fn (array $pair) => $pair[0])->values();
    expect($sent)->toHaveCount(2);

    /** @var Request $upsert */
    $upsert = $sent[0];
    expect($upsert->url())->toBe('https://ghl.test/contacts/upsert')
        ->and($upsert->hasHeader('Authorization', 'Bearer test-token'))->toBeTrue()
        ->and($upsert['locationId'])->toBe('loc-1')
        ->and($upsert['email'])->toBe('jan@voorbeeld.be')
        ->and($upsert['firstName'])->toBe('Jan')
        ->and($upsert['source'])->toBe('Omzetcheck website')
        ->and(isset($upsert['tags']))->toBeFalse()
        ->and(collect($upsert['customFields'])->pluck('field_value')->all())
        ->toBe(['€ 72.000', '10', 'Bouw & renovatie']);

    // De tags (ook de starttag) komen pas ná de velden, zodat de eerste mail het bedrag kent.
    expect($sent[1]->url())->toBe('https://ghl.test/contacts/c-1/tags')
        ->and($sent[1]['tags'])->toBe(['campagne-websites', 'omzetcheck-ingevuld']);
});

it('onthoudt het calculatorblok en stuurt de tags en bron van dat blok naar GHL', function () {
    Http::fake([
        'ghl.test/contacts/upsert' => Http::response(['contact' => ['id' => 'c-1']]),
        'ghl.test/contacts/c-1/tags' => Http::response(['tags' => []]),
    ]);
    $page = \Webgoeroe\Core\Core::model('page')::create(['title' => 'Website die verkoopt', 'slug' => 'wdv', 'locale' => 'nl', 'published' => true]);
    $section = $page->sections()->create([
        'section_type' => 'conversion_calculator',
        'sort_order' => 1,
        'content' => ['heading' => 'Wat kost je website je?', 'ghl' => ['tags' => ['wdv-omzetcheck']]],
    ]);
    $other = $page->sections()->create(['section_type' => 'text', 'sort_order' => 2, 'content' => []]);

    // Een blok van een ander type telt niet.
    $this->postJson('/omzetcheck', omzetcheckPayload(['section' => $other->id]))->assertOk();
    expect(FormSubmission::sole()->page_section_id)->toBeNull();

    FormSubmission::query()->delete();
    Http::fake([
        'ghl.test/contacts/upsert' => Http::response(['contact' => ['id' => 'c-1']]),
        'ghl.test/contacts/c-1/tags' => Http::response(['tags' => []]),
    ]);
    $this->postJson('/omzetcheck', omzetcheckPayload(['section' => $section->id]))->assertOk();

    expect(FormSubmission::sole()->page_section_id)->toBe($section->id);
    Http::assertSent(fn (Request $r): bool => str_ends_with($r->url(), '/contacts/upsert') && $r['source'] === 'Website die verkoopt – Wat kost je website je?');
    Http::assertSent(fn (Request $r): bool => str_ends_with($r->url(), '/contacts/c-1/tags') && $r['tags'] === ['wdv-omzetcheck']);

    // Het blok geeft zijn ID mee aan de browser.
    $html = Blade::render('<x-site.sections.conversion-calculator :section="$section" :content="$section->content" />', ['section' => $section]);
    expect($html)->toContain('\u0022section\u0022:'.$section->id);
});

it('toont het resultaat ook als GHL niet bereikbaar is', function () {
    Http::fake(['ghl.test/*' => Http::response('boom', 500)]);

    $this->postJson('/omzetcheck', omzetcheckPayload())->assertOk();

    expect(FormSubmission::where('type', 'omzetcheck')->count())->toBe(1);
});

it('werkt zonder GHL-token en slaat de inzending toch op', function () {
    config(['services.gohighlevel.api_token' => null]);
    Http::fake();

    $this->postJson('/omzetcheck', omzetcheckPayload())->assertOk();

    Http::assertNothingSent();
    expect(FormSubmission::where('type', 'omzetcheck')->count())->toBe(1);
});

it('negeert een bot die het verborgen veld invult', function () {
    Http::fake();

    $this->postJson('/omzetcheck', omzetcheckPayload(['website' => 'http://spam.test']))->assertOk();

    Http::assertNothingSent();
    expect(FormSubmission::count())->toBe(0);
});

it('laat een echte bezoeker door als Chrome het verborgen veld invult', function () {
    Http::fake();

    $this->postJson('/omzetcheck', omzetcheckPayload(['website' => 'https://autofill.test', 'elapsed' => 45000]))->assertOk();

    expect(FormSubmission::where('type', 'omzetcheck')->count())->toBe(1);
});

it('bewaart een inzending met een lange advertentielink als referer', function () {
    Http::fake();
    $referer = 'https://dewebgoeroe.be/website-die-verkoopt?utm_source=meta&fbclid='.str_repeat('a', 400);

    $this->withHeader('referer', $referer)->postJson('/omzetcheck', omzetcheckPayload())->assertOk();

    expect(FormSubmission::where('type', 'omzetcheck')->first()->page_url)->toHaveLength(255);
});

it('vraagt een voornaam en een geldig e-mailadres', function () {
    Http::fake();

    $this->postJson('/omzetcheck', omzetcheckPayload(['first_name' => '', 'email' => 'geen-mail']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['first_name', 'email']);

    Http::assertNothingSent();
});

it('vraagt een verplicht gsm-nummer en weigert onzin', function () {
    Http::fake();

    $this->postJson('/omzetcheck', omzetcheckPayload(['phone' => '0470 12 34 56']))->assertOk();
    expect(\App\Models\FormSubmission::query()->latest('id')->first()->data['phone'])->toBe('0470 12 34 56');

    $this->postJson('/omzetcheck', omzetcheckPayload(['phone' => 'bel me maar']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['phone']);

    $this->postJson('/omzetcheck', omzetcheckPayload(['phone' => '']))
        ->assertStatus(422)
        ->assertJsonValidationErrors(['phone' => 'Vul je gsm-nummer in.']);
});

it('toont eerst het formulier en pas na invullen het resultaat', function () {
    $html = Blade::render('<x-site.sections.conversion-calculator :content="$content" />', [
        'content' => ['heading' => 'Wat kost je website je eigenlijk?', 'sectors' => []],
    ]);

    expect($html)->toContain('Toon mijn resultaat')
        ->toContain('x-show="unlocked"')
        ->toContain('x-model="phone"')
        ->toContain('omzetcheck');
});

it('slaat de gate over als hij in de admin uit staat', function () {
    $html = Blade::render('<x-site.sections.conversion-calculator :content="$content" />', [
        'content' => ['heading' => 'Wat kost je website je eigenlijk?', 'sectors' => [], 'require_contact' => false],
    ]);

    expect($html)->not->toContain('Toon mijn resultaat');
});

it('vult de GHL-agenda voor met de query-parameters van de pagina', function () {
    request()->query->add(['first_name' => 'Jan', 'email' => 'jan@voorbeeld.be']);

    $html = Blade::render('<x-site.sections.booking :content="$content" />', [
        'content' => ['provider' => 'ghl', 'url' => 'https://api.leadconnectorhq.com/widget/booking/abc', 'height' => 700],
    ]);

    expect($html)->toContain('widget/booking/abc?first_name=Jan&amp;email=jan%40voorbeeld.be');
});

it('laat de publieke leadvorm en de GHL-webhook buiten de CSRF-controle', function () {
    // Laravel 13 zet PreventRequestForgery in de web-groep; ValidateCsrfToken
    // uitsluiten werkt niet (live gaf 419). Tests slaan CSRF over, dus check de route.
    foreach (['omzetcheck.store', 'webhooks.ghl.quote-signed'] as $name) {
        expect(Illuminate\Support\Facades\Route::getRoutes()->getByName($name)->excludedMiddleware())
            ->toContain(Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class);
    }
});

it('zet de boekknoppen van de landingspagina om naar /bottleneck-scan', function () {
    $page = App\Models\Page::create(['title' => 'Website die verkoopt', 'slug' => 'website-die-verkoopt', 'locale' => 'nl', 'published' => true]);
    $calc = $page->sections()->create(['section_type' => 'conversion_calculator', 'position' => 0, 'locale' => 'nl',
        'content' => ['link_type' => 'url', 'href' => '#scan', 'cta_label' => 'Ontdek waar jouw website lekt']]);
    $cta = $page->sections()->create(['section_type' => 'cta', 'position' => 1, 'locale' => 'nl',
        'content' => ['ctas' => [['label' => 'Kies een moment', 'href' => 'https://calendly.com/dewebgoeroe/bottleneck-scan']]]]);

    (require database_path('migrations/2026_10_20_090000_landing_page_book_via_bottleneck_scan.php'))->up();

    expect($calc->fresh()->content['href'])->toBe('/bottleneck-scan')
        ->and($cta->fresh()->content['ctas'][0]['href'])->toBe('/bottleneck-scan');
});

it('scrolt de GHL-agenda in beeld als de agenda een geslaagde boeking meldt', function () {
    $html = Blade::render('<x-site.sections.booking :content="$content" />', [
        'content' => ['provider' => 'ghl', 'url' => 'https://api.leadconnectorhq.com/widget/booking/abc', 'height' => 700],
    ]);

    expect($html)->toContain('onMessage')->toContain('scroll-margin-top')->not->toContain('form_embed.js');
});

it('zet de boeking van de landingspagina op de pagina zelf, in de agenda van de campagne', function () {
    $page = App\Models\Page::create(['title' => 'Website die verkoopt', 'slug' => 'website-die-verkoopt', 'locale' => 'nl', 'published' => true]);
    $calc = $page->sections()->create(['section_type' => 'conversion_calculator', 'position' => 0, 'locale' => 'nl',
        'content' => ['link_type' => 'url', 'href' => '/bottleneck-scan']]);
    $scan = $page->sections()->create(['section_type' => 'cta', 'position' => 1, 'locale' => 'nl',
        'content' => ['section_id' => 'scan', 'background' => 'light', 'heading' => 'Ontdek waar jouw website klanten verliest']]);

    (require database_path('migrations/2026_10_20_140000_landing_page_booking_on_page.php'))->up();

    expect($calc->fresh()->content['href'])->toBe('#scan')
        ->and($scan->fresh()->section_type)->toBe('booking')
        ->and($scan->fresh()->content['provider'])->toBe('ghl')
        ->and($scan->fresh()->content['url'])->toContain('knxGUwQTCwM1iGpZ5Sgz')
        ->and($scan->fresh()->content['section_id'])->toBe('scan');
});

it('vult de agenda voor zodra de omzetcheck op dezelfde pagina wordt ingevuld', function () {
    $html = Blade::render('<x-site.sections.booking :content="$content" />', [
        'content' => ['provider' => 'ghl', 'url' => 'https://api.leadconnectorhq.com/widget/booking/abc', 'height' => 700],
    ]);

    expect($html)->toContain('omzetcheck-unlocked.window')->toContain(':src="src"');
});

it('laadt de GHL-iframe als gewone iframe, zonder form_embed.js (dat verborg en lui-laadde hem)', function () {
    $html = Blade::render('<x-site.sections.booking :content="$content" />', [
        'content' => ['provider' => 'ghl', 'url' => 'https://api.leadconnectorhq.com/widget/booking/abc', 'height' => 700],
    ]);

    expect($html)->toContain('<iframe')->not->toContain('loading="lazy"');
});

it('bewaart een optionele website, met https ervoor als ze ingevuld is', function (string $input, ?string $stored) {
    $this->postJson('/omzetcheck', omzetcheckPayload(['site_url' => $input]))->assertOk();

    expect(\App\Models\FormSubmission::latest('id')->first()->data['website'])->toBe($stored);
})->with([
    'leeg' => ['', null],
    'enkel spaties' => ['   ', null],
    'kaal domein' => ['bedrijf.be', 'https://bedrijf.be'],
    'met www' => ['www.bedrijf.be', 'https://www.bedrijf.be'],
    'volledige url' => ['https://bedrijf.be/pad', 'https://bedrijf.be/pad'],
]);

it('aanvaardt de omzetcheck zonder websiteveld', function () {
    $payload = omzetcheckPayload();
    unset($payload['site_url']);

    $this->postJson('/omzetcheck', $payload)->assertOk();
    expect(\App\Models\FormSubmission::latest('id')->first()->data['website'])->toBeNull();
});

it('weigert een website langer dan 255 tekens', function () {
    $this->postJson('/omzetcheck', omzetcheckPayload(['site_url' => 'https://'.str_repeat('a', 250).'.be']))
        ->assertStatus(422)->assertJsonValidationErrors('site_url');
});

it('meldt een nieuwe omzetcheck via WhatsApp en niet per e-mail aan de eigenaar', function () {
    \Illuminate\Support\Facades\Mail::fake();
    Http::fake([
        'graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.1']]]),
        'ghl.test/*' => Http::response(['contact' => ['id' => 'c-1'], 'tags' => []]),
    ]);
    \Webgoeroe\Core\Support\Modules::save([\Webgoeroe\Core\Support\Modules::SMS => true, \Webgoeroe\Core\Support\Modules::SMS_STOP => false, \Webgoeroe\Core\Support\Modules::FOLLOW_UP => true]);
    \Webgoeroe\Core\Messaging\Messaging::saveWhatsapp(['phone_number_id' => '1025178344003294', 'waba_id' => '1432488585050606', 'access_token' => 'EAAG-test', 'app_secret' => 'geheim', 'verify_token' => 'verifieer']);
    \Webgoeroe\Core\Core::model('setting')::set('owner_phone', '0470 11 22 33');
    \Webgoeroe\Core\Support\OwnerNotifier::setFallback(['whatsapp' => true]);

    $this->postJson('/omzetcheck', omzetcheckPayload())->assertOk();

    Http::assertSent(fn (Request $r) => str_contains($r->url(), 'graph.facebook.com')
        && ($r['type'] ?? null) === 'template'
        && $r['template']['name'] === 'nieuwe_aanvraag_melding'
        && $r['template']['components'][0]['parameters'][0]['text'] === 'Jan');
    \Illuminate\Support\Facades\Mail::assertNothingSent();
});
