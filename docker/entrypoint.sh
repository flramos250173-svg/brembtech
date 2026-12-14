#!/usr/bin/env bash
set -euo pipefail

# Render assigns a port at runtime; Apache defaults to 80.
PORT="${PORT:-80}"
DATABASE_FILE="${DB_DATABASE:-/tmp/brembtech.sqlite}"

sed -ri "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Free Render instances have ephemeral local storage. Firestore is the durable
# store; this SQLite file is rebuilt from Firestore at startup.
mkdir -p \
    bootstrap/cache \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    /tmp

touch "$DATABASE_FILE"
chown -R www-data:www-data bootstrap/cache storage
chmod -R ug+rwX bootstrap/cache storage

# Apply pending migrations on every boot. Render runs a single instance by
# default, so this is safe; for multiple instances move this to a release step.
php artisan migrate --force --no-interaction

# Preserve any uploads from an existing mounted disk before moving to the free
# tier. This is a no-op on a fresh free instance.
php artisan app:firebase-storage-migrate

# Rebuild the disposable local query cache from Firestore, or seed Firestore on
# the first boot from an existing SQLite database.
php artisan app:firestore-sync

# Free Render services have no Shell. Seed the Laravel admin and the matching
# Firebase Authentication account from environment secrets at startup.
php artisan app:create-admin

# Rebuild caches because environment variables can change between deploys.
php artisan optimize

# Artisan ran as root and may have written root-owned files; hand them back.
chown -R www-data:www-data bootstrap/cache storage
chown www-data:www-data "$DATABASE_FILE"
chmod 660 "$DATABASE_FILE"

exec apache2-foreground
