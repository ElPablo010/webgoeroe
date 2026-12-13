<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;

/**
 * Vergelijking in twee kaarten: links hoe het meestal loopt (kruisjes), rechts
 * onze aanpak (vinkjes, uitgelicht).
 */
class ComparisonFields
{
    public static function make(): array
    {
        $side = fn (string $key, string $label) => Fieldset::make($label)->schema([
            TextInput::make($key.'_label')->label('Label')->maxLength(60),
            TextInput::make($key.'_title')->label('Titel')->maxLength(120),
            TagsInput::make($key.'_items')->label('Punten')->placeholder('Voeg een punt toe')->reorderable()->columnSpanFull(),
        ]);

        return [
            ...HeadingFields::make(),
            $side('left', 'Links: hoe het meestal loopt'),
            $side('right', 'Rechts: onze aanpak (uitgelicht)'),
        ];
    }
}
