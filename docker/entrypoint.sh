#!/bin/sh

set -e

mkdir -p \
    storage/app/public \
    storage/api-docs \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache \
    /srv/public

chown -R www-data:www-data storage bootstrap/cache

rm -rf /srv/public/*
cp -a public/. /srv/public/
rm -f /srv/public/storage

php artisan optimize:clear
php artisan l5-swagger:generate
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec "$@"
