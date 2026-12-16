<?php

namespace App\Filament\Resources\UmrahCategories\Pages;

use App\Filament\Resources\UmrahCategories\UmrahCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListUmrahCategories extends ListRecords
{
    protected static string $resource = UmrahCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
