#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Configure Apache to listen on Render's PORT
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite database file exists and is writable
mkdir -p database
touch database/database.sqlite
chown -R www-data:www-data storage bootstrap/cache database

# Run migrations and optimize Laravel caches
php artisan migrate --force
php artisan optimize

exec apache2-foreground
