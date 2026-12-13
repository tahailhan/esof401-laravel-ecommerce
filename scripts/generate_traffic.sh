#!/usr/bin/env bash
set -euo pipefail

BASE_URL="${1:-http://localhost:8080}"
ROUNDS="${2:-4}"
CURL_BIN="$( [ -x /usr/bin/curl ] && echo /usr/bin/curl || command -v curl )"

echo "=== Generating observability traffic against ${BASE_URL} (${ROUNDS} rounds) ==="

for round in $(seq 1 "$ROUNDS"); do
    echo "--- Round ${round}/${ROUNDS} ---"
    # Normal traffic (200 OK -> INFO logs)
    "$CURL_BIN" -sS -o /dev/null -w "GET /                -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/"
    "$CURL_BIN" -sS -o /dev/null -w "GET /health          -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/health"
    "$CURL_BIN" -sS -o /dev/null -w "GET /api/products    -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/api/products"
    "$CURL_BIN" -sS -o /dev/null -w "GET /product/1       -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/product/1"
    "$CURL_BIN" -sS -o /dev/null -w "GET /product/2       -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/product/2"
    "$CURL_BIN" -sS -o /dev/null -w "GET /login           -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/login"

    # Client warning (404 Not Found -> WARNING logs)
    "$CURL_BIN" -sS -o /dev/null -w "GET /product/99999   -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/product/99999"

    # Latency spike (200 OK with 420ms delay -> WARNING logs + p95 spike)
    "$CURL_BIN" -sS -o /dev/null -w "GET /api/simulate-slow  -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/api/simulate-slow?delay_ms=420"

    # Controlled server error (500 -> ERROR logs + Prometheus error counter + alert)
    "$CURL_BIN" -sS -o /dev/null -w "GET /api/simulate-error -> %{http_code} (%{time_total}s)\n" "${BASE_URL}/api/simulate-error"

    sleep 2
done

echo "=== Traffic generation complete. Check Grafana (http://localhost:3000) and Prometheus (http://localhost:9090). ==="
