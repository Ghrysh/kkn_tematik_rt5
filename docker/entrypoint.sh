#!/bin/sh
set -e

cd /var/www/html

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY belum diisi di file .env (jalankan: docker compose run --rm app php artisan key:generate --show)"
    exit 1
fi

echo "Menunggu database..."
i=0
until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); exit(0);} catch (Exception $e) { exit(1);}'; do
    i=$((i+1))
    if [ "$i" -gt 60 ]; then echo "Database tidak bisa dihubungi."; exit 1; fi
    sleep 2
done

mkdir -p storage/app/public/laporan storage/framework/cache storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link --force >/dev/null 2>&1 || true
php artisan migrate --force
php artisan db:seed --force
php artisan optimize

exec "$@"
