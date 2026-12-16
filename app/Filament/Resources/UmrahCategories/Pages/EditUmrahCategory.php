<?php

namespace App\Filament\Resources\UmrahCategories\Pages;

use App\Filament\Resources\UmrahCategories\UmrahCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUmrahCategory extends EditRecord
{
    protected static string $resource = UmrahCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
