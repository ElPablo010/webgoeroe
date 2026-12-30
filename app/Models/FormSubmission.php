<?php

namespace App\Models;

use Webgoeroe\Core\Models\FormSubmission as CoreModel;

/**
 * Basis uit de package webgoeroe/core (opslaan, typeLabel(), lead-registratie
 * voor seo-growth).
 */
class FormSubmission extends CoreModel
{
    /**
     * Labels per formuliertype (admin + e-mail-onderwerp + leads in
     * seo-growth). Alfabetisch.
     */
    public const TYPE_LABELS = [
        'booking' => 'Boeking (eigen kalender)',
        'contact' => 'Contactformulier',
        'omzetcheck' => 'Omzetcheck',
        'package_order' => 'Bestelling pakket',
        'speed_to_lead_start' => 'Speed to lead: starten',
    ];
}
