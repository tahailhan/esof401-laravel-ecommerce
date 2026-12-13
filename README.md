# From Code to Production: Laravel E-Commerce Observability Stack

**Student:** Taha İLHAN  
**Student ID:** 20222022391  
**Department:** Software Engineering  
**Course:** Software Deployment & Maintenance (Istanbul Nisantasi University, 2026–27)

## Overview

This repository packages, deploys, and observes a full-stack **Laravel 13 MVC E-Commerce Platform** (storefront catalog, product details, authentication, shopping cart, checkout/orders, and admin panel) using four industry-standard open-source tools across four software delivery phases:

| Delivery Phase | Chosen Tool | Purpose in This System |
| :--- | :--- | :--- |
| **Packaging** | **Docker & Docker Compose** | Multi-stage `Dockerfile` (Vite + Composer + PHP 8.4/Apache) and 6-service `docker-compose.yml` |
| **Deployment (CI/CD)** | **GitHub Actions + GHCR** | Automated 3-stage pipeline (`build -> test -> package`) pushing images to `ghcr.io` |
| **Monitoring** | **Prometheus + Grafana** | Scrapes `/metrics` every 5s, evaluates alert rules, renders provisioned 9-panel dashboard |
| **Logging (Bonus)** | **Grafana Loki + Promtail** | Collects structured JSON logs (`INFO`, `WARNING`, `ERROR`) searchable in Grafana Explore |

## Architecture

![System Architecture](docs/architecture-diagram.png)

## Key Application Endpoints

- `GET /` — E-Commerce storefront with seeded catalog
- `GET /product/{id}` — Product detail view (returns `404` and logs `WARNING` for missing IDs)
- `GET /api/products` — JSON product catalog API
- `GET /health` — Health check verifying live MySQL connectivity and student metadata
- `GET /metrics` — Prometheus text exposition metrics (`http_requests_total`, `http_request_errors_total`, `http_request_duration_seconds`, `ecommerce_products_total`, `ecommerce_orders_total`)
- `GET /api/simulate-slow` — Controlled latency endpoint (`WARNING` log + latency histogram spike)
- `GET /api/simulate-error` — Controlled `500` error endpoint (`ERROR` log + alert trigger)

## Quick Start (One Command)

### Prerequisites
- Docker Engine & Docker Compose v2 (`docker compose version`)
- Free local ports: `8080` (App), `9090` (Prometheus), `3000` (Grafana), `3100` (Loki)

### 1. Clone and start the full stack

```bash
git clone https://github.com/tahailhan/esof401-laravel-ecommerce.git
cd esof401-laravel-ecommerce
docker compose up --build -d
```

On first startup, the application container automatically waits for MySQL, runs Laravel database migrations, and seeds demo accounts and 8 sample products across 4 categories.

### 2. Verify services

```bash
docker compose ps
curl -s http://localhost:8080/health
curl -s http://localhost:8080/metrics | head -n 25
```

### 3. Generate mixed traffic (normal, slow, 404 warnings, and 500 errors)

```bash
chmod +x scripts/generate_traffic.sh
./scripts/generate_traffic.sh http://localhost:8080 5
```

### 4. Open the web interfaces

| Service | URL | Credentials |
| :--- | :--- | :--- |
| **Laravel E-Commerce App** | http://localhost:8080 | Demo Admin: `admin@mysite.com` / `admin123` (override via `SEED_ADMIN_PASSWORD`) |
| **Health Endpoint (JSON)** | http://localhost:8080/health | — |
| **Prometheus Metrics & Alerts** | http://localhost:9090 | — |
| **Grafana Dashboard & Loki Logs** | http://localhost:3000 | `admin` / `grafana_admin` (override via `GRAFANA_ADMIN_PASSWORD`) |

In Grafana, the pre-provisioned dashboard **`Taha İLHAN (20222022391) — Laravel E-Commerce Observability`** opens automatically as the home dashboard. To filter logs by severity in **Explore -> Loki**, run:
- All logs: `{job="laravel-ecommerce"}`
- Errors only: `{job="laravel-ecommerce", level="ERROR"}`
- Warnings only: `{job="laravel-ecommerce", level="WARNING"}`

## Running Automated Tests

Automated Pest feature and unit tests run against in-memory SQLite (`phpunit.xml`) inside CI/CD or locally via Docker:

```bash
docker run --rm -v "$PWD":/app -w /app php:8.4-cli php artisan test
```

*(Requires `vendor/` installed via `composer install`, which the GitHub Actions workflow performs automatically.)*

## Stopping and Cleaning Up

```bash
docker compose down          # Stop containers, keep volumes
docker compose down -v       # Stop containers and wipe database/metrics/log volumes
```

## Project Structure

```text
├── .github/workflows/ci-cd.yml      # GitHub Actions: build -> test -> package & push to GHCR
├── Dockerfile                       # Multi-stage build (Node/Vite -> Composer -> PHP 8.4 Apache)
├── docker-compose.yml               # Orchestrates App, MySQL, Prometheus, Loki, Promtail, Grafana
├── docker/
│   ├── apache.conf                  # Apache VirtualHost pointing to public/
│   └── entrypoint.sh                # DB wait, migrations, seeders, permissions
├── monitoring/
│   ├── prometheus/
│   │   ├── prometheus.yml           # Scrape config for Laravel /metrics
│   │   └── alerts.yml               # Alert rules (AppDown, HighHttp5xxErrorRate, HighLatency)
│   ├── loki/loki-config.yml         # Loki 3.x TSDB configuration
│   ├── promtail/promtail-config.yml # Tails Laravel JSON logs & extracts level labels
│   └── grafana/
│       ├── provisioning/            # Auto-configured Prometheus & Loki datasources + dashboard
│       └── dashboards/              # Pre-built observability dashboard JSON
├── scripts/generate_traffic.sh      # Generates realistic normal, slow, 404, and 500 traffic
├── app/
│   ├── Http/Controllers/ObservabilityController.php
│   ├── Http/Middleware/ObservabilityMiddleware.php
│   ├── Logging/StudentContextTap.php
│   └── Services/MetricsStore.php
└── tests/Feature/ObservabilityTest.php
```
