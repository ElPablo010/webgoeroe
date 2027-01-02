<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Webgoeroe\Core\Filament\Schemas\Components\PageLinkField;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;
use Webgoeroe\Core\Support\FormAgenda;

/**
 * Pakketten: prijskaarten naast elkaar, één uitgelicht, met een link naar de
 * pakkettenpagina.
 */
class PackagesFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            TextInput::make('cta_label')->label('Knop- of linktekst (optioneel)')->maxLength(60),
            Select::make('cta_position')
                ->label('Plaats van de knop')
                ->options(['side' => 'Als link naast de titel', 'below' => 'Als knop onder de kaarten'])
                ->default('side'),
            TextInput::make('cta_note')->label('Tekst onder de knop (optioneel)')->helperText('Enkel bij een knop onder de kaarten.')->maxLength(120),
            TextInput::make('talk_label')
                ->label('Tweede knop: gesprek vooraf (optioneel)')
                ->placeholder(FormAgenda::TALK_LABEL)
                ->helperText('Enkel bij een knop onder de kaarten. Opent het gesprek vooraf van het formulier op dezelfde pagina (Formulieren, tabblad Agenda).')
                ->maxLength(60),
            PageLinkField::make(required: false),
            TextInput::make('choose_field')
                ->label('Knop "Kies …" op elke kaart (optioneel)')
                ->helperText('Sleutel van het veld in het bestelformulier op de pagina, bv. websitepakket. De knop kiest dat pakket vooraf en brengt de bezoeker naar het formulier. Leeg = geen knop.')
                ->maxLength(60),
            Repeater::make('packages')
                ->label('Pakketten')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                ->schema([
                    Grid::make(['default' => 1, 'md' => 3])->schema([
                        TextInput::make('name')->label('Naam')->required()->maxLength(40),
                        TextInput::make('price')->label('Prijs')->placeholder('€47')->maxLength(20),
                        TextInput::make('period')->label('Achter de prijs')->placeholder('/maand')->maxLength(20),
                    ]),
                    TextInput::make('subtitle')->label('Kleine regel onder de naam (optioneel)')->placeholder('WebGoeroe Groei')->maxLength(60),
                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        TextInput::make('note')->label('Regel onder de prijs')->placeholder('Website €2.500')->maxLength(60),
                        Toggle::make('note_positive')->label('Regel in het groen (bv. "Website gratis")'),
                    ]),
                    TextInput::make('tagline')->label('Voordeel in één zin (vet)')->placeholder('Reageer sneller dan je concurrent en haal er meer klanten uit.')->maxLength(120),
                    TextInput::make('intro')->label('Korte uitleg')->maxLength(160),
                    TagsInput::make('features')->label('Punten')->placeholder('Voeg een punt toe')->reorderable(),
                    Repeater::make('feature_hints')
                        ->label('Uitleg bij punten (optioneel)')
                        ->helperText('Een punt met uitleg krijgt een info-icoon; de uitleg verschijnt bij hover of tikken. Punten zonder uitleg blijven zoals ze zijn.')
                        ->collapsible()->collapsed()
                        ->itemLabel(fn (array $state): ?string => $state['feature'] ?? null)
                        ->schema([
                            Select::make('feature')->label('Punt')->required()
                                ->options(fn (Get $get): array => collect($get('../../features') ?? [])->mapWithKeys(fn ($f) => [$f => $f])->all()),
                            Textarea::make('hint')->label('Uitleg')->rows(2)->required()->maxLength(300),
                        ])
                        ->defaultItems(0),
                    TextInput::make('term')->label('Regel onderaan (bv. looptijd)')->placeholder('Maandelijks opzegbaar')->maxLength(60),
                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        Toggle::make('featured')->label('Uitlichten'),
                        TextInput::make('badge')->label('Label bij uitlichten')->placeholder('Meest gekozen')->maxLength(30),
                    ]),
                ])
                ->defaultItems(0)->reorderable(),
            TextInput::make('footnote')->label('Kleine regel onder de pakketten')->maxLength(160),
        ];
    }
}
