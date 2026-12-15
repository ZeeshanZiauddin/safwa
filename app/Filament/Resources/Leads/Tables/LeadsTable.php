<?php

namespace App\Filament\Resources\Leads\Tables;

use App\LeadFormType;
use App\Models\Lead;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class LeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('submitted_at', 'desc')
            ->columns([
                TextColumn::make('form_type')
                    ->label('Form Type')
                    ->badge()
                    ->sortable(),

                TextColumn::make('submitted_at')
                    ->label('Submission Date')
                    ->dateTime()
                    ->sortable(),

                TextColumn::make('page_url')
                    ->label('Page URL')
                    ->limit(45)
                    ->searchable()
                    ->copyable()
                    ->placeholder('—'),

                TextColumn::make('summary')
                    ->label('Submitted Data')
                    ->state(function (Lead $record): string {
                        $items = [];

                        foreach ($record->data as $key => $value) {
                            if ($value === null || $value === '') {
                                continue;
                            }

                            $formattedValue = is_scalar($value) ? (string) $value : (string) json_encode($value);
                            $items[] = Str::headline((string) $key).': '.$formattedValue;
                        }

                        return implode(' • ', $items);
                    })
                    ->wrap()
                    ->limit(120),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('form_type')
                    ->label('Form Type')
                    ->options(LeadFormType::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
