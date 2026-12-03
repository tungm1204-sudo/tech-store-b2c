#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

PORT_NUM="${PORT:-10000}"

# Update Apache listening port to match Render's injected PORT
sed -i "s/Listen 80/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf || true
sed -i "s/<VirtualHost \*:[0-9]\+>/<VirtualHost *:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf || true

# Ensure writable Laravel runtime directories exist
mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs storage/app/public/rma-evidence public/images/products bootstrap/cache
chown -R www-data:www-data storage public/images/products bootstrap/cache
chmod -R 775 storage public/images/products bootstrap/cache
if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

# Auto-populate APP_URL from Render external URL if not explicitly set
if [ -z "${APP_URL:-}" ] && [ -n "${RENDER_EXTERNAL_URL:-}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# Ensure APP_KEY is a valid 32-byte base64 key (Render generateValue emits raw text without base64: prefix)
if [ -z "${APP_KEY:-}" ] || [[ "${APP_KEY}" != base64:* ]]; then
    RAW_SEED="${APP_KEY:-${RENDER_SERVICE_ID:-techstore-render-fallback-seed}}"
    export APP_KEY="$(php -r 'echo "base64:" . base64_encode(hash("sha256", $argv[1], true));' "${RAW_SEED}")"
fi

# Auto-detect PostgreSQL DATABASE_URL or fall back to local SQLite if no external DB is configured
if [ -n "${DATABASE_URL:-}" ] && [ -z "${DB_CONNECTION:-}" ]; then
    case "${DATABASE_URL}" in
        postgres://*|postgresql://*)
            export DB_CONNECTION="pgsql"
            ;;
        mysql://*)
            export DB_CONNECTION="mysql"
            ;;
    esac
fi

if [ -z "${DATABASE_URL:-}" ] && [ -z "${DB_HOST:-}" ] && [ "${DB_CONNECTION:-}" != "sqlite" ]; then
    export DB_CONNECTION="sqlite"
    export DB_DATABASE="/var/www/html/storage/database.sqlite"
fi

if [ "${DB_CONNECTION:-}" = "sqlite" ]; then
    SQLITE_PATH="${DB_DATABASE:-/var/www/html/storage/database.sqlite}"
    touch "${SQLITE_PATH}"
    chown www-data:www-data "${SQLITE_PATH}"
    chmod 664 "${SQLITE_PATH}"
fi

# Wait up to 30s for database readiness
for i in $(seq 1 15); do
    if php -r '
        require "vendor/autoload.php";
        $app = require "bootstrap/app.php";
        $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
        \Illuminate\Support\Facades\DB::connection()->getPdo();
    ' >/dev/null 2>&1; then
        break
    fi
    echo "Waiting for database connection (${i}/15)..."
    sleep 2
done

# Run schema migrations safely
php artisan migrate --force

# Seed realistic catalog, demo accounts, orders & reviews only on initial empty database
USER_COUNT="$(php -r '
    require "vendor/autoload.php";
    $app = require "bootstrap/app.php";
    $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
    echo (int) \App\Models\User::count();
' 2>/dev/null || echo "0")"

if [ "${USER_COUNT}" = "0" ]; then
    echo "Database is empty — seeding TechStore initial data..."
    php artisan db:seed --force
fi

# Warm production caches with final resolved environment variables
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
