<?php

use App\Models\FormSubmission;
use App\Models\Page;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Webgoeroe\Core\Agenda\Agenda;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Livewire\Forms\CustomFormComponent;
use Webgoeroe\Core\Models\Billing\Product;
use Webgoeroe\Core\Models\Billing\Subscription;
use Webgoeroe\Core\Models\Payment;
use Webgoeroe\Core\Payments\Payments;
use Webgoeroe\Core\Payments\PaymentSettings;
use Webgoeroe\Core\Support\CustomForm;
use Webgoeroe\Core\Support\Modules;

// Bestellen via een formulier (diensten, betaling en agenda van de core) in het ontwerp van deze site. Geen echt HTTP-verkeer.

beforeEach(function () {
    Mail::fake();
    Modules::save([Modules::SUBSCRIPTIONS => true, Modules::PAYMENTS => true, Modules::AGENDA => true]);
    PaymentSettings::save('mollie', ['mollie' => ['api_key' => 'test_geheimesleutel']]);
    Agenda::save([...(array) Agenda::settings(), 'types' => [
        ['key' => 'start', 'name' => 'Afstemmen', 'duration' => 45],
        ['key' => 'vooraf', 'name' => 'Gratis adviesgesprek', 'duration' => 20],
    ]]);
});

function klantenOrderStatus(string $status): void
{
    Http::fake(function (Request $request) use ($status) {
        return match (true) {
            str_ends_with($request->url(), '/v2/customers') => Http::response(['id' => 'cst_1'], 201),
            $request->method() === 'POST' => Http::response(['id' => 'tr_1', 'status' => 'open', '_links' => ['checkout' => ['href' => 'https://mollie.test/checkout/1']]], 201),
            default => Http::response(['id' => 'tr_1', 'status' => $status, 'customerId' => 'cst_1', 'mandateId' => 'mdt_1']),
        };
    });
}

function klantenOrderForm(array $attributes = [])
{
    $product = fn (string $name, int $cents) => Product::query()->create(['name' => $name, 'price_excl_cents' => $cents, 'vat_rate' => '21', 'active' => true, 'recurring' => true, 'interval_months' => 1])->getKey();
    $services = [...CustomForm::field('Jouw keuze', 'services', true), 'settings' => ['multiple' => false, 'items' => [
        ['product_id' => $product('WebGoeroe Groei', 14700), 'label' => 'Het klantensysteem', 'line' => 'WebGoeroe Groei'],
        ['product_id' => $product('WebGoeroe Autopilot', 29700), 'label' => 'Het klantensysteem + telefoonassistent', 'line' => 'WebGoeroe Autopilot'],
    ]]];

    return Core::model('form')::query()->create([
        'name' => 'Klantensysteem bestellen',
        'payment' => ['enabled' => true, 'mode' => 'monthly'],
        'agenda' => ['enabled' => true, 'type' => 'start', 'talk_enabled' => true, 'talk_type' => 'vooraf'],
        'fields' => [
            $services,
            CustomForm::field('Naam', 'text', true, target: 'name'),
            CustomForm::field('E-mail', 'email', true, target: 'email'),
            [...CustomForm::field('Voorwaarden', 'checkboxes', true), 'options' => ['Ik ga akkoord met de [algemene voorwaarden](/voorwaarden)']],
        ],
        ...$attributes,
    ]);
}

function klantenOrderPage($form, string $layout = 'below'): Page
{
    $page = Page::create(['title' => 'Vakmannen', 'slug' => 'vakmannen-test', 'published' => true]);
    $page->sections()->create(['section_type' => 'form', 'position' => 0, 'content' => ['heading' => 'Start vandaag', 'form_type' => $form->submissionType(), 'form_layout' => $layout]]);

    return $page;
}

function klantenOrderSubmit($form, array $answers = []): Testable
{
    test()->travel(-1)->minutes();
    $component = Livewire::test(CustomFormComponent::class, ['formIds' => [$form->id], 'cartSide' => true]);
    test()->travelBack();

    foreach (['name' => 'Jan Peeters', 'email' => 'jan@example.test', 'voorwaarden' => [$form->cleanFields()[3]['options'][0]], ...$answers] as $key => $value) {
        $component->set("answers.{$form->id}.{$key}", $value);
    }

    return $component->call('submit');
}

