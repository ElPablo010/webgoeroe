<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Pakketten gesplitst in twee pagina's (Pieter, 08/12/2026): /websitepakketten en
 * /advertentiepakketten, elk met een eigen bestelformulier. Deze migratie maakt die twee
 * formulieren als kopie van het gecombineerde "Bestelformulier" (blijft bestaan):
 *
 * - "Bestelformulier website": enkel het websitepakket (verplicht, geen "Geen") + modules.
 * - "Bestelformulier advertenties": enkel het advertentiepakket (verplicht) + kanaal,
 *   daarna meteen de gegevens (2 stappen).
 *
 * Bestaat het bronformulier niet, of de kopieën al wel, dan gebeurt er niets.
 */
return new class extends Migration
{
    public function up(): void
    {
        $source = DB::table('forms')->where('name', 'Bestelformulier')->first();
        if (! $source) {
            return;
        }

        $fields = json_decode($source->fields, true) ?: [];

        $this->make($source, 'Bestelformulier website', $this->website($fields), [['title' => 'Pakket'], ['title' => "Extra's"], ['title' => 'Gegevens']]);
        $this->make($source, 'Bestelformulier advertenties', $this->ads($fields), [['title' => 'Pakket'], ['title' => 'Gegevens']]);
    }

    public function down(): void
    {
        DB::table('forms')->whereIn('name', ['Bestelformulier website', 'Bestelformulier advertenties'])->delete();
    }

    private function website(array $fields): array
    {
        $out = [];
        foreach ($fields as $f) {
            if (in_array($f['key'], ['advertentiepakket', 'kanaal'], true)) {
                continue;
            }
            if ($f['key'] === 'websitepakket') {
                $f['required'] = true;
                unset($f['settings']['none_label'], $f['settings']['required_without'], $f['settings']['required_message']);
            }
            $out[] = $f;
        }

        return $out;
    }

    private function ads(array $fields): array
    {
        $out = [];
        foreach ($fields as $f) {
            if (in_array($f['key'], ['websitepakket', 'gratis_erbij', 'extra_modules'], true)) {
                continue;
            }
            if ($f['key'] === 'advertentiepakket') {
                $f['required'] = true;
                unset($f['settings']['none_label'], $f['settings']['required_without'], $f['settings']['required_message']);
            }
            if (($f['step'] ?? 1) >= 3) {
                $f['step'] = 2;
            }
            $out[] = $f;
        }

        return $out;
    }

    private function make(object $source, string $name, array $fields, array $steps): void
    {
        if (DB::table('forms')->where('name', $name)->exists()) {
            return;
        }

        $row = (array) $source;
        unset($row['id']);
        $row['name'] = $name;
        $row['tab_label'] = $name;
        $row['fields'] = json_encode($fields, JSON_UNESCAPED_UNICODE);
        $row['steps'] = json_encode($steps, JSON_UNESCAPED_UNICODE);
        $row['created_at'] = $row['updated_at'] = now();

        DB::table('forms')->insert($row);
    }
};
