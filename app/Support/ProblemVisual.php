<?php

namespace App\Support;

/**
 * The drawn pictures next to the problems of the "Probleem en gevolg" block.
 * Every picture has default texts; an editor can replace them, one per line.
 * A line may hold a second text after a pipe (a time, a number of reviews).
 */
class ProblemVisual
{
    public const OPTIONS = [
        'messages' => 'Gsm met gemiste oproep en berichten',
        'google' => 'Google-zoekresultaat',
        'quote' => 'Offerte die blijft liggen',
        'reviews' => 'Reviews naast je concurrent',
        'website' => 'Trage, verouderde website',
    ];

    public const DEFAULTS = [
        'google' => ['dakwerker in de buurt', 'Je concurrent | 4,8', 'Nog een concurrent | 4,6', 'En nog een concurrent | 4,5', 'Jij staat hier'],
        'website' => ['jouwwebsite.be', 'Welkom op onze website', 'Pagina laadt nog...', 'Waar kan ik bellen?', 'Bezoeker is weg'],
        'messages' => ['18:42', '3 gemiste oproepen | 10:12', 'Kan je langskomen voor mijn dak? | 10:15', 'Aanvraag voor een nieuw dak | 11:40', 'Laat maar, ik heb al iemand gevonden. | 17:55'],
        'quote' => ['Kan je een offerte maken voor een nieuw dak? | Maandag', 'Ja, die stuur ik je door! | Maandag', '12 dagen later', 'Komt die offerte nog?', 'Offerte nieuw dak | Nog niet verstuurd'],
        'reviews' => ['Je concurrent | 40 reviews', 'Jij | 2 reviews', 'Je klant kiest deze'],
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
