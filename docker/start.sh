#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    export APP_KEY="$(php -r 'echo "base64:".base64_encode(random_bytes(32));')"
fi

if [ -z "$APP_URL" ] && [ -n "$RENDER_EXTERNAL_HOSTNAME" ]; then
    export APP_URL="https://$RENDER_EXTERNAL_HOSTNAME"
fi

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache storage/logs bootstrap/cache
php artisan config:clear >/dev/null 2>&1 || true

php artisan migrate --force
php artisan db:seed --force || true

echo "Bunyan Accounting starting on port ${PORT:-8000}"
exec php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"
