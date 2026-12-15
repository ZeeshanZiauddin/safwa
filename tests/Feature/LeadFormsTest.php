<?php

use App\LeadFormType;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('flight form saves validated contact and flight data and redirects to thank you page', function () {
    $this->travelTo('2026-12-15 10:30:00');

    Livewire::test('forms.flight')
        ->set('name', 'Zeeshan Ali')
        ->set('email', 'zeeshan@example.com')
        ->set('phone', '+92 300 1234567')
        ->set('departure', 'Lahore (LHE) - Allama Iqbal International Airport')
        ->set('destination', 'Jeddah (JED) - King Abdulaziz International Airport')
        ->set('departure_date', '2026-12-20')
        ->set('return_date', '2026-12-30')
        ->set('passengers', '2')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('thank-you'));

    $lead = Lead::query()->first();

    expect($lead)->not->toBeNull()
        ->and($lead->form_type)->toBe(LeadFormType::Flights)
        ->and($lead->submitted_at->toDateTimeString())->toBe('2026-12-15 10:30:00')
        ->and($lead->page_url)->not->toBeEmpty()
        ->and(session('last_submitted_lead_id'))->toBe($lead->id)
        ->and($lead->data)->toBe([
            'name' => 'Zeeshan Ali',
            'email' => 'zeeshan@example.com',
            'phone' => '+92 300 1234567',
            'departure' => 'Lahore (LHE) - Allama Iqbal International Airport',
            'destination' => 'Jeddah (JED) - King Abdulaziz International Airport',
            'departure_date' => '2026-12-20',
            'return_date' => '2026-12-30',
            'passengers' => '2',
        ]);
});

test('flight form rejects invalid input and does not store a lead', function () {
    $this->travelTo('2026-12-15 10:30:00');

    Livewire::test('forms.flight')
        ->set('name', 'A')
        ->set('email', 'not-an-email')
        ->set('phone', 'abc')
        ->set('departure', '')
        ->set('destination', '')
        ->set('departure_date', '2026-12-10')
        ->set('return_date', '2026-12-05')
        ->set('passengers', '99')
        ->call('submit')
        ->assertHasErrors([
            'name' => 'min',
            'email' => 'email',
            'phone' => 'min',
            'departure' => 'required',
            'destination' => 'required',
            'departure_date' => 'after_or_equal',
            'return_date' => 'after_or_equal',
            'passengers' => 'in',
        ])
        ->assertNoRedirect();

    expect(Lead::query()->count())->toBe(0);
});

test('umrah form saves validated contact and package data and redirects to thank you page', function () {
    $this->travelTo('2026-12-15 11:00:00');

    Livewire::test('forms.umrah')
        ->set('name', 'Fatima Zahra')
        ->set('email', 'fatima@example.com')
        ->set('phone', '+92 321 7654321')
        ->set('package', 'Premium Umrah')
        ->set('city', 'Islamabad')
        ->set('travel_date', '2026-12-25')
        ->set('travelers', '3 Persons')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('thank-you'));

    $lead = Lead::query()->first();

    expect($lead)->not->toBeNull()
        ->and($lead->form_type)->toBe(LeadFormType::Umrah)
        ->and($lead->submitted_at->toDateTimeString())->toBe('2026-12-15 11:00:00')
        ->and($lead->page_url)->not->toBeEmpty()
        ->and(session('last_submitted_lead_id'))->toBe($lead->id)
        ->and($lead->data)->toBe([
            'name' => 'Fatima Zahra',
            'email' => 'fatima@example.com',
            'phone' => '+92 321 7654321',
            'package' => 'Premium Umrah',
            'city' => 'Islamabad',
            'travel_date' => '2026-12-25',
            'travelers' => '3 Persons',
        ]);
});

