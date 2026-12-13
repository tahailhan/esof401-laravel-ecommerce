#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Ensure writable runtime directories and JSON log file for Promtail
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch storage/logs/laravel.json.log
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Wait for MySQL when configured with mysql driver
if [ "${DB_CONNECTION:-mysql}" = "mysql" ]; then
    echo "[entrypoint] Waiting for MySQL at ${DB_HOST:-db}:${DB_PORT:-3306}..."
    for i in $(seq 1 30); do
        if php -r "try { new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . (getenv('DB_PORT') ?: 3306) . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD')); exit(0); } catch (Throwable \$e) { exit(1); }" 2>/dev/null; then
            echo "[entrypoint] MySQL is ready."
            break
        fi
        sleep 2
    done
fi

if [ -z "${APP_KEY:-}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

# Run migrations and idempotent seeders
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan storage:link || true

# Re-apply ownership after artisan commands ran as root
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
