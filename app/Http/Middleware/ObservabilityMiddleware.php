<?php

namespace App\Http\Middleware;

use App\Services\MetricsStore;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ObservabilityMiddleware
{
    public function __construct(private readonly MetricsStore $metrics) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Avoid skewing application traffic metrics with Prometheus scrapes.
        if ($request->is('metrics')) {
            return $next($request);
        }

        $start = microtime(true);
        $response = $next($request);
        $duration = max(0.0, microtime(true) - $start);

        $route = $this->resolveRouteLabel($request);
        $method = $request->getMethod();
        $status = $response->getStatusCode();

        $this->metrics->recordRequest($method, $route, $status, $duration);

        $context = [
            'method' => $method,
            'path' => '/'.ltrim($request->path(), '/'),
            'route' => $route,
            'status' => $status,
            'duration_ms' => round($duration * 1000, 2),
            'ip' => $request->ip(),
        ];

        if ($status >= 500) {
            Log::error('HTTP server error response', $context);
        } elseif ($status >= 400) {
            Log::warning('HTTP client warning response', $context);
        } else {
            Log::info('HTTP request processed', $context);
        }

        return $response;
    }

    private function resolveRouteLabel(Request $request): string
    {
        $route = $request->route();
        if ($route !== null && $route->uri() !== '') {
            return '/'.ltrim($route->uri(), '/');
        }

        return '/'.ltrim($request->path(), '/');
    }
}
