<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Webgoeroe\Core\Filament\Schemas\Components\PageLinkField;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;

/**
 * Gemiste-omzet-calculator — de bezoeker vult zelf zijn cijfers in (gemiste
 * oproepen, gemiddelde opdracht, slagingskans) en ziet wat gemiste oproepen
 * kosten. De startwaarden zijn rekenvoorbeelden, geen claims.
 */
class CalculatorFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),

            Grid::make(['default' => 1, 'md' => 3])
                ->schema([
                    TextInput::make('default_missed')
                        ->label('Startwaarde: gemiste oproepen per week')
                        ->numeric()->minValue(0)->default(5),
                    TextInput::make('default_value')
                        ->label('Startwaarde: gemiddelde opdracht (€)')
                        ->numeric()->minValue(0)->default(800),
                    TextInput::make('default_rate')
                        ->label('Startwaarde: slagingskans (%)')
                        ->numeric()->minValue(0)->maxValue(100)->default(30),
                ]),

            Grid::make(['default' => 1, 'md' => 2])
                ->schema([
                    TextInput::make('missed_label')
                        ->label('Vraag 1 (optioneel)')
                        ->helperText('Leeg = "Gemiste oproepen per week".')
                        ->maxLength(120),
                    TextInput::make('rate_label')
                        ->label('Vraag 3 (optioneel)')
                        ->helperText('Leeg = "Hoeveel procent van die bellers werd klant? (%)".')
                        ->maxLength(120),
                ]),

            TextInput::make('monthly_price')
                ->label('Vergelijk met maandprijs (€, optioneel)')
                ->helperText('Ingevuld = naast de gemiste omzet staat wat de oplossing per maand kost en hoe vaak die zich terugverdient. Leeg = geen vergelijking.')
                ->numeric()->minValue(0),

            TextInput::make('disclaimer')
                ->label('Voetnoot')
                ->maxLength(255)
                ->default('Rekenvoorbeeld met jouw eigen cijfers. Geen belofte van resultaat.'),

            TextInput::make('cta_label')
                ->label('Knoptekst (optioneel)')
                ->placeholder('Bekijk hoe we dit oplossen'),
            PageLinkField::make(required: false),
        ];
    }
}
