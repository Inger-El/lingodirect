#!/bin/sh
set -e

# Make Apache listen on Railway's $PORT instead of hardcoded 80
PORT=${PORT:-80}
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Cache Laravel configuration, routes, and views
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Run database migrations (non-interactive)
php artisan migrate --force || true

# Hand off to the container CMD (apache2-foreground)
exec "$@"
