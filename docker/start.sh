#!/usr/bin/env bash
set -e

PORT="${PORT:-10000}"

# Ensure APP_KEY is a valid 32-byte base64 key for Laravel AES-256-CBC
# (Render's generateValue creates a shorter random string, so derive a deterministic 32-byte key from it)
if [ -z "${APP_KEY}" ]; then
  export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
elif [[ "${APP_KEY}" != base64:* ]] && [ "${#APP_KEY}" -ne 32 ]; then
  export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
fi

# Configure Apache to listen on Render's PORT
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite database file exists and is writable
mkdir -p database
touch database/database.sqlite

# Run migrations and optimize Laravel caches
php artisan migrate --force
php artisan optimize

# Ensure Apache (www-data) owns storage, cache, and sqlite database
chown -R www-data:www-data storage bootstrap/cache database

exec apache2-foreground
