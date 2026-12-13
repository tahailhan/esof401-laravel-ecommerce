<?php

use App\Services\MetricsStore;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    app(MetricsStore::class)->reset();
});

test('health endpoint returns ok status and student metadata', function () {
    $response = $this->getJson('/health');

    $response->assertStatus(200)
        ->assertJson([
            'status' => 'ok',
            'service' => 'laravel-ecommerce',
            'student' => 'Taha İLHAN',
            'student_id' => '20222022391',
            'database' => 'connected',
        ]);
});

test('products api returns seeded e-commerce catalog', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->getJson('/api/products');

    $response->assertStatus(200)
        ->assertJsonPath('service', 'laravel-ecommerce')
        ->assertJsonPath('count', 6);
});

test('missing product returns 404 and records client error metric', function () {
    $this->get('/product/99999')->assertStatus(404);

    $metrics = $this->get('/metrics');
    $metrics->assertStatus(200);
    $metrics->assertSee('http_request_errors_total{method="GET",route="/product/{id}",status="404"} 1', false);
});

test('simulate error endpoint returns 500 and increments Prometheus counters', function () {
    $this->getJson('/api/simulate-error')
        ->assertStatus(500)
        ->assertJsonPath('error_code', 'PAYMENT_GATEWAY_TIMEOUT');

    $metrics = $this->get('/metrics');
    $metrics->assertStatus(200);
    $metrics->assertSee('app_info{service="laravel-ecommerce",student="Taha İLHAN",student_id="20222022391"} 1', false);
    $metrics->assertSee('http_requests_total{method="GET",route="/api/simulate-error",status="500"} 1', false);
    $metrics->assertSee('http_request_errors_total{method="GET",route="/api/simulate-error",status="500"} 1', false);
    $metrics->assertSee('http_request_duration_seconds_count{route="/api/simulate-error"} 1', false);
});
