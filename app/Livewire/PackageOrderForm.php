<?php

namespace App\Livewire;

use App\Models\Page;
use App\Support\AdAttribution;
use App\Support\PackageBooking;
use App\Support\PackageOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Webgoeroe\Core\Billing\Subscriptions;
use Webgoeroe\Core\Billing\Vat;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Integrations\GoHighLevel\SubmissionSync;
use Webgoeroe\Core\Integrations\Meta\ConversionsApi;
use Webgoeroe\Core\Livewire\Concerns\GuardsAgainstSpam;
use Webgoeroe\Core\Livewire\Concerns\PersistsLocale;
use Webgoeroe\Core\Livewire\Concerns\RemembersSection;
use Webgoeroe\Core\Livewire\Forms\ContactForm;
use Webgoeroe\Core\Models\Billing\Subscription;
use Webgoeroe\Core\Models\Payment;
use Webgoeroe\Core\Payments\PaymentStatus;

/**
 * Het blok "Bestellen en betalen" (App\Support\PackageOrder). De bezoeker kiest de uitbreiding, vult zijn gegevens in
 * en gaat naar de betaalpagina. Terug van de betaalpagina (?betaling=token) toont het blok hoe het afliep. Kan er
 * niet online betaald worden, of wil hij eerst bellen, dan blijft het een aanvraag.
 */
class PackageOrderForm extends Component
{
    use GuardsAgainstSpam;
    use PersistsLocale;
    use RemembersSection;

    public const FIELDS = ['first_name', 'last_name', 'email', 'phone', 'company', 'vat_number', 'street', 'postal_code', 'city'];

    /** null (formulier), received, callback, paid, open of failed */
    #[Locked]
    public ?string $state = null;

    #[Locked]
    public ?string $checkoutUrl = null;

    #[Locked]
    public ?string $paymentToken = null;

    public function mount(): void
    {
        $token = request()->query('betaling');
        $payment = is_string($token) && $token !== '' ? Payment::findByToken($token) : null;

        if (! $payment?->payable instanceof Subscription) {
            return;
        }

        $this->state = match ($payment->status) {
            PaymentStatus::Paid => 'paid',
            PaymentStatus::Open => 'open',
            default => 'failed',
        };
        $this->paymentToken = $this->state === 'paid' ? $token : null;
        $this->checkoutUrl = $this->state === 'open' ? $payment->checkout_url : null;
    }

    #[Computed]
    public function section(): ?Model
    {
        return $this->sectionId ? Core::model('page_section')::query()->whereKey($this->sectionId)->where('section_type', PackageOrder::TYPE)->first() : null;
    }

