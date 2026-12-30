<?php

namespace App\Support;

/**
 * The drawn pictures on the cards of the "Probleem en gevolg" block. Every
 * picture has default texts; an editor can replace them, one per line. A line
 * may hold a second text after a pipe (a time, a number of reviews).
 */
class ProblemVisual
{
    public const OPTIONS = [
        'messages' => 'Gemiste oproep en berichtjes',
        'google' => 'Google-zoekresultaat',
        'reviews' => 'Reviews naast je concurrent',
        'website' => 'Trage website',
    ];

    public const DEFAULTS = [
        'google' => ['dakwerker in de buurt', 'Je concurrent', 'Nog een concurrent', 'Jij? Pagina 3'],
        'website' => ['jouwwebsite.be laadt nog...', 'Waar is het formulier?', 'Bezoeker is weg'],
        'messages' => ['Gemiste oproep | 10:12', 'Kan je langskomen? | 10:15', 'Komt die offerte nog?'],
        'reviews' => ['Je concurrent | 40 reviews', 'Jij | 2 reviews'],
    ];

    /**
     * @return array<int, array{0: string, 1: string}> per line: text and the part after the pipe
     */
    public static function lines(?string $visual, ?string $custom = null): array
    {
        $defaults = self::DEFAULTS[$visual] ?? [];
        $lines = array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $custom)), fn ($line) => $line !== ''));

        // A picture has a fixed number of lines; a missing one keeps its default.
        return array_map(function (string $default, int $i) use ($lines) {
            [$text, $extra] = array_pad(array_map('trim', explode('|', $lines[$i] ?? $default, 2)), 2, '');

            return [$text, $extra];
        }, $defaults, array_keys($defaults));
    }
}
