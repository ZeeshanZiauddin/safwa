<?php

use App\Filament\Resources\Leads\Pages\CreateLead;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Filament\Resources\Leads\Pages\ViewLead;
use App\LeadFormType;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('authenticated admin can list and filter leads in filament', function () {
    $this->actingAs(User::factory()->create());

    $flightLead = Lead::factory()->flights()->create();
    $umrahLead = Lead::factory()->umrah()->create();

    Livewire::test(ListLeads::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$flightLead, $umrahLead])
        ->filterTable('form_type', LeadFormType::Umrah->value)
        ->assertCanSeeTableRecords([$umrahLead])
        ->assertCanNotSeeTableRecords([$flightLead]);
});

test('authenticated admin can view a lead record in filament', function () {
    $this->actingAs(User::factory()->create());

    $lead = Lead::factory()->flights()->create([
        'page_url' => 'https://safwa.test/',
        'data' => [
            'departure' => 'Lahore',
            'destination' => 'Madinah',
            'passengers' => '4',
        ],
    ]);

    Livewire::test(ViewLead::class, ['record' => $lead->getRouteKey()])
        ->assertOk()
        ->assertSee('Flights')
        ->assertSee('https://safwa.test/')
        ->assertSee('Lahore')
        ->assertSee('Madinah');
});

test('authenticated admin can create a lead from filament', function () {
    $this->actingAs(User::factory()->create());

    Livewire::test(CreateLead::class)
        ->fillForm([
            'form_type' => LeadFormType::ContactForm->value,
            'submitted_at' => '2026-12-15 12:00:00',
            'page_url' => 'https://safwa.test/contact-us',
            'data' => [
                'name' => 'Amina Khan',
                'phone' => '+92 300 1234567',
            ],
        ])
        ->call('create')
        ->assertNotified()
        ->assertHasNoFormErrors();

    $lead = Lead::query()->first();

    expect($lead)->not->toBeNull()
        ->and($lead->form_type)->toBe(LeadFormType::ContactForm)
        ->and($lead->page_url)->toBe('https://safwa.test/contact-us')
        ->and($lead->data)->toBe([
            'name' => 'Amina Khan',
            'phone' => '+92 300 1234567',
        ]);
});

test('guests are redirected to filament login when visiting leads index', function () {
    $response = $this->get('/admin/leads');

    $response->assertRedirect('/admin/login');
});
