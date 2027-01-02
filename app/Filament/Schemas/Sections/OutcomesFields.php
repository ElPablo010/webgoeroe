<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Webgoeroe\Core\Filament\Schemas\Components\IconPicker;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;

/**
 * Resultaten: links de titel, rechts wat er voor de klant verandert, met
 * onderaan een paars vlak met een vraag.
 */
class OutcomesFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            Repeater::make('items')
                ->label('Resultaten')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                ->schema([
                    TextInput::make('title')->label('Resultaat')->required()->maxLength(120),
                    IconPicker::make('icon'),
                    Textarea::make('description')->label('Uitleg')->rows(2)->maxLength(300),
                ])
                ->defaultItems(0)->reorderable(),
            TextInput::make('dream_heading')->label('Vraag in het paarse vlak (optioneel)')->maxLength(160),
            Textarea::make('dream_text')->label('Tekst onder die vraag')->rows(3)->maxLength(400),
        ];
    }
}
