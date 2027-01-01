<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Webgoeroe\Core\Filament\Schemas\Components\RichText;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;

/**
 * Systeemonderdelen: bovenaan de (optionele) cirkel, daaronder per onderdeel een grote rij
 * met tekst en een getekend voorbeeld (components/site/partials/system-visual).
 */
class SystemPartsFields
{
    /** Getekende voorbeelden (alfabetisch op label). */
    public const VISUALS = [
        'requests' => 'Aanvragen in één lijst',
        'chat' => 'Gesprek met de digitale assistent',
        'google' => 'Google en AI',
        'quote' => 'Offerte om te tekenen',
        'review' => 'Review vragen',
        'website' => 'Website op computer en gsm',
    ];

    /** Regel onder elk voorbeeld: het moet duidelijk zijn dat het geen echte klant is. */
    public const CAPTIONS = [
        'google' => 'Voorbeeld van hoe een klant je vindt',
        'website' => 'Voorbeeld van een website voor een dakwerker',
        'chat' => 'Voorbeeld van een gesprek op je website',
        'requests' => 'Vereenvoudigd voorbeeld, fictieve klanten',
        'quote' => 'Voorbeeld van een offerte, fictieve klant en prijzen',
        'review' => 'Voorbeeld van hoe je een review vraagt',
    ];

    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            TextInput::make('center')->label('Tekst in het midden van de cirkel')->maxLength(60),
            Repeater::make('parts')
                ->label('Onderdelen')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                ->schema([
                    TextInput::make('title')->label('Titel')->required()->maxLength(120),
                    TextInput::make('circle_label')->label('Kort woord in de cirkel')->helperText('Overal leeg = geen cirkel, enkel de rijen.')->maxLength(30),
                    Textarea::make('description')->label('Tekst')->rows(3)->maxLength(500),
                    Select::make('visual')->label('Getekend voorbeeld')->options(self::VISUALS),
                    Toggle::make('circle_only')->label('Enkel in de cirkel tonen')->helperText('Geen eigen rij, bijvoorbeeld omdat een andere sectie dit al uitlegt. De rijen krijgen dan geen nummer meer.'),
                ])
                ->defaultItems(0)->reorderable(),
            TextInput::make('loop_text')->label('Slotzin na de laatste rij (optioneel)')->helperText('Een stippellijn krult vanaf hier terug naar boven.')->maxLength(120),
            RichText::make('closing')
                ->label('Afsluitende regel')
                ->toolbarButtons([['bold', 'italic'], ['undo', 'redo']]),
        ];
    }
}
