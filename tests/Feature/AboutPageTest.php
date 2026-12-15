<?php

test('renders the about page with all sections and valid route links', function () {
    $response = $this->get(route('about'));

    $response->assertOk()
        ->assertSee('<title>About Us</title>', false)
        ->assertSee('class="about-page"', false)
        ->assertSee('Your Sacred Journey')
        ->assertSee('More Than Travel,')
        ->assertSee('Built Around Your')
        ->assertSee('Our Purpose,')
        ->assertSee('Travel Services')
        ->assertSee('Travel With')
        ->assertSee('Simple Steps,')
        ->assertSee('Ready To Begin Your')
        ->assertSee(route('contact'), false)
        ->assertSee(route('umrah.list'), false)
        ->assertDontSee('href="/contact"', false);
});

test('home page links to the named about route instead of static html', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee(route('about'), false)
        ->assertDontSee('about.html', false);
});
