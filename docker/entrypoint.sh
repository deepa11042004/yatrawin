#!/bin/sh
set -e
# Listen on the port the platform assigns (Railway/Render set $PORT)
PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
# Make platform environment variables visible to Apache/PHP (getenv)
# First-run database setup (safe: does nothing if the database is already initialised)
php /var/www/html/database/bootstrap.php || echo "[entrypoint] bootstrap failed; continuing"
# Uploads may live on a mounted volume owned by root
mkdir -p /var/www/html/uploads && chown -R www-data:www-data /var/www/html/uploads || true
exec "$@"
