#!/bin/sh
set -eu

# Enforce safe production defaults when not explicitly provided
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export APP_STORAGE="${APP_STORAGE:-/tmp/storage}"
export VIEW_COMPILED_PATH="${VIEW_COMPILED_PATH:-/tmp/storage/framework/views}"
export APP_CONFIG_CACHE="${APP_CONFIG_CACHE:-/tmp/bootstrap/cache/config.php}"
export APP_ROUTES_CACHE="${APP_ROUTES_CACHE:-/tmp/bootstrap/cache/routes.php}"
export APP_EVENTS_CACHE="${APP_EVENTS_CACHE:-/tmp/bootstrap/cache/events.php}"
export DB_CONNECTION="${DB_CONNECTION:-sqlite}"

# Ensure writable runtime directories exist inside /tmp
mkdir -p \
    /tmp/storage/app/public \
    /tmp/storage/framework/sessions \
    /tmp/storage/framework/views \
    /tmp/storage/framework/cache/data \
    /tmp/storage/logs \
    /tmp/bootstrap/cache

# Ensure standard Laravel directories also exist if filesystem is writable
mkdir -p \
    /app/storage/framework/sessions \
    /app/storage/framework/views \
    /app/storage/framework/cache/data \
    /app/storage/logs \
    /app/bootstrap/cache 2>/dev/null || true

# Clear any stale cached config so runtime Vercel env vars (especially APP_KEY) are always read fresh
rm -f /app/bootstrap/cache/config.php /tmp/bootstrap/cache/config.php 2>/dev/null || true

# Prepare writable temporary SQLite database when using SQLite
if [ "${DB_CONNECTION}" = "sqlite" ]; then
    SQLITE_TARGET="${DB_DATABASE:-/tmp/database.sqlite}"
    mkdir -p "$(dirname "${SQLITE_TARGET}")"
    if [ ! -f "${SQLITE_TARGET}" ]; then
        if [ -f /app/database/database.sqlite ]; then
            cp /app/database/database.sqlite "${SQLITE_TARGET}"
        else
            touch "${SQLITE_TARGET}"
        fi
    fi
    chmod 666 "${SQLITE_TARGET}" 2>/dev/null || true
fi

# Non-secret check to surface missing APP_KEY cleanly in Vercel Runtime Logs
if [ -z "${APP_KEY:-}" ]; then
    echo "[PUB Startup] ERROR: APP_KEY is not set. Add APP_KEY in Vercel Project Settings -> Environment Variables and redeploy." >&2
fi

exec frankenphp run --config /etc/caddy/Caddyfile
