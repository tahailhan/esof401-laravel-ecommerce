<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\MetricsStore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ObservabilityController extends Controller
{
    public function __construct(private readonly MetricsStore $metrics) {}

    public function health(): JsonResponse
    {
        $dbStatus = 'connected';
        $httpCode = 200;

        try {
            DB::select('SELECT 1');
        } catch (Throwable $e) {
            $dbStatus = 'disconnected';
            $httpCode = 503;
            Log::error('Health check failed: database unreachable', [
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'status' => $httpCode === 200 ? 'ok' : 'degraded',
            'service' => 'laravel-ecommerce',
            'student' => 'Taha İLHAN',
            'student_id' => '20222022391',
            'department' => 'Software Engineering',
            'database' => $dbStatus,
            'timestamp' => now()->toIso8601String(),
        ], $httpCode);
    }

    public function metrics(): Response
    {
        return response($this->metrics->renderPrometheusText(), 200)
            ->header('Content-Type', 'text/plain; version=0.0.4; charset=utf-8');
    }

    public function productsApi(): JsonResponse
    {
        $products = Product::with('category:id,title')
            ->latest()
            ->take(20)
            ->get(['id', 'category_id', 'title', 'price', 'stock', 'status']);

        Log::info('Catalog API fetched', [
            'product_count' => $products->count(),
        ]);

        return response()->json([
            'service' => 'laravel-ecommerce',
            'student' => 'Taha İLHAN (20222022391)',
            'count' => $products->count(),
            'data' => $products,
        ]);
    }

    public function simulateSlow(Request $request): JsonResponse
    {
        $delayMs = min(max((int) $request->query('delay_ms', 350), 50), 2000);
        usleep($delayMs * 1000);

        Log::warning('Slow inventory verification detected', [
            'delay_ms' => $delayMs,
            'endpoint' => '/api/simulate-slow',
        ]);

        return response()->json([
            'status' => 'slow_response',
            'delay_ms' => $delayMs,
            'message' => 'Simulated latency spike completed.',
        ]);
    }

    public function simulateError(): JsonResponse
    {
        Log::error('Simulated payment gateway timeout during checkout', [
            'endpoint' => '/api/simulate-error',
            'error_code' => 'PAYMENT_GATEWAY_TIMEOUT',
        ]);

        return response()->json([
            'status' => 'error',
            'error_code' => 'PAYMENT_GATEWAY_TIMEOUT',
            'message' => 'Simulated server error for observability testing.',
        ], 500);
    }
}
