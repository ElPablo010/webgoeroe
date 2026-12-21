<?php

namespace App\Http\Controllers;

use App\Models\FormSubmission;
use App\Support\AdAttribution;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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
 */
class OmzetcheckController extends Controller
{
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
            'visitors' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'leads' => ['required', 'numeric', 'min:0', 'max:100000000'],
            'close' => ['required', 'numeric', 'gt:0', 'max:100'],
            'value' => ['required', 'numeric', 'gt:0', 'max:100000000'],
            'target' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'section' => ['nullable', 'integer'],
            ...AdAttribution::RULES,
        ], [
            'phone.required' => 'Vul je gsm-nummer in.',
            'phone.regex' => 'Dat lijkt geen geldig gsm-nummer.',
            'site_url.max' => 'Dat webadres is te lang.',
            'close.gt' => 'Vul in hoeveel % van je aanvragen klant wordt (meer dan 0).',
            'close.required' => 'Vul in hoeveel % van je aanvragen klant wordt (meer dan 0).',
            'value.gt' => 'Vul de waarde van een klant in (meer dan € 0).',
            'value.required' => 'Vul de waarde van een klant in (meer dan € 0).',
        ]);

        $attribution = AdAttribution::from($request);

        $result = self::calculate(
            (float) $data['visitors'],
            (float) $data['leads'],
            (float) $data['close'],
            (float) $data['value'],
            (float) ($data['target'] ?? 3),
        );

        $amount = '€ '.number_format($result['yearly'], 0, ',', '.');
        $extra = preg_replace('/,0$/', '', number_format($result['extra_leads'], 1, ',', '.'));

        // Het blok: tags, bron en deal in GHL komen uit de instellingen van die sectie (core).
        $sectionId = filled($data['section'] ?? null)
            ? Core::model('page_section')::query()->whereKey($data['section'])->where('section_type', 'conversion_calculator')->value('id')
            : null;

        $submission = FormSubmission::create([
            'type' => 'omzetcheck',
            'page_section_id' => $sectionId,
            'data' => [
                'first_name' => $data['first_name'],
                'email' => $data['email'],
                'phone' => trim($data['phone']),
                'website' => self::normalizeUrl($data['site_url'] ?? null),
                'sector' => $data['sector'] ?? null,
                'visitors' => $data['visitors'],
                'leads' => $data['leads'],
                'close' => $data['close'],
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