    /**
     * De velden komen als argument mee (Alpine) en niet via wire:model, zoals bij de Lekkencheck.
     *
     * @param  array<string, mixed>  $input  de velden, `addon`, `terms`, `callback` en `website` (honeypot)
     * @param  array<string, mixed>|null  $tracking  window.coreLeadTracking.payload()
     * @return array{ok: bool, url?: string}
     */
    public function submit(array $input = [], ?array $tracking = null): array
    {
        $content = (array) ($this->section?->content ?? []);
        $plan = PackageOrder::plan($content, filter_var($input['addon'] ?? false, FILTER_VALIDATE_BOOLEAN));
        $callback = filter_var($input['callback'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($plan === null) {
            $this->addError('form', 'Bestellen lukt nu even niet. Bel ons, dan regelen we het meteen.');

            return ['ok' => false];
        }

        $details = [];
        foreach (self::FIELDS as $field) {
            $details[$field] = is_scalar($input[$field] ?? null) ? mb_substr(trim((string) $input[$field]), 0, 190) : '';
        }
        $this->website = is_string($input['website'] ?? null) ? $input['website'] : '';

        $this->resetErrorBag();
        $this->check($details, $callback, filter_var($input['terms'] ?? false, FILTER_VALIDATE_BOOLEAN), filled($content['terms_label'] ?? null));

        if ($this->isSpam($details['first_name'].' '.$details['last_name'], $details['email'])) {
            $this->addError('form', 'Er ging iets mis bij het versturen. Probeer het opnieuw of bel ons.');

            return ['ok' => false];
        }

        if ($this->tooManySubmissions()) {
            $this->addError('form', 'Je hebt dit formulier al meerdere keren verstuurd. Probeer het later opnieuw of bel ons.');

            return ['ok' => false];
        }

        if ($callback) {
            $details = array_intersect_key($details, array_flip(['first_name', 'last_name', 'email', 'phone']));
        } else {
            $details['vat_number'] = PackageOrder::normalizeVat($details['vat_number']);
        }

        $pay = ! $callback && ! PackageOrder::isTest() && PackageOrder::canPay();
        $submission = $this->store($details, $plan, $callback, $pay, $tracking);
        $url = $pay ? $this->startPayment($submission, $details, $content, $plan) : null;

        // Gaat het type naar GHL, dan meldt de koppeling een fout zelf aan de eigenaar.
        if (! SubmissionSync::shouldSync($submission)) {
            ContactForm::notifyOwner($submission);
        }

        if ($url !== null) {
            return ['ok' => true, 'url' => $url];
        }

        $this->state = $callback ? 'callback' : 'received';

        return ['ok' => true];
    }

    /** @param  array<string, string>  $details */
    private function check(array $details, bool $callback, bool $terms, bool $termsRequired): void
    {
        $rules = [
            'first_name' => ['required', 'max:80'],
            'phone' => ['required', 'min:8', 'max:40'],
            'email' => [$callback ? 'nullable' : 'required', 'email'],
        ];

        if (! $callback) {
            $rules += [
                'last_name' => ['required', 'max:80'],
                'company' => ['required'],
                'vat_number' => ['required', function (string $attribute, mixed $value, \Closure $fail): void {
                    if (PackageOrder::normalizeVat((string) $value) === null) {
                        $fail('Dit ondernemingsnummer klopt niet. Een Belgisch nummer heeft 10 cijfers.');
                    }
                }],
                'street' => ['required'],
                'postal_code' => ['required', 'regex:/^[1-9]\d{3}$/'],
                'city' => ['required'],
            ];

            if ($termsRequired) {
                $rules['terms'] = ['accepted'];
            }
        }

        Validator::make([...$details, 'terms' => $terms], $rules, [
            'first_name.required' => 'Vul je voornaam in.',
            'last_name.required' => 'Vul je achternaam in.',
            'email.required' => 'Vul je e-mailadres in.',
            'email.email' => 'Vul een geldig e-mailadres in.',
            'phone.required' => 'Vul je gsm-nummer in.',
            'phone.min' => 'Vul een geldig gsm-nummer in.',
            'company.required' => 'Vul je bedrijfsnaam in.',
            'vat_number.required' => 'Vul je ondernemingsnummer in.',
            'street.required' => 'Vul je straat en nummer in.',
            'postal_code.required' => 'Vul je postcode in.',
            'postal_code.regex' => 'Vul een Belgische postcode in.',
            'city.required' => 'Vul je gemeente in.',
            'terms.accepted' => 'Ga akkoord met de voorwaarden om te bestellen.',
        ])->validate();
    }

    /**
     * @param  array<string, string>  $details
     * @param  array{name: string, addon: bool, excl: int, vat: int, total: int}  $plan
     * @param  array<string, mixed>|null  $tracking
     */
    private function store(array $details, array $plan, bool $callback, bool $pay, ?array $tracking): Model
    {
        $tracking ??= [];

        // Rare trackingwaarden mogen een bestelling nooit tegenhouden.
        if (Validator::make(['tracking' => $tracking], AdAttribution::RULES)->fails()) {
            $tracking = [];
        }

        $request = request()->duplicate(request: ['tracking' => $tracking]);

        $submission = Core::model('form_submission')::create([
            'type' => PackageOrder::TYPE,
            'data' => array_filter([
                ...$details,
                'name' => trim($details['first_name'].' '.$details['last_name']),
                'package' => $plan['name'],
                'monthly' => Vat::money($plan['excl']).' excl. btw',
                'payment' => match (true) {
                    $callback => 'Wil eerst gebeld worden',
                    $pay => 'Wacht op betaling',
                    default => 'Niet online betaald',
                },
                ...AdAttribution::data($request),
            ], fn ($value): bool => $value !== null && $value !== '' && $value !== []),
            'page_url' => url()->previous(),
            'ip' => request()->ip(),
            ...$this->sectionAttributes(),
        ]);

        ConversionsApi::recordSubmission($submission, $tracking, 'Lead', $request);

        return $submission;
    }

    /**
     * De betaalpagina, of null als er niet betaald kan worden (de bestelling blijft dan als aanvraag staan).
     *
     * @param  array<string, string>  $details
     * @param  array<string, mixed>  $content
     * @param  array{name: string, addon: bool, excl: int, vat: int, total: int}  $plan
     */
    private function startPayment(Model $submission, array $details, array $content, array $plan): ?string
    {
        try {
            $submission->refresh();

            if (PackageOrder::alreadyRunning((int) $submission->contact_id, $content)) {
                $this->markUnpaid($submission, 'Niet aangerekend: dit contact heeft dit pakket al');

                return null;
            }

            if ($submission->contact_id === null) {
                throw new \RuntimeException('De bestelling is niet aan een contact gekoppeld.');
            }

            $page = $this->section?->sectionable;
            $payment = PackageOrder::checkout($submission, PackageOrder::company($submission, $details), $plan, $page instanceof Page ? $page->publicUrl() : url('/'));

            // Intussen al betaald (de webhook was trager dan de bezoeker): naar de bevestiging, niet naar een oude betaalpagina.
            return $payment->isPaid() ? route('core.payments.return', $payment->token) : $payment->checkout_url;
        } catch (\Throwable $e) {
            report($e);
            $this->markUnpaid($submission, 'Betaalpagina kon niet openen');
            Subscriptions::notifyOwner('Een bestelling op de website kon niet betaald worden: '.$plan['name'].' ('.$details['company'].', '.$details['phone'].'). Bel de klant. Reden: '.$e->getMessage());

            return null;
        }
    }

    private function markUnpaid(Model $submission, string $reason): void
    {
        $submission->forceFill(['data' => [...(array) $submission->data, 'payment' => $reason]])->saveQuietly();
    }

    public function render()
    {
        $content = (array) ($this->section?->content ?? []);

        return view('livewire.package-order', [
            'content' => $content,
            'base' => PackageOrder::plan($content, false),
            'full' => PackageOrder::hasAddon($content) ? PackageOrder::plan($content, true) : null,
            'canPay' => PackageOrder::canPay(),
            'onboarding' => $this->paymentToken ? PackageBooking::agenda($content['onboarding_type'] ?? null, Payment::findByToken($this->paymentToken)) : null,
            'talk' => in_array($this->state, [null, 'failed'], true) ? PackageBooking::agenda($content['talk_type'] ?? null) : null,
        ]);
    }
}
