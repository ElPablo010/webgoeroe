<?php

use App\Livewire\PackageOrderForm;
use App\Models\FormSubmission;
use App\Models\Page;
use App\Support\PackageOrder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Webgoeroe\Core\Agenda\Agenda;
use Webgoeroe\Core\Agenda\BookingLinks;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Mail\BillingMail;
use Webgoeroe\Core\Models\Billing\Subscription;
use Webgoeroe\Core\Models\Payment;
use Webgoeroe\Core\Payments\Payments;
use Webgoeroe\Core\Payments\PaymentSettings;
use Webgoeroe\Core\Payments\PaymentStatus;
use Webgoeroe\Core\Support\Modules;

// Blok "Bestellen en betalen": bestelling, eerste betaling (Mollie, gefaket) en het maandabonnement. Geen echt HTTP-verkeer.

beforeEach(fn () => Mail::fake());

function orderPage(array $content = []): Page
{
    $page = Page::create(['title' => 'Vakmannen', 'slug' => 'vakmannen-test', 'published' => true]);
    $page->sections()->create(['section_type' => 'package_order', 'position' => 0, 'content' => [
        'heading' => 'Start vandaag', 'package_name' => 'Website Groei', 'package_price' => '147',
        'addon_name' => 'Telefoonassistent', 'addon_price' => '150', 'terms_label' => 'algemene voorwaarden', 'link_type' => 'url', 'href' => '/voorwaarden',
        ...$content,
    ]]);

    return $page;
}

/** Mollie staat aan; $status is wat Mollie antwoordt als we de betaling ophalen. */
function orderMollie(string $status = 'open'): void
{
    Modules::save([Modules::SUBSCRIPTIONS => true, Modules::PAYMENTS => true]);
    PaymentSettings::save('mollie', ['mollie' => ['api_key' => 'test_geheimesleutel']]);

    $n = 0;
    Http::fake(function (Request $request) use ($status, &$n) {
        if (str_ends_with($request->url(), '/v2/customers')) {
            return Http::response(['id' => 'cst_1'], 201);
        }
        if ($request->method() === 'POST' && str_ends_with($request->url(), '/v2/payments')) {
            $n++;

            return Http::response(['id' => 'tr_'.$n, 'status' => 'open', '_links' => ['checkout' => ['href' => 'https://mollie.test/checkout/'.$n]]], 201);
        }

        return Http::response(['id' => 'tr_1', 'status' => $status, 'customerId' => 'cst_1', 'mandateId' => 'mdt_1']);
    });
}

function orderInput(array $overrides = []): array
{
    return [
        'first_name' => 'Jan', 'last_name' => 'Peeters', 'email' => 'jan@example.test', 'phone' => '0470 12 34 56',
        'company' => 'Dakwerken Peeters', 'vat_number' => '0403.170.701', 'street' => 'Teststraat 1', 'postal_code' => '2500', 'city' => 'Lier',
        'addon' => false, 'terms' => true, 'callback' => false, 'website' => '', ...$overrides,
    ];
}

function order(Page $page, array $input = []): Testable
{
    return Livewire::test(PackageOrderForm::class, ['sectionId' => $page->sections()->first()->id])->call('submit', orderInput($input), null);
}

it('toont het blok met beide totalen op de pagina', function () {
    orderMollie();
    orderPage();

    $this->get('/vakmannen-test')->assertOk()
        ->assertSee('Start vandaag')->assertSee('€ 177,87')->assertSee('€ 359,37')->assertSee('Bestellen en betalen');
});

it('start een abonnement met een eerste betaling en stuurt naar de betaalpagina', function () {
    orderMollie();

    order(orderPage())->assertHasNoErrors()->assertReturned(['ok' => true, 'url' => 'https://mollie.test/checkout/1']);

    $sub = Subscription::sole();
    expect($sub->status)->toBe('pending')
        ->and($sub->method)->toBe('auto')
        ->and($sub->name)->toBe('Website Groei')
        ->and($sub->totalCents())->toBe(17787)
        ->and($sub->min_months)->toBeNull()
        ->and($sub->company->vat_number)->toBe('BE0403170701')
        ->and($sub->company->street)->toBe('Teststraat 1')
        ->and($sub->contact->email)->toBe('jan@example.test');

    $payment = Payment::sole();
    expect($payment->sequence)->toBe('first')->and($payment->return_url)->toBe(url('/vakmannen-test'));
    Http::assertSent(fn (Request $r): bool => ($r['sequenceType'] ?? null) === 'first' && $r['amount']['value'] === '177.87');

    $data = FormSubmission::sole()->data;
    expect($data['payment'])->toBe('Wacht op betaling')->and($data['subscription_id'])->toBe($sub->id);
});

