<?php

namespace App\Filament\Resources\Users\Actions;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rules\Password;

class ChangePasswordAction
{
    public static function make(string $name = 'changePassword'): Action
    {
        return Action::make($name)
            ->label('Change Password')
            ->icon(Heroicon::OutlinedKey)
            ->color('warning')
            ->modalHeading('Change Password')
            ->modalDescription(fn (User $record): string => "Set a new password for {$record->name} ({$record->email}).")
            ->modalSubmitActionLabel('Update Password')
            ->modalWidth(Width::Medium)
            ->schema([
                TextInput::make('password')
                    ->label('New Password')
                    ->password()
                    ->revealable()
                    ->required()
                    ->minLength(8)
                    ->rule(Password::defaults())
                    ->confirmed(),

                TextInput::make('password_confirmation')
                    ->label('Confirm New Password')
                    ->password()
                    ->revealable()
                    ->required()
                    ->dehydrated(false),
            ])
            ->action(function (array $data, User $record): void {
                $record->update([
                    'password' => $data['password'],
                ]);

                Notification::make()
                    ->title('Password updated')
                    ->body("The password for {$record->name} has been changed successfully.")
                    ->success()
                    ->send();
            });
    }
}
