#!/usr/bin/env bash
set -euo pipefail

# Render assigns a port at runtime; Apache defaults to 80.
PORT="${PORT:-80}"

sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Directories Laravel writes to (they may be missing on a fresh container).
mkdir -p \
    bootstrap/cache \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs

touch storage/app/database.sqlite
chown -R www-data:www-data bootstrap/cache storage
chmod -R ug+rwX bootstrap/cache storage

# Uploaded public files live on the persistent storage disk.
php artisan storage:link --force --no-interaction

# Apply pending migrations on every boot. Render runs a single instance by
# default, so this is safe; for multiple instances move this to a release step.
php artisan migrate --force --no-interaction

# Free Render services have no Shell, so the first admin is created/promoted
# from environment variables. Set ADMIN_EMAIL (and ADMIN_PASSWORD the first
# time) in the Render dashboard.
php artisan app:create-admin

# Rebuild caches because environment variables can change between deploys.
php artisan optimize

# Artisan ran as root and may have written root-owned files; hand them back.
chown -R www-data:www-data bootstrap/cache storage

exec apache2-foreground
