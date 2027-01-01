#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

# Assure la présence d'une clé APP_KEY valide si non définie sur l'hébergeur
if [ -z "${APP_KEY:-}" ]; then
  export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

php artisan config:clear
php artisan view:clear
php artisan migrate --seed --force

exec php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