it('toont het winkelmandje links, het bedrag op de knop en het gesprek vooraf', function () {
    klantenOrderStatus('open');
    klantenOrderPage(klantenOrderForm());

    $this->get('/vakmannen-test')->assertOk()
        ->assertSee('Het klantensysteem + telefoonassistent')
        ->assertSee('WebGoeroe Autopilot')
        ->assertSee('Nu te betalen')
        ->assertSee('Bestellen en € 177,87 betalen')
        ->assertSee('max-w-5xl', false)
        ->assertSee('lg:grid-cols-5', false)
        ->assertSee('Liever eerst even overleggen?')
        ->assertSee('href="/voorwaarden"', false)
        ->assertDontSeeText('onboarding');
});

it('zet overleggen en bellen samen in één regel', function () {
    klantenOrderStatus('open');
    $section = klantenOrderPage(klantenOrderForm())->sections()->first();
    $section->update(['content' => [...$section->content, 'call_phone' => '0456 95 25 54', 'call_label' => 'Liever even bellen?']]);

    $html = $this->get('/vakmannen-test')->assertOk()->assertSee('Of bel')->assertDontSee('Liever even bellen?')->getContent();

    expect(substr_count($html, 'Liever eerst even overleggen?'))->toBe(1);
});

it('zet het winkelmandje boven de velden in de andere layouts', function () {
    klantenOrderStatus('open');
    klantenOrderPage(klantenOrderForm(), 'right');

    $this->get('/vakmannen-test')->assertOk()->assertSee('Nu te betalen')->assertDontSee('lg:grid-cols-5', false);
});

it('laat een formulier zonder betaling zoals het was', function () {
    klantenOrderPage(klantenOrderForm(['payment' => null, 'agenda' => null]));

    $this->get('/vakmannen-test')->assertOk()
        ->assertSee('Versturen')->assertSee('max-w-2xl', false)
        ->assertDontSee('data-core-form-cart', false)->assertDontSee('Liever eerst even overleggen?');
});

it('start een abonnement met de naam en de prijs van de dienst', function () {
    klantenOrderStatus('open');
    $form = klantenOrderForm();
    $second = (string) $form->cleanFields()[0]['settings']['items'][1]['product_id'];

    klantenOrderSubmit($form, [$form->cleanFields()[0]['key'] => $second])->assertHasNoErrors()->assertRedirect('https://mollie.test/checkout/1');

    expect(Subscription::sole())->name->toBe('WebGoeroe Autopilot')->amount_excl_cents->toBe(29700)->status->toBe('pending');
});

it('bestelt niet zonder akkoord met de voorwaarden', function () {
    klantenOrderStatus('open');

    $form = klantenOrderForm();

    klantenOrderSubmit($form, ['voorwaarden' => []])->assertHasErrors(["answers.{$form->id}.voorwaarden"]);

    expect(Subscription::count())->toBe(0)->and(FormSubmission::count())->toBe(0);
});

it('toont na de betaling de bevestiging met de agenda', function () {
    klantenOrderStatus('paid');
    $form = klantenOrderForm();
    klantenOrderPage($form);
    klantenOrderSubmit($form);
    Payments::trySync(Payment::sole());

    $this->get('/vakmannen-test?betaling='.Payment::sole()->token)->assertOk()
        ->assertSee('Bedankt, je bestelling is rond')
        ->assertSee('Kies hieronder een moment om alles even af te stemmen')
        ->assertDontSee('Nu te betalen');

    expect(Subscription::sole()->status)->toBe('active');
});

it('zegt duidelijk wanneer de betaling mislukte of nog openstaat', function (string $status, string $text) {
    klantenOrderStatus($status);
    $form = klantenOrderForm();
    klantenOrderPage($form);
    klantenOrderSubmit($form);
    Payments::trySync(Payment::sole());

    $this->get('/vakmannen-test?betaling='.Payment::sole()->token)->assertOk()->assertSee($text);
})->with([['failed', 'Je betaling is niet gelukt'], ['open', 'Verder naar betalen']]);

