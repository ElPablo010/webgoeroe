<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Webgoeroe\Core\Filament\Schemas\Components\IconPicker;
use Webgoeroe\Core\Filament\Schemas\Sections\CtaLinkSchema;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;

/**
 * Donkere band: links titel, tekst en knoppen, rechts vier tegels met icoon.
 * Bewust het enige donkere blok, om één onderwerp apart te zetten (maatwerk).
 */
class FeatureBandFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            CtaLinkSchema::repeater(),
            Repeater::make('items')
                ->label('Tegels')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                ->schema([
                    TextInput::make('title')->label('Titel')->required()->maxLength(60),
                    IconPicker::make('icon'),
                    TextInput::make('description')->label('Tekst')->maxLength(200),
                ])
                ->defaultItems(0)->reorderable(),
        ];
    }
}
