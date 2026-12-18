#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force --no-interaction || true
fi

echo "Menunggu MySQL siap di ${DB_HOST:-db}:${DB_PORT:-3306}..."
until mysqladmin ping -h"${DB_HOST:-db}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-root}" -p"${DB_PASSWORD}" --silent --skip-ssl 2>/dev/null; do
    sleep 2
done

php artisan migrate --force --no-interaction

USER_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\User::count();' 2>/dev/null || echo "0")
if [ "$USER_COUNT" = "0" ]; then
    echo "Database masih kosong, menjalankan DatabaseSeeder..."
    php artisan db:seed --force --no-interaction
fi

php artisan config:clear || true
php artisan route:cache || true
php artisan view:cache || true

exec "$@"
