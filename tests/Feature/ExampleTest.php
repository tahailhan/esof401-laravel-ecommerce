<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the storefront homepage returns a successful response with student identity', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->get('/');

    $response->assertStatus(200);
    $response->assertSee('Taha İLHAN');
    $response->assertSee('20222022391');
    $response->assertSee('ProBook 14 Developer Edition');
});

test('shop catalog filters products by search query', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->get('/shop?q=Monitor');

    $response->assertStatus(200);
    $response->assertSee('UltraView 27');
    $response->assertDontSee('PulseBuds Pro Wireless');
});

test('contact form persists customer inquiry and redirects cleanly', function () {
    $response = $this->post('/contact', [
        'name' => 'Taha İLHAN',
        'email' => 'taha@example.com',
        'subject' => 'Stock check',
        'message' => 'Is ProBook 14 available for campus pickup?',
    ]);

    $response->assertRedirect(url('/#contact'));
    $this->assertDatabaseHas('contacts', [
        'email' => 'taha@example.com',
        'subject' => 'Stock check',
    ]);
});

