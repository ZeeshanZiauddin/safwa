<?php

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\Pages\ViewUser;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('authenticated admin can list and search users in filament', function () {
    $admin = User::factory()->create(['name' => 'Admin Owner']);
    $otherUser = User::factory()->create(['name' => 'Bilal Ahmed', 'email' => 'bilal@example.com']);

    $this->actingAs($admin);

    Livewire::test(ListUsers::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$admin, $otherUser])
        ->searchTable('Bilal')
        ->assertCanSeeTableRecords([$otherUser])
        ->assertCanNotSeeTableRecords([$admin]);
});

test('authenticated admin can create a user with a hashed password', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateUser::class)
        ->fillForm([
            'name' => 'Ayesha Khan',
            'email' => 'ayesha@example.com',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $created = User::query()->where('email', 'ayesha@example.com')->first();

    expect($created)->not->toBeNull()
        ->and($created->name)->toBe('Ayesha Khan')
        ->and(Hash::check('SecretPass123!', $created->password))->toBeTrue();
});

test('authenticated admin can edit user details without altering password', function () {
    $this->actingAs(User::factory()->create());

    $target = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
        'password' => 'OldPassword123!',
    ]);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->fillForm([
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertNotified();

    $target->refresh();

    expect($target->name)->toBe('Updated Name')
        ->and($target->email)->toBe('updated@example.com')
        ->and(Hash::check('OldPassword123!', $target->password))->toBeTrue();
});

test('authenticated admin can change a user password from the table action', function () {
    $this->actingAs(User::factory()->create());

    $target = User::factory()->create([
        'password' => 'InitialPass123!',
    ]);

    Livewire::test(ListUsers::class)
        ->callAction(TestAction::make('changePassword')->table($target), [
            'password' => 'NewTablePass456!',
            'password_confirmation' => 'NewTablePass456!',
        ])
        ->assertHasNoFormErrors()
        ->assertNotified();

    $target->refresh();

    expect(Hash::check('NewTablePass456!', $target->password))->toBeTrue()
        ->and(Hash::check('InitialPass123!', $target->password))->toBeFalse();
});

test('authenticated admin can change a user password from edit and view page header actions', function () {
    $this->actingAs(User::factory()->create());

    $target = User::factory()->create([
        'password' => 'StartPass123!',
    ]);

    Livewire::test(EditUser::class, ['record' => $target->getRouteKey()])
        ->callAction('changePassword', [
            'password' => 'EditPagePass789!',
            'password_confirmation' => 'EditPagePass789!',
        ])
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect(Hash::check('EditPagePass789!', $target->fresh()->password))->toBeTrue();

    Livewire::test(ViewUser::class, ['record' => $target->getRouteKey()])
        ->callAction('changePassword', [
            'password' => 'ViewPagePass321!',
            'password_confirmation' => 'ViewPagePass321!',
        ])
        ->assertHasNoFormErrors()
        ->assertNotified();

    expect(Hash::check('ViewPagePass321!', $target->fresh()->password))->toBeTrue();
});

test('change password action rejects short or mismatched passwords', function () {
    $this->actingAs(User::factory()->create());

    $target = User::factory()->create([
        'password' => 'UnchangedPass123!',
    ]);

    Livewire::test(ListUsers::class)
        ->callAction(TestAction::make('changePassword')->table($target), [
            'password' => 'short',
            'password_confirmation' => 'different',
        ])
        ->assertHasFormErrors([
            'password' => ['min', 'confirmed'],
        ])
        ->assertNotNotified();

    expect(Hash::check('UnchangedPass123!', $target->fresh()->password))->toBeTrue();
});

test('guests are redirected to filament login when visiting users index', function () {
    $this->get('/admin/users')
        ->assertRedirect('/admin/login');
});
