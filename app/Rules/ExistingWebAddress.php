<?php

namespace App\Rules;

use App\Support\DnsLookup;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Een webadres (met of zonder https:// en www, met pad, ook IDN) waarvan het
 * domein echt bestaat. Alle extensies mogen.
 */
class ExistingWebAddress implements ValidationRule
{
    public const MESSAGE = 'Dat webadres lijkt niet te kloppen. Bedoel je bv. jouwbedrijf.be?';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $host = is_string($value) ? self::host($value) : null;

        if ($host === null || ! $this->exists($host)) {
            $fail(self::MESSAGE);
        }
    }

    /** De domeinnaam in ASCII-vorm, of null als dit geen webadres is (bv. "Reagency" of een e-mailadres). */
    public static function host(string $url): ?string
    {
        // Niet parse_url: dat verminkt op sommige servers tekens zoals é.
        if (! preg_match('#^(?:https?://)?([^/?\#\s]+)(?:[/?\#].*)?$#isu', trim($url), $match)) {
            return null;
        }

        $host = rtrim(preg_replace('/:\d{1,5}$/', '', $match[1]), '.');

        if ($host === '' || str_contains($host, '@')) {
            return null;
        }

        $host = idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
        $label = '[a-z0-9_](?:[a-z0-9_-]{0,61}[a-z0-9_])?';

        return $host !== false && strlen($host) <= 253 && preg_match('/^(?:'.$label.'\.)+(?:[a-z]{2,63}|xn--[a-z0-9-]{2,59})$/i', $host)
            ? strtolower($host)
            : null;
    }

    /** Weigeren enkel als het domein zeker niet bestaat. */
    private function exists(string $host): bool
    {
        $dns = app(DnsLookup::class);

        if ($dns->exists($host) !== false) {
            return true;
        }

        // www.bedrijf.be zonder www-record, terwijl bedrijf.be wel bestaat.
        return str_starts_with($host, 'www.') && substr_count($host, '.') > 1 && $dns->exists(substr($host, 4)) !== false;
    }
}