it('rekent een opstartkost één keer mee', function () {
    klantenOrderStatus('open');
    $form = klantenOrderForm();
    Product::query()->where('name', 'WebGoeroe Groei')->update(['setup_excl_cents' => 10000]);
    klantenOrderPage($form);

    $this->get('/vakmannen-test')->assertOk()
        ->assertSee('Het klantensysteem: opstartkost (eenmalig)')->assertSee('Daarna per maand')
        ->assertSee('Bestellen en € 298,87 betalen');
});

it('laat de titel van het blok wisselen wanneer de agenda verschijnt', function () {
    klantenOrderStatus('open');
    klantenOrderPage(klantenOrderForm());

    $this->get('/vakmannen-test')->assertOk()
        ->assertSee('x-on:core-form-view="agendaTitle = $event.detail.title"', false)
        ->assertSee('Plan een gesprek');
});

it('zegt in het winkelmandje hoe de volgende maanden betaald worden', function (bool $invoice, string $text) {
    $cart = [
        'lines' => [['label' => 'Het klantensysteem', 'name' => 'WebGoeroe Groei', 'excl' => 14700, 'setup' => 0, 'rate' => '21']],
        'excl' => 14700, 'vat' => 3087, 'setup_excl' => 0, 'setup_vat' => 0, 'total' => 17787,
        'monthly' => true, 'invoice' => $invoice,
    ];

    $this->view('livewire.forms.partials.custom-form-cart', ['cart' => $cart, 'canPay' => true])
        ->assertSee('Je betaalt nu je eerste maand.')->assertSee($text)->assertDontSee('hetzelfde bedrag');
})->with([
    'factuur' => [true, 'Daarna krijg je elke maand een factuur, met 14 dagen om te betalen.'],
    'domiciliëring' => [false, 'automatisch van je rekening'],
]);

it('bestelt in twee stappen: eerst keuze en contact, dan het bedrijf', function () {
    klantenOrderStatus('open');
    $form = klantenOrderForm(['steps' => [['title' => 'Je keuze en je gegevens'], ['title' => 'Je bedrijf']]]);
    $form->update(['fields' => collect($form->fields)->map(fn (array $field, int $i): array => [...$field, 'step' => $i < 3 ? 1 : 2])->all()]);
    $keys = array_column($form->refresh()->cleanFields(), 'key');
    $component = Livewire::test(CustomFormComponent::class, ['formIds' => [$form->getKey()], 'cartSide' => true]);

    // Stap 1 zonder gegevens: blijven staan, nog niets bewaard.
    $component->assertSee('Stap 1 van 2')->assertSee('Volgende')->assertDontSee('177,87 betalen')
        ->call('submit')->assertHasErrors()->assertSee('Stap 1 van 2');

    $component->set("answers.{$form->getKey()}.{$keys[1]}", 'Jan Peeters')->set("answers.{$form->getKey()}.{$keys[2]}", 'jan@example.com')
        ->call('submit')->assertHasNoErrors()->assertSee('Stap 2 van 2')->assertSee('Vorige')
        ->assertSee('Bestellen en € 177,87 betalen')->assertDontSee('— Je bedrijf');
    expect(Payment::query()->count())->toBe(0);

    $component->call('submit')->assertHasErrors()->assertSee('Stap 2 van 2');
});

it('bestelt maandelijks via factuur: eerste maand nu betalen, geen domiciliëring', function () {
    klantenOrderStatus('paid');
    $form = klantenOrderForm(['payment' => ['enabled' => true, 'mode' => 'invoice']]);
    klantenOrderPage($form);

    $this->get('/vakmannen-test')->assertOk()
        ->assertSee('Daarna krijg je elke maand een factuur, met 14 dagen om te betalen.')
        ->assertDontSee('automatisch van je rekening')
        ->assertSee('Bestellen en € 177,87 betalen');

    klantenOrderSubmit($form)->assertHasNoErrors();
    Payments::trySync(Payment::sole());

    expect(Subscription::sole())->method->toBe('invoice')->status->toBe('active');
    Http::assertNotSent(fn (Request $request): bool => ($request['sequenceType'] ?? null) === 'first');
});
