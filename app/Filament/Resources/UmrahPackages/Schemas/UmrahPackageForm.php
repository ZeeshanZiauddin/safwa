<?php

namespace App\Filament\Resources\UmrahPackages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class UmrahPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Umrah Package')
                    ->columnSpanFull()
                    ->tabs([
                        Tabs\Tab::make('General & Pricing')
                            ->icon('heroicon-o-sparkles')
                            ->schema([
                                Section::make('Package Identity')
                                    ->columns(2)
                                    ->columnSpanFull()
                                    ->schema([
                                        Select::make('umrah_category_id')
                                            ->label('Category')
                                            ->relationship('category', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->createOptionForm([
                                                TextInput::make('name')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                                        if (blank($get('slug'))) {
                                                            $set('slug', Str::slug($state ?? ''));
                                                        }
                                                    }),
                                                TextInput::make('slug')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->unique('umrah_categories', 'slug')
                                                    ->rules(['regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/']),
                                                TextInput::make('tagline')
                                                    ->maxLength(255),
                                            ]),

                                        TextInput::make('status_label')
                                            ->label('Status Badge')
                                            ->default('Enquiry Open')
                                            ->required()
                                            ->maxLength(100)
                                            ->placeholder('e.g., Enquiry Open'),

                                        TextInput::make('title')
                                            ->required()
                                            ->maxLength(255)
                                            ->placeholder('e.g., Premium Umrah Package 2026')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state): void {
                                                if (blank($get('slug'))) {
                                                    $set('slug', Str::slug($state ?? ''));
                                                }
                                            }),

                                        TextInput::make('slug')
                                            ->required()
                                            ->maxLength(255)
                                            ->unique(ignoreRecord: true)
                                            ->rules(['regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'])
                                            ->placeholder('e.g., premium-umrah-package-2026'),

                                        TextInput::make('badge_text')
                                            ->label('Highlight Ribbon / Badge')
                                            ->maxLength(100)
                                            ->placeholder('e.g., POPULAR OPTION'),

                                        TextInput::make('sort_order')
                                            ->label('Display Order')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0),

                                        Textarea::make('short_description')
                                            ->label('Short Summary')
                                            ->rows(3)
                                            ->maxLength(500)
                                            ->columnSpanFull(),

                                        Toggle::make('is_featured')
                                            ->label('Featured on Home Page')
                                            ->default(false),

                                        Toggle::make('is_active')
                                            ->label('Published / Active')
                                            ->default(true),
                                    ]),

                                Section::make('Pricing & Quick Info')
                                    ->columns(3)
                                    ->columnSpanFull()
                                    ->schema([
                                        TextInput::make('price')
                                            ->label('Starting Price')
                                            ->numeric()
                                            ->minValue(0)
                                            ->placeholder('Leave blank for "Request a Quote"'),

                                        Select::make('currency')
                                            ->options([
                                                'GBP' => 'GBP (£)',
                                                'PKR' => 'PKR',
                                                'USD' => 'USD ($)',
                                                'SAR' => 'SAR',
                                                'EUR' => 'EUR (€)',
                                            ])
                                            ->default('GBP')
                                            ->required(),

                                        TextInput::make('price_label')
                                            ->label('Price Label')
                                            ->default('Per Person')
                                            ->maxLength(100)
                                            ->placeholder('e.g., Per Person / Request a Quote'),

                                        TextInput::make('price_note')
                                            ->label('Price Note')
                                            ->default('Price depends on dates and accommodation.')
                                            ->maxLength(255)
                                            ->columnSpanFull(),

                                        TextInput::make('duration')
                                            ->placeholder('e.g., 14 Nights')
                                            ->maxLength(100),

                                        TextInput::make('dates_label')
                                            ->label('Dates')
                                            ->default('Flexible Dates')
                                            ->maxLength(100),

                                        TextInput::make('location_label')
                                            ->label('Destinations')
                                            ->default('Makkah & Madinah')
                                            ->maxLength(150),

                                        TextInput::make('accommodation_summary')
                                            ->label('Accommodation Summary')
                                            ->placeholder('e.g., 5-Star Hotels')
                                            ->maxLength(150),

                                        TextInput::make('departure_cities')
                                            ->label('Departure Cities')
                                            ->placeholder('e.g., London, Manchester & Birmingham')
                                            ->maxLength(200),

                                        TextInput::make('travelers_label')
                                            ->label('Travelers Type')
                                            ->default('Family / Individual')
                                            ->maxLength(150),
                                    ]),
                            ]),

                        Tabs\Tab::make('Overview & Highlights')
                            ->icon('heroicon-o-document-text')
                            ->schema([
                                Section::make('Package Overview')
                                    ->columnSpanFull()
                                    ->schema([
                                        RichEditor::make('overview')
                                            ->label('Detailed Overview')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'bulletList',
                                                'orderedList',
                                                'h2',
                                                'h3',
                                                'link',
                                                'undo',
                                                'redo',
                                            ])
                                            ->columnSpanFull(),

                                        Repeater::make('features')
                                            ->label('Package Inclusions / Highlights')
                                            ->simple(
                                                TextInput::make('feature')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->placeholder('e.g., Direct Return Flights & Visa Included')
                                            )
                                            ->addActionLabel('Add Highlight')
                                            ->reorderable()
                                            ->defaultItems(0)
                                            ->columnSpanFull(),

                                        Grid::make(2)->schema([
                                            TextInput::make('note_title')
                                                ->label('Callout Box Heading')
                                                ->default('Personalized Package Options')
                                                ->maxLength(200),

                                            Textarea::make('note_body')
                                                ->label('Callout Box Text')
                                                ->rows(3)
                                                ->default('Final package inclusions, availability and quotation will be shared according to your requirements.'),
                                        ]),
                                    ]),
                            ]),

                        Tabs\Tab::make('Accommodation')
                            ->icon('heroicon-o-building-office-2')
                            ->schema([
                                Section::make('Makkah Hotel')
                                    ->columns(2)
                                    ->columnSpanFull()
                                    ->schema([
                                        TextInput::make('makkah_hotel_name')
                                            ->label('Hotel Name')
                                            ->placeholder('e.g., Swissotel Al Maqam Makkah')
                                            ->maxLength(255),

                                        Select::make('makkah_hotel_rating')
                                            ->label('Star Rating')
                                            ->options([
                                                3 => '3 Stars',
                                                4 => '4 Stars',
                                                5 => '5 Stars',
                                            ]),

                                        TextInput::make('makkah_nights')
                                            ->label('Nights in Makkah')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(60),

                                        TextInput::make('makkah_distance')
                                            ->label('Distance to Masjid al-Haram')
                                            ->placeholder('e.g., 100m from Masjid al-Haram')
                                            ->maxLength(255),

                                        Textarea::make('makkah_hotel_description')
                                            ->label('Hotel Description')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        FileUpload::make('makkah_hotel_image')
                                            ->label('Makkah Hotel Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('umrah/hotels')
                                            ->visibility('public')
                                            ->optimize('webp', 85)
                                            ->maxImageWidth(800)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Madinah Hotel')
                                    ->columns(2)
                                    ->columnSpanFull()
                                    ->schema([
                                        TextInput::make('madinah_hotel_name')
                                            ->label('Hotel Name')
                                            ->placeholder('e.g., Anwar Al Madinah Movenpick')
                                            ->maxLength(255),

                                        Select::make('madinah_hotel_rating')
                                            ->label('Star Rating')
                                            ->options([
                                                3 => '3 Stars',
                                                4 => '4 Stars',
                                                5 => '5 Stars',
                                            ]),

                                        TextInput::make('madinah_nights')
                                            ->label('Nights in Madinah')
                                            ->numeric()
                                            ->minValue(1)
                                            ->maxValue(60),

                                        TextInput::make('madinah_distance')
                                            ->label('Distance to Masjid an-Nabawi')
                                            ->placeholder('e.g., 50m from Masjid an-Nabawi')
                                            ->maxLength(255),

                                        Textarea::make('madinah_hotel_description')
                                            ->label('Hotel Description')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        FileUpload::make('madinah_hotel_image')
                                            ->label('Madinah Hotel Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('umrah/hotels')
                                            ->visibility('public')
                                            ->optimize('webp', 85)
                                            ->maxImageWidth(800)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tabs\Tab::make('Media Gallery')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                Section::make('Optimized Package Images')
                                    ->description('All uploaded images are automatically converted to WebP and resized for fast page speed and SEO.')
                                    ->columnSpanFull()
                                    ->schema([
                                        FileUpload::make('featured_image')
                                            ->label('Featured Cover Image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('umrah/packages')
                                            ->visibility('public')
                                            ->optimize('webp', 85)
                                            ->maxImageWidth(1200)
                                            ->columnSpanFull(),

                                        FileUpload::make('gallery')
                                            ->label('Package Gallery Images')
                                            ->image()
                                            ->multiple()
                                            ->reorderable()
                                            ->disk('public')
                                            ->directory('umrah/gallery')
                                            ->visibility('public')
                                            ->optimize('webp', 85)
                                            ->maxImageWidth(1400)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tabs\Tab::make('SEO')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                Section::make('Search Engine Optimization')
                                    ->description('Leave blank to automatically generate optimized metadata and JSON-LD schema from the package details.')
                                    ->columnSpanFull()
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label('Meta Title')
                                            ->maxLength(70)
                                            ->helperText('Recommended: 50–60 characters.'),

                                        Textarea::make('meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->maxLength(160)
                                            ->helperText('Recommended: 120–160 characters.'),

                                        TextInput::make('meta_keywords')
                                            ->label('Meta Keywords')
                                            ->maxLength(255)
                                            ->placeholder('e.g., 5 star Umrah package, Makkah hotels, Madinah hotels'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
