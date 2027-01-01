<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Webgoeroe\Core\Billing\Subscriptions;
use Webgoeroe\Core\Billing\Vat;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Events\PaymentPaid;
use Webgoeroe\Core\Mail\BillingMail;
use Webgoeroe\Core\Models\Billing\Subscription;
use Webgoeroe\Core\Models\ContactStatus;
use Webgoeroe\Core\Models\Payment;
use Webgoeroe\Core\Payments\Payments;
use Webgoeroe\Core\Payments\PaymentStatus;
use Webgoeroe\Core\Support\FollowUp;
use Webgoeroe\Core\Support\Modules;
use Webgoeroe\Core\Support\OwnerMail;
use Webgoeroe\Core\Support\SubmissionMerger;
use Webgoeroe\Core\Support\TestMode;

/**
 * Bestellen en betalen op de pagina (blok `package_order`): een vast maandpakket met één
 * optionele uitbreiding. De eerste betaling is meteen het mandaat; daarna int de core elke
 * maand (Webgoeroe\Core\Billing\Subscriptions). De prijs komt altijd uit het blok op de
 * server, nooit uit de browser.
 */
final class PackageOrder
{
    public const TYPE = 'package_order';

    public const COMPONENT = 'package-order';

    /** Sleutel van het browserevent waarmee de pakketkaarten een keuze doorgeven (`choose_field`). */
    public const PRESET_KEY = 'package_order';

    private const VAT_RATE = '21';

    /**
     * Het gekozen pakket met zijn prijs, of null zolang het blok geen geldige prijs heeft.
     *
     * @param  array<string, mixed>  $content
     * @return array{name: string, addon: bool, excl: int, vat: int, total: int}|null
     */
    public static function plan(array $content, bool $addon): ?array
    {
        $name = trim((string) ($content['package_name'] ?? ''));
        $excl = Vat::toCents($content['package_price'] ?? null);

        if ($name === '' || $excl <= 0) {
            return null;
        }

        $addon = $addon && self::hasAddon($content);

        if ($addon) {
            $name .= ' + '.trim((string) $content['addon_name']);
            $excl += Vat::toCents($content['addon_price']);
        }

        $vat = Vat::on($excl, self::VAT_RATE);

        return ['name' => $name, 'addon' => $addon, 'excl' => $excl, 'vat' => $vat, 'total' => $excl + $vat];
    }

    /** @param  array<string, mixed>  $content */
    public static function hasAddon(array $content): bool
    {
        return filled($content['addon_name'] ?? null) && Vat::toCents($content['addon_price'] ?? null) > 0;
    }

    /** Kan een bezoeker nu echt betalen? Zo niet, dan wordt de bestelling een aanvraag. */
    public static function canPay(): bool
    {
        return Modules::enabled(Modules::SUBSCRIPTIONS) && Payments::canCollect();
    }

    /** "0123.456.789" of "BE 0123 456 789" → "BE0123456789"; null als het controlegetal niet klopt. */
    public static function normalizeVat(?string $value): ?string
    {
        $digits = (string) preg_replace('/^BE/i', '', (string) preg_replace('/[\s.\-\/]+/', '', (string) $value));

        if (strlen($digits) === 9) {
            $digits = '0'.$digits;
        }

        if (preg_match('/^[01]\d{9}$/', $digits) !== 1) {
            return null;
        }

        return 97 - ((int) substr($digits, 0, 8) % 97) === (int) substr($digits, 8) ? 'BE'.$digits : null;
    }

    /**
     * Het bedrijf op de factuur: eerst op ondernemingsnummer, dan het bedrijf van de aanvraag (op naam). Heeft dat
     * laatste een ander nummer, dan is het een ander bedrijf met dezelfde naam. Bestaande gegevens blijven staan.
     *
     * @param  array{company: string, vat_number: string, street: string, postal_code: string, city: string}  $details
     */
    public static function company(Model $submission, array $details): Model
    {
        $model = Core::model('company');
        $wanted = $details['vat_number'];
        $company = $model::query()->whereNotNull('vat_number')->get(['id', 'vat_number'])
            ->first(fn (Model $candidate): bool => self::normalizeVat($candidate->vat_number) === $wanted)?->fresh();

        if ($company === null) {
            $named = $submission->company_id ? $model::query()->find($submission->company_id) : null;
            $company = $named !== null && blank($named->vat_number) ? $named : $model::query()->create(['name' => $details['company']]);
        }

        $missing = array_filter(
            [...array_intersect_key($details, array_flip(['vat_number', 'street', 'postal_code', 'city'])), 'country' => 'BE'],
            fn (string $value, string $field): bool => blank($company->{$field}),
            ARRAY_FILTER_USE_BOTH,
        );

        if ($missing !== []) {
            $company->fill($missing)->save();
        }

        $submission->contact?->companies()->syncWithoutDetaching([$company->getKey()]);

        return $company;
    }

    /** Heeft dit contact dit pakket al lopen? Dan rekenen we niets aan en bekijkt een mens het. */
    public static function alreadyRunning(int $contactId, array $content): bool
    {
        return Subscription::query()
            ->where('contact_id', $contactId)
            ->whereIn('status', ['active', 'paused'])
            ->whereIn('name', array_filter([self::plan($content, false)['name'] ?? null, self::plan($content, true)['name'] ?? null]))
            ->exists();
    }

