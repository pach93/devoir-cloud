#!/bin/sh
set -e

until mysqladmin ping -h"${DB_HOST}" -P"${DB_PORT}" --silent; do
  echo "Waiting for MySQL..."
  sleep 2
done

# Bind-mount ./ over /var/www/html hides vendor/ from the image build — install deps here.
composer install --no-interaction --prefer-dist --optimize-autoloader

php artisan config:clear
php artisan key:generate --force
php artisan migrate --force
php artisan db:seed --force
php artisan serve --host=0.0.0.0 --port=8000
