<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Support\AdAttribution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Webgoeroe\Core\Core;
use Webgoeroe\Core\Integrations\Meta\ConversionsApi;
use Webgoeroe\Core\Support\OwnerNotifier;

/**
 * Gate op de omzetcheck: de bezoeker laat voornaam en e-mail achter om zijn
 * resultaat te zien. Hier rekenen we het resultaat opnieuw uit (zelfde formule
 * als de calculator in de browser) en bewaren de inzending (telt als lead in de
 * Groei-meetlaag). Naar GoHighLevel gaat ze via de koppeling van de core
 * (Instellingen → Integraties): `amount`, `extra_leads`, `sector` en `herkomst`
 * staan daar aan GHL-velden gekoppeld, de tag start de workflow.
 *
 * De bezoeker antwoordt "van 10 aanvragen, hoeveel worden er klant?" (`won`);
 * `close` blijft het percentage (antwoord x 10). Bij 0 aanvragen of 0 klanten
 * rekenen we met het sectorgemiddelde uit het blok (`sector_average_used`).
 */
class OmzetcheckController extends Controller
{
    /** Terugval als het blok of de sector niet gevonden wordt. */
    private const DEFAULT_CLOSE_RATE = 30;

    public function store(Request $request): JsonResponse
    {
        // Honeypot: een bot vult het verborgen veld in én verstuurt meteen. Doe
        // alsof het gelukt is. Chrome-autofill vult het veld soms ook in bij
        // echte bezoekers; die zitten langer dan 10 s op de pagina en gaan door.
        if (filled($request->input('website')) && (int) $request->input('elapsed', 0) < 10000) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:191'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\/.\s-]{6,30}$/'],
            'site_url' => ['nullable', 'string', 'max:255'],
            'sector' => ['nullable', 'string', 'max:100'],
            'sector_key' => ['nullable', 'string', 'max:40'],
            'visitors' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'leads' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'won' => ['nullable', 'integer', 'between:0,10'],
            // Enkel nog van een pagina die open stond met het oude formulier (percentage).
            'close' => [Rule::excludeIf($request->filled('won')), 'required', 'numeric', 'gt:0', 'max:100'],
            'value' => ['required', 'numeric', 'gt:0', 'max:100000000'],
            'target' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'section' => ['nullable', 'integer'],
            ...AdAttribution::RULES,
        ], [
            'phone.required' => 'Vul je gsm-nummer in.',
            'phone.regex' => 'Dat lijkt geen geldig gsm-nummer.',
            'site_url.max' => 'Dat webadres is te lang.',
            'won.integer' => 'Vul in hoeveel van 10 aanvragen klant worden (0 tot 10).',
            'won.between' => 'Vul in hoeveel van 10 aanvragen klant worden (0 tot 10).',
            'close.gt' => 'Vul in hoeveel van 10 aanvragen klant worden (0 tot 10).',
            'close.required' => 'Vul in hoeveel van 10 aanvragen klant worden (0 tot 10).',
            'value.gt' => 'Vul de waarde van een klant in (meer dan € 0).',
            'value.required' => 'Vul de waarde van een klant in (meer dan € 0).',
        ]);

        $attribution = AdAttribution::from($request);

        // Het blok: sectorgemiddelden, en (in GHL) tags, bron en deal uit de instellingen van die sectie (core).
        $section = filled($data['section'] ?? null)
            ? Core::model('page_section')::query()->whereKey($data['section'])->where('section_type', 'conversion_calculator')->first()
            : null;

        $won = isset($data['won']) ? (int) $data['won'] : null;
        $close = $won === null ? $data['close'] : $won * 10;
        $average = $won !== null && ($won === 0 || (float) $data['leads'] <= 0)
            ? self::sectorAverage($section?->content, $data['sector_key'] ?? null, $data['sector'] ?? null)
            : null;

        $result = self::calculate(
            (float) $data['visitors'],
            (float) $data['leads'],
            (float) ($average === null ? $close : $average * 10),
            (float) $data['value'],
            (float) ($data['target'] ?? 3),
        );

        $amount = '€ '.number_format($result['yearly'], 0, ',', '.');
        $extra = preg_replace('/,0$/', '', number_format($result['extra_leads'], 1, ',', '.'));

        $submission = FormSubmission::create([
            'type' => 'omzetcheck',
            'page_section_id' => $section?->getKey(),
            'data' => [
                'first_name' => $data['first_name'],
                'email' => $data['email'],
                'phone' => trim($data['phone']),
                'website' => self::normalizeUrl($data['site_url'] ?? null),
                'sector' => $data['sector'] ?? null,
                'visitors' => $data['visitors'],
                'leads' => $data['leads'],
                'close' => $close,
                ...($won === null ? [] : ['won' => $won]),
                ...($average === null ? [] : ['sector_average_used' => $average]),
                'value' => $data['value'],
                'yearly' => round($result['yearly']),
                'amount' => $amount,
                'extra_leads' => $extra,
                'herkomst' => AdAttribution::line($attribution) ?: null,
                'attribution' => $attribution ?: null,
            ],
            'page_url' => $request->headers->get('referer'),
            'ip' => $request->ip(),
        ]);

        // Meta Conversions API van de core (standaard uit; enkel met marketingtoestemming).
        ConversionsApi::recordSubmission($submission, $request->input('tracking'), 'Lead', $request);

        // De omzetcheck vraagt geen opvolging (config/core.php), dus de core meldt ze niet zelf: de eigenaar krijgt een
        // WhatsApp (en geen e-mail) via de meldingskanalen van Instellingen → Algemeen. Nooit de aanvraag breken.
        try {
            OwnerNotifier::notify($submission, always: true);
        } catch (\Throwable $e) {
            report($e);
        }

        return response()->json(['ok' => true]);
    }

    /** Het sectorpercentage als "x op 10" (25% wordt 3), zoals de vraag op de site het toont. */
    public static function averageOutOfTen(mixed $closeRate): int
    {
        $rate = is_numeric($closeRate) ? (float) $closeRate : self::DEFAULT_CLOSE_RATE;

        return (int) max(1, min(10, round($rate / 10)));
    }

    /** Gemiddelde uit de instellingen van het blok, nooit uit wat de browser meestuurt. */
    private static function sectorAverage(?array $content, ?string $key, ?string $label): int
    {
        $sectors = collect($content['sectors'] ?? []);
        $sector = (filled($key) ? $sectors->firstWhere('key', $key) : null)
            ?? (filled($label) ? $sectors->firstWhere('label', $label) : null);

        return self::averageOutOfTen($sector['close_rate'] ?? null);
    }

    /** Optionele website: leeg blijft null, anders met https:// ervoor als er geen schema staat. */
    private static function normalizeUrl(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        return preg_match('#^https?://#i', $url) ? $url : 'https://'.$url;
    }

    /**
     * Zelfde formule als de Alpine-calculator (conversion-calculator.blade.php):
     * doelconversie = target, of het dubbele van de huidige als die al hoger ligt.
     *
     * @return array{current: float, goal: float, extra_leads: float, yearly: float}
     */
    public static function calculate(float $visitors, float $leads, float $close, float $value, float $target): array
    {
        $current = $visitors > 0 ? max(0, $leads) / $visitors * 100 : 0;
        $goal = $current >= $target ? $current * 2 : $target;
        $extra = max(0, $visitors) * ($goal - $current) / 100;
        $yearly = $extra * min(100, max(0, $close)) / 100 * max(0, $value) * 12;

        return ['current' => $current, 'goal' => $goal, 'extra_leads' => $extra, 'yearly' => $yearly];
    }
}
