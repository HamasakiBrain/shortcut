<?php

use App\Filament\Resources\ShortLinks\ShortLinkResource;
use App\Models\Click;
use App\Models\ShortLink;
use App\Models\User;

it('auto-generates a unique 7-character code when none is given', function () {
    $link = ShortLink::factory()->create(['code' => null]);

    expect($link->code)->toMatch('/^[A-Za-z0-9]{7}$/');
});

it('generates distinct codes across many links', function () {
    $codes = ShortLink::factory()->count(20)->create(['code' => null])->pluck('code');

    expect($codes->unique())->toHaveCount(20);
});

it('scopes the resource query to the authenticated user', function () {
    $me = User::factory()->create();
    $other = User::factory()->create();

    $mine = ShortLink::factory()->for($me)->create();
    $theirs = ShortLink::factory()->for($other)->create();

    $this->actingAs($me);

    $ids = ShortLinkResource::getEloquentQuery()->pluck('id');

    expect($ids)->toContain($mine->id)->not->toContain($theirs->id);
});

it('deletes clicks when its link is deleted', function () {
    $link = ShortLink::factory()->create();
    $link->clicks()->create(['ip_address' => '127.0.0.1']);

    $link->delete();

    expect(Click::count())->toBe(0);
});