    /**
     * De betaling voor deze bestelling. Wie terugkeert zonder te betalen en opnieuw bestelt, krijgt hetzelfde
     * abonnement en (zolang ze openstaat) dezelfde betaalpagina: zo kan niemand twee keer betalen.
     *
     * @param  array{name: string, addon: bool, excl: int, vat: int, total: int}  $plan
     */
    public static function checkout(Model $submission, Model $company, array $plan, string $returnUrl): Payment
    {
        $subscription = Subscription::query()
            ->where('contact_id', $submission->contact_id)
            ->where('company_id', $company->getKey())
            ->whereNull('quote_id')
            ->where('status', 'pending')
            ->where('method', 'auto')
            ->where('name', $plan['name'])
            ->where('amount_excl_cents', $plan['excl'])
            ->latest('id')
            ->first();

        // "manual": het abonnement wacht op de eerste betaling. Met "now" zou de core zelf al een betaallink mailen.
        $subscription ??= Subscriptions::create([
            'contact_id' => $submission->contact_id,
            'company_id' => $company->getKey(),
            'name' => $plan['name'],
            'amount_excl_cents' => $plan['excl'],
            'vat_rate' => self::VAT_RATE,
            'method' => 'auto',
            'start_mode' => 'manual',
            'note' => 'Besteld op de website (aanvraag '.$submission->getKey().'). Start vanzelf bij de eerste betaling.',
        ]);

        $submission->forceFill(['data' => [...(array) $submission->data, 'subscription_id' => $subscription->getKey()]])->saveQuietly();

        $open = $subscription->payments()->where('status', PaymentStatus::Open->value)->whereNotNull('checkout_url')->latest('id')->first();

        if ($open !== null) {
            $open = Payments::trySync($open);

            if (in_array($open->status, [PaymentStatus::Open, PaymentStatus::Paid], true)) {
                return $open;
            }
        }

        return Payments::start($subscription, $returnUrl, ['first_of_subscription' => true, 'customer_id' => $subscription->provider_customer_id]);
    }

    /** Eerste betaling binnen: aanvraag op gewonnen (Meta Purchase), klant en eigenaar verwittigen. */
    public static function onPaid(PaymentPaid $event): void
    {
        $payment = $event->payment;
        $subscription = $payment->payable;

        if (! $subscription instanceof Subscription || $payment->sequence !== 'first') {
            return;
        }

        try {
            $submission = Core::model('form_submission')::query()
                ->withoutGlobalScope(SubmissionMerger::SCOPE)
                ->where('type', self::TYPE)
                ->where('data->subscription_id', $subscription->getKey())
                ->latest('id')
                ->first();

            // Geen bestelling van de site, of al verwerkt (een latere "eerste" betaling vernieuwt enkel het mandaat).
            if ($submission === null || filled($submission->data['paid_at'] ?? null)) {
                return;
            }

            $submission->forceFill(['data' => [
                ...(array) $submission->data,
                'payment' => 'Betaald',
                'paid_at' => now()->timezone('Europe/Brussels')->format('d/m/Y H:i'),
            ]])->saveQuietly();

            self::markWon($submission, $subscription);
            self::mails($subscription, PackageBooking::onboardingUrl((array) ($submission->page_section_id
                ? Core::model('page_section')::query()->whereKey($submission->page_section_id)->first()?->content
                : [])));
        } catch (\Throwable $e) {
            // De betaling en het abonnement staan al goed; een fout hier mag de webhook niet doen falen.
            report($e);
        }
    }

    private static function markWon(Model $submission, Subscription $subscription): void
    {
        $lead = $submission->mergedInto ?? $submission;
        $won = ContactStatus::saleKeys()[0] ?? null;

        if ($won === null || SubmissionMerger::isFinished($lead->status)) {
            return;
        }

        $lead->metaValue = $subscription->amount_excl_cents / 100;
        $lead->status = $won;
        $lead->save();
    }

    private static function mails(Subscription $subscription, ?string $onboardingUrl = null): void
    {
        $contact = $subscription->contact;
        $amount = Vat::money($subscription->totalCents());

        if (filled($contact?->email)) {
            rescue(fn () => Mail::to($contact->email)->send(new BillingMail(
                'Je bestelling is rond',
                'Hoi '.$contact->name.",\n\nBedankt voor je bestelling. We hebben je eerste betaling van ".$amount.' ontvangen voor '.$subscription->name.".\n\n"
                    .($onboardingUrl
                        ? "Heb je nog geen moment gekozen voor je onboarding-gesprek? Dat doe je met de knop hieronder.\n\n"
                        : "We bellen je om alles door te nemen en gaan dan aan de slag.\n\n")
                    .'Vanaf nu gaat er elke maand '.$amount.' (incl. btw) automatisch van je rekening. Je kan maandelijks opzeggen: antwoord gewoon op deze mail.',
                actionUrl: $onboardingUrl,
                actionLabel: $onboardingUrl ? 'Kies je moment' : null,
                closing: "Groetjes,\n".FollowUp::brandName(),
            )));
        }

        $to = FollowUp::recipients();

        if ($to !== []) {
            rescue(fn () => Mail::to($to)->send(OwnerMail::make(
                'Nieuwe bestelling betaald: '.$subscription->name,
                ($subscription->company?->name ?: $contact?->fullName()).' betaalde de eerste maand ('.$amount.' incl. btw). '.($onboardingUrl
                    ? 'De klant kan nu zelf het onboarding-gesprek inplannen. Gsm: '.($contact?->phone ?: 'niet gekend').'.'
                    : 'Bel '.($contact?->phone ?: 'de klant').' om te starten.'),
                FollowUp::adminUrl(),
                'Openen in de admin',
            )));
        }
    }

    /** Testinzendingen (testbot op live) mogen nooit een echt abonnement achterlaten. */
    public static function isTest(): bool
    {
        return TestMode::active();
    }
}
