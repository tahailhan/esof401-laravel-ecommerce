<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the storefront homepage returns a successful response with student identity', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Taha İLHAN');
    $response->assertSee('20222022391');
});
