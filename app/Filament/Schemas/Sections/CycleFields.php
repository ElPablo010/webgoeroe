<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Webgoeroe\Core\Filament\Schemas\Components\IconPicker;
use Webgoeroe\Core\Filament\Schemas\Components\PageLinkField;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;

/**
 * Cyclus: de stappen in een cirkel, met eronder één kaart per stap.
 */
class CycleFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            TextInput::make('center')->label('Tekst in het midden van de cirkel')->maxLength(60),
            Repeater::make('steps')
                ->label('Stappen')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                ->schema([
                    TextInput::make('title')->label('Titel')->required()->maxLength(40),
                    IconPicker::make('icon'),
                    Textarea::make('description')->label('Tekst')->rows(3)->maxLength(300),
                    TextInput::make('cta_label')->label('Linktekst (optioneel)')->maxLength(60),
                    PageLinkField::make(required: false),
                ])
                ->defaultItems(0)->reorderable(),
        ];
    }
}
