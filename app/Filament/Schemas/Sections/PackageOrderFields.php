<?php

namespace App\Filament\Schemas\Sections;

use App\Support\PackageBooking;
use App\Support\PackageOrder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Webgoeroe\Core\Filament\Schemas\Components\PageLinkField;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;

/**
 * Bestellen en betalen: één maandpakket met een optionele uitbreiding (App\Support\PackageOrder).
 */
class PackageOrderFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(headingRequired: false),
            Section::make('Pakket')
                ->description(fn (): string => PackageOrder::canPay()
                    ? 'Online betalen staat aan: de klant betaalt de eerste maand meteen, daarna gaat het bedrag elke maand automatisch van zijn rekening.'
                    : 'Online betalen staat nog uit: een bestelling komt binnen als aanvraag. Zet de modules Betalingen en Abonnementen aan en stel Mollie of Stripe in.')
                ->schema([
                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        TextInput::make('package_name')->label('Naam')->placeholder('Website Groei')->required()->maxLength(60),
                        TextInput::make('package_price')->label('Prijs per maand (excl. btw)')->prefix('€')->placeholder('147')->required()
                            ->rule('regex:/^\d+([.,]\d{1,2})?$/')
                            ->helperText('Dit bedrag wordt aangerekend. Houd het gelijk met de pakketkaarten op de pagina.'),
                    ]),
                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        TextInput::make('addon_name')->label('Uitbreiding (optioneel)')->placeholder('Telefoonassistent')->maxLength(60),
                        TextInput::make('addon_price')->label('Extra per maand (excl. btw)')->prefix('€')->placeholder('150')
                            ->requiredWith('addon_name')->rule('regex:/^\d+([.,]\d{1,2})?$/'),
                    ]),
                    Textarea::make('addon_text')->label('Uitleg bij de uitbreiding')->rows(2)->maxLength(240),
                ]),
            Section::make('Afspraken')
                ->description('De soorten komen uit Agenda → Instellingen. Betalende afspraken kan je hier niet gebruiken.')
                ->schema([
                    Grid::make(['default' => 1, 'md' => 2])->schema([
                        Select::make('onboarding_type')->label('Meteen na de betaling inboeken (optioneel)')->options(fn (): array => PackageBooking::options())
                            ->helperText('De klant kiest zijn moment op de bedankpagina. De link staat ook in de bevestigingsmail.'),
                        Select::make('talk_type')->label('Gesprek vooraf voor wie twijfelt (optioneel)')->options(fn (): array => PackageBooking::options())
                            ->helperText('Vervangt "Laat je bellen" door een agenda in dit blok.'),
                    ]),
                    TextInput::make('talk_label')->label('Tekst van die tweede knop')->placeholder(PackageBooking::TALK_LABEL)->maxLength(60),
                ]),
            Section::make('Voorwaarden en teksten')->collapsed()->schema([
                TextInput::make('terms_label')->label('Linktekst voorwaarden')->placeholder('algemene voorwaarden')->maxLength(80)
                    ->helperText('Ingevuld = de klant moet akkoord gaan voor hij kan betalen.'),
                PageLinkField::make(required: false),
                TextInput::make('phone')->label('Telefoonnummer voor wie twijfelt (optioneel)')->tel()->maxLength(40),
                Textarea::make('thanks_text')->label('Tekst na de betaling')->rows(3)->maxLength(400)
                    ->placeholder('We bellen je om alles door te nemen en gaan dan aan de slag.'),
            ]),
        ];
    }
}
