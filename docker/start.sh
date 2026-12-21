#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Bind Apache to Vercel-provided PORT when set (defaults to 80)
APP_PORT="${PORT:-80}"
if [ "$APP_PORT" != "80" ]; then
    sed -ri "s/^Listen .*/Listen ${APP_PORT}/" /etc/apache2/ports.conf
    sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${APP_PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

# Ensure writable runtime directories exist
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Run migrations and idempotent seeding when a remote database is configured
HAS_REMOTE_DB="false"
if [ -n "${DB_URL:-}" ] || [ -n "${DATABASE_URL:-}" ] || [ -n "${POSTGRES_URL:-}" ]; then
    HAS_REMOTE_DB="true"
elif [ -n "${DB_HOST:-}" ] && [ "${DB_HOST}" != "127.0.0.1" ] && [ "${DB_HOST}" != "localhost" ]; then
    HAS_REMOTE_DB="true"
fi

if [ "$HAS_REMOTE_DB" = "true" ]; then
    echo "Running Laravel migrations..." >&2
    php artisan migrate --force --no-interaction || echo "WARNING: migrate failed; continuing startup" >&2

    echo "Ensuring demo accounts & starter portfolio data are seeded..." >&2
    php artisan db:seed --force --no-interaction || echo "WARNING: db:seed failed; continuing startup" >&2
else
    echo "NOTE: No remote Postgres URL configured yet. Attach Neon/Postgres and redeploy." >&2
fi

# Cache views/config safely at runtime when env vars are present
if [ -n "${APP_KEY:-}" ]; then
    php artisan config:cache --no-interaction || true
    php artisan route:cache --no-interaction || true
    php artisan view:cache --no-interaction || true
fi

exec apache2-foreground
