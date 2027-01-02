#!/bin/sh
set -eu

# Enforce safe production defaults when not explicitly provided
export PORT="${PORT:-80}"
export APP_ENV="${APP_ENV:-production}"
export APP_DEBUG="${APP_DEBUG:-false}"
export APP_STORAGE="${APP_STORAGE:-/tmp/storage}"
export VIEW_COMPILED_PATH="${VIEW_COMPILED_PATH:-/tmp/storage/framework/views}"
export APP_CONFIG_CACHE="${APP_CONFIG_CACHE:-/tmp/bootstrap/cache/config.php}"
export APP_ROUTES_CACHE="${APP_ROUTES_CACHE:-/tmp/bootstrap/cache/routes.php}"
export APP_EVENTS_CACHE="${APP_EVENTS_CACHE:-/tmp/bootstrap/cache/events.php}"

# Auto-configure APP_URL from Railway public domain if APP_URL is not explicitly set
if [ -z "${APP_URL:-}" ] && [ -n "${RAILWAY_PUBLIC_DOMAIN:-}" ]; then
    export APP_URL="https://${RAILWAY_PUBLIC_DOMAIN}"
fi

# Support Railway MySQL auto-injected variables (MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD, MYSQL_URL)
if [ -z "${DB_HOST:-}" ] && [ -n "${MYSQLHOST:-}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-mysql}"
    export DB_HOST="${MYSQLHOST}"
    export DB_PORT="${DB_PORT:-${MYSQLPORT:-3306}}"
    export DB_DATABASE="${DB_DATABASE:-${MYSQLDATABASE:-railway}}"
    export DB_USERNAME="${DB_USERNAME:-${MYSQLUSER:-root}}"
    export DB_PASSWORD="${DB_PASSWORD:-${MYSQLPASSWORD:-}}"
fi

# Map DATABASE_URL or MYSQL_URL -> DB_URL if only URL is provided (e.g. Railway MySQL)
if [ -z "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ]; then
    export DB_URL="${DATABASE_URL}"
elif [ -z "${DB_URL:-}" ] && [ -n "${MYSQL_URL:-}" ]; then
    export DB_URL="${MYSQL_URL}"
fi

# Never fall back to temporary SQLite when external MySQL/DB credentials are configured
if [ -n "${DB_HOST:-}" ] || [ -n "${DB_URL:-}" ] || [ -n "${DATABASE_URL:-}" ]; then
    export DB_CONNECTION="${DB_CONNECTION:-mysql}"
else
    export DB_CONNECTION="${DB_CONNECTION:-sqlite}"
fi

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

# Clear any stale cached config so runtime Vercel env vars (APP_KEY, DB_*, SESSION_DRIVER, etc.) are always read fresh
rm -f /app/bootstrap/cache/config.php /tmp/bootstrap/cache/config.php 2>/dev/null || true

# Prepare temporary SQLite ONLY when explicitly running in SQLite demo mode (no external DB configured)
if [ "${DB_CONNECTION}" = "sqlite" ]; then
    export DB_DATABASE="${DB_DATABASE:-/tmp/database.sqlite}"
    mkdir -p "$(dirname "${DB_DATABASE}")"
    if [ ! -f "${DB_DATABASE}" ]; then
        if [ -f /app/database/database.sqlite ]; then
            cp /app/database/database.sqlite "${DB_DATABASE}"
        else
            touch "${DB_DATABASE}"
        fi
    fi
    chmod 666 "${DB_DATABASE}" 2>/dev/null || true
else
    echo "[PUB Startup] Using external database driver: ${DB_CONNECTION} (host: ${DB_HOST:-via-url})." >&2

    # Idempotent auto-migration on external DB (creates missing tables without touching existing rows)
    if [ "${DB_AUTO_MIGRATE:-true}" = "true" ]; then
        if php /app/artisan migrate --force --no-interaction >&2; then
            echo "[PUB Startup] Database migrations verified." >&2
        else
            echo "[PUB Startup] WARNING: Auto-migration failed; verify DB_* credentials and network/SSL settings." >&2
        fi
    fi
fi

# Non-secret check to surface missing APP_KEY cleanly in Railway/Vercel Runtime Logs
if [ -z "${APP_KEY:-}" ]; then
    echo "[PUB Startup] ERROR: APP_KEY is not set. Add APP_KEY in Railway/Vercel Environment Variables and redeploy." >&2
fi

exec frankenphp run --config /etc/caddy/Caddyfile
