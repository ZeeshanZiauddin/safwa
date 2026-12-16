<?php

use App\Enums\PolicyType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Inerba\DbConfig\DbConfig;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Cache::flush();
});

test('policy show page renders sanitized db_config content for every PolicyType slug', function () {
    $policies = [];

    foreach (PolicyType::cases() as $policy) {
        $policies[$policy->value] = "<h2>{$policy->title()} Heading</h2><p>Details for {$policy->slug()}.</p><script>alert('xss')</script>";
    }

    DbConfig::set('general.policies', $policies);

    foreach (PolicyType::cases() as $policy) {
        $this->get(route('policies.show', ['slug' => $policy->slug()]))
            ->assertOk()
            ->assertSee('<title>'.e($policy->title()).'</title>', false)
            ->assertSee($policy->title())
            ->assertSee($policy->description())
            ->assertSee('<h2>'.e($policy->title()).' Heading</h2>', false)
            ->assertSee("Details for {$policy->slug()}.")
            ->assertDontSee("<script>alert('xss')</script>", false);
    }
});

test('policy show page displays fallback notice when db_config policy content is empty', function () {
    DbConfig::set('general.policies', [
        PolicyType::RefundPolicy->value => '<p></p>',
    ]);

    $this->get(route('policies.show', ['slug' => PolicyType::RefundPolicy->slug()]))
        ->assertOk()
        ->assertSee('This policy is currently being updated.')
        ->assertSee(route('contact'), false);
});

test('policy show page returns 404 for unknown policy slug', function () {
    $this->get('/policies/non-existent-policy')
        ->assertNotFound();
});

test('policies index page links to every PolicyType route', function () {
    $response = $this->get(route('policies.list'))->assertOk();

    foreach (PolicyType::cases() as $policy) {
        $response->assertSee($policy->title())
            ->assertSee(route('policies.show', ['slug' => $policy->slug()]), false);
    }
});

test('footer links to every PolicyType route instead of static html', function () {
    $component = Livewire::test('inc.footer')
        ->assertOk()
        ->assertDontSee('policies.html', false)
        ->assertDontSee('index.html', false)
        ->assertDontSee('umrah.html', false)
        ->assertDontSee('contact.html', false);

    foreach (PolicyType::cases() as $policy) {
        $component->assertSee($policy->title())
            ->assertSee(route('policies.show', ['slug' => $policy->slug()]), false);
    }
});
