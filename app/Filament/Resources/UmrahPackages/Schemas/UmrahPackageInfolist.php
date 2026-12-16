<?php

namespace App\Filament\Resources\UmrahPackages\Schemas;

use App\Models\UmrahPackage;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UmrahPackageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Package Summary')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        ImageEntry::make('featured_image')
                            ->disk('public')
                            ->columnSpanFull(),

                        TextEntry::make('title'),

                        TextEntry::make('category.name')
                            ->label('Category')
                            ->badge(),

                        TextEntry::make('formatted_price')
                            ->label('Price')
                            ->state(fn (UmrahPackage $record): string => $record->formattedPrice()),

                        TextEntry::make('duration')
                            ->placeholder('On Request'),

                        TextEntry::make('accommodation_summary')
                            ->label('Accommodation')
                            ->placeholder('—'),

                        TextEntry::make('departure_cities')
                            ->placeholder('—'),

                        IconEntry::make('is_featured')
                            ->label('Featured')
                            ->boolean(),

                        IconEntry::make('is_active')
                            ->label('Active')
                            ->boolean(),

                        TextEntry::make('slug')
                            ->copyable(),
                    ]),

                Section::make('Hotels')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('makkah_hotel_name')
                            ->label('Makkah Hotel')
                            ->placeholder('—'),

                        TextEntry::make('madinah_hotel_name')
                            ->label('Madinah Hotel')
                            ->placeholder('—'),
                    ]),
            ]);
    }
}
