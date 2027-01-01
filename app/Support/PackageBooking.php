<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;
use Webgoeroe\Core\Agenda\Agenda;
use Webgoeroe\Core\Agenda\AgendaForm;
use Webgoeroe\Core\Agenda\AgendaType;
use Webgoeroe\Core\Agenda\BookingLinks;
use Webgoeroe\Core\Models\Payment;
use Webgoeroe\Core\Support\Modules;

/**
 * De agenda in het blok "Bestellen en betalen": meteen na de betaling het onboarding-gesprek (`onboarding_type`),
 * en voor wie twijfelt een gesprek vooraf (`talk_type`). Soorten uit Agenda → Instellingen, geboekt via de core.
 */
class PackageBooking
{
    /** Browserevent: opent het gesprek vooraf in het bestelblok (bv. vanaf de knop onder de prijzen). */
    public const TALK_EVENT = 'package-talk';

    public const TALK_LABEL = 'Liever eerst even overleggen?';

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(Agenda::types())->map(fn (AgendaType $type): string => $type->name)->sort()->all();
    }

    /** Een bestaand, gratis soort; anders null, dan toont het blok geen agenda. */
    public static function type(mixed $key): ?AgendaType
    {
        $type = is_string($key) && $key !== '' && Modules::enabled(Modules::AGENDA) ? (Agenda::types()[$key] ?? null) : null;

        return $type === null || $type->isPaid() ? null : $type;
    }

    /** @param  array<string, mixed>  $content */
    public static function onboardingUrl(array $content): ?string
    {
        $type = self::type($content['onboarding_type'] ?? null);

        return $type ? BookingLinks::url($type->key) : null;
    }

    /**
     * Wat de agenda-view van de core nodig heeft. Met een betaling zijn de gegevens van de klant al ingevuld.
     *
     * @return array{fields: list<array<string, mixed>>, methods: array<string, string>, context: array<string, mixed>}|null
     */
    public static function agenda(mixed $key, ?Payment $payment = null): ?array
    {
        $type = self::type($key);

        if ($type === null) {
            return null;
        }

        // Het gesprek vooraf vraagt enkel de standaardvelden: zo weinig mogelijk drempel.
        $fields = $payment ? BookingLinks::fields($type) : AgendaForm::fields([]);
        $values = self::contactValues($payment?->payable?->contact);

        return [
            'fields' => $fields,
            'methods' => $type->methodLabels(),
            'context' => [
                'params' => ['link' => BookingLinks::slugs()[$type->key]],
                'types' => [$type->key => $type],
                'included' => null,
                'prefill' => collect($fields)->mapWithKeys(fn (array $field): array => [$field['key'] => $values[$field['role']] ?? ''])->filter()->all(),
            ],
        ];
    }

    /** @return array<string, string> */
    private static function contactValues(?Model $contact): array
    {
        return $contact === null ? [] : [
            'first_name' => (string) $contact->first_name,
            'last_name' => (string) $contact->last_name,
            'name' => (string) $contact->fullName(),
            'email' => (string) $contact->email,
            'phone' => (string) $contact->phone,
        ];
    }
}
