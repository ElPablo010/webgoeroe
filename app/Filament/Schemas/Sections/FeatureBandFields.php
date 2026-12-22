<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Webgoeroe\Core\Filament\Schemas\Components\IconPicker;
use Webgoeroe\Core\Filament\Schemas\Sections\CtaLinkSchema;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;
use Webgoeroe\Core\Filament\Schemas\Sections\SectionBackground;

/**
 * Tekst en tegels: links titel, tekst en knoppen, rechts tegels met icoon.
 * De interne sleutel blijft feature_band (bestaande pagina's en versies).
 *
 * Eigen achtergrondkeuze (blok geregistreerd zonder de gewone): dezelfde opties als
 * de andere blokken plus Donkerblauw, dat enkel deze view leesbaar kan tonen.
 */
class FeatureBandFields
{
    public const DARK_BLUE = 'dark_blue';

    /**
     * Een sectie zonder keuze komt uit de tijd dat dit blok altijd donkerblauw
     * was (ook oude paginaversies): die blijft donkerblauw.
     */
    public static function background(?string $key): string
    {
        return $key ?: self::DARK_BLUE;
    }

    public static function make(): array
    {
        return [
            Select::make('background')
                ->label('Achtergrond')
                ->options(SectionBackground::options() + [self::DARK_BLUE => 'Donkerblauw'])
                ->default(SectionBackground::default())
                ->formatStateUsing(fn (?string $state): string => self::background($state))
                ->selectablePlaceholder(false),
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
