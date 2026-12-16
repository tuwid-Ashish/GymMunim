#!/bin/sh
set -e
cd /app

case "$1" in
    web)
        # Clears the maintenance flag if a reset was interrupted.
        php artisan up
        if [ "$DB_CONNECTION" = "sqlite" ]; then
            touch "$DB_DATABASE"
        fi
        # A demo loads sample data on first start, and retries if that did not finish.
        if [ "$DEMO_MODE" = "true" ] && [ ! -f storage/.demo-ready ]; then
            php artisan gymmunim:demo-reset
        else
            php artisan migrate --force
        fi
        php artisan optimize
        exec frankenphp run --config /etc/frankenphp/Caddyfile
        ;;
    worker)
        exec php artisan queue:work --tries=3 --max-time=3600
        ;;
    scheduler)
        exec php artisan schedule:work
        ;;
    *)
        exec "$@"
        ;;
esac
