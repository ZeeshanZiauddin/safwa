<?php

namespace App\Filament\Resources\Leads\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LeadInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lead Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('form_type')
                            ->label('Form Type')
                            ->badge(),

                        TextEntry::make('submitted_at')
                            ->label('Submission Date')
                            ->dateTime(),

                        TextEntry::make('page_url')
                            ->label('Form Page URL')
                            ->url(fn (?string $state): ?string => $state, shouldOpenInNewTab: true)
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),

                Section::make('Submitted Form Data')
                    ->columnSpanFull()
                    ->schema([
                        KeyValueEntry::make('data')
                            ->label('Form Fields')
                            ->keyLabel('Field')
                            ->valueLabel('Value')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
