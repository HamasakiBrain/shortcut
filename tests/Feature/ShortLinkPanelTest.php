<?php

use App\Models\ShortLink;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

it('renders the short links list page', function () {
    ShortLink::factory()->for($this->user)->create();

    $this->actingAs($this->user)->get('/admin/short-links')->assertOk();
});

it('renders the create page', function () {
    $this->actingAs($this->user)->get('/admin/short-links/create')->assertOk();
});

it('renders the edit page with the clicks relation manager', function () {
    $link = ShortLink::factory()->for($this->user)->create();
    $link->clicks()->create(['ip_address' => '203.0.113.9']);

    $this->actingAs($this->user)->get("/admin/short-links/{$link->id}/edit")->assertOk();
});

it('does not let a user open another users link', function () {
    $foreign = ShortLink::factory()->create();

    $this->actingAs($this->user)->get("/admin/short-links/{$foreign->id}/edit")->assertNotFound();
});