test('umrah form rejects invalid input and does not store a lead', function () {
    $this->travelTo('2026-12-15 11:00:00');

    Livewire::test('forms.umrah')
        ->set('name', '')
        ->set('email', 'bad-email')
        ->set('phone', 'invalid-phone!!')
        ->set('package', 'Invalid Package')
        ->set('city', 'Unknown City')
        ->set('travel_date', '2026-12-01')
        ->set('travelers', '10 Persons')
        ->call('submit')
        ->assertHasErrors([
            'name' => 'required',
            'email' => 'email',
            'phone' => 'regex',
            'package' => 'in',
            'city' => 'in',
            'travel_date' => 'after_or_equal',
            'travelers' => 'in',
        ])
        ->assertNoRedirect();

    expect(Lead::query()->count())->toBe(0);
});

test('thank you page displays submitted lead data and escapes html', function () {
    $lead = Lead::factory()->flights()->create([
        'data' => [
            'name' => '<b>Bilal</b>',
            'email' => 'bilal@example.com',
            'phone' => '+92 300 9998887',
            'departure' => 'Karachi',
            'destination' => 'Madinah',
            'departure_date' => '2026-12-22',
            'passengers' => '2',
        ],
    ]);

    $response = $this->withSession(['last_submitted_lead_id' => $lead->id])
        ->get(route('thank-you'));

    $response->assertOk()
        ->assertSee('<title>Thank You</title>', false)
        ->assertSee('Flights')
        ->assertSee("Reference #{$lead->id}")
        ->assertSee('&lt;b&gt;Bilal&lt;/b&gt;', false)
        ->assertDontSee('<b>Bilal</b>', false)
        ->assertSee('bilal@example.com')
        ->assertSee('+92 300 9998887')
        ->assertSee('Karachi')
        ->assertSee('Madinah');
});

test('thank you page redirects to home when no submitted lead is in session', function () {
    $response = $this->get(route('thank-you'));

    $response->assertRedirect(route('home'));
});

test('home page renders airport autocomplete and custom safwa date pickers for both forms', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('safwaAirportPicker', false)
        ->assertSee('safwaDatePicker', false)
        ->assertDontSee('type="date"', false);
});

test('contact form saves validated data as a contact_form lead and redirects to thank you page', function () {
    $this->travelTo('2026-12-15 14:15:00');

    Livewire::test('forms.contact')
        ->set('name', 'Usman Tariq')
        ->set('email', 'usman@example.com')
        ->set('phone', '+92 300 5556677')
        ->set('subject', 'Umrah Packages')
        ->set('message', 'Please share details for a 15-day family Umrah package.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertRedirect(route('thank-you'));

    $lead = Lead::query()->first();

    expect($lead)->not->toBeNull()
        ->and($lead->form_type)->toBe(LeadFormType::ContactForm)
        ->and($lead->form_type->value)->toBe('contact_form')
        ->and($lead->submitted_at->toDateTimeString())->toBe('2026-12-15 14:15:00')
        ->and($lead->page_url)->not->toBeEmpty()
        ->and(session('last_submitted_lead_id'))->toBe($lead->id)
        ->and($lead->data)->toBe([
            'name' => 'Usman Tariq',
            'email' => 'usman@example.com',
            'phone' => '+92 300 5556677',
            'subject' => 'Umrah Packages',
            'message' => 'Please share details for a 15-day family Umrah package.',
        ]);
});

test('contact form rejects invalid input and does not store a lead', function () {
    Livewire::test('forms.contact')
        ->set('name', 'A')
        ->set('email', 'invalid-email')
        ->set('phone', 'bad!!')
        ->set('subject', 'Unsupported Subject')
        ->set('message', 'Hi')
        ->call('submit')
        ->assertHasErrors([
            'name' => 'min',
            'email' => 'email',
            'phone' => 'min',
            'subject' => 'in',
            'message' => 'min',
        ])
        ->assertNoRedirect();

    expect(Lead::query()->count())->toBe(0);
});

test('contact page renders the livewire contact form', function () {
    $response = $this->get(route('contact'));

    $response->assertOk()
        ->assertSee('<title>Contact Us</title>', false)
        ->assertSee('id="contactForm"', false);
});
