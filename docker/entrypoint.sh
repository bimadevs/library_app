#!/bin/sh
set -eu

: "${APP_KEY:?Isi APP_KEY sebelum menjalankan aplikasi.}"

php artisan migrate --force --no-interaction
php artisan config:cache --no-interaction

exec "$@"
