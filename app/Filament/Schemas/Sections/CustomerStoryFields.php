<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;
use Webgoeroe\Core\Filament\Schemas\Sections\RepeaterToggleStyle;

/**
 * Klantverhaal: korte stappen met een uur, en één getekende gsm waarvan het
 * scherm meeverandert (components/site/partials/story-screen).
 */
class CustomerStoryFields
{
    /** Schermen op de gsm (alfabetisch op label). */
    public const SCREENS = [
        'message' => 'Bericht na een gemiste oproep',
        'request' => 'Melding van een nieuwe aanvraag',
        'quote' => 'Offerte om te tekenen',
        'call' => 'Oproep zonder antwoord',
        'review' => 'Review vragen',
    ];

    /** Schermen die de klant ziet; de andere zijn van de vakman. */
    public const CUSTOMER_SCREENS = ['call', 'message', 'quote'];

    public const CUSTOMER = 'Sofie';

    public const JOB = 'Badkamer vernieuwen';

    public const MESSAGE = 'Ik ben even bezig. Waarmee kan ik helpen?';

    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            TextInput::make('customer')->label('Voornaam van de klant')->placeholder(self::CUSTOMER)->maxLength(20),
            TextInput::make('job')->label('De klus')->placeholder(self::JOB)->maxLength(30),
            TextInput::make('message')->label('Bericht na de gemiste oproep')->placeholder(self::MESSAGE)->maxLength(120),
            Repeater::make('steps')
                ->label('Stappen')
                ->collapsible()->collapsed()
                ->collapseAllAction(RepeaterToggleStyle::make())
                ->expandAllAction(RepeaterToggleStyle::make())
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                ->schema([
                    TextInput::make('time')->label('Moment')->helperText('Bijvoorbeeld: 10u12')->maxLength(20),
                    TextInput::make('title')->label('Titel')->required()->maxLength(80),
                    Textarea::make('description')->label('Tekst')->rows(2)->maxLength(200),
                    Select::make('screen')->label('Scherm op de gsm')->options(self::SCREENS)->required(),
                ])
                ->defaultItems(0)->reorderable(),
        ];
    }
}