it('rekent de telefoonassistent mee met de prijs uit het blok, niet uit de browser', function () {
    orderMollie();

    order(orderPage(), ['addon' => true, 'package_price' => '1', 'excl' => 1])->assertHasNoErrors();

    expect(Subscription::sole())->name->toBe('Website Groei + Telefoonassistent')->amount_excl_cents->toBe(29700);
});

it('zet na de betaling het abonnement en de aanvraag goed, één keer', function () {
    orderMollie('paid');
    order(orderPage());
    $payment = Payment::sole();

    $this->get(route('core.payments.return', $payment->token))->assertRedirect(url('/vakmannen-test').'?betaling='.$payment->token);
    $this->get('/vakmannen-test?betaling='.$payment->token)->assertOk()->assertSee('je bestelling is rond');
    $this->get(route('core.payments.return', $payment->token));

    $sub = Subscription::sole();
    expect($sub->status)->toBe('active')
        ->and($sub->provider_mandate_id)->toBe('mdt_1')
        ->and($sub->next_due_at->toDateString())->toBe(now()->addMonthNoOverflow()->toDateString());

    $submission = FormSubmission::sole();
    expect($submission->status)->toBe('won')->and($submission->data['payment'])->toBe('Betaald')->and($submission->data)->toHaveKey('paid_at');
    Mail::assertSent(BillingMail::class, fn (BillingMail $m): bool => $m->hasTo('jan@example.test') && $m->subjectLine === 'Je bestelling is rond');
    expect(Mail::sent(BillingMail::class, fn (BillingMail $m): bool => $m->hasTo('jan@example.test')))->toHaveCount(1);
});

it('gebruikt dezelfde betaling als iemand opnieuw bestelt zonder te betalen', function () {
    orderMollie();
    $page = orderPage();

    order($page);
    order($page)->assertReturned(['ok' => true, 'url' => 'https://mollie.test/checkout/1']);

    expect(Subscription::count())->toBe(1)->and(Payment::count())->toBe(1);
});

it('maakt een nieuwe betaling voor hetzelfde abonnement als de vorige mislukte', function () {
    orderMollie('failed');
    $page = orderPage();

    order($page);
    order($page)->assertReturned(['ok' => true, 'url' => 'https://mollie.test/checkout/2']);

    expect(Subscription::count())->toBe(1)->and(Payment::count())->toBe(2);
});

it('rekent niets aan als het pakket al loopt', function () {
    orderMollie('paid');
    $page = orderPage();
    order($page);
    Payments::trySync(Payment::sole());

    order($page, ['addon' => true])->assertReturned(['ok' => true])->assertSet('state', 'received');

    expect(Payment::count())->toBe(1)->and(Subscription::count())->toBe(1);
});

it('toont een mislukte en een openstaande betaling eerlijk', function (PaymentStatus $status, string $text) {
    orderMollie();
    order(orderPage());
    $payment = Payment::sole();
    Payments::apply($payment, $status);

    $this->get('/vakmannen-test?betaling='.$payment->token)->assertOk()->assertSee($text)->assertDontSee('je bestelling is rond');
})->with([
    'mislukt' => [PaymentStatus::Failed, 'Je betaling is niet gelukt'],
    'vervallen' => [PaymentStatus::Expired, 'Je betaling is niet gelukt'],
    'open' => [PaymentStatus::Open, 'https://mollie.test/checkout/1'],
]);

it('bewaart de bestelling als aanvraag zolang online betalen uit staat', function () {
    Http::fake();

    order(orderPage())->assertReturned(['ok' => true])->assertSet('state', 'received');

    expect(Subscription::count())->toBe(0)->and(FormSubmission::sole()->data['payment'])->toBe('Niet online betaald');
    Http::assertNothingSent();
});

it('houdt de bestelling bij als Mollie de betaling weigert', function () {
    Modules::save([Modules::SUBSCRIPTIONS => true, Modules::PAYMENTS => true]);
    PaymentSettings::save('mollie', ['mollie' => ['api_key' => 'test_geheimesleutel']]);
    Http::fake(['*' => Http::response(['title' => 'Unauthorized'], 401)]);

    order(orderPage())->assertReturned(['ok' => true])->assertSet('state', 'received');

    expect(FormSubmission::sole()->data['payment'])->toBe('Betaalpagina kon niet openen')->and(Payment::count())->toBe(0);
});

