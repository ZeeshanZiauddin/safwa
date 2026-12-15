<?php

namespace App\Filament\Resources\Leads\Schemas;

use App\LeadFormType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lead Details')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('form_type')
                            ->label('Form Type')
                            ->options(LeadFormType::class)
                            ->required(),

                        DateTimePicker::make('submitted_at')
                            ->label('Submission Date')
                            ->default(now())
                            ->required(),

                        TextInput::make('page_url')
                            ->label('Form Page URL')
                            ->url()
                            ->maxLength(2048)
                            ->columnSpanFull(),
                    ]),

                Section::make('Submitted Form Data')
                    ->columnSpanFull()
                    ->schema([
                        KeyValue::make('data')
                            ->label('Form Fields')
                            ->keyLabel('Field')
                            ->valueLabel('Value')
                            ->default([])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
