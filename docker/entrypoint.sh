#!/usr/bin/env bash
set -e

# Bind Apache to Render's $PORT if provided (defaults to 80 locally)
PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage symlink exists
php artisan storage:link || true

# Run database migrations when a database is configured
if [ -n "${DB_URL:-${DATABASE_URL:-}}" ] || [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    php artisan migrate --force
fi

# Warm Laravel caches in production
if [ "${APP_ENV:-}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

exec apache2-foreground
