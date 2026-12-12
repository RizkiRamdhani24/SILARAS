#!/bin/sh
set -eu

PORT="${PORT:-8080}"
APP_ENV_VALUE="${APP_ENV:-production}"

if [ "$APP_ENV_VALUE" != "local" ] && [ "$APP_ENV_VALUE" != "testing" ]; then
    case "${APP_DEBUG:-false}" in
        false|False|FALSE|0) ;;
        *)
            echo "APP_DEBUG must be false in production." >&2
            exit 1
            ;;
    esac
fi

echo "Applying database migrations"
php artisan migrate --force

echo "Starting Laravel scheduler"
php artisan schedule:work --no-interaction >/dev/stdout 2>&1 &

echo "=== MPM sebelum perbaikan ==="
ls -l /etc/apache2/mods-enabled | grep -i mpm || true
grep -rn "LoadModule mpm_" /etc/apache2 || true

# Hapus semua MPM, lalu aktifkan hanya prefork
rm -f /etc/apache2/mods-enabled/mpm_*.load /etc/apache2/mods-enabled/mpm_*.conf
ln -s ../mods-available/mpm_prefork.load /etc/apache2/mods-enabled/mpm_prefork.load
ln -s ../mods-available/mpm_prefork.conf /etc/apache2/mods-enabled/mpm_prefork.conf

echo "=== MPM setelah perbaikan ==="
ls -l /etc/apache2/mods-enabled | grep -i mpm || true

sed -i -E "s/^Listen [0-9]+$/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i -E "s#<VirtualHost \*:[0-9]+>#<VirtualHost *:${PORT}>#" /etc/apache2/sites-available/000-default.conf

echo "Starting Apache on port ${PORT}"
exec apache2-foreground