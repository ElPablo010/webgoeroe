<?php

namespace App\Support;

/**
 * Bestaat een domein? Enkel DNS, de site zelf wordt nooit opgehaald (een site die
 * even plat ligt, houden we niet tegen). `null` = we konden het niet nagaan.
 */
class DnsLookup
{
    /** Een domein dat zeker bestaat: antwoordt ook dit niet, dan ligt DNS zelf plat. */
    private const CONTROL_HOST = 'google.com';

    public function exists(string $host): ?bool
    {
        foreach ([DNS_A, DNS_AAAA, DNS_MX, DNS_NS] as $type) {
            $records = $this->records($host, $type);

            if ($records === false) {
                return null;
            }

            if ($records !== []) {
                return true;
            }
        }

        return $this->records(self::CONTROL_HOST, DNS_A) ? false : null;
    }

    /** @return list<array<string, mixed>>|false false bij een storing, leeg als er niets is */
    protected function records(string $host, int $type): array|false
    {
        // Kort wachten: de bezoeker staat op zijn resultaat te wachten.
        putenv('RES_OPTIONS=timeout:2 attempts:1');

        // De punt achteraan belet dat de server er zijn eigen zoekdomein achter plakt.
        return @dns_get_record($host.'.', $type);
    }
}
