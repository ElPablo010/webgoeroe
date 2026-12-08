<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Bestelformulier advertenties in drie stappen (Pieter, 08/12/2026): eerst het pakket,
 * dan waar je wil adverteren (kanaal), daarna je gegevens. Enkel als het nog twee stappen heeft.
 */
return new class extends Migration
{
    public function up(): void
    {
        $form = DB::table('forms')->where('name', 'Bestelformulier advertenties')->first();
        if (! $form || count(json_decode($form->steps, true) ?: []) !== 2) {
            return;
        }

        $fields = json_decode($form->fields, true) ?: [];
        foreach ($fields as &$f) {
            if ($f['key'] === 'kanaal') {
                $f['step'] = 2;
            } elseif (($f['step'] ?? 1) >= 2) {
                $f['step'] = 3;
            }
        }
        unset($f);

        DB::table('forms')->where('id', $form->id)->update([
            'fields' => json_encode($fields, JSON_UNESCAPED_UNICODE),
            'steps' => json_encode([['title' => 'Pakket'], ['title' => 'Kanaal'], ['title' => 'Gegevens']], JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        //
    }
};
