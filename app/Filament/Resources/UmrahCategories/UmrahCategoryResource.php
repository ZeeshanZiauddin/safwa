<?php

namespace App\Filament\Resources\UmrahCategories;

use App\Filament\Resources\UmrahCategories\Pages\CreateUmrahCategory;
use App\Filament\Resources\UmrahCategories\Pages\EditUmrahCategory;
use App\Filament\Resources\UmrahCategories\Pages\ListUmrahCategories;
use App\Filament\Resources\UmrahCategories\Schemas\UmrahCategoryForm;
use App\Filament\Resources\UmrahCategories\Tables\UmrahCategoriesTable;
use App\Models\UmrahCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class UmrahCategoryResource extends Resource
{
    protected static ?string $model = UmrahCategory::class;

    protected static string|UnitEnum|null $navigationGroup = 'Umrah';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::count();
    }

    public static function form(Schema $schema): Schema
    {
        return UmrahCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UmrahCategoriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUmrahCategories::route('/'),
            'create' => CreateUmrahCategory::route('/create'),
            'edit' => EditUmrahCategory::route('/{record}/edit'),
        ];
    }
}
