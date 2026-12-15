#!/usr/bin/env bash
set -e

# Bind Apache to Render's $PORT if provided (defaults to 80 locally)
PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Default APP_URL to Render's external URL when not explicitly configured
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# Fail fast with a clear message if APP_KEY is missing in production
if [ "${APP_ENV:-}" = "production" ] && [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY is not set. Set APP_KEY (e.g. base64:...) in Render Environment Variables." >&2
    exit 1
fi

# Ensure storage symlink exists
php artisan storage:link || true

# Run database migrations when a database is configured.
# For Neon Postgres, run migrations over the direct (unpooled) connection
# by stripping '-pooler.' from the Neon host if present.
RAW_DB_URL="${DB_URL:-${DATABASE_URL:-}}"
if [ -n "${RAW_DB_URL}" ]; then
    MIGRATION_DB_URL="${DATABASE_URL_UNPOOLED:-$(printf '%s' "${RAW_DB_URL}" | sed 's/-pooler\././')}"
    DB_URL="${MIGRATION_DB_URL}" php artisan migrate --force
elif [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    php artisan migrate --force
fi

# Warm Laravel caches in production
if [ "${APP_ENV:-}" = "production" ]; then
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
fi

exec apache2-foreground
