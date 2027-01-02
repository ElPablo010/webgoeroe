<?php

namespace App\Filament\Schemas\Sections;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Webgoeroe\Core\Filament\Schemas\Components\MediaPickerField;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;

/**
 * Klantbewijs: één klant groot, met beeld en quote, en eventueel een tweede
 * korte quote eronder. Enkel quotes waar de klant mee akkoord is.
 */
class CustomerProofFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),
            MediaPickerField::make('image', 'Beeld', false),
            Textarea::make('quote')->label('Quote')->helperText('Zonder aanhalingstekens.')->rows(3)->maxLength(500),
            self::person('name', 'role'),
            Textarea::make('second_quote')->label('Tweede quote, klein eronder (optioneel)')->rows(2)->maxLength(300),
            self::person('second_name', 'second_role'),
        ];
    }

    protected static function person(string $name, string $role): Grid
    {
        return Grid::make(['default' => 1, 'md' => 2])->schema([
            TextInput::make($name)->label('Naam')->maxLength(80),
            TextInput::make($role)->label('Functie of bedrijf')->maxLength(80),
        ]);
    }
}
