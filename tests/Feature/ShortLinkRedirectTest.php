<?php

use App\Models\ShortLink;

it('redirects to the destination and records a click with ip and time', function () {
    $link = ShortLink::factory()->create([
        'code' => 'abc1234',
        'destination_url' => 'https://example.com/page',
    ]);

    $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.5'])
        ->get('/abc1234')
        ->assertRedirect('https://example.com/page');

    $click = $link->clicks()->sole();

    expect($click->ip_address)->toBe('203.0.113.5')
        ->and($click->created_at)->not->toBeNull();
});

it('redirects but records no click for HEAD requests', function () {
    $link = ShortLink::factory()->create(['code' => 'headtst']);

    $this->head('/headtst')->assertRedirect($link->destination_url);

    expect($link->clicks()->count())->toBe(0);
});

it('returns 404 for an unknown code', function () {
    $this->get('/zzzzzzz')->assertNotFound();
});

it('does not treat non-code paths as short links', function () {
    // Shorter than the fixed 7-char code pattern, so no redirect route matches.
    $this->get('/abc')->assertNotFound();
});
