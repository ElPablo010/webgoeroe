<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Webgoeroe\Core\Filament\Schemas\Components\MediaPickerField;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;

/**
 * Klantenstrook: één regel tekst met eronder de logo's van klanten. Zonder
 * logo staat de naam er in letters.
 */
class ClientLogosFields
{
    public static function make(): array
    {
        return [
            TextInput::make('heading')->label('Tekst boven de logo\'s')->maxLength(120),
            Repeater::make('clients')
                ->label('Klanten')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                ->schema([
                    TextInput::make('name')->label('Naam')->required()->maxLength(80),
                    MediaPickerField::make('logo', 'Logo', false, 'Optioneel. Zonder logo staat de naam er in letters.'),
                    TextInput::make('url')->label('Link (optioneel)')->maxLength(255),
                ])
                ->defaultItems(0)->reorderable(),
        ];
    }
}
