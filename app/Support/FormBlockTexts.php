<?php

namespace App\Support;

use Webgoeroe\Core\Core;

/**
 * Texts a form block sets for the form inside it: the submit button and an
 * optional "call us" line. Read from the saved block, so they survive every
 * Livewire re-render.
 */
class FormBlockTexts
{
    public const KEYS = ['submit_label', 'call_phone', 'call_label'];

    /** @return array{submit_label: ?string, call_phone: ?string, call_label: ?string} */
    public static function for(?int $sectionId): array
    {
        $content = $sectionId ? (array) Core::model('page_section')::query()->find($sectionId)?->content : [];

        return collect(self::KEYS)->mapWithKeys(fn (string $key): array => [$key => filled($content[$key] ?? null) ? (string) $content[$key] : null])->all();
    }
}
