<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Throwable;

class MetricsStore
{
    private const BUCKETS = [0.01, 0.025, 0.05, 0.1, 0.25, 0.5, 1.0, 2.5, 5.0];

    private string $storagePath;

    public function __construct(?string $storagePath = null)
    {
        $this->storagePath = $storagePath ?? storage_path('framework/prometheus_metrics.json');
    }

    public function recordRequest(string $method, string $route, int $status, float $durationSeconds): void
    {
        $this->withLockedState(function (array &$state) use ($method, $route, $status, $durationSeconds): void {
            $reqKey = "{$method}|{$route}|{$status}";
            $state['requests'][$reqKey] = ($state['requests'][$reqKey] ?? 0) + 1;

            if ($status >= 400) {
                $state['errors'][$reqKey] = ($state['errors'][$reqKey] ?? 0) + 1;
            }

            if (! isset($state['durations'][$route])) {
                $state['durations'][$route] = [
                    'buckets' => array_fill_keys(array_map('strval', self::BUCKETS), 0),
                    'count' => 0,
                    'sum' => 0.0,
                ];
            }

            foreach (self::BUCKETS as $le) {
                if ($durationSeconds <= $le) {
                    $state['durations'][$route]['buckets'][(string) $le]++;
                }
            }

            $state['durations'][$route]['count']++;
            $state['durations'][$route]['sum'] += $durationSeconds;
        });
    }

    public function renderPrometheusText(): string
    {
        $state = $this->readState();
        $lines = [];

        $lines[] = '# HELP app_info Application and student metadata.';
        $lines[] = '# TYPE app_info gauge';
        $lines[] = 'app_info{service="laravel-ecommerce",student="Taha İLHAN",student_id="20222022391"} 1';

        $lines[] = '# HELP http_requests_total Total number of HTTP requests handled by the Laravel application.';
        $lines[] = '# TYPE http_requests_total counter';
        foreach ($state['requests'] ?? [] as $key => $count) {
            [$method, $route, $status] = explode('|', $key);
            $lines[] = sprintf(
                'http_requests_total{method="%s",route="%s",status="%s"} %d',
                $this->escape($method),
                $this->escape($route),
                $this->escape($status),
                $count
            );
        }

        $lines[] = '# HELP http_request_errors_total Total number of HTTP 4xx and 5xx error responses.';
        $lines[] = '# TYPE http_request_errors_total counter';
        foreach ($state['errors'] ?? [] as $key => $count) {
            [$method, $route, $status] = explode('|', $key);
            $lines[] = sprintf(
                'http_request_errors_total{method="%s",route="%s",status="%s"} %d',
                $this->escape($method),
                $this->escape($route),
                $this->escape($status),
                $count
            );
        }

        $lines[] = '# HELP http_request_duration_seconds HTTP request latency histogram in seconds.';
        $lines[] = '# TYPE http_request_duration_seconds histogram';
        foreach ($state['durations'] ?? [] as $route => $hist) {
            $escapedRoute = $this->escape($route);
            foreach (self::BUCKETS as $le) {
                $val = $hist['buckets'][(string) $le] ?? 0;
                $lines[] = sprintf(
                    'http_request_duration_seconds_bucket{route="%s",le="%s"} %d',
                    $escapedRoute,
                    $le,
                    $val
                );
            }
            $lines[] = sprintf(
                'http_request_duration_seconds_bucket{route="%s",le="+Inf"} %d',
                $escapedRoute,
                $hist['count'] ?? 0
            );
            $lines[] = sprintf(
                'http_request_duration_seconds_sum{route="%s"} %.6f',
                $escapedRoute,
                $hist['sum'] ?? 0.0
            );
            $lines[] = sprintf(
                'http_request_duration_seconds_count{route="%s"} %d',
                $escapedRoute,
                $hist['count'] ?? 0
            );
        }

        // Business domain gauges
        $productsCount = 0;
        $ordersCount = 0;
        try {
            $productsCount = DB::table('products')->count();
            $ordersCount = DB::table('orders')->count();
        } catch (Throwable) {
            // Keep 0 if migrations have not run yet.
        }

        $lines[] = '# HELP ecommerce_products_total Current number of products in the catalog.';
        $lines[] = '# TYPE ecommerce_products_total gauge';
        $lines[] = "ecommerce_products_total {$productsCount}";

        $lines[] = '# HELP ecommerce_orders_total Current number of customer orders.';
        $lines[] = '# TYPE ecommerce_orders_total gauge';
        $lines[] = "ecommerce_orders_total {$ordersCount}";

        return implode("\n", $lines)."\n";
    }

    public function reset(): void
    {
        if (file_exists($this->storagePath)) {
            @unlink($this->storagePath);
        }
    }

    private function withLockedState(callable $mutator): void
    {
        $dir = dirname($this->storagePath);
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $handle = fopen($this->storagePath, 'c+');
        if ($handle === false) {
            return;
        }

        try {
            if (flock($handle, LOCK_EX)) {
                $raw = stream_get_contents($handle);
                $state = ($raw !== false && $raw !== '') ? (json_decode($raw, true) ?: []) : [];
                $mutator($state);

                rewind($handle);
                ftruncate($handle, 0);
                fwrite($handle, json_encode($state));
                fflush($handle);
                flock($handle, LOCK_UN);
            }
        } finally {
            fclose($handle);
        }
    }

    private function readState(): array
    {
        if (! file_exists($this->storagePath)) {
            return [];
        }

        $handle = fopen($this->storagePath, 'r');
        if ($handle === false) {
            return [];
        }

        try {
            if (flock($handle, LOCK_SH)) {
                $raw = stream_get_contents($handle);
                flock($handle, LOCK_UN);

                return ($raw !== false && $raw !== '') ? (json_decode($raw, true) ?: []) : [];
            }
        } finally {
            fclose($handle);
        }

        return [];
    }

    private function escape(string $value): string
    {
        return str_replace(['\\', '"', "\n"], ['\\\\', '\\"', '\\n'], $value);
    }
}
