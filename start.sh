#!/usr/bin/env bash
set -e

php artisan config:clear
php artisan migrate --force
php artisan storage:link || true

php artisan serve --host=0.0.0.0 --port=${PORT:-8080}