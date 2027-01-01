<?php

namespace App\Filament\Schemas\Sections;

use App\Support\ProblemVisual;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Webgoeroe\Core\Filament\Schemas\Components\RichText;
use Webgoeroe\Core\Filament\Schemas\Sections\HeadingFields;

/**
 * Probleem en gevolg: grote rijen met om en om tekst en een getekend beeld, het probleem
 * en in het rood wat het kost. Onderaan een afsluitende zin.
 */
class ProblemConsequenceFields
{
    public static function make(): array
    {
        return [
            ...HeadingFields::make(),

            Repeater::make('problems')
                ->label('Problemen')
                ->collapsible()
                ->collapsed()
                ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                ->schema([
                    TextInput::make('title')
                        ->label('Probleem')
                        ->helperText('Het nummer komt er vanzelf bij.')
                        ->required()
                        ->maxLength(120),
                    Textarea::make('description')
                        ->label('Uitleg')
                        ->rows(3)
                        ->maxLength(400),
                    Textarea::make('consequence')
                        ->label('Gevolg')
                        ->helperText('Verschijnt in het rood. "Gevolg:" komt er vanzelf voor.')
                        ->rows(2)
                        ->maxLength(300),
                    Select::make('visual')
                        ->label('Getekend beeld')
                        ->options(ProblemVisual::OPTIONS)
                        ->live(),
                    Textarea::make('visual_text')
                        ->label('Teksten in het beeld')
                        ->helperText('Eén tekst per regel, met | voor een uur of aantal. Leeg = de standaardteksten.')
                        ->placeholder(fn (Get $get): string => implode("\n", ProblemVisual::DEFAULTS[$get('visual')] ?? []))
                        ->visible(fn (Get $get): bool => filled($get('visual')))
                        ->rows(4)
                        ->maxLength(300),
                ])
                ->defaultItems(0)
                ->reorderable(),

            RichText::make('closing')
                ->label('Afsluitende zin')
                ->toolbarButtons([['bold', 'italic'], ['undo', 'redo']]),
        ];
    }
}
