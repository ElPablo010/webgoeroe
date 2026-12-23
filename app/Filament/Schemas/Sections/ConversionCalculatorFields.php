<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Webgoeroe\Core\Filament\Schemas\Components\PageLinkField;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;

/**
 * Website-conversiecalculator — de bezoeker vult bezoekers, huidige aanvragen,
 * sluitratio en klantwaarde in en ziet wat zijn website laat liggen t.o.v. een
 * doelconversie. Een sector kiezen vult sluitratio en klantwaarde voor; met
 * ?sector=<sleutel> in de URL staat die sector meteen geselecteerd (Meta-ads per
 * sector). De startwaarden zijn rekenvoorbeelden, geen claims.
 */
class ConversionCalculatorFields
{
    private const RESULT_TEXT = 'Dat komt omdat je website onderweg bezoekers verliest die klant hadden kunnen worden. In een gratis Bottleneck Scan tonen we je waar het lek zit en hoe we het dichten.';

    public static function make(): array
    {
        return [
            ...HeadingFields::make(),

            Grid::make(['default' => 1, 'md' => 3])
                ->schema([
                    TextInput::make('default_visitors')
                        ->label('Startwaarde: bezoekers per maand')
                        ->numeric()->minValue(0)->default(500),
                    TextInput::make('default_leads')
                        ->label('Startwaarde: aanvragen per maand')
                        ->numeric()->minValue(0)->default(5),
                    TextInput::make('target_rate')
                        ->label('Doelconversie (%)')
                        ->numeric()->minValue(0)->maxValue(100)->default(3),
                ]),

            Repeater::make('sectors')
                ->label('Sectoren')
                ->schema([
                    TextInput::make('key')
                        ->label('Sleutel (sector)')
                        ->required()
                        ->alphaDash()
                        ->maxLength(40),
                    TextInput::make('label')
                        ->label('Label')
                        ->required()
                        ->maxLength(60),
                    TextInput::make('close_rate')
                        ->label('Sluitratio (%)')
                        ->helperText('De site toont dit als "x op 10" en rondt af (25% wordt 3).')
                        ->numeric()->minValue(0)->maxValue(100)->required(),
                    TextInput::make('client_value')
                        ->label('Klantwaarde (€)')
                        ->numeric()->minValue(0)->required(),
                ])
                ->columns(4)
                ->defaultItems(0)
                ->collapsible(),

            Toggle::make('require_contact')
                ->label('Eerst voornaam en e-mail vragen vóór het resultaat')
                ->helperText('De inzending wordt een lead in de admin.')
                ->default(true),

            Fieldset::make('Tekst bij het resultaat')
                ->columns(1)
                ->schema([
                    TextInput::make('result_intro')
                        ->label('Boven het bedrag')
                        ->default('Je loopt nu naar schatting')
                        ->formatStateUsing(fn ($state) => filled($state) ? $state : 'Je loopt nu naar schatting')
                        ->maxLength(160),
                    TextInput::make('result_period')
                        ->label('Onder het bedrag')
                        ->default('per jaar mis.')
                        ->formatStateUsing(fn ($state) => filled($state) ? $state : 'per jaar mis.')
                        ->maxLength(60),
                    Textarea::make('result_text')
                        ->label('Tekst daaronder')
                        ->default(self::RESULT_TEXT)
                        ->formatStateUsing(fn ($state) => filled($state) ? $state : self::RESULT_TEXT)
                        ->helperText('{aantal} wordt het berekende aantal; een nieuwe regel blijft een nieuwe regel.')
                        ->rows(3)
                        ->maxLength(400),
                ]),

            TextInput::make('disclaimer')
                ->label('Voetnoot')
                ->maxLength(255)
                ->default('Schatting op basis van jouw cijfers. Geen garantie, wel een realistisch beeld.'),

            TextInput::make('cta_label')
                ->label('Knoptekst')
                ->placeholder('Plan mijn gratis scan')
                ->helperText('Leeg = "Plan mijn gratis scan". Zonder werkende link hieronder is er geen knop.'),
            PageLinkField::make(required: false),
        ];
    }
}
