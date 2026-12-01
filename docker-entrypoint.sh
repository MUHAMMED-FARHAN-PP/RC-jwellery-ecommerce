#!/usr/bin/env sh
set -e

if [ ! -f .env ]; then
    cp .env.example .env
fi

if [ -z "$APP_KEY" ] && ! grep -q "^APP_KEY=base64:" .env; then
    php artisan key:generate --force
fi

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p database
    touch database/database.sqlite
fi

php artisan migrate --force
php artisan db:seed --force || true
php artisan config:clear
php artisan view:clear

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