it('laat wie twijfelt enkel naam en gsm achter', function () {
    orderMollie();

    order(orderPage(), ['callback' => true, 'last_name' => '', 'email' => '', 'company' => '', 'vat_number' => '', 'street' => '', 'postal_code' => '', 'city' => '', 'terms' => false])
        ->assertHasNoErrors()->assertSet('state', 'callback');

    expect(Subscription::count())->toBe(0)->and(FormSubmission::sole()->data['payment'])->toBe('Wil eerst gebeld worden');
});

it('controleert de gegevens voor er iets bewaard wordt', function () {
    orderMollie();

    order(orderPage(), ['vat_number' => '0403.170.702', 'postal_code' => '12', 'terms' => false, 'email' => 'x'])
        ->assertHasErrors(['vat_number', 'postal_code', 'terms', 'email']);

    expect(FormSubmission::count())->toBe(0)->and(Payment::count())->toBe(0);
});

it('laat een testinzending nooit een abonnement maken', function () {
    orderMollie();
    config(['core.test_mode.token' => 'geheim']);
    $page = orderPage();

    Livewire::withCookie('webgoeroe_test', 'geheim')->test(PackageOrderForm::class, ['sectionId' => $page->sections()->first()->id])
        ->call('submit', orderInput(), null)->assertHasNoErrors()->assertReturned(['ok' => true])->assertSet('state', 'received');

    expect(Subscription::count())->toBe(0)->and(Payment::count())->toBe(0);
});

it('mengt twee bedrijven met dezelfde naam niet', function () {
    orderMollie();
    $other = Core::model('company')::query()->create(['name' => 'Dakwerken Peeters', 'vat_number' => 'BE0202239951']);

    order(orderPage());

    expect(Subscription::sole()->company_id)->not->toBe($other->id)->and($other->fresh()->street)->toBeNull();
});

it('herkent geldige Belgische ondernemingsnummers', function (string $given, ?string $expected) {
    expect(PackageOrder::normalizeVat($given))->toBe($expected);
})->with([['BE 0403.170.701', 'BE0403170701'], ['403170701', 'BE0403170701'], ['0403170702', null], ['NL123456789B01', null], ['', null]]);

function orderAgenda(): void
{
    Modules::save([Modules::SUBSCRIPTIONS => true, Modules::PAYMENTS => true, Modules::AGENDA => true]);
    Agenda::save(['types' => [
        ['key' => 'onboarding', 'name' => 'Onboarding', 'duration' => 60],
        ['key' => 'overleg', 'name' => 'Overleg', 'duration' => 30],
        ['key' => 'betalend', 'name' => 'Betalend', 'duration' => 30, 'paid' => true, 'price' => 75],
    ]]);
}

it('laat meteen na de betaling de onboarding inboeken, met de gegevens ingevuld en de link in de mail', function () {
    orderMollie('paid');
    orderAgenda();
    order(orderPage(['onboarding_type' => 'onboarding', 'talk_type' => 'overleg']));
    $payment = Payment::sole();
    $this->get(route('core.payments.return', $payment->token));

    $html = $this->get('/vakmannen-test?betaling='.$payment->token)->assertOk()
        ->assertSee('Kies nu je moment voor het onboarding-gesprek')->assertDontSee('Start vandaag')->getContent();
    expect(substr_count($html, 'coreAgenda({'))->toBe(1)
        ->and($html)->toContain('jan@example.test')->toContain('onboarding');

    Mail::assertSent(BillingMail::class, fn (BillingMail $m): bool => $m->hasTo('jan@example.test')
        && $m->actionUrl === BookingLinks::url('onboarding') && ! str_contains($m->body, 'We bellen je'));
});

it('toont geen agenda of gegevens zolang de betaling niet binnen is', function () {
    orderMollie();
    orderAgenda();
    order(orderPage(['onboarding_type' => 'onboarding']));

    $this->get('/vakmannen-test?betaling='.Payment::sole()->token)->assertOk()->assertDontSee('coreAgenda({', false)->assertDontSee('jan@example.test');
});

it('biedt wie twijfelt een gesprek vooraf aan in het blok zelf', function () {
    orderMollie();
    orderAgenda();
    orderPage(['talk_type' => 'overleg']);

    $this->get('/vakmannen-test')->assertOk()->assertSee('Liever eerst even overleggen?')->assertSee('coreAgenda({', false)->assertDontSee('Laat je bellen');
});

it('negeert een betalend of verwijderd soort afspraak', function (string $type) {
    orderMollie();
    orderAgenda();
    orderPage(['talk_type' => $type]);

    $this->get('/vakmannen-test')->assertOk()->assertDontSee('coreAgenda({', false)->assertSee('Laat je bellen');
})->with(['betalend', 'bestaat-niet']);
